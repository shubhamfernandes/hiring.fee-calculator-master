<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Unit;

use Brick\Money\Money;
use Lendable\Interview\Application\FeeCalculatorService;
use Lendable\Interview\Domain\Enum\Term;
use Lendable\Interview\Domain\Service\RoundingPolicy;
use Lendable\Interview\Infrastructure\InMemoryFeeScheduleRepository;
use PHPUnit\Framework\TestCase;

final class FeeCalculatorGoldenTest extends TestCase
{
    private FeeCalculatorService $svc;

    protected function setUp(): void
    {
        $this->svc = new FeeCalculatorService(
            new InMemoryFeeScheduleRepository(),
            new RoundingPolicy()
        );
    }

    /**
     * Spec examples must pass exactly.
     */
    public function testSpecExamples(): void
    {
        $fee1 = $this->svc->calculate(Money::of('11500.00', 'GBP'), Term::TwentyFour);
        self::assertSame('460.00', $fee1->getAmount()->__toString());

        $fee2 = $this->svc->calculate(Money::of('19250.00', 'GBP'), Term::Twelve);
        self::assertSame('385.00', $fee2->getAmount()->__toString());
    }

    /**
     * @dataProvider exactBreakpointCases
     */
    public function testExactBreakpoints(Term $term, string $amount, string $expectedFee): void
    {
        $fee = $this->svc->calculate(Money::of($amount, 'GBP'), $term);
        self::assertSame($expectedFee, $fee->getAmount()->__toString());
    }

    public static function exactBreakpointCases(): array
    {
        return [
            [Term::Twelve, '1000.00', '50.00'],
            [Term::Twelve, '5000.00', '100.00'],
            [Term::Twelve, '20000.00', '400.00'],
            [Term::TwentyFour, '1000.00', '70.00'],
            [Term::TwentyFour, '11000.00', '440.00'],
            [Term::TwentyFour, '20000.00', '800.00'],
        ];
    }

    /**
     * Interpolation spot checks with known math.
     */
    public function testInterpolation_24m_10500_is_420_and_total_multiple_of_5(): void
    {
        // Between 10k (400) and 11k (440): slope 40/1000 = 0.04 per £1.
        // 10,500 => 400 + 500*0.04 = 420.00 (no rounding needed)
        $fee = $this->svc->calculate(Money::of('10500.00', 'GBP'), Term::TwentyFour);
        self::assertSame('420.00', $fee->getAmount()->__toString());
        $totalMinor = Money::of('10500.00', 'GBP')->plus($fee)->getMinorAmount()->toInt();
        self::assertSame(0, $totalMinor % 500);
    }

    public function testInterpolationWithDecimals_24m_11001_has_valid_rounding(): void
    {
        // Slightly above breakpoint to force fractional fee & rounding
        $amount = Money::of('11001.00', 'GBP');
        $fee = $this->svc->calculate($amount, Term::TwentyFour);

        // Must satisfy invariants:
        $totalMinor = $amount->plus($fee)->getMinorAmount()->toInt();
        self::assertSame(0, $totalMinor % 500);

        // Fee is at least raw interpolated and < raw + £5
        // Compute raw manually (lower=11000->440, upper=12000->480)
        $loanDiff = 1.00; // £
        $raw = 440.00 + (40.00 * ($loanDiff / 1000.00)); // ~440.04
        $rawMinor = (int) ceil((int) round($raw * 100, 0)); // emulate service ceil-to-minor
        $feeMinor = $fee->getMinorAmount()->toInt();
        self::assertGreaterThanOrEqual($rawMinor, $feeMinor);
        self::assertLessThan($rawMinor + 500, $feeMinor);
    }
}
