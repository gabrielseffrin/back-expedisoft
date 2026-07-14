<?php

namespace App\Models;

use App\Enums\ProductDimensionSource;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductDimension extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'product_dimensions';

    protected $fillable = [
        'product_id',
        'length_mm',
        'width_mm',
        'height_mm',
        'weight_kg',
        'stackable',
        'max_load_kg',
        'this_side_up',
        'fragile',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'source' => ProductDimensionSource::class,
            'stackable' => 'boolean',
            'this_side_up' => 'boolean',
            'fragile' => 'boolean',
            'weight_kg' => 'decimal:3',
            'max_load_kg' => 'decimal:3',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
