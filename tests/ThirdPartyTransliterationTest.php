<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * The cases of similar libraries in JavaScript, Python and Ruby (tests/fixtures/third-party-transliterations.php).
 *
 * @internal
 */
final class ThirdPartyTransliterationTest extends \PHPUnit\Framework\TestCase
{
    /**
     * @return array<string, array<string, list<array{0: string, 1: string}>>>
     */
    private static function cases(): array
    {
        return include __DIR__ . '/fixtures/third-party-transliterations.php';
    }

    /**
     * Texts with a language: the language map, or for Burmese, the slug.
     *
     * @return void
     */
    public function testWithLanguage(): void
    {
        foreach (self::cases() as $source => $languages) {
            unset($languages['']);
            foreach ($languages as $language => $cases) {
                foreach ($cases as list($str, $expected)) {
                    $actual = $source === 'pid/speakingurl (JavaScript)'
                        ? ASCII::to_slugify($str, '-', $language)
                        : ASCII::to_ascii($str, $language);

                    static::assertSame($expected, $actual, $source . ', ' . $language . ': ' . $str);
                }
            }
        }
    }

    /**
     * Texts without a language.
     *
     * @return void
     */
    public function testWithoutLanguage(): void
    {
        if (!\class_exists(\Voku\PortableAsciiMappingData\BankMap::class)) {
            static::markTestSkipped('"voku/portable-ascii-mapping-data" is not installed');
        }

        foreach (self::cases() as $source => $languages) {
            foreach ($languages[''] ?? [] as list($str, $expected)) {
                static::assertSame($expected, ASCII::to_transliterate($str), $source . ': ' . $str);
            }
        }
    }
}
