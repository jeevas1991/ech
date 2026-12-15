<?php

namespace App\Models;

use Database\Factories\MarketingPersonFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Marketing / referral contact: the person who sends patients to the hospital.
 * Kept in the master data so admissions can reference them later.
 */
class MarketingPerson extends Model
{
    /** @use HasFactory<MarketingPersonFactory> */
    use HasFactory;

    protected $fillable = ['name', 'mobile', 'email', 'whatsapp', 'address', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('name');
    }
}
