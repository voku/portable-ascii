<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * Letters that are written as a base letter and a mark, or as a vowel sign in parts, have the same result as the composed
 * letter (voku/portable-ascii#225, build/compositions.php).
 *
 * @internal
 */
final class AsciiDecomposedLetterTest extends \PHPUnit\Framework\TestCase
{
    /**
     * For languages without a map, "voku/portable-ascii-mapping-data" has "H" for U+06C2 and "y'" for U+06D3; the
     * decomposed letters are "h" and "y".
     */
    private const URDU_LETTERS = ["\u{06C2}", "\u{06D3}"];

    /**
     * @return array<string, string> decomposed => composed
     */
    private static function compositions(): array
    {
        return include __DIR__ . '/../build/compositions.php'; // NOSONAR: include returns the data array; include_once would return true on a second load
    }

    /**
     * The examples of voku/portable-ascii#225.
     */
    public function testLettersFromTheIssue(): void
    {
        $cases = [
            // the normal form NFC never composes these three letters
            ['bn', "স\u{09AE}\u{09AF}\u{09BC}", 'smy'],
            ['bn', "ব\u{09BE}\u{09A1}\u{09BC}\u{09BF}", 'baRi'],
            ['bn', "আষ\u{09BE}\u{09A2}\u{09BC}", 'aShaRh'],
            // in a cluster with a key of its own
            ['bn', "\u{0987}\u{09AF}\u{09BC}", 'y'],
            ['bn', "\u{0993}\u{09AF}\u{09BC}", 'w'],
            ['bn', "\u{09A1}\u{09BC}\u{09CD}\u{0997}", 'Rg'],
            ['bn', "ভ\u{09BE}ল\u{09C7}\u{09BE}", 'valO'],
            ['ckb', "\u{064A}\u{0654}ازادی", 'azadi'],
            ['my', "\u{1025}\u{102E}း", 'u'],
            ['hi', "\u{0928}\u{093C}\u{093E}", 'na'],
            ['hi', "\u{0930}\u{093C}\u{0947}", 're'],
            ['hi', "\u{0933}\u{093C}\u{093F}", 'li'],
            ['en', "\u{0406}\u{0308}", 'Yi'],
            ['en', "\u{0413}\u{0301}", 'Gj'],
            ['en', "\u{041A}\u{0301}", 'Kj'],
            ['ru__passport_2013', "Ки\u{0456}\u{0308}в", 'Kiiv'],
            // the hamza is not a letter of its own for languages without a map
            ['ps', "\u{0627}\u{0654}ب", 'ab'],
            // with invalid UTF-8 around it
            ['bn', "\xE0\xA6ব\u{09BE}\u{09A1}\u{09BC}\u{09BF}\xFF", 'baRi'],
        ];

        foreach ($cases as [$language, $str, $expected]) {
            self::assertSame($expected, ASCII::to_ascii($str, $language), $str);
            self::assertSame(
                \str_repeat('x', 70) . ' ' . $expected,
                ASCII::to_ascii(\str_repeat('x', 70) . ' ' . $str, $language),
                $str
            );
        }
    }

    /**
     * Japanese letters with a sound mark, also half-width ones, and Punjabi, Odia and Tamil.
     */
    public function testJapaneseSoundMarks(): void
    {
        if (!\class_exists(\Voku\PortableAsciiMappingData\BankMap::class)) {
            self::markTestSkipped('"voku/portable-ascii-mapping-data" is not installed');
        }

        $cases = [
            'nagasaki' => "な\u{304B}\u{3099}さき",
            'pan'      => "\u{30CF}\u{309A}ン",
            'gandamu'  => "\u{30AB}\u{3099}ン\u{30BF}\u{3099}ム",
            'vu'       => "\u{30A6}\u{3099}",
        ];
        foreach ($cases as $expected => $str) {
            self::assertSame($expected, ASCII::to_ascii($str, 'ja'));
            self::assertSame($expected, ASCII::to_slugify($str, '-', 'ja_JP'));
            self::assertSame($expected, ASCII::to_transliterate($str));
            // the second call uses the cached characters
            self::assertSame($expected, ASCII::to_transliterate($str, '-'));
            self::assertSame($expected, ASCII::to_transliterate($str, '-'));
        }

        // half-width letters
        self::assertSame('gandamu', ASCII::to_transliterate('ｶﾞﾝﾀﾞﾑ'));
        self::assertSame('pan', ASCII::to_ascii('ﾊﾟﾝ', 'ja'));
        // Punjabi, Odia and Tamil
        self::assertSame('shhir', ASCII::to_ascii("\u{0A38}\u{0A3C}ਹਿਰ", 'pa'));
        self::assertSame('orriaa', ASCII::to_transliterate("ଓ\u{0B21}\u{0B3C}ିଆ"));
        self::assertSame('pongkl', ASCII::to_transliterate("ப\u{0BC6}\u{0BBE}ங்கல்"));
    }

    /**
     * The composed and the decomposed form have the same result in every language.
     */
    public function testEveryLetterOfTheListHasTheSameResultInBothForms(): void
    {
        $compositions = self::compositions();
        self::assertSame($compositions, include __DIR__ . '/../src/voku/helper/data/ascii_compositions.php'); // NOSONAR: include returns the data array; include_once would return true on a second load

        $check = (new \ReflectionClassConstant(ASCII::class, 'DECOMPOSED_LETTER_RX'))->getValue();
        self::assertIsString($check);

        foreach ($compositions as $decomposed => $composed) {
            self::assertSame(1, \preg_match($check, $decomposed), $composed);
            self::assertSame(0, \preg_match($check, $composed), $composed);

            foreach (ASCII::getAllLanguages() as $language) {
                if (\in_array($composed, self::URDU_LETTERS, true) && !isset(ASCII::charsArray()[$language])) {
                    continue;
                }

                self::assertSame(
                    ASCII::to_ascii('x' . $composed . 'x', $language),
                    ASCII::to_ascii('x' . $decomposed . 'x', $language),
                    $language . ' ' . $composed
                );
            }
            foreach (['?', '', null] as $unknown) {
                self::assertSame(ASCII::to_transliterate($composed, $unknown), ASCII::to_transliterate($decomposed, $unknown), $composed);
            }
            // also in long strings
            $long = \str_repeat('ä', 40);
            self::assertSame(ASCII::to_transliterate($long . $composed), ASCII::to_transliterate($long . $decomposed), $composed);
        }
    }

    /**
     * ASCII::to_transliterate() keeps the characters of earlier calls (one map for each $unknown): neither the letter nor
     * the mark alone may change a decomposed letter in a later call.
     */
    public function testAnEarlierCallDoesNotChangeTheResult(): void
    {
        foreach (self::compositions() as $decomposed => $composed) {
            $expected = ASCII::to_transliterate($composed);
            \preg_match_all('/./u', $decomposed, $chars);
            foreach ($chars[0] as $i => $char) {
                // a new map
                $unknown = 'test ' . \bin2hex($decomposed) . $i;
                ASCII::to_transliterate($char, $unknown);
                self::assertSame($expected, ASCII::to_transliterate($decomposed, $unknown), $composed);
            }
        }
    }

    /**
     * Every entry is the normal form NFD of its letter, or NFKC for half-width letters.
     */
    public function testTheListIsCorrectAccordingToUnicode(): void
    {
        if (!\class_exists(\Normalizer::class)) {
            self::markTestSkipped('ext-intl is not installed');
        }

        foreach (self::compositions() as $decomposed => $composed) {
            if (\preg_match('/^[\x{FF66}-\x{FF9F}]+$/u', $decomposed) === 1) {
                // half-width letters: a compatibility form
                self::assertSame($composed, \Normalizer::normalize($decomposed, \Normalizer::FORM_KC));
            } else {
                self::assertSame($decomposed, \Normalizer::normalize($composed, \Normalizer::FORM_D), $composed);
            }
        }
    }

    /**
     * The list has all letters from Cyrillic to Japanese whose two forms would have different results.
     */
    public function testTheListIsCompleteAccordingToUnicode(): void
    {
        if (!\class_exists(\Normalizer::class)) {
            self::markTestSkipped('ext-intl is not installed');
        }
        if (!\class_exists(\Voku\PortableAsciiMappingData\BankMap::class)) {
            self::markTestSkipped('the exceptions below are for the values of "voku/portable-ascii-mapping-data"');
        }

        $different = [];
        for ($codePoint = 0x0400; $codePoint < 0x3100; ++$codePoint) {
            if ($codePoint >= 0x1E00 && $codePoint < 0x3040) {
                // Latin, Greek and symbols
                continue;
            }
            $composed = \html_entity_decode('&#' . $codePoint . ';', \ENT_QUOTES, 'UTF-8');
            $decomposed = \Normalizer::normalize($composed, \Normalizer::FORM_D);
            if (!\is_string($decomposed) || $decomposed === $composed) {
                continue;
            }
            foreach (ASCII::getAllLanguages() as $language) {
                if (ASCII::to_ascii($composed, $language) !== ASCII::to_ascii($decomposed, $language)) {
                    $different[$composed] = true;
                }
            }
        }

        // Tibetan letters that Unicode discourages, which NFC decomposes, too: not in the list
        self::assertSame(\array_merge(self::URDU_LETTERS, ["\u{0F73}", "\u{0F75}", "\u{0F76}", "\u{0F78}", "\u{0F81}"]), \array_keys($different));
    }
}
