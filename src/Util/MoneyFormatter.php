<?php

declare(strict_types=1);

namespace Lendable\Interview\Util;

use Brick\Money\Money;
use InvalidArgumentException;

final class MoneyFormatter
{
    public function format(Money $money): string
    {
        if ($money->getCurrency()->getCurrencyCode() !== 'GBP') {
            throw new InvalidArgumentException('Only GBP formatting is supported');
        }

        return $this->formatAmountString($money->getAmount()->__toString(), 2);
    }

    private function formatAmountString(string $amount, int $scale): string
    {
        $neg = str_starts_with($amount, '-');
        if ($neg) {
            $amount = substr($amount, 1);
        }

        [$int, $frac] = array_pad(explode('.', $amount, 2), 2, '');
        // pad/trim fraction to exactly $scale digits
        $frac = $scale === 0 ? '' : str_pad(substr($frac, 0, $scale), $scale, '0');

        // add thousands separators to integer part
        $int = preg_replace('/\B(?=(\d{3})+(?!\d))/', ',', $int);

        $out = $int . ($scale > 0 ? '.' . $frac : '');
        return $neg ? '-' . $out : $out;
    }
}
