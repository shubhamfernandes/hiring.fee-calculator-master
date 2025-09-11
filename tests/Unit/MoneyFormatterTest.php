<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Unit;

use Brick\Money\Money;
use Lendable\Interview\Util\MoneyFormatter;
use PHPUnit\Framework\TestCase;

final class MoneyFormatterTest extends TestCase
{
    private MoneyFormatter $fmt;

    protected function setUp(): void
    {
        $this->fmt = new MoneyFormatter();
    }

    public function testFormatsWholePounds(): void
    {
        $this->assertSame('1,000.00', $this->fmt->format(Money::of('1000', 'GBP')));
        $this->assertSame('0.00', $this->fmt->format(Money::of('0', 'GBP')));
    }

    public function testFormatsWithPence(): void
    {
        $this->assertSame('1,234.56', $this->fmt->format(Money::of('1234.56', 'GBP')));
        $this->assertSame('12.03', $this->fmt->format(Money::of('12.03', 'GBP')));
    }

    public function testLargeNumberSeparators(): void
    {
        $this->assertSame('20,000.00', $this->fmt->format(Money::of('20000', 'GBP')));
        $this->assertSame('123,456,789.01', $this->fmt->format(Money::of('123456789.01', 'GBP')));
    }

    public function testNegative(): void
    {
        $this->assertSame('-1,234.56', $this->fmt->format(Money::of('-1234.56', 'GBP')));
    }

        public function testThrowsForUnsupportedCurrency(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Only GBP formatting is supported');

        $formatter = new MoneyFormatter();
        $formatter->format(Money::of('100', 'USD'));
    }
}
