<?php

namespace Tests\Unit\Enums;

use App\Enums\VehicleType;
use Tests\TestCase;

class VehicleTypeTest extends TestCase
{
    public function test_it_has_exactly_seven_cases(): void
    {
        $this->assertCount(7, VehicleType::cases());
    }

    public function test_it_resolves_known_value(): void
    {
        $this->assertSame(VehicleType::VAN, VehicleType::from('van'));
        $this->assertSame(VehicleType::CARRETA, VehicleType::from('carreta'));
    }

    public function test_it_returns_null_for_unknown_value(): void
    {
        $this->assertNull(VehicleType::tryFrom('invalido'));
    }
}
