<?php

declare(strict_types=1);

namespace voku\tests;

use PHPUnit\Framework\TestCase;
use voku\helper\ASCII;

/**
 * The maps and caches behind to_ascii(): the output does not show which keys a map has, so these tests read them.
 *
 * @internal
 */
final class AsciiReplaceMapCacheTest extends TestCase
{
    /**
     * @return array<string, string>
     */
    private static function replaceMap(
        string $str,
        string $cacheKey,
        array $mapByFirstByte,
        ?bool $leaveOutAbsentKeys = null
    ): array {
        $method = new \ReflectionMethod(ASCII::class, 'to_ascii_replace_map');
        $method->setAccessible(true);

        $args = [$str, $cacheKey, $mapByFirstByte];
        if ($leaveOutAbsentKeys !== null) {
            $args[] = $leaveOutAbsentKeys;
        }

        $map = $method->invokeArgs(null, $args);
        \ksort($map, \SORT_STRING);

        return $map;
    }

    /**
     * @return array<string, mixed>
     */
    private static function staticVariables(string $method): array
    {
        $reflection = new \ReflectionMethod(ASCII::class, $method);
        $reflection->setAccessible(true);

        return $reflection->getStaticVariables();
    }

    /**
     * @param array<string, string> $map
     *
     * @return array<string, array<string, string>>
     */
    private static function byFirstByte(array $map): array
    {
        $byFirstByte = [];
        foreach ($map as $key => $value) {
            $byFirstByte[$key[0]][$key] = $value;
        }

        return $byFirstByte;
    }

    public function testLongStringMapLeavesOutAbsentKeysOfMoreThanOneCharacter(): void
    {
        $map = self::byFirstByte([
            'a.'  => 'X',
            'ab'  => 'Y',
            'c'   => 'C',
            'i'   => 'i',
            // a key that starts with a digit: its first byte is an integer key of the map by first byte
            '1/2' => 'half',
            'ж'   => 'zh',
            'жа'  => 'ZHA',
            'жо'  => 'ZHO',
            // a key that can not start a character, and one whose second character can not start one
            "\x80"  => 'continuation',
            "a\x80" => 'a-continuation',
            // a lead byte that is not in the string
            'я'   => 'ya',
        ]);
        $cacheKey = 'test-absent-keys';
        // "a." is not in the string, but its pattern without quoting ("/a./") would match "ab"
        $str = \str_repeat('ab жо c 1/2 i ', 6);

        $all = [
            '1/2' => 'half',
            'a.'  => 'X',
            'ab'  => 'Y',
            'c'   => 'C',
            'ж'   => 'zh',
            'жа'  => 'ZHA',
            'жо'  => 'ZHO',
        ];
        $present = $all;
        unset($present['a.'], $present['жа']);

        static::assertSame($all, self::replaceMap($str, $cacheKey, $map));
        static::assertSame($all, self::replaceMap($str, $cacheKey, $map, false));

        // twice: the second map comes from the cache
        static::assertSame($present, self::replaceMap($str, $cacheKey, $map, true));
        static::assertSame($present, self::replaceMap($str, $cacheKey, $map, true));

        // all keys occur: the map of the lead bytes, no variant
        $withAll = $str . 'a. жа';
        static::assertSame($all, self::replaceMap($withAll, $cacheKey, $map, true));
        $variants = self::staticVariables('to_ascii_replace_map')['LONG_FILTERED_MAP_CACHE'][$cacheKey]["\xD0"]['variants'];
        static::assertArrayNotHasKey(0, $variants);
        static::assertCount(1, $variants);
    }

    public function testLongStringMapLeavesOutAbsentKeysOnlyIfThereAreUpToEight(): void
    {
        foreach ([8 => 'test-eight-keys', 9 => 'test-nine-keys'] as $count => $cacheKey) {
            $all = [];
            for ($i = 1; $i <= $count; ++$i) {
                $all['q' . $i] = 'Q' . $i;
            }
            \ksort($all, \SORT_STRING);

            $map = self::replaceMap(\str_repeat('q1 ', 30), $cacheKey, self::byFirstByte($all), true);

            static::assertSame($count === 8 ? ['q1' => 'Q1'] : $all, $map, (string) $count);
        }
    }

