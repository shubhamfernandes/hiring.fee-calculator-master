<?php

declare(strict_types=1);

namespace Lendable\Interview\Domain\Enum;

/**
 * Represents the contractual loan term in months.
 */
enum Term: int
{
    case Twelve = 12;
    case TwentyFour = 24;

    /**
     * @throws \InvalidArgumentException if the term is invalid.
     */
    public static function fromInt(int $value): self
    {
        return match ($value) {
            12 => self::Twelve,
            24 => self::TwentyFour,
            default => throw new \InvalidArgumentException("Invalid term: {$value}. Only 12 or 24 allowed."),
        };
    }
}
