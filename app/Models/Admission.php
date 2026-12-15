<?php

namespace App\Models;

use App\Enums\AdmissionStatus;
use App\Enums\ClearanceStep;
use App\Models\Concerns\BelongsToHospital;
use Database\Factories\AdmissionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Admission extends Model
{
    /** @use HasFactory<AdmissionFactory> */
    use BelongsToHospital;

    use HasFactory;

    /**
     * `live_ip` and `live_bed` are database-generated columns and must never be
     * mass assigned or written by the application.
     */
    protected $fillable = [
        'patient_id',
        'hospital_id',
        'encounter_id',
        'ip_no',
        'huid',
        'op_no',
        'salutation',
        'mobile',
        'alternate_mobile',
        'whatsapp',
        'email',
        'nationality',
        'religion',
        'occupation',
        'patient_tag',
        'blood_group',
        'dob',
        'marital_status',
        'address',
        'city',
        'state',
        'pincode',
        'country',
        'patient_name',
        'gender',
        'age',
        'is_vip',
        'is_mlc',
        'is_expats',
        'is_specially_abled',
        'is_newborn',
        'receive_sms',
        'consultant_id',
        'speciality_id',
        'payment_mode_id',
        'pharmacy_pay_type_id',
        'diagnosis',
        'bed_id',
        'bed_type_id',
        'billable_bed_type_id',
        'admitted_at',
        'admission_type',
        'day_care',
        'expected_discharge_date',
        'status',
        'initiated_at',
        'remarks',
        'estimated_remarks',
        'created_by',
        'discharged_by',
    ];

    /**
     * Admission attribute => patient column. The public form keeps using these
     * friendly names, but the values live on the shared patient record.
     *
     * @var array<string, string>
     */
    public const PATIENT_FIELDS = [
        'huid' => 'mrn',
        'op_no' => 'op_no',
        'salutation' => 'salutation',
        'patient_name' => 'name',
        'gender' => 'gender',
        'age' => 'age',
        'dob' => 'dob',
        'marital_status' => 'marital_status',
        'blood_group' => 'blood_group',
        'relation' => 'relation',
        'relation_name' => 'relation_name',
        'relation_mobile' => 'relation_mobile',
        'nationality' => 'nationality',
        'religion' => 'religion',
        'occupation' => 'occupation',
        'patient_tag' => 'patient_tag',
        'mobile' => 'mobile',
        'alternate_mobile' => 'alternate_mobile',
        'whatsapp' => 'whatsapp',
        'email' => 'email',
        'aadhar' => 'aadhar',
        'national_id' => 'national_id',
        'abha_number' => 'abha_number',
        'address' => 'address',
        'city' => 'city',
        'state' => 'state',
        'pincode' => 'pincode',
        'country' => 'country',
        'is_vip' => 'is_vip',
        'is_mlc' => 'is_mlc',
        'is_expats' => 'is_expats',
        'is_specially_abled' => 'is_specially_abled',
        'is_newborn' => 'is_newborn',
        'receive_sms' => 'receive_sms',
    ];

    /** @var array<string, mixed> */
    private array $pendingPatientAttributes = [];

    /**
     * Bed requested at creation, converted into a bed movement once the row
     * exists. It is never stored as a column on the admission.
     */
    private ?int $pendingBedId = null;

    protected function casts(): array
    {
        return [
            'status' => AdmissionStatus::class,
            'admitted_at' => 'datetime',
            'initiated_at' => 'datetime',
            'summary_committed_at' => 'datetime',
            'summary_completed_at' => 'datetime',
            'accounts_cleared_at' => 'datetime',
            'pharmacy_cleared_at' => 'datetime',
            'discharged_at' => 'datetime',
            'expected_discharge_date' => 'date',
            'day_care' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Admission $admission): void {
            if ($admission->pendingPatientAttributes === []) {
                return;
            }

            $patient = $admission->patient ?? new Patient;
            $patient->fill($admission->pendingPatientAttributes);
            $patient->save();

            $admission->pendingPatientAttributes = [];
            $admission->patient_id = $patient->id;
            $admission->setRelation('patient', $patient);
        });

        // Every admission is an IP encounter; create it once the row exists so
        // factories, seeders and the service all produce a complete record.
        static::saved(function (Admission $admission): void {
            if ($admission->encounter_id !== null || $admission->patient_id === null) {
                return;
            }

            $patient = $admission->patient;
            $encounter = PatientEncounter::create([
                'hospital_id' => $admission->hospital_id ?? 1,
                'patient_id' => $admission->patient_id,
                'encounter_no' => PatientEncounter::nextNumber($admission->hospital_id ?? 1),
                'encounter_type' => PatientEncounter::TYPE_IP,
                'encounter_date' => $admission->admitted_at,
                'doctor_id' => $admission->consultant_id,
                'is_mlc' => (bool) $patient?->is_mlc,
                'is_expats' => (bool) $patient?->is_expats,
                'remarks' => $admission->remarks,
                'created_by' => $admission->created_by,
            ]);

            $admission->forceFill(['encounter_id' => $encounter->id])->saveQuietly();
            $admission->setRelation('encounter', $encounter);
        });

        static::created(function (Admission $admission): void {
            $bedId = $admission->pendingBedId;

            if ($bedId === null) {
                return;
            }

            $bed = Bed::query()->find($bedId);

            if ($bed === null) {
                return;
            }

            $active = $admission->status !== AdmissionStatus::Discharged;

            $admission->bedMovements()->create([
                'ward_id' => $bed->ward_id,
                'bed_id' => $bed->id,
                'from_datetime' => $admission->admitted_at,
                'to_datetime' => $active ? null : $admission->discharged_at,
                'is_current' => $active,
                'allocated_by' => $admission->created_by,
            ]);

            $admission->pendingBedId = null;
        });
    }

    /**
     * Demographics are stored on the patient, so writes to these attributes are
     * collected and flushed to the patient record when the admission is saved.
     */
    public function setAttribute($key, $value)
    {
        if (array_key_exists($key, self::PATIENT_FIELDS)) {
            $this->pendingPatientAttributes[self::PATIENT_FIELDS[$key]] = $value;

            return $this;
        }

        return parent::setAttribute($key, $value);
    }

    /**
     * Reads for demographic attributes come from the shared patient record.
     */
    public function getAttribute($key)
    {
        if (array_key_exists($key, self::PATIENT_FIELDS)) {
            if ($this->exists) {
                return $this->patient?->getAttribute(self::PATIENT_FIELDS[$key]);
            }

            return $this->pendingPatientAttributes[self::PATIENT_FIELDS[$key]] ?? null;
        }

        return parent::getAttribute($key);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function bed(): HasOneThrough
    {
        return $this->hasOneThrough(
            Bed::class,
            PatientBedMovement::class,
            'admission_id',
            'id',
            'id',
            'bed_id',
        )->where('patient_bed_movements.is_current', true);
    }

    /**
     * Current bed from the movement history; always read fresh.
     */
    public function currentBedId(): ?int
    {
        $bedId = $this->bedMovements()->where('is_current', true)->value('bed_id');

        return $bedId === null ? null : (int) $bedId;
    }

    /**
     * Legacy attribute kept for callers: reading resolves the current bed
     * movement, writing records the bed for the initial allocation.
     */
    public function getBedIdAttribute(): ?int
    {
        if ($this->exists) {
            return $this->currentBedMovement?->bed_id;
        }

        return $this->pendingBedId;
    }

    public function setBedIdAttribute(mixed $value): void
    {
        $this->pendingBedId = filled($value) ? (int) $value : null;
    }

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(PatientEncounter::class, 'encounter_id');
    }

    public function bedMovements(): HasMany
    {
        return $this->hasMany(PatientBedMovement::class)->orderBy('from_datetime');
    }

    public function currentBedMovement(): HasOne
    {
        return $this->hasOne(PatientBedMovement::class)->where('is_current', true);
    }

    public function consultant(): BelongsTo
    {
        return $this->belongsTo(Consultant::class);
    }

    public function speciality(): BelongsTo
    {
        return $this->belongsTo(Speciality::class);
    }

    public function paymentMode(): BelongsTo
    {
        return $this->belongsTo(PaymentMode::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dischargedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'discharged_by');
    }

    public function roomChanges(): HasMany
    {
        return $this->hasMany(RoomChange::class);
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class, 'encounter_id', 'encounter_id')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', AdmissionStatus::activeValues());
    }

    public function scopeInAdmission(Builder $query): Builder
    {
        return $query->where('status', AdmissionStatus::InAdmission->value);
    }

    public function scopeDischargeInitiated(Builder $query): Builder
    {
        return $query->where('status', AdmissionStatus::DischargeInitiated->value);
    }

    public function scopeDischarged(Builder $query): Builder
    {
        return $query->where('status', AdmissionStatus::Discharged->value);
    }

    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    public function hasCompleted(ClearanceStep $step): bool
    {
        return $this->{$step->column()} !== null;
    }

    public function allClearancesCompleted(): bool
    {
        foreach (ClearanceStep::cases() as $step) {
            if (! $this->hasCompleted($step)) {
                return false;
            }
        }

        return true;
    }

    /**
     * A short human label used by board tiles: "Name (54 / M)".
     */
    public function boardLabel(): string
    {
        $gender = match ($this->gender) {
            'male' => 'M',
            'female' => 'F',
            default => strtoupper(substr($this->gender, 0, 1)),
        };

        return trim(sprintf('%s (%d / %s)', $this->patient_name, $this->age, $gender));
    }
}
