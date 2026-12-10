<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * @internal
 */
final class GeneratedDataTest extends \PHPUnit\Framework\TestCase
{
    public function testGeneratedDataIsUpToDate()
    {
        \exec(\escapeshellarg(\PHP_BINARY) . ' ' . \escapeshellarg(__DIR__ . '/../build/generate_data.php') . ' --check 2>&1', $output, $exitCode);

        static::assertSame(0, $exitCode, \implode("\n", $output));
    }

    public function testAllLanguagesMapsMatchTheLanguageMaps()
    {
        // later languages win, like the runtime merge before the maps were precomputed
        $expected = [];
        foreach (ASCII::charsArray(false) as $map) {
            foreach ($map as $orig => $replace) {
                unset($expected[$orig]);
                $expected[$orig] = $replace;
            }
        }

        $actual = ASCII::charsArrayWithSingleLanguageValues(false, false);
        \ksort($expected, \SORT_STRING);
        \ksort($actual, \SORT_STRING);
        static::assertSame($expected, $actual);

        static::assertSame(
            ['orig' => \array_keys(ASCII::charsArrayWithSingleLanguageValues(true, false)), 'replace' => \array_values(ASCII::charsArrayWithSingleLanguageValues(true, false))],
            ASCII::charsArrayWithSingleLanguageValues(true, true)
        );
    }
}
