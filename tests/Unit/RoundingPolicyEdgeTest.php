<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Unit;

use Brick\Money\Money;
use Lendable\Interview\Domain\Service\RoundingPolicy;
use PHPUnit\Framework\TestCase;

final class RoundingPolicyEdgeTest extends TestCase
{
    private RoundingPolicy $policy;

    protected function setUp(): void
    {
        $this->policy = new RoundingPolicy();
    }

    /**
     * @dataProvider remainders
     */
    public function testAllRemaindersRoundUpCorrectly(int $remainder): void
    {
        // Construct a total with given remainder 500 pence (i.e. £5)
        // total = loan + fee. We'll vary fee to produce the remainder.
        $loan = Money::ofMinor(10_000_00, 'GBP'); // £10,000.00

        // fee that yields total % 500 == $remainder
        $fee = Money::ofMinor($remainder, 'GBP'); // small fee fragment to drive remainder

        $rounded = $this->policy->roundUpToNearestFive($loan, $fee);
        $totalMinor = $loan->plus($rounded)->getMinorAmount()->toInt();

        self::assertSame(0, $totalMinor % 500, "Total should be multiple of £5 for remainder=$remainder");

        // Should never round down and never add £5.00 or more
        self::assertTrue($rounded->isGreaterThanOrEqualTo($fee));
        $diff = $rounded->minus($fee)->getMinorAmount()->toInt();
        self::assertLessThan(500, $diff);
    }

    public static function remainders(): array
    {
        // Cover 0..10 and a few larger values; 0 should be no-op
        $cases = [];
        foreach ([0,1,2,3,4,5,6,7,8,9,10,123,249,250,251,499] as $r) {
            $cases[] = [$r];
        }
        return $cases;
    }
}
