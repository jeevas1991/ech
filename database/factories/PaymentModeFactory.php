<?php

namespace Database\Factories;

use App\Models\PaymentMode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentMode>
 */
class PaymentModeFactory extends Factory
{
    protected $model = PaymentMode::class;

    public function definition(): array
    {
        return [
            'code' => 'PM'.fake()->unique()->numberBetween(1, 9999),
            'name' => fake()->word(),
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
