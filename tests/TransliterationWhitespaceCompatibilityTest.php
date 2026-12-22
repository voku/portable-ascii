<?php

declare(strict_types=1);

namespace voku\tests;

use PHPUnit\Framework\TestCase;
use voku\helper\ASCII;

/**
 * @internal
 */
final class TransliterationWhitespaceCompatibilityTest extends TestCase
{
    public function testDefaultFallbackPreservesUnicodeWhitespaceLike211(): void
    {
        $cases = [
            'halfwidth hangul filler' => "x\u{FFA0}y",
            'ogham space mark' => "x\u{1680}y",
            'ideographic space' => "x\u{3000}y",
        ];

        foreach ($cases as $label => $input) {
            static::assertSame('x y', ASCII::normalize_whitespace($input), $label);
            // First and repeated calls must retain the same word separator.
            static::assertSame('x y', ASCII::to_transliterate($input), $label . ' first');
            static::assertSame('x y', ASCII::to_transliterate($input), $label . ' repeat');
        }
    }

    /**
     * The same as for the default "$unknown", in the first call and in later ones.
     */
    public function testExplicitFallbackPreservesUnicodeWhitespace(): void
    {
        foreach (["\u{FFA0}", "\u{1680}", "\u{3000}"] as $index => $whitespace) {
            foreach ([false, true] as $strict) {
                // a value of $unknown that no other test uses: there are no characters of earlier calls
                $unknown = '[216-' . $index . (int) $strict . ']';
                $label = \bin2hex($whitespace) . ($strict ? ' strict' : '');

                static::assertSame('x y', ASCII::to_transliterate("x{$whitespace}y", $unknown, $strict), $label . ' first');
                static::assertSame('x y', ASCII::to_transliterate("x{$whitespace}y", $unknown, $strict), $label . ' repeat');
            }
        }
    }

    /**
     * voku/portable-ascii#216
     */
    public function testHangulFillerDoesNotDependOnEarlierCalls(): void
    {
        $input = "x\u{FFA0}\u{2019}y";

        static::assertSame("x 'y", ASCII::to_transliterate($input, '[216-first]'));

        static::assertSame('x y', ASCII::to_transliterate("x\u{FFA0}y", '[216-second]'));
        static::assertSame("x 'y", ASCII::to_transliterate($input, '[216-second]'));

        static::assertSame('x y', ASCII::to_transliterate("x\u{FFA0}y", null));
        static::assertSame("x 'y", ASCII::to_transliterate($input, null));
    }
}
