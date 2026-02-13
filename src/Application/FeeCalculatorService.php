<?php

declare(strict_types=1);

namespace Lendable\Interview\Application;

use Brick\Money\Money;
use Lendable\Interview\Domain\Enum\Term;
use Lendable\Interview\Domain\Repository\FeeScheduleRepositoryInterface;
use Lendable\Interview\Domain\Service\RoundingPolicy;
use Lendable\Interview\Domain\ValueObject\FeeBreakpoint;

/**
 * Orchestrates the fee calculation logic.
 */
final class FeeCalculatorService 
{
    public function __construct(
        private readonly FeeScheduleRepositoryInterface $feeScheduleRepository,
        private readonly RoundingPolicy $roundingPolicy
    ) {}

    /**
     * @throws \RuntimeException
     */
    public function calculate(Money $loanAmount, Term $term): Money
    {
        $feeSchedule = $this->feeScheduleRepository->getByTerm($term);
        $breakpoints = $feeSchedule->breakpoints();

        [$lower, $upper] = $this->findBoundingBreakpoints($breakpoints, $loanAmount);

        // Exact match → no interpolation needed
        if ($loanAmount->isEqualTo($lower->amount())) {
            $rawFee = $lower->fee();
        } elseif ($loanAmount->isEqualTo($upper->amount())) {
            $rawFee = $upper->fee();
        } else {
            $rawFee = $this->interpolate($lower, $upper, $loanAmount);
        }

        // Apply rounding policy
        return $this->roundingPolicy->roundUpToNearestFive($loanAmount, $rawFee);
    }

    /**
     * Find lower and upper breakpoints around the loan amount.
     *
     * @param FeeBreakpoint[] $breakpoints
     * @return array{0: FeeBreakpoint, 1: FeeBreakpoint}
     */
    private function findBoundingBreakpoints(array $breakpoints, Money $loanAmount): array
    {
        // Fast-path boundaries
        $first = $breakpoints[0];
        $last  = $breakpoints[array_key_last($breakpoints)];

        if ($loanAmount->isLessThanOrEqualTo($first->amount())) {
            return [$first, $first];
        }
        if ($loanAmount->isGreaterThanOrEqualTo($last->amount())) {
            return [$last, $last];
        }

        // Interior search
        $lower = $first;
        foreach ($breakpoints as $bp) {
            if ($loanAmount->isGreaterThanOrEqualTo($bp->amount())) {
                $lower = $bp;
                continue;
            }
            // First bp with amount > loanAmount is the upper
            return [$lower, $bp];
        }

        // Should never reach here due to boundary guards
        return [$last, $last];
    }

    /**
     * Linear interpolation between two breakpoints.
     */
    private function interpolate(FeeBreakpoint $lower, FeeBreakpoint $upper, Money $loanAmount): Money
    {
//         Lower Bracket: £1500 loan → £70 fee
// Upper Bracket: £2000 loan → £100 fee
// Your Loan: £1750

        //2000 - 1500 = 500
        $amountDiff = $upper->amount()->getMinorAmount()->toInt() - $lower->amount()->getMinorAmount()->toInt();
        //100 - 70 = 30
        $feeDiff    = $upper->fee()->getMinorAmount()->toInt()   - $lower->fee()->getMinorAmount()->toInt();
        //1750 - 1500 = 250
        $loanDiff   = $loanAmount->getMinorAmount()->toInt()     - $lower->amount()->getMinorAmount()->toInt();

        // delta = ceil(feeDiff * loanDiff / amountDiff) with integers
        //30 * 250 = 7500
        $numerator   = $feeDiff * $loanDiff;
        //7500 / 500 = 15
        $deltaCeiled = intdiv($numerator + $amountDiff - 1, $amountDiff);
        //70 + 15 = 85
        $minor = $lower->fee()->getMinorAmount()->toInt() + $deltaCeiled;

        return Money::ofMinor($minor, 'GBP');
}
}
