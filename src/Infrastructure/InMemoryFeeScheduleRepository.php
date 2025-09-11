<?php

declare(strict_types=1);

namespace Lendable\Interview\Infrastructure;

use Lendable\Interview\Domain\Repository\FeeScheduleRepositoryInterface;
use Lendable\Interview\Domain\Entity\FeeSchedule;
use Lendable\Interview\Domain\ValueObject\FeeBreakpoint;
use Lendable\Interview\Domain\Enum\Term;
use Brick\Money\Money;

/**
 * Loads the fee breakpoints from static arrays.
 * This can easily be swapped later if we want a DB or API.
 */
final class InMemoryFeeScheduleRepository implements FeeScheduleRepositoryInterface
{

    private const CURRENCY = 'GBP';
    public function getByTerm(Term $term): FeeSchedule
    {
        $breakpoints = match ($term) {
            Term::Twelve     => $this->twelveMonthBreakpoints(),
            Term::TwentyFour => $this->twentyFourMonthBreakpoints(),
        };

        return new FeeSchedule($breakpoints);
    }

    /**
     * @return FeeBreakpoint[]
     */
    private function twelveMonthBreakpoints(): array
    {
        $data = [
            [1000, 50],
            [2000, 90],
            [3000, 90],
            [4000, 115],
            [5000, 100],
            [6000, 120],
            [7000, 140],
            [8000, 160],
            [9000, 180],
            [10000, 200],
            [11000, 220],
            [12000, 240],
            [13000, 260],
            [14000, 280],
            [15000, 300],
            [16000, 320],
            [17000, 340],
            [18000, 360],
            [19000, 380],
            [20000, 400],
        ];

        return array_map(
            fn($row) => new FeeBreakpoint(
                Money::of($row[0], self::CURRENCY),
                Money::of($row[1], self::CURRENCY)
            ),
            $data
        );
    }

    /**
     * @return FeeBreakpoint[]
     */
    private function twentyFourMonthBreakpoints(): array
    {
        $data = [
            [1000, 70],
            [2000, 100],
            [3000, 120],
            [4000, 160],
            [5000, 200],
            [6000, 240],
            [7000, 280],
            [8000, 320],
            [9000, 360],
            [10000, 400],
            [11000, 440],
            [12000, 480],
            [13000, 520],
            [14000, 560],
            [15000, 600],
            [16000, 640],
            [17000, 680],
            [18000, 720],
            [19000, 760],
            [20000, 800],
        ];

        return array_map(
            fn($row) => new FeeBreakpoint(
                Money::of($row[0], self::CURRENCY),
                Money::of($row[1], self::CURRENCY)
            ),
            $data
        );
    }
}
