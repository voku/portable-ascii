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
     * @param array<string, array<string, string>>|null $keysByFirstChar
     *
     * @return array<string, string>
     */
    private static function replaceMap(
        string $str,
        string $cacheKey,
        array $mapByFirstByte,
        ?array &$keysByFirstChar = null,
        ?bool $leaveOutAbsentKeys = null
    ): array {
        $method = new \ReflectionMethod(ASCII::class, 'to_ascii_replace_map');
        $method->setAccessible(true);

        $args = [$str, $cacheKey, $mapByFirstByte, &$keysByFirstChar];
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

        static::assertSame($all, self::replaceMap($str, $cacheKey, $map, $keysByFirstChar));
        static::assertSame($all, self::replaceMap($str, $cacheKey, $map, $keysByFirstChar, false));
        static::assertSame(
            [
                ''  => ['1/2' => 'half', 'a.' => 'X', 'ab' => 'Y', 'c' => 'C'],
                'ж' => ['жа' => 'ZHA', 'жо' => 'ZHO'],
            ],
            self::sortedGroups($keysByFirstChar)
        );

        // twice: the second map comes from the cache
        static::assertSame($present, self::replaceMap($str, $cacheKey, $map, $keysByFirstChar, true));
        static::assertSame($present, self::replaceMap($str, $cacheKey, $map, $keysByFirstChar, true));

        // all keys occur: the map of the lead bytes, no variant
        $withAll = $str . 'a. жа';
        static::assertSame($all, self::replaceMap($withAll, $cacheKey, $map, $keysByFirstChar, true));
        $variants = self::staticVariables('to_ascii_replace_map')['LONG_FILTERED_VARIANT_CACHE'][$cacheKey]["\xD0"];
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

            $map = self::replaceMap(\str_repeat('q1 ', 30), $cacheKey, self::byFirstByte($all), $keysByFirstChar, true);

            static::assertSame($count === 8 ? ['q1' => 'Q1'] : $all, $map, (string) $count);
        }
    }

    public function testLongStringsUseTheMapWithoutAbsentKeys(): void
    {
        // "зг" (a key of the Ukrainian map) does not occur
        $str = \str_repeat('гарна пісня ', 8);
        static::assertSame(\str_repeat('harna pisnia ', 8), ASCII::to_ascii($str, 'uk'));

        $variants = self::staticVariables('to_ascii_replace_map')['LONG_FILTERED_VARIANT_CACHE']['uk-0-0']["\xD1\xD0"] ?? [];
        static::assertNotSame([], $variants);
        foreach ($variants as $variant) {
            static::assertArrayHasKey('г', $variant);
            static::assertArrayNotHasKey('зг', $variant);
        }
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
            static::assertSame(['ab' => 'X'], self::replaceMap(\str_repeat($leadByte . "\x80 ab ", 10), $cacheKey, $map, $keysByFirstChar, true));
        }

        $statics = self::staticVariables('to_ascii_replace_map');
        foreach (['LONG_FILTERED_MAP_CACHE', 'LONG_FILTERED_KEYS_CACHE', 'LONG_FILTERED_MULTI_CACHE', 'LONG_FILTERED_VARIANT_CACHE'] as $name) {
            static::assertSame(\array_slice($signatures, 1), \array_map('strval', \array_keys($statics[$name][$cacheKey])), $name);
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

        // 8 non-ASCII characters: the map of their character sequences; 9: the map of long strings, narrowed when the
        // same string comes again
        $eight = 'Пиво урал';
        $nine = 'Привет ура';
        static::assertSame('Pivo ural', $replace->invoke(null, $eight, 'ru', false, false));
        static::assertSame('Privet ura', $replace->invoke(null, $nine, 'ru', false, false));

        $statics = self::staticVariables('to_ascii_replace');
        $eightKey = 'ru-0-0:' . \implode('|', \preg_split('//u', \str_replace(' ', '', $eight), -1, \PREG_SPLIT_NO_EMPTY));
        $nineKey = 'ru-0-0:' . \implode('|', \preg_split('//u', \str_replace(' ', '', $nine), -1, \PREG_SPLIT_NO_EMPTY));
        static::assertArrayHasKey($eightKey, $statics['SHORT_FILTERED_MAP_CACHE']);
        static::assertArrayNotHasKey($eightKey, $statics['SHORT_FILTERED_MAP_WIDE']);
        static::assertTrue($statics['SHORT_FILTERED_MAP_WIDE'][$nineKey]);
        static::assertGreaterThan(20, \count($statics['SHORT_FILTERED_MAP_CACHE'][$nineKey]));

        static::assertSame('Privet ura', $replace->invoke(null, $nine, 'ru', false, false));
        $statics = self::staticVariables('to_ascii_replace');
        static::assertArrayNotHasKey($nineKey, $statics['SHORT_FILTERED_MAP_WIDE']);
        $narrowed = $statics['SHORT_FILTERED_MAP_CACHE'][$nineKey];
        \ksort($narrowed, \SORT_STRING);
        static::assertSame(
            ['П' => 'P', 'а' => 'a', 'в' => 'v', 'е' => 'e', 'и' => 'i', 'р' => 'r', 'т' => 't', 'у' => 'u'],
            $narrowed
        );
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
    }

    /**
     * @param array<string, array<string, string>>|null $groups
     *
     * @return array<string, array<string, string>>
     */
    private static function sortedGroups(?array $groups): array
    {
        static::assertNotNull($groups);
        \ksort($groups, \SORT_STRING);
        foreach ($groups as &$group) {
            \ksort($group, \SORT_STRING);
        }

        return $groups;
    }
}
