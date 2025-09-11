<?php

declare(strict_types=1);

namespace Lendable\Interview\Domain\ValueObject;

use Brick\Money\Money;

/**
 * Represents a single breakpoint in the fee structure.
 * Both amount and fee are immutable.
 */
final readonly class FeeBreakpoint
{
    public function __construct(
        private Money $amount,
        private Money $fee,
    ) {}

    public function amount(): Money
    {
        return $this->amount;
    }

    public function fee(): Money
    {
        return $this->fee;
    }
}
