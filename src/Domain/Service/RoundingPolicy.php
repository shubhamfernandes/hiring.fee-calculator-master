<?php

declare(strict_types=1);

namespace Lendable\Interview\Domain\Service;

use Brick\Money\Money;

/**
 * Rounds the fee up so that (loan + fee) is divisible by £5.
 */
final class RoundingPolicy
{
    private const CURRENCY = 'GBP';
    private const FIVE_POUNDS_IN_PENCE = 500;

    /**
     * Ensures (loan + fee) % 5 == 0 by increasing the fee by the minimal amount (0..£4.99).
     */
    public function roundUpToNearestFive(Money $loanAmount, Money $fee): Money
    {
        $totalMinor = $loanAmount->plus($fee)->getMinorAmount()->toInt();

        $remainder = $totalMinor % self::FIVE_POUNDS_IN_PENCE;
        if ($remainder === 0) {
            return $fee;
        }

        $increment = self::FIVE_POUNDS_IN_PENCE - $remainder;

        return $fee
        ->plus(Money::ofMinor($increment, self::CURRENCY));
    }
}
