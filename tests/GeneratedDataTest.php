<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * @internal
 */
final class GeneratedDataTest extends \PHPUnit\Framework\TestCase
{
    public function testGeneratedDataIsUpToDate(): void
    {
        \exec(\escapeshellarg(\PHP_BINARY) . ' ' . \escapeshellarg(__DIR__ . '/../build/generate_data.php') . ' --check 2>&1', $output, $exitCode);

        static::assertSame(0, $exitCode, \implode("\n", $output));
    }

    public function testCentralKurdishSequencesAreUpToDate(): void
    {
        // skipcq: PHP-A1009 - fixed command: the PHP binary and a repository script, both escaped, no user input
        \exec(\escapeshellarg(\PHP_BINARY) . ' ' . \escapeshellarg(__DIR__ . '/../build/generate_ckb_sequences.php') . ' --check 2>&1', $output, $exitCode);

        static::assertSame(0, $exitCode, \implode("\n", $output));
    }

    public function testDevanagariMapIsUpToDate(): void
    {
        // skipcq: PHP-A1009 - fixed command: the PHP binary and a repository script, both escaped, no user input
        \exec(\escapeshellarg(\PHP_BINARY) . ' ' . \escapeshellarg(__DIR__ . '/../build/generate_devanagari_map.php') . ' --check 2>&1', $output, $exitCode);

        static::assertSame(0, $exitCode, \implode("\n", $output));
    }

    public function testAllLanguagesMapsMatchTheLanguageMaps(): void
    {
        // letters with a combining mark, and all multi-letter keys of these languages, apply to their language only (see
        // build/generate_data.php)
        $languageOnlySequences = ['ckb', 'uk'];

        // later languages win, like the runtime merge before the maps were precomputed
        $expected = [];
        foreach (ASCII::charsArray(false) as $language => $map) {
            foreach ($map as $orig => $replace) {
                if (\in_array($language, $languageOnlySequences, true) && \preg_match('/^.$/su', (string) $orig) !== 1) {
                    continue;
                }
                if ($language !== 'latin' && \preg_match('/^\p{L}[\x{0300}-\x{036F}]+$/u', (string) $orig) === 1) {
                    continue;
                }

                unset($expected[$orig]);
                $expected[$orig] = $replace;
            }
        }

        // the keys for decomposed letters are generated from the others (see AsciiDecomposedLetterTest)
        $compositions = include __DIR__ . '/../build/compositions.php'; // NOSONAR: include returns the data array; include_once would return true on a second load
        $isComposed = static function ($orig) use ($compositions): bool {
            return \strtr((string) $orig, $compositions) === (string) $orig;
        };
        $expected = \array_filter($expected, $isComposed, \ARRAY_FILTER_USE_KEY);
        $actual = \array_filter(ASCII::charsArrayWithSingleLanguageValues(false, false), $isComposed, \ARRAY_FILTER_USE_KEY);
        \ksort($expected, \SORT_STRING);
        \ksort($actual, \SORT_STRING);
        static::assertSame($expected, $actual);

        static::assertSame(
            ['orig' => \array_keys(ASCII::charsArrayWithSingleLanguageValues(true, false)), 'replace' => \array_values(ASCII::charsArrayWithSingleLanguageValues(true, false))],
            ASCII::charsArrayWithSingleLanguageValues(true, true)
        );
    }
}
