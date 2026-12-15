<?php

namespace Database\Factories;

use App\Models\Speciality;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Speciality>
 */
class SpecialityFactory extends Factory
{
    protected $model = Speciality::class;

    public function definition(): array
    {
        return [
            'name' => 'Spec '.fake()->unique()->numberBetween(1, 99999),
            'sort_order' => fake()->numberBetween(0, 30),
            'is_active' => true,
        ];
    }
}
