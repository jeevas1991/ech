<?php

namespace Database\Factories;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\RoomChange;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomChange>
 */
class RoomChangeFactory extends Factory
{
    protected $model = RoomChange::class;

    public function definition(): array
    {
        return [
            'admission_id' => Admission::factory(),
            'from_bed_id' => Bed::factory(),
            'to_bed_id' => Bed::factory(),
            'changed_by' => User::factory(),
        ];
    }
}
