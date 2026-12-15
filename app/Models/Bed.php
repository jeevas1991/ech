<?php

namespace App\Models;

use Database\Factories\BedFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Bed extends Model
{
    /** @use HasFactory<BedFactory> */
    use HasFactory;

    protected $fillable = ['ward_id', 'code', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    /**
     * Admissions currently occupying this bed, resolved through the current
     * bed movement.
     */
    public function admissions(): HasManyThrough
    {
        return $this->hasManyThrough(
            Admission::class,
            PatientBedMovement::class,
            'bed_id',
            'id',
            'id',
            'admission_id',
        )->where('patient_bed_movements.is_current', true);
    }

    /**
     * The admission currently occupying this bed, if any.
     */
    public function currentAdmission(): HasMany
    {
        return $this->admissions()->active();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
