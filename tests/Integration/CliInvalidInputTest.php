<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Integration;

use PHPUnit\Framework\TestCase;

final class CliInvalidInputTest extends TestCase
{
    private function runCommand(string ...$args): array
    {
        $script = realpath(__DIR__ . '/../../bin/calculate-fee');
        $cmd = sprintf('"%s" "%s" %s', PHP_BINARY, $script, implode(' ', $args));

        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = proc_open($cmd, $descriptorSpec, $pipes, dirname(__DIR__, 2));
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        foreach ($pipes as $p) fclose($p);
        $status = proc_close($process);

        return [$stdout, $stderr, $status];
    }

    /**
     * @dataProvider outOfRangeAmounts
     */
    public function testRejectsOutOfRangeAmounts(string $amount): void
    {
        [$out, $err, $code] = $this->runCommand($amount, '12');

        self::assertNotSame(0, $code);
        self::assertSame('', $out);
        self::assertStringContainsString('Amount must be between', $err);
    }

    public static function outOfRangeAmounts(): array
    {
        return [
            ['999.99'],
            ['20000.01'],
        ];
    }

    /**
     * @dataProvider invalidFormatAmounts
     */
    public function testRejectsInvalidAmountFormats(string $amount): void
    {
        [$out, $err, $code] = $this->runCommand($amount, '12');

        self::assertNotSame(0, $code);
        self::assertSame('', $out);
        self::assertStringContainsString('Invalid amount format', $err);
    }

    public static function invalidFormatAmounts(): array
    {
        return [
            ['-500'],
            ['abc'],
            ['1,000.000'],
        ];
    }
}