    public function testLongStringsUseTheMapWithoutAbsentKeys(): void
    {
        // "зг" (a key of the Ukrainian map) does not occur
        $str = \str_repeat('гарна пісня ', 8);
        static::assertSame(\str_repeat('harna pisnia ', 8), ASCII::to_ascii($str, 'uk'));

        // the map for this string (other tests can leave other variants of these lead bytes in the cache)
        $map = self::replaceMap($str, 'uk-0-0', self::staticVariables('to_ascii_replace')['MAP_BY_FIRST_BYTE']['uk-0-0'], true);
        static::assertArrayHasKey('г', $map);
        static::assertArrayNotHasKey('зг', $map);
        $variants = self::staticVariables('to_ascii_replace_map')['LONG_FILTERED_MAP_CACHE']['uk-0-0']["\xD1\xD0"]['variants'];
        static::assertContains($map, \array_map(static function (array $variant): array {
            \ksort($variant, \SORT_STRING);

            return $variant;
        }, $variants));
    }

    public function testLongStringMapCachesEvictTheOldestSignatureTogether(): void
    {
        $cacheKey = 'test-eviction';
        $map = self::byFirstByte(['ab' => 'X', 'ac' => 'Y']);

        // 33 strings with different lead bytes ("ac" does not occur: each also has a variant without it)
        $signatures = [];
        for ($i = 0; $i < 33; ++$i) {
            $leadByte = \chr(0xC2 + $i);
            $signatures[] = $leadByte;
            static::assertSame(['ab' => 'X'], self::replaceMap(\str_repeat($leadByte . "\x80 ab ", 10), $cacheKey, $map, true));
        }

        $statics = self::staticVariables('to_ascii_replace_map');
        static::assertSame(\array_slice($signatures, 1), \array_map('strval', \array_keys($statics['LONG_FILTERED_MAP_CACHE'][$cacheKey])));
        // each entry has the map, the patterns and a variant without "ac"
        foreach ($statics['LONG_FILTERED_MAP_CACHE'][$cacheKey] as $entry) {
            static::assertSame(['ab' => 'X', 'ac' => 'Y'], $entry['map']);
            static::assertSame(['ab' => '/ab/', 'ac' => '/ac/'], $entry['patterns']);
            static::assertSame([2 => ['ab' => 'X']], $entry['variants']);
        }
        static::assertSame([$cacheKey, $signatures[32]], $statics['LONG_FILTERED_MAP_CACHE_QUEUE'][31]);
        static::assertCount(32, $statics['LONG_FILTERED_MAP_CACHE_QUEUE']);
    }

    public function testLeadBytesWithMoreThan256Keys(): void
    {
        ASCII::to_ascii('x ж', 'en');

        static::assertSame(
            ["\xE0" => true, "\xE1" => true],
            self::staticVariables('to_ascii_replace')['LARGE_FIRST_BYTES']['en-0-0']
        );
    }

    public function testShortStringsWithManyCharactersUseTheMapOfLongStrings(): void
    {
        $replace = new \ReflectionMethod(ASCII::class, 'to_ascii_replace');
        $replace->setAccessible(true);

        // 8 non-ASCII characters: the map of their character sequences; 9: the map of long strings
        $eight = 'Пиво урал';
        $nine = 'Привет ура';
        static::assertSame('Pivo ural', $replace->invoke(null, $eight, 'ru', false, false));
        static::assertSame('Privet ura', $replace->invoke(null, $nine, 'ru', false, false));

        $shortCache = self::staticVariables('to_ascii_replace')['SHORT_FILTERED_MAP_CACHE'];
        $eightKey = 'ru-0-0:' . \implode('|', \preg_split('//u', \str_replace(' ', '', $eight), -1, \PREG_SPLIT_NO_EMPTY));
        $nineKey = 'ru-0-0:' . \implode('|', \preg_split('//u', \str_replace(' ', '', $nine), -1, \PREG_SPLIT_NO_EMPTY));
        [$eightMap, $isPrintableAscii] = $shortCache[$eightKey];
        static::assertTrue($isPrintableAscii);
        \ksort($eightMap, \SORT_STRING);
        static::assertSame(
            ['П' => 'P', 'а' => 'a', 'в' => 'v', 'и' => 'i', 'л' => 'l', 'о' => 'o', 'р' => 'r', 'у' => 'u'],
            $eightMap
        );
        // the map of long strings is cached by the lead bytes, not again by the characters
        static::assertArrayNotHasKey($nineKey, $shortCache);
        static::assertGreaterThan(20, \count(self::staticVariables('to_ascii_replace_map')['LONG_FILTERED_MAP_CACHE']['ru-0-0']["\xD1\xD0"]['map']));
    }

