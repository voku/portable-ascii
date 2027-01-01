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
        self::makeAccessible($method);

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
        self::makeAccessible($reflection);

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

    public function testUnknownLanguagesShareTheFallbackIndex(): void
    {
        static::assertSame('Apfel mp', ASCII::to_ascii('Äpfel μπ', ''));
        $before = \array_keys(self::staticVariables('to_ascii_replace')['MAP_BY_FIRST_BYTE']);

        for ($i = 0; $i < 32; ++$i) {
            static::assertSame('Apfel mp', ASCII::to_ascii('Äpfel μπ', 'zz-' . $i));
        }

        static::assertSame($before, \array_keys(self::staticVariables('to_ascii_replace')['MAP_BY_FIRST_BYTE']));
        static::assertSame('Aepfel', ASCII::to_ascii('Äpfel', 'de-de-de'));
    }

    public function testOtherSpellingsOfALanguageShareItsIndex(): void
    {
        static::assertSame('Aepfel mp', ASCII::to_ascii('Äpfel μπ', 'de'));
        static::assertSame('Apfel mp', ASCII::to_ascii('Äpfel μπ', 'nl'));
        $before = \array_keys(self::staticVariables('to_ascii_replace')['MAP_BY_FIRST_BYTE']);

        foreach (['DE', 'de_DE', 'de-LU', 'de-de-de', 'DE-de-DE_DE', 'de_DE.UTF-8'] as $language) {
            static::assertSame('Aepfel mp', ASCII::to_ascii('Äpfel μπ', $language), $language);
        }
        static::assertSame('Apfel mp', ASCII::to_ascii('Äpfel μπ', 'nl_BE'));

        static::assertSame($before, \array_keys(self::staticVariables('to_ascii_replace')['MAP_BY_FIRST_BYTE']));
    }

    public function testLongLanguageNamesAreUnknown(): void
    {
        // the longest name that is still normalized
        $language = \str_repeat('a', 252) . '-de';
        static::assertSame('Apfel', ASCII::to_ascii('Äpfel', $language));
        static::assertArrayHasKey($language, self::staticVariables('get_language')['LANGUAGE_CACHE']);

        $language = 'a' . $language;
        static::assertSame('Apfel', ASCII::to_ascii('Äpfel', $language));
        static::assertArrayNotHasKey($language, self::staticVariables('get_language')['LANGUAGE_CACHE']);
    }

    public function testTransliterationCachesAreBounded(): void
    {
        $chars = [];
        for ($i = 0x4E00; $i < 0x4E00 + 5000; ++$i) {
            $chars[] = \html_entity_decode('&#' . $i . ';', \ENT_QUOTES, 'UTF-8');
        }
        $all = \implode('', $chars);
        $expected = ASCII::to_transliterate($all, '-');

        $inParts = '';
        foreach (\array_chunk($chars, 100) as $part) {
            $inParts .= ASCII::to_transliterate(\implode('', $part), '-');
            $statics = self::staticVariables('to_transliterate');
            static::assertLessThanOrEqual(4096, \count($statics['TRANSLIT_CHAR_CACHE']));
            static::assertLessThanOrEqual(4096, \count($statics['WARM_MAPS']["\x01-"]));
        }
        static::assertSame($expected, $inParts);

        // a short and a long string, with a large map
        static::assertGreaterThan(512, \count($statics['WARM_MAPS']["\x01-"]));
        static::assertSame('Zhuk - Bei Jing ', ASCII::to_transliterate('Жук 😀 北京', '-'));
        static::assertSame($expected, ASCII::to_transliterate($all, '-'));

        for ($i = 0; $i < 40; ++$i) {
            static::assertSame('Zh[' . $i . ']', ASCII::to_transliterate('Ж😀', '[' . $i . ']'));
            static::assertLessThanOrEqual(32, \count(self::staticVariables('to_transliterate')['WARM_MAPS']));
        }
    }

    public function testLanguageCacheIsBounded(): void
    {
        for ($i = 0; $i < 257; ++$i) {
            ASCII::to_ascii('Äpfel', 'unknown' . $i);
            static::assertLessThanOrEqual(256, \count(self::staticVariables('get_language')['LANGUAGE_CACHE']));
        }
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
            ["\xE1" => true, "\xE0" => true],
            self::staticVariables('to_ascii_replace')['LARGE_FIRST_BYTES']['en-0-0']
        );
    }

    public function testShortStringsWithManyCharactersUseTheMapOfLongStrings(): void
    {
        $replace = new \ReflectionMethod(ASCII::class, 'to_ascii_replace');
        self::makeAccessible($replace);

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
        // the first time, the map of long strings is cached by the lead bytes, not again by the characters
        static::assertArrayNotHasKey($nineKey, $shortCache);
        static::assertArrayHasKey($nineKey, self::staticVariables('to_ascii_replace')['SHORT_SEEN_ONCE']);
        static::assertGreaterThan(20, \count(self::staticVariables('to_ascii_replace_map')['LONG_FILTERED_MAP_CACHE']['ru-0-0']["\xD1\xD0"]['map']));

        // the same characters again: now the map of their character sequences is built and cached, with the same output
        static::assertSame('Privet ura', $replace->invoke(null, $nine, 'ru', false, false));
        [$nineMap, $isPrintableAscii] = self::staticVariables('to_ascii_replace')['SHORT_FILTERED_MAP_CACHE'][$nineKey];
        static::assertTrue($isPrintableAscii);
        static::assertCount(8, $nineMap); // "р" twice
        static::assertSame('Privet ura', $replace->invoke(null, $nine, 'ru', false, false));
    }

    public function testShortStringsWithManyCharactersOfALargeLeadByteSkipTheMapOfLongStrings(): void
    {
        $replace = new \ReflectionMethod(ASCII::class, 'to_ascii_replace');
        self::makeAccessible($replace);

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
        self::makeAccessible($replace);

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

    public function testShortStringsWithoutKeysInTheMapAreCachedToo(): void
    {
        $replace = new \ReflectionMethod(ASCII::class, 'to_ascii_replace');
        self::makeAccessible($replace);

        // characters of a private use area: no key of any map, so the map is empty (not built again the next time)
        $str = "a \u{E000}\u{E001} b";
        static::assertSame($str, $replace->invoke(null, $str, 'de', false, false));
        static::assertSame(
            [[], false],
            self::staticVariables('to_ascii_replace')['SHORT_FILTERED_MAP_CACHE']["de-0-0:\u{E000}|\u{E001}"]
        );
        static::assertSame($str, $replace->invoke(null, $str, 'de', false, false));
        static::assertSame('a  b', ASCII::to_ascii($str, 'de'));
    }

    public function testShortStringsWithACombiningMarkAreNotCached(): void
    {
        // "a" + U+0308 is a key ("ae" in German), but the "a" is not part of the cache key: a lone mark first ...
        static::assertSame('e ', ASCII::to_ascii("é \u{0308}", 'de'));
        static::assertSame('', ASCII::to_ascii("\u{0308}", 'de'));
        // ... must not hide the key from a string with the same non-ASCII characters
        static::assertSame('e ae', ASCII::to_ascii("é a\u{0308}", 'de'));
        static::assertSame('ae', ASCII::to_ascii("a\u{0308}", 'de'));
        static::assertSame('e ', ASCII::to_ascii("é \u{0308}", 'de'));

        $cache = self::staticVariables('to_ascii_replace')['SHORT_FILTERED_MAP_CACHE'];
        static::assertArrayNotHasKey("de-0-0:é|\u{0308}", $cache);
        static::assertArrayNotHasKey("de-0-0:\u{0308}", $cache);
    }

    public function testKeyPrefixesStartTheLongerKeysOfAllMaps(): void
    {
        // build/generate_data.php writes them; a short string only builds the sequences of 3-5 characters that continue one
        $dataDir = __DIR__ . '/../src/voku/helper/data/';
        $expected = [];
        $maps = \array_merge(
            \array_values(include $dataDir . 'ascii_by_languages.php'), // NOSONAR: include returns the data array
            \array_values(include $dataDir . 'ascii_extras_by_languages.php'), // NOSONAR: include returns the data array
            [include $dataDir . 'ascii_all_languages.php'] // NOSONAR: include returns the data array
        );
        foreach ($maps as $map) {
            foreach ($map as $key => $unused) {
                $chars = \preg_split('//u', (string) $key, -1, \PREG_SPLIT_NO_EMPTY);
                static::assertIsArray($chars);
                static::assertLessThanOrEqual(5, \count($chars), (string) $key);
                for ($length = 2, $count = \count($chars); $length < $count; ++$length) {
                    $expected[\implode('', \array_slice($chars, 0, $length))] = true;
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

    public function testShortStringsSeenOnceAreForgottenAfter256(): void
    {
        // 300 strings of 9 Cyrillic letters with different characters: each uses the map of long strings once
        $letters = \preg_split('//u', 'абвгдежзиклмнопрстуфхцчшщ', -1, \PREG_SPLIT_NO_EMPTY);
        static::assertIsArray($letters);
        for ($i = 0; $i < 300; ++$i) {
            $str = 'ыыыыыы' . $letters[$i % 25] . $letters[\intdiv($i, 25)] . 'э' . __FUNCTION__;
            // the same output as in a long string
            static::assertSame(\rtrim(ASCII::to_ascii($str . \str_repeat(' ', 70), 'ru')), ASCII::to_ascii($str, 'ru'));
            static::assertLessThanOrEqual(256, \count(self::staticVariables('to_ascii_replace')['SHORT_SEEN_ONCE']));
        }
    }

    /**
     * @param \ReflectionMethod|\ReflectionProperty $reflection
     */
    private static function makeAccessible($reflection): void
    {
        if (\PHP_VERSION_ID < 80100) {
            $reflection->setAccessible(true);
        }
    }
}
