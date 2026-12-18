<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * Devanagari (Hindi / Nepali / Marathi / Sanskrit) transliteration.
 *
 * @internal
 */
final class AsciiDevanagariTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @return array<int, array{0: string, 1: string}>
     */
    public static function wordProvider(): array
    {
        return [
            // vowel signs replace the inherent "a"
            ['नमस्ते', 'namaste'],
            ['नेपाल', 'nepala'],
            ['दीपक', 'dipaka'],
            ['उदाहरण', 'udaharana'], // https://github.com/voku/portable-ascii/issues/5
            ['विद्यालय', 'vidyalaya'],
            ['धन्यवाद', 'dhanyavada'],
            ['डॉक्टर', 'doktara'],
            // virama (्) removes the inherent "a"
            ['श्रेष्ठ', 'shreshtha'],
            ['हिन्दी', 'hindi'],
            ['चन्द्र', 'chandra'],
            ['क्षमा', 'kshama'],
            ['ज्ञान', 'gyana'],
            ['कृष्ण', 'krishna'],
            ['संस्कृत', 'sanskrita'],
            // anusvara, chandrabindu, visarga
            ['काठमाडौं', 'kathamadaun'],
            ['हूँ', 'hun'],
            ['दुःख', 'duhkha'],
            ['ॐ', 'om'],
            // nukta: precomposed (U+095C) and decomposed (ड + U+093C, the NFC form)
            ["ल\u{095C}का", 'ladaka'],
            ["लड\u{093C}का", 'ladaka'],
            ["\u{095B}मीन", 'zamina'],
            ["ज\u{093C}मीन", 'zamina'],
            // digits and danda
            ['२०८३', '2083'],
            ['धन्यवाद।', 'dhanyavada.'],
        ];
    }

    /**
     * @dataProvider wordProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('wordProvider')]
    public function testToAsciiHindi(string $input, string $expected): void
    {
        static::assertSame($expected, ASCII::to_ascii($input, ASCII::HINDI_LANGUAGE_CODE));
    }

    /**
     * Laravel's Str::ascii() / Str::slug() call to_ascii() with the default
     * language, which uses the merged map of all languages.
     *
     * @dataProvider wordProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('wordProvider')]
    public function testToAsciiDefaultLanguage(string $input, string $expected): void
    {
        static::assertSame($expected, ASCII::to_ascii($input));
    }

    /**
     * @return array<int, array{0: string, 1: string}>
     */
    public static function slugProvider(): array
    {
        return [
            ['दीपक श्रेष्ठ', 'dipaka-shreshtha'],
            ['मैं हिन्दी बोलता हूँ', 'main-hindi-bolata-hun'],
            // longer than 64 bytes: goes through the strtr() path
            ['नेपाल सरकार, काठमाडौं उपत्यका', 'nepala-sarakara-kathamadaun-upatyaka'],
        ];
    }

    /**
     * @dataProvider slugProvider
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('slugProvider')]
    public function testToSlugify(string $input, string $expected): void
    {
        static::assertSame($expected, ASCII::to_slugify($input));
        static::assertSame($expected, ASCII::to_slugify($input, '-', ASCII::HINDI_LANGUAGE_CODE));
    }
}
