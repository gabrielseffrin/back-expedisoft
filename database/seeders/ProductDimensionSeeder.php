<?php

namespace Database\Seeders;

use App\Enums\ProductDimensionSource;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductDimensionSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $products = [
            [
                'sku' => 'CX-1020',
                'description' => 'Caixa padrão CX-1020',
                'weight' => 18.5,
                'dimension' => [
                    'length_mm' => 600,
                    'width_mm' => 400,
                    'height_mm' => 350,
                    'weight_kg' => 18.5,
                    'stackable' => true,
                    'max_load_kg' => 40,
                    'this_side_up' => true,
                    'fragile' => false,
                    'source' => ProductDimensionSource::MANUAL->value,
                ],
            ],
            [
                'sku' => 'CX-2040',
                'description' => 'Caixa reforçada não empilhável',
                'weight' => 65,
                'dimension' => [
                    'length_mm' => 1000,
                    'width_mm' => 800,
                    'height_mm' => 700,
                    'weight_kg' => 65,
                    'stackable' => false,
                    'max_load_kg' => null,
                    'this_side_up' => false,
                    'fragile' => false,
                    'source' => ProductDimensionSource::MANUAL->value,
                ],
            ],
            [
                'sku' => 'CX-0510',
                'description' => 'Caixa pequena',
                'weight' => 2.2,
                'dimension' => [
                    'length_mm' => 250,
                    'width_mm' => 200,
                    'height_mm' => 150,
                    'weight_kg' => 2.2,
                    'stackable' => true,
                    'max_load_kg' => 10,
                    'this_side_up' => false,
                    'fragile' => true,
                    'source' => ProductDimensionSource::MANUAL->value,
                ],
            ],
        ];

        foreach ($products as $data) {
            $product = Product::firstOrCreate(
                ['sku' => $data['sku']],
                [
                    'description' => $data['description'],
                    'weight' => $data['weight'],
                    'unit' => 'un',
                ]
            );

            $product->dimension()->firstOrCreate([], $data['dimension']);
        }
    }
}
