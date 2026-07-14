<?php

namespace Tests\Unit\Enums;

use App\Enums\BoxRotation;
use Tests\TestCase;

class BoxRotationTest extends TestCase
{
    public function test_it_has_exactly_six_cases(): void
    {
        $this->assertCount(6, BoxRotation::cases());
    }

    public function test_it_resolves_known_value(): void
    {
        $this->assertSame(BoxRotation::LWH, BoxRotation::from('LWH'));
        $this->assertSame(BoxRotation::HWL, BoxRotation::from('HWL'));
    }

    public function test_it_returns_null_for_unknown_value(): void
    {
        $this->assertNull(BoxRotation::tryFrom('invalido'));
    }
}
