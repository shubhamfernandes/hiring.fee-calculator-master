<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Unit;

use Lendable\Interview\Domain\Enum\Term;
use PHPUnit\Framework\TestCase;

final class TermTest extends TestCase
{
    public function testValidTerms(): void
    {
        self::assertSame(Term::Twelve, Term::fromInt(12));
        self::assertSame(Term::TwentyFour, Term::fromInt(24));
    }

    public function testInvalidTermThrows(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Term::fromInt(18);
    }
}
