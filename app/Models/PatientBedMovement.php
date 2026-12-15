<?php

namespace App\Models;

use Database\Factories\PatientBedMovementFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientBedMovement extends Model
{
    /** @use HasFactory<PatientBedMovementFactory> */
    use HasFactory;

    protected $fillable = [
        'admission_id',
        'ward_id',
        'room_id',
        'bed_id',
        'bed_type_id',
        'billable_bed_type_id',
        'from_datetime',
        'to_datetime',
        'is_current',
        'allocated_by',
    ];

    protected function casts(): array
    {
        return [
            'from_datetime' => 'datetime',
            'to_datetime' => 'datetime',
            'is_current' => 'boolean',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function scopeCurrent(Builder $query): Builder
    {
        return $query->where('is_current', true);
    }
}
