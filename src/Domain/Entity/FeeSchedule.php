<?php

declare(strict_types=1);

namespace Lendable\Interview\Domain\Entity;

use Lendable\Interview\Domain\ValueObject\FeeBreakpoint;

/**
 * Represents the fee schedule for a given term.
 */
final class FeeSchedule
{
    /** @var FeeBreakpoint[] */
    private array $breakpoints;

    /**
     * @param FeeBreakpoint[] $breakpoints Must be sorted by amount ascending.
     */
    public function __construct(array $breakpoints)
    {
        if ($breakpoints === []) {
            throw new \InvalidArgumentException('Fee schedule cannot be empty.');
        }

        $this->breakpoints = $breakpoints;
    }

    /**
     * @return FeeBreakpoint[]
     */
    public function breakpoints(): array
    {
        return $this->breakpoints;
    }
}
