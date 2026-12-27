<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * Regression tests for "ASCII::remove_invisible_characters()": nested url-encoded escapes in linear time, "%0C"
 * (form feed) as whitespace, invalid UTF-8 and a PCRE failure do not erase the string (voku/anti-xss#232).
 *
 * @internal
 */
final class RemoveInvisibleCharactersTest extends \PHPUnit\Framework\TestCase
{
    /**
     * An escape that is only formed by removing an inner one is removed, too (like before).
     *
     * @return void
     */
    public function testNestedUrlEncodedControlCharactersAreRemoved(): void
    {
        static::assertSame('x', ASCII::remove_invisible_characters('%0%0%0000x', true));
        static::assertSame('%0x', ASCII::remove_invisible_characters('%0%0%000x', true));
        static::assertSame('%0', ASCII::remove_invisible_characters('%%000', true));
        static::assertSame('x', ASCII::remove_invisible_characters("%0\x010x", true));
        static::assertSame('%0%0?00x', ASCII::remove_invisible_characters('%0%0%0000x', true, '?'));

        // the replacement itself is not checked again, so it cannot loop
        static::assertSame('a%00b', ASCII::remove_invisible_characters('a%01b', true, '%00'));

        // an escape that the replacement completes with what is before it is removed, too
        static::assertSame('0', ASCII::remove_invisible_characters('%0%00', true, '0'));
        static::assertSame('a0b', ASCII::remove_invisible_characters('a%0%00b', true, '0'));
        static::assertSame('000x', ASCII::remove_invisible_characters('%0%0%0000x', true, '0'));
        // ... also if it ends in the rest of a replacement that a removal cut ("%11" from "11%1" and "1%1")
        static::assertSame('1111%1%1', ASCII::remove_invisible_characters('%0%00', true, '11%1'));
    }

    /**
     * Deeply nested escapes need one pass, not one pass per level (before: about 11 ms for 1500 levels, quadratic).
     *
     * @return void
     */
    public function testNestedUrlEncodedControlCharactersNeedLinearTime(): void
    {
        $levels = 20000;
        $input = static function (int $levels): string {
            return \str_repeat('%0', $levels) . \str_repeat('0', $levels) . 'x';
        };
        $str = $input($levels);

        static::assertSame('x', ASCII::remove_invisible_characters($str, true));
        static::assertSame('x', ASCII::remove_invisible_characters($str, true, '', false));
        static::assertSame(
            \str_repeat('%0', $levels - 1) . '?' . \str_repeat('0', $levels - 1) . 'x',
            ASCII::remove_invisible_characters($str, true, '?')
        );
        static::assertSame(\str_repeat('0', $levels) . 'x', ASCII::remove_invisible_characters($str, true, '0'));

        self::assertLinearTime($str, $input(\intdiv($levels, 10)), true);
    }

    /**
     * Ten times as many levels take about ten times as long for a linear pass and a hundred times for a quadratic one.
     * A fixed time limit depends on the runner and whether code coverage is enabled.
     */
    private static function assertLinearTime(string $large, string $small, bool $keepBasicControlCharacters): void
    {
        // the fastest of three runs, so that a pause of the runner does not count
        $time = static function (string $str) use ($keepBasicControlCharacters): float {
            $fastest = \INF;
            for ($run = 0; $run < 3; ++$run) {
                $start = \microtime(true);
                ASCII::remove_invisible_characters($str, true, '', $keepBasicControlCharacters);
                $fastest = \min($fastest, \microtime(true) - $start);
            }

            return $fastest;
        };

        static::assertLessThan(30.0, $time($large) / $time($small));
    }

    /**
     * Removing an escape can join bytes to an invisible character, and removing that one can join a new escape:
     * every level is removed in one pass (no pass per level, which would need quadratic time).
     *
     * @return void
     */
    public function testEscapesAndInvisibleCharactersFormedByEachOtherNeedLinearTime(): void
    {
        // "\xE2%00\x80\xAE" => U+202E (RIGHT-TO-LEFT OVERRIDE) => "" => "%00" one level up => ...
        $levels = 5000;
        $input = static function (int $levels): string {
            return 'a' . \str_repeat("\xE2%0", $levels) . \str_repeat("0\x80\xAE", $levels) . 'b';
        };
        $str = $input($levels);

        static::assertSame('ab', ASCII::remove_invisible_characters($str, true, '', false));
        self::assertLinearTime($str, $input(\intdiv($levels, 10)), false);

        static::assertSame('ab', ASCII::remove_invisible_characters("a\xE2%0\xE2%00\x80\xAE0\x80\xAEb", true, '', false));
        static::assertSame(
            "a\xE2%0\xE2?\x80\xAE0\x80\xAEb",
            ASCII::remove_invisible_characters("a\xE2%0\xE2%00\x80\xAE0\x80\xAEb", true, '?', false)
        );
        static::assertSame('a b', ASCII::remove_invisible_characters("a\xE2%0\xE2%00\x80\xAE0\x80\x8Bb", true, '', false));
    }

    /**
     * "%0C" (form feed) is whitespace in HTML: it becomes a space if all control characters are removed, like a raw
     * form feed stays whitespace there; with the basic control characters it is removed, like a raw form feed.
     *
     * @return void
     */
    public function testUrlEncodedFormFeedIsWhitespaceWithoutBasicControlCharacters(): void
    {
        static::assertSame('a b', ASCII::remove_invisible_characters('a%0Cb', true, '', false));
        static::assertSame('a b', ASCII::remove_invisible_characters('a%0cb', true, '?', false));
        static::assertSame('%0 0', ASCII::remove_invisible_characters('%0%0C0', true, '', false));

        static::assertSame('ab', ASCII::remove_invisible_characters('a%0Cb', true));
        static::assertSame('a?b', ASCII::remove_invisible_characters('a%0Cb', true, '?'));

        // "%0B" (vertical tab) is no whitespace in HTML
        static::assertSame('ab', ASCII::remove_invisible_characters('a%0Bb', true, '', false));
    }

    /**
     * Removing an escape can form a new character from the bytes around it; it is handled like the same character
     * without the escape in between.
     *
     * @return void
     */
    public function testCharactersFormedByRemovingAnEscapeAreHandledLikeWithoutTheEscape(): void
    {
        foreach (["\xE2\x80\x8Bx" => "\xE2%00\x80\x8Bx", "a\xC2\xA0b" => "a\xC2%1F\xA0b"] as $raw => $escaped) {
            static::assertSame(
                ASCII::remove_invisible_characters($raw, false, '', false),
                ASCII::remove_invisible_characters($escaped, true, '', false)
            );
        }
        static::assertSame(' x', ASCII::remove_invisible_characters("\xE2%00\x80\x8Bx", true, '', false));
    }

    /**
     * Invalid UTF-8 is no reason to erase the string (before: "" without the basic control characters): its valid
     * parts are cleaned, and the invalid bytes stay.
     *
     * @return void
     */
    public function testInvalidUtf8IsNotErased(): void
    {
        static::assertSame("a\xE4b", ASCII::remove_invisible_characters("a\xE4\x01b", false, '', false));
        static::assertSame("a\xE4b", ASCII::remove_invisible_characters("a\xE4\x01%00b", true, '', false));
        static::assertSame("a\xE4?b", ASCII::remove_invisible_characters("a\xE4\x01b", false, '?', false));
        static::assertSame("a\xE4\tb", ASCII::remove_invisible_characters("a\xE4\x0Bb", false, '', false));
        static::assertSame("\xE4 a\xE4 b \xE4", ASCII::remove_invisible_characters("\xE4\xC2\xA0a\xE4\xE2\x80\x8Bb\xE2\x80\xAE \xE4", false, '', false));
        static::assertSame("\xFF\xFE", ASCII::remove_invisible_characters("\xFF\xFE", true, '', false));
        static::assertSame(\PREG_NO_ERROR, \preg_last_error());

        // parts of at most 64 characters, so a long valid part needs no deep PCRE recursion
        $str = \str_repeat("Gr\xC3\xB6\xC3\x9Fe\xE2\x80\x8B \xE2\x80\x93 ", 50000);
        static::assertSame(
            \str_replace("\xE2\x80\x8B", ' ', $str) . "\xE4",
            ASCII::remove_invisible_characters($str . "\xE4", true, '', false)
        );
    }

    /**
     * In invalid UTF-8, removing something between bytes can join them to a character, which is checked, too
     * (e.g. U+0080, a C1 control character, or U+00A0, a no-break space).
     *
     * @return void
     */
    public function testCharactersJoinedInInvalidUtf8AreChecked(): void
    {
        static::assertSame("\xE4 x", ASCII::remove_invisible_characters("\xE4\xE2\x00\x80\x8Bx", false, '', false));
        static::assertSame("\xE4x", ASCII::remove_invisible_characters("\xE4\xC2\x01\x80x", false, '', false));
        static::assertSame("\xE4x", ASCII::remove_invisible_characters("\xE4\xC2%00\x80x", true, '', false));
        static::assertSame("\xE4 x", ASCII::remove_invisible_characters("\xE4\xC2%1F\xA0x", true, '', false));
        static::assertSame("\xE4\xC2 \x80x", ASCII::remove_invisible_characters("\xE4\xC2%0C\x80x", true, '', false));
        static::assertSame("\xE4\xC2?\x80x", ASCII::remove_invisible_characters("\xE4\xC2\x01\x80x", false, '?', false));
        static::assertSame("\xE4\xC2?\x80x", ASCII::remove_invisible_characters("\xE4\xC2%00\x80x", true, '?', false));

        // a bidi control that is formed by removing another one
        static::assertSame("\xE4x", ASCII::remove_invisible_characters("\xE4\xE2\xE2\x80\xAE\x80\xAEx", false, '', false));
    }

    /**
     * If cleaning the valid parts of invalid UTF-8 twice still joins something new, every character is checked on its
     * own (in linear time), with the same result.
     *
     * @return void
     */
    public function testEveryCharacterIsCheckedIfInvalidUtf8KeepsJoiningCharacters(): void
    {
        // "\xE2%00\x80\xAE" => U+202E => "" => "%00" => "" => U+2028 (LINE SEPARATOR) => "\n"
        $chain = "\xE2%0\xE2%00\x80\xAE0\x80\xA8";
        static::assertSame("a\nb", ASCII::remove_invisible_characters("a{$chain}b", true, '', false));
        static::assertSame("a\nb", ASCII::remove_invisible_characters("a{$chain}%0%000\x7F\xC2\x01\xADb", true, '', false));
        static::assertSame(
            "a\xE2%0\xE2\x80\xAE0\x80\xA8b",
            ASCII::remove_invisible_characters("a{$chain}\x7Fb", true, '', true)
        );

        // bidi controls are removed, not replaced: U+202E => "" => U+202E => "" => U+202E => ""
        static::assertSame(
            'a?b',
            ASCII::remove_invisible_characters("a\xE2\xE2\xE2\xE2\x80\xAE\x80\xAE\x80\xAE\x80\xAE\x01b", false, '?', false)
        );
    }

    /**
     * Bidi controls are removed, not replaced (like before); the line and paragraph separators become a newline.
     *
     * @return void
     */
    public function testBidiControlsAreRemovedAndNotReplaced(): void
    {
        static::assertSame('a?b', ASCII::remove_invisible_characters("a\xE2\x80\xAE\x01b", false, '?', false));
        static::assertSame("\xE4a?b", ASCII::remove_invisible_characters("\xE4a\xE2\x80\xAE\x01b", false, '?', false));
        static::assertSame("\xE4a\nb", ASCII::remove_invisible_characters("\xE4a\xE2\x01\x80\xA8b", false, '', false));
    }

    /**
     * Without a non-ASCII byte before an escape, removing it cannot join a character (fast path); with one, the
     * joined character is checked.
     *
     * @return void
     */
    public function testValidUtf8NextToEscapes(): void
    {
        static::assertSame("\xC3\xA4\xC3\xA4", ASCII::remove_invisible_characters("\xC3\xA4%00\xC3\xA4", true, '', false));
        static::assertSame("x\xC3\xA4", ASCII::remove_invisible_characters("x%01\xC3\xA4", true, '', false));
        static::assertSame("\xC3\xA4 x", ASCII::remove_invisible_characters("\xC3\xA4%0cx", true, '', false));
        static::assertSame("\xC3\xA4", ASCII::remove_invisible_characters("\xC3\xA4%1f", true, '', true));
        static::assertSame("\xC3\xA4\xC3\xA4%25", ASCII::remove_invisible_characters("\xC3\xA4%0%000\xC3\xA4%25", true, '', false));
        static::assertSame("\xC3\xA4\xC3\xA4", ASCII::remove_invisible_characters("\xC3\xA4%0%0\xC2\xAD00\xC3\xA4", true, '', false));
    }

    /**
     * A PCRE failure returns the input unchanged (before: ""), and "preg_last_error()" tells the caller about it.
     *
     * INFO: a separate process, because a pattern that was already compiled (with JIT) ignores
     *       "pcre.backtrack_limit". The results are checked after the limit is restored, because PHPUnit itself
     *       uses PCRE (PHPUnit 10 also for an assertion that passes). With PCRE2 (PHP >= 7.3) the limit makes the
     *       call fail; with PCRE 8.x (PHP 7.1 / 7.2) it depends on the build which call hits the limit, then the
     *       result must be the input or the cleaned string, never "" or a partly cleaned string.
     *
     * @runInSeparateProcess
     *
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
    public function testPcreFailureReturnsTheInputUnchanged(): void
    {
        $str = "a\x01b%00c";

        $oldJit = \ini_get('pcre.jit');
        $oldLimit = \ini_get('pcre.backtrack_limit');
        \ini_set('pcre.jit', '0');
        \ini_set('pcre.backtrack_limit', '0');

        $results = [];
        $invalidResult = null;
        $invalidError = null;
        try {
            foreach ([true, false] as $keepBasicControlCharacters) {
                $result = ASCII::remove_invisible_characters($str, true, '', $keepBasicControlCharacters);
                $results[] = [$result, \preg_last_error()];
            }

            // invalid UTF-8: the valid parts are split with "preg_split()", which returns the rest of the string
            // instead of false on PHP < 7.3 (before, there: "a\x01bc\xFF")
            $invalidResult = ASCII::remove_invisible_characters($str . "\xFF", true, '', false);
            $invalidError = \preg_last_error();
        } finally {
            \ini_set('pcre.jit', (string) $oldJit);
            \ini_set('pcre.backtrack_limit', (string) $oldLimit);
        }

        foreach ($results as [$result, $error]) {
            if ((int) \PCRE_VERSION >= 10) {
                static::assertNotSame(\PREG_NO_ERROR, $error);
                static::assertSame($str, $result);
            } else {
                // PCRE 8.x: which call hits the limit depends on the build; a later call can still succeed
                static::assertContains($result, [$str, 'abc']);
            }
        }

        static::assertSame($str . "\xFF", $invalidResult);
        static::assertNotSame(\PREG_NO_ERROR, $invalidError);
    }
}
