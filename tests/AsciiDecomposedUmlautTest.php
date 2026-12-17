<?php

declare(strict_types=1);

namespace voku\tests;

use PHPUnit\Framework\TestCase;
use voku\helper\ASCII;

/**
 * @internal
 */
final class AsciiDecomposedUmlautTest extends TestCase
{
    public function testGermanDecomposedUmlautsMatchPrecomposedForms(): void
    {
        $cases = [
            ['ä', "a\u{0308}", 'ae'],
            ['ö', "o\u{0308}", 'oe'],
            ['ü', "u\u{0308}", 'ue'],
            ['Ä', "A\u{0308}", 'Ae'],
            ['Ö', "O\u{0308}", 'Oe'],
            ['Ü', "U\u{0308}", 'Ue'],
        ];

        foreach (['de', 'de_at', 'de_ch'] as $language) {
            foreach ($cases as [$precomposed, $decomposed, $expected]) {
                self::assertSame($expected, ASCII::to_ascii($precomposed, $language));
                self::assertSame($expected, ASCII::to_ascii($decomposed, $language));
                // also in long strings (the map of long strings) and in slugs
                self::assertSame(\str_repeat('x', 70) . ' B' . $expected . 'r', ASCII::to_ascii(\str_repeat('x', 70) . ' B' . $decomposed . 'r', $language));
                self::assertSame(\strtolower($expected), ASCII::to_slugify($decomposed, '-', $language));
            }
        }
    }

    /**
     * The German keys apply to German only: in other languages (and the default language) a decomposed umlaut gives
     * what the precomposed one gives, e.g. "a" in French, as in 2.1.1.
     */
    public function testDecomposedUmlautsInOtherLanguagesMatchPrecomposedForms(): void
    {
        foreach (['en', 'fr', 'nl', 'sv', 'fi', 'tr', 'latin', 'et'] as $language) {
            foreach (['ä' => "a\u{0308}", 'ö' => "o\u{0308}", 'ü' => "u\u{0308}", 'Ä' => "A\u{0308}", 'Ö' => "O\u{0308}", 'Ü' => "U\u{0308}"] as $precomposed => $decomposed) {
                $expected = ASCII::to_ascii($precomposed, $language);
                self::assertSame(1, \strlen($expected), $language . ' ' . $precomposed);
                self::assertSame($expected, ASCII::to_ascii($decomposed, $language), $language . ' ' . $precomposed);
                self::assertSame(
                    \str_repeat('x', 70) . ' B' . $expected . 'r',
                    ASCII::to_ascii(\str_repeat('x', 70) . ' B' . $decomposed . 'r', $language),
                    $language . ' ' . $precomposed
                );
            }
        }
    }
}
