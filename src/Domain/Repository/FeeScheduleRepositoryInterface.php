<?php

declare(strict_types=1);

namespace Lendable\Interview\Domain\Repository;

use Lendable\Interview\Domain\Entity\FeeSchedule;
use Lendable\Interview\Domain\Enum\Term;

interface FeeScheduleRepositoryInterface
{ 
    /**
     * Retrieves the fee schedule for the given loan term.
     *
     * @param Term $term The loan term (12 or 24 months)
     * @throws \RuntimeException If the fee schedule cannot be retrieved
     */
    public function getByTerm(Term $term): FeeSchedule;
}
