<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientContact extends Model
{
    protected $fillable = [
        'patient_id',
        'relation',
        'contact_name',
        'mobile_no',
        'alternate_mobile_no',
        'email',
        'address',
        'is_emergency_contact',
        'is_primary',
    ];

    protected function casts(): array
    {
        return [
            'is_emergency_contact' => 'boolean',
            'is_primary' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}
