<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * How a patient reached the hospital. Several rows may apply to one encounter
 * (e.g. a marketing person plus an ambulance); OP visits reuse the same rows.
 */
class Referral extends Model
{
    use HasFactory;

    public const TYPES = ['self', 'doctor', 'secondary_doctor', 'marketing', 'staff', 'ambulance', 'outside_doctor'];

    protected $fillable = [
        'encounter_id',
        'type',
        'consultant_id',
        'marketing_person_id',
        'staff_employee_code',
        'staff_name',
        'ambulance_name',
        'ambulance_mobile',
        'outside_doctor_name',
    ];

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(PatientEncounter::class, 'encounter_id');
    }

    public function consultant(): BelongsTo
    {
        return $this->belongsTo(Consultant::class);
    }

    public function marketingPerson(): BelongsTo
    {
        return $this->belongsTo(MarketingPerson::class);
    }

    public function label(): string
    {
        return match ($this->type) {
            'self' => 'Self',
            'doctor' => 'Dr. '.($this->consultant?->name ?? 'unknown'),
            'secondary_doctor' => 'Secondary doctor: Dr. '.($this->consultant?->name ?? 'unknown'),
            'marketing' => 'Marketing: '.($this->marketingPerson?->name ?? 'unknown'),
            'staff' => trim('Staff: '.trim(($this->staff_employee_code ?? '').' '.($this->staff_name ?? ''))),
            'ambulance' => 'Ambulance: '.($this->ambulance_name ?: 'unknown'),
            default => $this->outside_doctor_name ?: 'Outside doctor',
        };
    }
}
