<?php

namespace Tests\Unit\Enums;

use App\Enums\ProductDimensionSource;
use Tests\TestCase;

class ProductDimensionSourceTest extends TestCase
{
    public function test_it_has_exactly_two_cases(): void
    {
        $this->assertCount(2, ProductDimensionSource::cases());
    }

    public function test_it_resolves_known_value(): void
    {
        $this->assertSame(ProductDimensionSource::ERP, ProductDimensionSource::from('erp'));
        $this->assertSame(ProductDimensionSource::MANUAL, ProductDimensionSource::from('manual'));
    }

    public function test_it_returns_null_for_unknown_value(): void
    {
        $this->assertNull(ProductDimensionSource::tryFrom('invalido'));
    }
}
