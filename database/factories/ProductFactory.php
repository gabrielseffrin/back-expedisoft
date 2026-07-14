<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => fake()->unique()->bothify('PRD-###'),
            'description' => fake()->sentence(),
            'weight' => fake()->randomFloat(3, 0.1, 100),
            'unit' => 'un',
            'barcode' => fake()->unique()->ean13(),
        ];
    }
}
