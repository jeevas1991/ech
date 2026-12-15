<?php

namespace App\Models;

use App\Models\Concerns\BelongsToHospital;
use Database\Factories\PatientEncounterFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientEncounter extends Model
{
    /** @use HasFactory<PatientEncounterFactory> */
    use BelongsToHospital;

    use HasFactory;

    public const TYPE_OP = 'OP';

    public const TYPE_IP = 'IP';

    public const TYPE_DAYCARE = 'DAYCARE';

    protected $fillable = [
        'hospital_id',
        'patient_id',
        'encounter_no',
        'encounter_type',
        'encounter_date',
        'department_id',
        'doctor_id',
        'patient_type_id',
        'price_list_id',
        'case_type_id',
        'is_mlc',
        'is_expats',
        'source_of_admission_id',
        'referral_source_id',
        'referral_source_name',
        'referral_doctor_id',
        'secondary_doctor_id',
        'patient_status_id',
        'estimated_amount',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'encounter_date' => 'datetime',
            'is_mlc' => 'boolean',
            'is_expats' => 'boolean',
            'estimated_amount' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'id', 'encounter_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Consultant::class, 'doctor_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public static function nextNumber(int $hospitalId = 1): string
    {
        $next = ((int) static::query()->where('hospital_id', $hospitalId)->max('id')) + 1;

        return 'ENC'.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}
