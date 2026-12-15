<?php

namespace Database\Factories;

use App\Models\MarketingPerson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MarketingPerson>
 */
class MarketingPersonFactory extends Factory
{
    protected $model = MarketingPerson::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'mobile' => '9'.fake()->numerify('#########'),
            'email' => fake()->unique()->safeEmail(),
            'whatsapp' => '9'.fake()->numerify('#########'),
            'address' => fake()->address(),
            'is_active' => true,
        ];
    }
}