    public function testShortStringsWithManyCharactersOfALargeLeadByteSkipTheMapOfLongStrings(): void
    {
        $replace = new \ReflectionMethod(ASCII::class, 'to_ascii_replace');
        $replace->setAccessible(true);

        // a combination that no other test uses: Devanagari with the Kazakh map
        $devanagari = 'नमस्ते नमस्ते';
        $cyrillicFirst = 'ж' . $devanagari;
        static::assertSame(
            $replace->invoke(null, 'ж', 'kk', false, false) . $replace->invoke(null, $devanagari, 'kk', false, false),
            $replace->invoke(null, $cyrillicFirst, 'kk', false, false)
        );
        static::assertArrayHasKey("\xE0", self::staticVariables('to_ascii_replace')['LARGE_FIRST_BYTES']['kk-0-0']);

        $longCache = self::staticVariables('to_ascii_replace_map')['LONG_FILTERED_MAP_CACHE']['kk-0-0'] ?? [];
        // the first character starts with 0xE0 (more than 256 keys): no map of long strings for its lead bytes
        static::assertArrayNotHasKey("\xE0", $longCache);
        // the first character is Cyrillic: the map of long strings for 0xE0 and 0xD0 (more than 256 keys: not used)
        static::assertArrayHasKey("\xE0\xD0", $longCache);
        // ... but the map of its character sequences
        $shortKey = 'kk-0-0:' . \implode('|', \preg_split('//u', \str_replace(' ', '', $cyrillicFirst), -1, \PREG_SPLIT_NO_EMPTY));
        static::assertArrayHasKey($shortKey, self::staticVariables('to_ascii_replace')['SHORT_FILTERED_MAP_CACHE']);
    }

    public function testShortStringsWithACharacterWithoutKeyAreNotPrintableAscii(): void
    {
        $replace = new \ReflectionMethod(ASCII::class, 'to_ascii_replace');
        $replace->setAccessible(true);

        $isValidUtf8 = null;
        $isPrintableAscii = null;
        static::assertSame('Groesse', $replace->invokeArgs(null, ['Größe', 'de', false, false, &$isValidUtf8, &$isPrintableAscii]));
        static::assertTrue($isPrintableAscii);

        // U+E000 has no key: the output keeps it, so ASCII::to_ascii() still has to remove it
        static::assertSame("Groesse \u{E000}", $replace->invokeArgs(null, ["Größe \u{E000}", 'de', false, false, &$isValidUtf8, &$isPrintableAscii]));
        static::assertFalse($isPrintableAscii);
        static::assertSame('Groesse ', ASCII::to_ascii("Größe \u{E000}", 'de'));
        static::assertSame("Groesse \u{E000}", ASCII::to_ascii("Größe \u{E000}", 'de', false));
    }

    public function testShortStringsWithoutKeysInTheMapAreNotCached(): void
    {
        $replace = new \ReflectionMethod(ASCII::class, 'to_ascii_replace');
        $replace->setAccessible(true);

        // characters of a private use area: no key of any map
        $str = "a \u{E000}\u{E001} b";
        static::assertSame($str, $replace->invoke(null, $str, 'de', false, false));
        static::assertArrayNotHasKey(
            "de-0-0:\u{E000}|\u{E001}",
            self::staticVariables('to_ascii_replace')['SHORT_FILTERED_MAP_CACHE']
        );
    }

