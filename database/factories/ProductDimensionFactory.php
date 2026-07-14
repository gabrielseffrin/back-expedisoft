<?php

namespace Database\Factories;

use App\Enums\ProductDimensionSource;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductDimension>
 */
class ProductDimensionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'length_mm' => fake()->numberBetween(50, 1200),
            'width_mm' => fake()->numberBetween(50, 1200),
            'height_mm' => fake()->numberBetween(50, 1200),
            'weight_kg' => fake()->randomFloat(3, 0.1, 50),
            'stackable' => true,
            'max_load_kg' => null,
            'this_side_up' => false,
            'fragile' => false,
            'source' => ProductDimensionSource::MANUAL->value,
        ];
    }
}
