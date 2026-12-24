<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * Letters that are the same letter in another form: presentation forms of Arabic letters and Georgian capitals
 * (voku/portable-ascii#231).
 *
 * @internal
 */
final class AsciiPresentationFormsTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @return array<string, string> presentation form => normal letters
     */
    private static function forms(): array
    {
        return include __DIR__ . '/../build/arabic_presentation_forms.php'; // NOSONAR: include returns the data array; include_once would return true on a second load
    }

    public function testExamples(): void
    {
        $muhammad = "\u{FEE3}\u{FEA4}\u{FEE4}\u{FEAA}";

        static::assertSame('mhmd', ASCII::to_ascii($muhammad, 'ar'));
        static::assertSame('mhmd', ASCII::to_ascii($muhammad));
        static::assertSame('mhmd', ASCII::to_slugify($muhammad, '-', 'ar'));
        // more than 64 bytes, and with symbols
        static::assertSame(\str_repeat('mhmd ', 9), ASCII::to_ascii(\str_repeat($muhammad . ' ', 9), 'ar'));
        static::assertSame('mhmd', ASCII::to_ascii($muhammad, 'ar', true, true));
        // the map and the word rules of the language
        static::assertSame('ghrg', ASCII::to_ascii("\u{FED7}\u{FEAE}\u{FB92}", 'fa'));
        static::assertSame('u', ASCII::to_ascii("\u{FEED}\u{FEED}", 'ckb'));
        // a ligature: lam and alef
        static::assertSame('la', ASCII::to_ascii("\u{FEFB}", 'ar'));
        // with invalid UTF-8
        static::assertSame('mhmd', ASCII::to_ascii("\xEF\xAD" . $muhammad . "\xEF", 'ar'));
    }

    public function testEveryFormHasTheResultOfItsLetters(): void
    {
        foreach (ASCII::getAllLanguages() as $language) {
            if (ASCII::charsArrayWithOneLanguage($language, false, false) === []) {
                continue;
            }

            foreach (self::forms() as $form => $letters) {
                static::assertSame(
                    ASCII::to_ascii('x' . $letters . 'x', $language),
                    ASCII::to_ascii('x' . $form . 'x', $language),
                    $language . ': ' . \bin2hex($form)
                );
            }
        }
    }

    public function testCharactersThatAreNoLetterForms(): void
    {
        // a sign with a value of its own
        static::assertSame('SAR', ASCII::to_ascii("\u{FDFC}", 'ar'));
        // unchanged without a value: ornate parentheses, a byte order mark, a full-width letter without a value
        foreach (["\u{FD3E}", "\u{FEFF}", "\u{FFE0}", "\u{FE20}"] as $char) {
            static::assertSame($char, ASCII::to_ascii($char, 'ar', false), \bin2hex($char));
        }
        // a letter without a value stays, as the normal letter
        static::assertSame("\u{067B}", ASCII::to_ascii("\u{FB52}", 'ar', false));
    }

    public function testSignsForAWholeWord(): void
    {
        static::assertSame('Allah', ASCII::to_ascii("\u{FDF2}", 'ar'));
        static::assertSame('Allah', ASCII::to_ascii("\u{FDF2}"));
        static::assertSame('Allah', ASCII::to_ascii("\u{FDF2}", 'fa', true, true));
        static::assertSame('mhmd-salla-llahu-alayhi-wasallam', ASCII::to_slugify("محمد \u{FDFA}", '-', 'ar'));
        // more than 64 bytes, also after the presentation form is replaced by its normal letter (2 bytes)
        static::assertSame(\str_repeat('Mohammed m ', 10), ASCII::to_ascii(\str_repeat("\u{FDF4} \u{FEE3} ", 10), 'ar'));
    }

    public function testSignsForAWholeWordHaveTheValuesOfTheMappingData(): void
    {
        if (!\class_exists(\Voku\PortableAsciiMappingData\BankMap::class)) {
            static::markTestSkipped('"voku/portable-ascii-mapping-data" is not installed');
        }

        foreach (ASCII::getAllLanguages() as $language) {
            foreach (\range(0xB0, 0xBD) as $byte) {
                $sign = "\xEF\xB7" . \chr($byte); // U+FDF0 - U+FDFD
                if ($byte === 0xBC) {
                    continue; // the RIAL SIGN
                }

                $expected = ASCII::to_transliterate($sign);
                static::assertSame($expected, ASCII::to_ascii($sign, $language), $language . ': ' . \bin2hex($sign));
                static::assertSame($expected, ASCII::to_ascii($sign, $language, true, false, true), $language . ': ' . \bin2hex($sign));
            }
        }
    }

    public function testLanguageWithoutAMap(): void
    {
        if (!\class_exists(\Voku\PortableAsciiMappingData\BankMap::class)) {
            static::markTestSkipped('"voku/portable-ascii-mapping-data" is not installed');
        }

        static::assertSame('{Salla Llahu Alayhi WaSallam}', ASCII::to_ascii("\u{FDFA}", 'ur'));
    }

    public function testFormsAreTheCompatibilityDecompositionOfUnicode(): void
    {
        if (!\class_exists(\Normalizer::class)) {
            static::markTestSkipped('"ext-intl" is not installed');
        }

        foreach (self::forms() as $form => $letters) {
            $expected = (string) \Normalizer::normalize($form, \Normalizer::FORM_KC);
            // the space that carries a vowel sign of its own
            static::assertSame(\ltrim(\str_replace(" \u{0651}", "\u{0651}", $expected), ' '), $letters, \bin2hex($form));
        }
    }

    public function testGeorgianCapitals(): void
    {
        $map = ASCII::charsArrayWithOneLanguage('ka', false, false);
        for ($i = 0x90; $i <= 0xB0; ++$i) {
            $small = "\xE1\x83" . \chr($i);   // U+10D0 - U+10F0
            $capital = "\xE1\xB2" . \chr($i); // U+1C90 - U+1CB0
            static::assertSame(\strtoupper($map[$small]), $map[$capital]);
            static::assertSame($map[$capital], ASCII::to_ascii($capital));
        }

        static::assertSame('SAQARTVELO', ASCII::to_ascii('ᲡᲐᲥᲐᲠᲗᲕᲔᲚᲝ', 'ka'));
        static::assertSame('saqartvelo', ASCII::to_slugify('ᲡᲐᲥᲐᲠᲗᲕᲔᲚᲝ', '-', 'ka'));
    }
}
