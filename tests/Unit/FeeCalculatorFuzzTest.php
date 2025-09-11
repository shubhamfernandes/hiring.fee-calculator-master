<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Unit;

use Brick\Money\Money;
use Lendable\Interview\Application\FeeCalculatorService;
use Lendable\Interview\Domain\Enum\Term;
use Lendable\Interview\Domain\Service\RoundingPolicy;
use Lendable\Interview\Infrastructure\InMemoryFeeScheduleRepository;
use PHPUnit\Framework\TestCase;

final class FeeCalculatorFuzzTest extends TestCase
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
     * Randomized amounts with 2dp across the full range for both terms.
     * Asserts key invariants rather than specific numbers.
     */
    public function testFuzzInvariants(): void
    {
        $terms = [Term::Twelve, Term::TwentyFour];

        for ($i = 0; $i < 100; $i++) {
            $minor = random_int(1000_00, 20000_00); // pence
            $amount = Money::ofMinor($minor, 'GBP');
            $term = $terms[array_rand($terms)];

            $fee = $this->svc->calculate($amount, $term);

            // Invariant: total divisible by £5
            $totalMinor = $amount->plus($fee)->getMinorAmount()->toInt();
            $this->assertSame(0, $totalMinor % 500);

            // Invariant: fee is at least the lower breakpoint fee, at most the upper fee plus £5 (rounding slack)
            // We re-find the bracket to frame the assertion.
            $repo = new InMemoryFeeScheduleRepository();
            $bps = $repo->getByTerm($term)->breakpoints();

            $lower = $bps[0]; $upper = end($bps);
            foreach ($bps as $bp) {
                if ($bp->amount()->isLessThanOrEqualTo($amount)) { $lower = $bp; }
                if ($bp->amount()->isGreaterThan($amount)) { $upper = $bp; break; }
            }

            $minFee = $lower->fee()->isLessThanOrEqualTo($upper->fee()) ? $lower->fee() : $upper->fee();
            $maxFee = $lower->fee()->isGreaterThanOrEqualTo($upper->fee()) ? $lower->fee() : $upper->fee();

            $this->assertTrue($fee->isGreaterThanOrEqualTo($minFee), 'Fee must be >= min bracketing fee');
            $this->assertTrue($fee->isLessThanOrEqualTo($maxFee->plus(Money::of('5', 'GBP'))), 'Fee must be <= max bracketing fee + £5');
        }
    }
}
