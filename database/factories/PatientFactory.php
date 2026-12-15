<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'huid' => 'H'.fake()->unique()->numerify('#########'),
            'salutation' => fake()->randomElement(['Mr', 'Mrs', 'Ms']),
            'name' => fake()->name(),
            'gender' => fake()->randomElement(['male', 'female']),
            'age' => fake()->numberBetween(1, 95),
            'mobile' => '9'.fake()->numerify('#########'),
            'country' => 'India',
        ];
    }
}
