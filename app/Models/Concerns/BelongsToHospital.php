<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Branch scoping for transactional tables: reads only see the signed-in user's
 * hospital and new rows inherit it. Queues/commands without a user fall back to
 * the default hospital.
 */
trait BelongsToHospital
{
    public static function bootBelongsToHospital(): void
    {
        static::addGlobalScope('hospital', function (Builder $builder): void {
            $builder->where(
                $builder->getModel()->getTable().'.hospital_id',
                static::currentHospitalId(),
            );
        });

        static::creating(function ($model): void {
            if (empty($model->hospital_id)) {
                $model->hospital_id = static::currentHospitalId();
            }
        });
    }

    public static function currentHospitalId(): int
    {
        return (int) (auth()->user()?->hospital_id ?? 1);
    }
}
