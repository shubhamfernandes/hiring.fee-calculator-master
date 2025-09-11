<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Unit;

use Brick\Money\Money;
use Lendable\Interview\Domain\Service\RoundingPolicy;
use PHPUnit\Framework\TestCase;

final class RoundingPolicyTest extends TestCase
{
    private RoundingPolicy $policy;

    protected function setUp(): void
    {
        $this->policy = new RoundingPolicy();
    }

    public function testTotalAlreadyDivisibleByFive_NoChange(): void
    {
        $loan = Money::of('10000.00', 'GBP');
        $fee  = Money::of('200.00', 'GBP'); // 10000 + 200 = 10200 -> divisible by 5

        $rounded = $this->policy->roundUpToNearestFive($loan, $fee);

        self::assertTrue($rounded->isEqualTo($fee));
    }

    public function testRoundUpAddsMinimumToReachMultipleOfFive(): void
    {
        // 10000 + 201 = 10201 -> remainder £1 -> must add £4 to hit £5 multiple
        $loan = Money::of('10000.00', 'GBP');
        $fee  = Money::of('201.00', 'GBP');

        $rounded = $this->policy->roundUpToNearestFive($loan, $fee);

        self::assertSame('205.00', $rounded->getAmount()->__toString());
        // Verify total multiple-of-5
        $totalMinor = $loan->plus($rounded)->getMinorAmount()->toInt();
        self::assertSame(0, $totalMinor % 500);
    }
}
