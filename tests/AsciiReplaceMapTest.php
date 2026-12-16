<?php

declare(strict_types=1);

namespace voku\tests;

use PHPUnit\Framework\TestCase;
use voku\helper\ASCII;

/**
 * Strings of more than 64 bytes, and short strings with many non-ASCII characters, use a replacement map that only has
 * the keys that can match (by the lead bytes of the string, also of the second character of a key); the output must
 * be the same as for the short parts of the string.
 *
 * @internal
 */
final class AsciiReplaceMapTest extends TestCase
{
    /**
     * @return iterable<string, array{0: string, 1: string}>
     */
    public static function provideParts(): iterable
    {
        yield 'German' => ['de', 'Größere Äpfel über Straßen '];
        yield 'Latin, combining marks' => ['en', "S\u{0300}a\u{0327} d\u{017E} i\u{0307}stanbul Ca\u{0301}fe "];
        yield 'Polish' => ['pl', 'Zażółć gęślą jaźń, Łódź '];
        yield 'Ukrainian' => ['uk', 'розгін Згода ЗГОДА пісня їжак '];
        yield 'Russian' => ['ru', 'Съешь ещё этих мягких булок '];
        yield 'Greek' => ['el', 'άγγελος ΕΓΧΕΙΡΙΔΙΟ ηύρε Ευρώπη '];
        yield 'Hindi' => ['hi', 'नमस्ते क्षत्रिय ज्ञान '];
        yield 'Arabic' => ['ar', 'جامعة القاهرة '];
        yield 'Chinese, default language' => ['en', '你好世界，测试。'];
        yield 'mixed scripts, default language' => ['en', 'Café Київ Ελλάδα 東京 Straße '];
    }

    /**
     * @dataProvider provideParts
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('provideParts')]
    public function testSameOutputAsForTheParts(string $language, string $part): void
    {
        $expected = ASCII::to_ascii($part, $language);
        self::assertSame(\str_repeat($expected, 12), ASCII::to_ascii(\str_repeat($part, 12), $language));
        self::assertSame(\str_repeat($expected, 2), ASCII::to_ascii(\str_repeat($part, 2), $language));
    }

    public function testKeysOfTwoCharactersAreKeptIfOnlyTheirSecondCharacterIsRare(): void
    {
        // the combining grave accent (lead byte 0xCC) only once, at the end of a long ASCII + Latin-1 text; with
        // $remove_unsupported_chars = false, only the key "S" + U+0300 can remove the accent
        $text = \str_repeat('Straße ', 20) . "S\u{0300}";
        self::assertSame(\str_repeat('Strasse ', 20) . 'S', ASCII::to_ascii($text, 'de', false));

        // after a text without it, with the same lead bytes otherwise (the map is cached by the lead bytes)
        self::assertSame(\str_repeat('Strasse ', 21), ASCII::to_ascii(\str_repeat('Straße ', 21), 'de', false));
        self::assertSame(\str_repeat('Strasse ', 20) . 'S', ASCII::to_ascii($text, 'de', false));
    }

    public function testKeysWithoutEffectAreSkipped(): void
    {
        // the map has "i" => "i" and "j" => "j"; leaving them out must not change "i" + U+0307 or "j" + U+0301
        self::assertSame(\str_repeat('ij ij ', 12), ASCII::to_ascii(\str_repeat("i\u{0307}j\u{0301} ij ", 12), 'en', false));
    }
}
