<?php

declare(strict_types=1);

namespace Lendable\Interview\Tests\Integration;

use PHPUnit\Framework\TestCase;

final class CliTest extends TestCase
{
    private function runCommand(string $amount, string $term): array
    {
        $script = realpath(__DIR__ . '/../../bin/calculate-fee');
        $cmd = sprintf('"%s" "%s" %s %s', PHP_BINARY, $script, $amount, $term);

        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'], // stdout
            2 => ['pipe', 'w'], // stderr
        ];

        $process = proc_open($cmd, $descriptorSpec, $pipes, dirname(__DIR__, 2));

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);

        foreach ($pipes as $p) {
            fclose($p);
        }

        $status = proc_close($process);

        return [$stdout, $stderr, $status];
    }

    public function testCliOutputsExpectedFee_11500_24(): void
    {
        [$out, $err, $code] = $this->runCommand('11500.00', '24');

        self::assertSame(0, $code, "CLI exit code should be 0. stderr: $err");
        self::assertSame("460.00\n", $out);
        self::assertSame('', $err);
    }

    public function testCliOutputsExpectedFee_19250_12(): void
    {
        [$out, $err, $code] = $this->runCommand('19250.00', '12');

        self::assertSame(0, $code, "CLI exit code should be 0. stderr: $err");
        self::assertSame("385.00\n" , $out);
        self::assertSame('', $err);
    }

    public function testCliMissingArgsShowsUsageAndNonZeroExit(): void
    {
        // Call without args
        $script = realpath(__DIR__ . '/../../bin/calculate-fee');
        $cmd    = sprintf('"%s" "%s"', PHP_BINARY, $script);

        $desc = [0 => ['pipe','r'], 1 => ['pipe','w'], 2 => ['pipe','w']];
        $proc = proc_open($cmd, $desc, $pipes, dirname(__DIR__, 2));

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        foreach ($pipes as $p) { fclose($p); }
        $code = proc_close($proc);

        self::assertNotSame(0, $code);
        self::assertSame('', $stdout);
        self::assertStringContainsString('Usage: bin/calculate-fee', $stderr);
    }

        private function toMinor(string $amount): int
    {
        // "1,234.56" -> 123456 ; "123.4" -> 12340 ; "10" -> 1000
        $clean = str_replace(',', '', trim($amount));
        if (!str_contains($clean, '.')) { $clean .= '.00'; }
        [$pounds, $pence] = explode('.', $clean, 2);
        $pence = str_pad(substr($pence, 0, 2), 2, '0');
        return (int)$pounds * 100 + (int)$pence;
    }

    public function testTotalIsDivisibleByFive_Integration(): void
    {
        $amount = '11001.00';
        [$out, $err, $code] = $this->runCommand($amount, '24');
        $this->assertSame(0, $code, $err);

        $feeStr = trim($out); // e.g. "440.05"
        $totalMinor = $this->toMinor($amount) + $this->toMinor($feeStr);
        $this->assertSame(0, $totalMinor % 500, 'Total must be divisible by £5.');
    }

}