    public function testKeyPrefixesStartTheLongerKeysOfAllMaps(): void
    {
        // build/generate_data.php writes them; a short string only builds the sequences of 3-5 characters that continue one
        $dataDir = __DIR__ . '/../src/voku/helper/data/';
        $expected = [];
        foreach (['ascii_by_languages', 'ascii_extras_by_languages'] as $file) {
            foreach (include $dataDir . $file . '.php' as $map) {
                foreach ($map as $key => $unused) {
                    $chars = \preg_split('//u', (string) $key, -1, \PREG_SPLIT_NO_EMPTY);
                    static::assertIsArray($chars);
                    static::assertLessThanOrEqual(5, \count($chars), (string) $key);
                    for ($length = 2; $length < \count($chars); ++$length) {
                        $expected[\implode('', \array_slice($chars, 0, $length))] = true;
                    }
                }
            }
        }
        \ksort($expected, \SORT_STRING);

        static::assertSame($expected, include $dataDir . 'ascii_key_prefixes.php');
    }

    public function testShortStringsFindKeysOfUpToFiveCharacters(): void
    {
        // keys of 3 ("क्ष") and 4 ("ज्ञा") characters, and of 5 in Burmese ("န်ုပ်", in the map of all languages); the
        // same as in a long string
        $cases = [
            ['hi', 'ज्ञान क्षमा a क्', 'gyana kshama a k'],
            ['en', 'ကန်ုပ် a န်ုပ်', 'knub a nub'],
        ];
        foreach ($cases as [$language, $str, $output]) {
            $padding = \str_repeat(' ', 70);
            static::assertSame($output . $padding, ASCII::to_ascii($str . $padding, $language), $str);
            static::assertSame($output, ASCII::to_ascii($str, $language), $str);
        }
    }

    public function testShortResultsAreCachedByLanguageAndFlags(): void
    {
        // a string that no other test uses
        $str = "Шлях\x01 " . __FUNCTION__;
        $outputs = [];
        // remove_unsupported_chars, use_transliterate, replace_single_chars_only => the bits of the flags
        foreach ([[true, false, false, 1], [false, false, false, 0], [false, true, false, 2], [false, false, true, 4], [true, true, true, 7]] as [$remove, $transliterate, $single, $flags]) {
            $output = ASCII::to_ascii($str, 'uk', $remove, false, $transliterate, $single);
            $count = self::staticVariables('to_ascii')['SHORT_RESULT_CACHE_COUNT'];
            // the same output again, from the cache
            static::assertSame($output, ASCII::to_ascii($str, 'uk', $remove, false, $transliterate, $single));
            static::assertSame($count, self::staticVariables('to_ascii')['SHORT_RESULT_CACHE_COUNT']);
            static::assertSame($output, self::staticVariables('to_ascii')['SHORT_RESULT_CACHE']['uk'][$flags][$str], (string) $flags);
            $outputs[$flags] = $output;
        }
        static::assertSame('Shliakh ' . __FUNCTION__, $outputs[1]);
        static::assertSame("Shliakh\x01 " . __FUNCTION__, $outputs[0]);

        // 64 bytes: cached; 65 bytes or extra symbols: not cached
        $short = \str_pad('ж ' . __FUNCTION__, 64, 'x');
        $long = $short . 'x';
        static::assertSame(64, \strlen($short));
        ASCII::to_ascii($short, 'ru');
        ASCII::to_ascii($long, 'ru');
        ASCII::to_ascii($str, 'ru', true, true);
        $cache = self::staticVariables('to_ascii')['SHORT_RESULT_CACHE']['ru'][1] ?? [];
        static::assertArrayHasKey($short, $cache);
        static::assertArrayNotHasKey($long, $cache);
        static::assertArrayNotHasKey($str, $cache);
    }

    public function testShortResultCacheStartsAgainAfter1000Strings(): void
    {
        $count = self::staticVariables('to_ascii')['SHORT_RESULT_CACHE_COUNT'];
        for ($i = $count; $i < 1000; ++$i) {
            ASCII::to_ascii('ж ' . $i . __FUNCTION__, 'ru');
        }
        static::assertSame(1000, self::staticVariables('to_ascii')['SHORT_RESULT_CACHE_COUNT']);

        static::assertSame('zh 1000' . __FUNCTION__, ASCII::to_ascii('ж 1000' . __FUNCTION__, 'ru'));
        $statics = self::staticVariables('to_ascii');
        static::assertSame(1, $statics['SHORT_RESULT_CACHE_COUNT']);
        static::assertSame(['ru' => [1 => ['ж 1000' . __FUNCTION__ => 'zh 1000' . __FUNCTION__]]], $statics['SHORT_RESULT_CACHE']);
    }
}
