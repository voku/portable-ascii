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

    /**
     * Languages with a value of their own for a letter have it for both forms (voku/portable-ascii#224).
     */
    public function testDecomposedLettersMatchPrecomposedFormsInTheirLanguage(): void
    {
        $breve = "\u{0306}";
        $diaeresis = "\u{0308}";
        $cyrillic = ['Ё' => 'Е' . $diaeresis, 'ё' => 'е' . $diaeresis, 'Й' => 'И' . $breve, 'й' => 'и' . $breve];
        $ring = ['Å' => "A\u{030A}", 'å' => "a\u{030A}", 'Ǻ' => "A\u{030A}\u{0301}", 'ǻ' => "a\u{030A}\u{0301}"];
        $cases = [
            'ru'              => [$cyrillic, ['Yo', 'yo', 'Y', 'y']],
            'ru__gost_2000_b' => [$cyrillic, ['Yo', 'yo', 'J', 'j']],
            'kk'              => [$cyrillic, ['Yo', 'yo', 'Y', 'y']],
            'tg'              => [$cyrillic, ['Yo', 'yo', 'Y', 'y']],
            'bg'              => [$cyrillic, ['E', 'e', 'Y', 'y']],
            // other languages keep the value of the default language
            'en'              => [$cyrillic, ['E', 'e', 'I', 'i']],
            'sr'              => [$cyrillic, ['E', 'e', 'I', 'i']],
            'mk'              => [['Ѓ' => "Г\u{0301}", 'ѓ' => "г\u{0301}", 'Ќ' => "К\u{0301}", 'ќ' => "к\u{0301}"], ['Gj', 'gj', 'Kj', 'kj']],
            'da'              => [$ring, ['Aa', 'aa', 'A', 'a']],
            'no'              => [$ring, ['AA', 'aa', 'A', 'a']],
            'pt'              => [$ring, ['AA', 'aa', 'A', 'a']],
            'sv'              => [$ring, ['A', 'a', 'A', 'a']],
            'eo'              => [
                ['Ĉ' => "C\u{0302}", 'ĝ' => "g\u{0302}", 'Ĥ' => "H\u{0302}", 'ĵ' => "j\u{0302}", 'Ŝ' => "S\u{0302}", 'ŭ' => "u\u{0306}"],
                ['Cx', 'gx', 'Hx', 'jx', 'Sx', 'ux'],
            ],
        ];

        foreach ($cases as $language => [$letters, $values]) {
            $expected = \array_combine(\array_keys($letters), $values);
            foreach ($letters as $precomposed => $decomposed) {
                $value = $expected[$precomposed];
                self::assertSame($value, ASCII::to_ascii($precomposed, $language), $language . ' ' . $precomposed);
                self::assertSame($value, ASCII::to_ascii($decomposed, $language), $language . ' ' . $precomposed);
                // also in long strings
                self::assertSame(
                    \str_repeat('x', 70) . ' b' . $value . 'r',
                    ASCII::to_ascii(\str_repeat('x', 70) . ' b' . $decomposed . 'r', $language),
                    $language . ' ' . $precomposed
                );
            }
        }
    }

    /**
     * The Ukrainian values depend on the position in the word, for both forms.
     */
    public function testUkrainianDecomposedLettersFollowTheWordRules(): void
    {
        $words = [
            'Олексій' => 'Oleksii',
            'йод'     => 'yod',
            'Йосип'   => 'Yosyp',
            'ЧАЙКА'   => 'ChAIKA',
            'їжак'    => 'yizhak',
            'Їжак'    => 'Yizhak',
            'Київ'    => 'Kyiv',
            'УКРАЇНА' => 'UKRAINA',
        ];
        foreach ($words as $word => $expected) {
            $decomposed = \strtr($word, ['Й' => "И\u{0306}", 'й' => "и\u{0306}", 'Ї' => "І\u{0308}", 'ї' => "і\u{0308}"]);
            self::assertNotSame($word, $decomposed);
            self::assertSame($expected, ASCII::to_ascii($word, 'uk'));
            self::assertSame($expected, ASCII::to_ascii($decomposed, 'uk'), $word);
            self::assertSame(\str_repeat('x', 70) . ' ' . $expected, ASCII::to_ascii(\str_repeat('x', 70) . ' ' . $decomposed, 'uk'), $word);
        }
    }
}
