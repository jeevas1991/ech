<?php

namespace App\Models;

use App\Models\Concerns\BelongsToHospital;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientIdentifier extends Model
{
    use BelongsToHospital;

    protected $fillable = [
        'hospital_id',
        'patient_id',
        'identifier_type_id',
        'identifier_number',
        'is_primary',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'identifier_number' => 'encrypted',
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (PatientIdentifier $identifier): void {
            if ($identifier->identifier_number === null) {
                return;
            }

            $identifier->identifier_hash = hash('sha256', (string) $identifier->identifier_number);
        });
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(IdentifierType::class, 'identifier_type_id');
    }

    /**
     * Aadhaar-style masking for normal screens.
     */
    protected function masked(): Attribute
    {
        return Attribute::get(function (): string {
            $value = (string) $this->identifier_number;

            return strlen($value) <= 4 ? str_repeat('X', strlen($value)) : str_repeat('X', max(0, strlen($value) - 4)).substr($value, -4);
        });
    }
}
