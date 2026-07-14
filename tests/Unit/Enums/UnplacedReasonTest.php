<?php

namespace Tests\Unit\Enums;

use App\Enums\UnplacedReason;
use Tests\TestCase;

class UnplacedReasonTest extends TestCase
{
    public function test_it_has_exactly_four_cases(): void
    {
        $this->assertCount(4, UnplacedReason::cases());
    }

    public function test_it_resolves_known_value(): void
    {
        $this->assertSame(UnplacedReason::NO_SPACE, UnplacedReason::from('no_space'));
        $this->assertSame(UnplacedReason::CONSTRAINT, UnplacedReason::from('constraint'));
    }

    public function test_it_returns_null_for_unknown_value(): void
    {
        $this->assertNull(UnplacedReason::tryFrom('invalido'));
    }
}
