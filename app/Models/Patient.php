<?php

namespace App\Models;

use App\Models\Concerns\BelongsToHospital;
use Database\Factories\PatientFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A person, independent of any admission. IP admissions, OPD visits and the
 * future OP module all point at this record, so demographics are captured once.
 */
class Patient extends Model
{
    /** @use HasFactory<PatientFactory> */
    use BelongsToHospital;

    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'hospital_id',
        'mrn',
        'huid',
        'op_no',
        'salutation',
        'name',
        'gender',
        'age',
        'age_unit',
        'age_recorded_on',
        'dob',
        'dob_estimated',
        'marital_status',
        'blood_group',
        'nationality',
        'religion',
        'occupation',
        'patient_tag',
        'mobile',
        'alternate_mobile',
        'whatsapp',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'country',
        'is_vip',
        'is_mlc',
        'is_expats',
        'is_specially_abled',
        'is_newborn',
        'receive_sms',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'age' => 'integer',
            'age_recorded_on' => 'date',
            'dob_estimated' => 'boolean',
            'is_vip' => 'boolean',
            'is_mlc' => 'boolean',
            'is_expats' => 'boolean',
            'is_specially_abled' => 'boolean',
            'is_newborn' => 'boolean',
            'receive_sms' => 'boolean',
        ];
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class);
    }

    protected static function booted(): void
    {
        static::creating(function (Patient $patient): void {
            if (filled($patient->mrn)) {
                return;
            }

            $next = ((int) static::withTrashed()->max('id')) + 1;
            $patient->mrn = 'MRN'.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
        });
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(PatientEncounter::class);
    }

    public function identifiers(): HasMany
    {
        return $this->hasMany(PatientIdentifier::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(PatientContact::class);
    }

    public function consents(): HasMany
    {
        return $this->hasMany(PatientConsent::class);
    }

    /**
     * Names and identifiers are always stored upper case, whatever path writes
     * them (form, seeder, import or factory).
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): string => mb_strtoupper(trim((string) $value)),
        );
    }

    protected function mrn(): Attribute
    {
        return Attribute::make(set: fn (mixed $value): ?string => $this->upperOrNull($value));
    }

    /**
     * Age is derived from DOB whenever it is known; the stored value is the
     * estimate recorded on `age_recorded_on` for patients without a DOB.
     */
    protected function age(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value): ?int {
                if ($this->dob !== null) {
                    return max(0, (int) $this->dob->diffInYears(now()));
                }

                return $value === null ? null : (int) $value;
            },
            set: fn (mixed $value): ?int => $value === null || $value === '' ? null : (int) $value,
        );
    }

    /**
     * Legacy alias: older screens and requests still post `huid`.
     */
    public function getHuidAttribute(): ?string
    {
        return $this->mrn;
    }

    public function setHuidAttribute(mixed $value): void
    {
        $this->mrn = $value;
    }

    /**
     * Identity numbers and the primary contact live in their own tables now;
     * these accessors keep the older callers working and never expose the raw
     * encrypted value.
     */
    public function getAadharAttribute(): ?string
    {
        return $this->identifierNumber('AADHAAR');
    }

    public function getAbhaNumberAttribute(): ?string
    {
        return $this->identifierNumber('ABHA');
    }

    public function getNationalIdAttribute(): ?string
    {
        return $this->identifierNumber('NATIONAL_ID');
    }

    public function getRelationAttribute(): ?string
    {
        return $this->primaryContact()?->relation;
    }

    public function getRelationNameAttribute(): ?string
    {
        return $this->primaryContact()?->contact_name;
    }

    public function getRelationMobileAttribute(): ?string
    {
        return $this->primaryContact()?->mobile_no;
    }

    private function identifierNumber(string $code): ?string
    {
        $identifier = $this->identifiers()
            ->whereHas('type', fn (Builder $query) => $query->where('code', $code))
            ->first();

        return $identifier?->identifier_number;
    }

    private function primaryContact(): ?PatientContact
    {
        return $this->contacts()->where('is_primary', true)->first();
    }

    protected function opNo(): Attribute
    {
        return Attribute::make(set: fn (mixed $value): ?string => $this->upperOrNull($value));
    }

    private function upperOrNull(mixed $value): ?string
    {
        $clean = trim((string) $value);

        return $clean === '' ? null : mb_strtoupper($clean);
    }

    /**
     * Free-text patient search used by the admissions form and the directory:
     * name, mobile, HUID, ABHA or any IP/OP number.
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        $term = trim($term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.$term.'%';
        $hashes = array_values(array_unique([
            hash('sha256', $term),
            hash('sha256', mb_strtoupper($term)),
        ]));

        return $query->where(function (Builder $query) use ($like, $hashes): void {
            $query->where('name', 'like', $like)
                ->orWhere('mobile', 'like', $like)
                ->orWhere('alternate_mobile', 'like', $like)
                ->orWhere('mrn', 'like', $like)
                ->orWhere('op_no', 'like', $like)
                ->orWhereHas('identifiers', fn (Builder $identifiers) => $identifiers->whereIn('identifier_hash', $hashes))
                ->orWhereHas('admissions', fn (Builder $admissions) => $admissions->where('ip_no', 'like', $like));
        });
    }

    public function ageGenderLabel(): string
    {
        $gender = match ($this->gender) {
            'male' => 'M',
            'female' => 'F',
            default => strtoupper(substr((string) $this->gender, 0, 1)),
        };

        return $this->age.' / '.$gender;
    }
}
