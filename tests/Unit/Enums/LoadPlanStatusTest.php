<?php

namespace Tests\Unit\Enums;

use App\Enums\LoadPlanStatus;
use Tests\TestCase;

class LoadPlanStatusTest extends TestCase
{
    public function test_it_has_exactly_six_cases(): void
    {
        $this->assertCount(6, LoadPlanStatus::cases());
    }

    public function test_it_resolves_known_value(): void
    {
        $this->assertSame(LoadPlanStatus::PROCESSING, LoadPlanStatus::from('processing'));
        $this->assertSame(LoadPlanStatus::APPROVED, LoadPlanStatus::from('approved'));
    }

    public function test_it_returns_null_for_unknown_value(): void
    {
        $this->assertNull(LoadPlanStatus::tryFrom('invalido'));
    }
}
