<?php

namespace Database\Factories;

use App\Models\Consultant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Consultant>
 */
class ConsultantFactory extends Factory
{
    protected $model = Consultant::class;

    public function definition(): array
    {
        return [
            'name' => 'Dr. '.fake()->unique()->lastName(),
            'speciality_id' => null,
            'is_active' => true,
        ];
    }
}
