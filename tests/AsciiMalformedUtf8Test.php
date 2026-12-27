<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * Malformed UTF-8 in to_ascii(): the malformed byte sequences are removed, the valid characters around them are
 * converted as without them (also with the language maps), and no malformed byte is returned.
 *
 * @internal
 */
final class AsciiMalformedUtf8Test extends \PHPUnit\Framework\TestCase
{
    // malformed byte sequences of each kind that ASCII::clean() removes
    private const MALFORMED = [
        'lone continuation byte'                 => "\x80",
        'lone continuation byte (last)'          => "\xBF",
        'continuation bytes'                     => "\xA0\xA1",
        'invalid byte C0'                        => "\xC0",
        'invalid byte C1'                        => "\xC1",
        'invalid byte F5'                        => "\xF5",
        'invalid byte FF'                        => "\xFF",
        'truncated 2-byte sequence'              => "\xC3",
        'truncated 3-byte sequence'              => "\xE2\x82",
        'truncated 4-byte sequence'              => "\xF0\x9F\x98",
        'overlong "<" (2 bytes)'                 => "\xC0\xBC",
        'overlong "/" (3 bytes)'                 => "\xE0\x80\xAF",
        'overlong "<" (4 bytes)'                 => "\xF0\x80\x80\xBC",
        'overlong NUL'                           => "\xC0\x80",
        'UTF-16 surrogate'                       => "\xED\xA0\x80",
        'above U+10FFFF'                         => "\xF4\x90\x80\x80",
        '5-byte sequence (not Unicode)'          => "\xF8\xA1\xA1\xA1\xA1",
        '6-byte sequence (not Unicode)'          => "\xFC\xA1\xA1\xA1\xA1\xA1",
    ];

    public function testValidCharactersNextToMalformedBytesAreKept(): void
    {
        // [input, language, expected]
        $cases = [
            ["ب\xFF", ASCII::CENTRAL_KURDISH_LANGUAGE_CODE, 'b'],
            ["ب\xFF", ASCII::ARABIC_LANGUAGE_CODE, 'b'],
            ["ب\xFF", ASCII::ENGLISH_LANGUAGE_CODE, 'b'],
            ["\xFFهەولێر", ASCII::CENTRAL_KURDISH_LANGUAGE_CODE, 'hewler'],
            ["وڵ\xC3ات", ASCII::CENTRAL_KURDISH_LANGUAGE_CODE, 'wlat'], // the start of the word is still found
            ["Düsseldorf\xE2\x82", ASCII::GERMAN_LANGUAGE_CODE, 'Duesseldorf'],
            ["ä\xFFö\x80ü", ASCII::GERMAN_LANGUAGE_CODE, 'aeoeue'],
            ["\xC3ä", ASCII::GERMAN_LANGUAGE_CODE, 'ae'], // truncated lead byte right before a valid one
            ["Ελληνικά\xF0\x9F\x98", ASCII::GREEK_LANGUAGE_CODE, 'Ellinika'],
            ["русский\xC0\xBCязык", ASCII::RUSSIAN_LANGUAGE_CODE, 'russkiyyazyk'],
            ["test\x80-\xBFöäü", ASCII::ENGLISH_LANGUAGE_CODE, 'test-oau'],
            ["ä\xFF", 'xx', 'a'], // unknown language: to_transliterate()
            // a lead byte without its continuation bytes is removed, the next character is kept
            ["a\xC3(b", ASCII::ENGLISH_LANGUAGE_CODE, 'a(b'],
            ["\xE2(\xA1ä", ASCII::GERMAN_LANGUAGE_CODE, '(ae'],
            ["\xF0(\x8C\xBCب", ASCII::CENTRAL_KURDISH_LANGUAGE_CODE, '(b'],
        ];

        foreach ($cases as [$input, $language, $expected]) {
            static::assertSame($expected, ASCII::to_ascii($input, $language), \bin2hex($input) . " ($language)");
        }

        static::assertSame('roji-newroz-le-hewler', ASCII::to_slugify("ڕۆژی نەورۆز\xFF لە هەولێر", '-', 'ckb'));
    }

    /**
     * A malformed byte sequence changes nothing but its own removal: in every language, with every option, for short
     * and long (> 64 bytes) input.
     */
    public function testMalformedSequencesAreRemovedAndNothingElseChanges(): void
    {
        $texts = [
            ASCII::GERMAN_LANGUAGE_CODE            => ['Düs', 'seldorf £'],
            ASCII::ARABIC_LANGUAGE_CODE            => ['السلام ', 'عليكم'],
            ASCII::CENTRAL_KURDISH_LANGUAGE_CODE   => ['ڕۆژی نەو', 'رۆز لە هەولێر'],
            // a control character, a bidi control and "‹" are kept (with $remove_unsupported_chars = false) or
            // converted as in valid input: clean() is called only to remove the malformed byte sequences
            ASCII::ENGLISH_LANGUAGE_CODE           => ['déjà σσς ', "iıii 中文 ①\x01\u{202A}‹"],
            'xx'                                   => ['déjà ', 'vu 中文'],
        ];
        $options = [
            [true, false, false, false],
            [false, false, false, false],
            [true, true, false, false],
            [true, false, true, false],
            [true, false, false, true],
            [false, true, false, false],
        ];

        foreach ($texts as $language => [$before, $after]) {
            foreach ([1, 8] as $repeat) {
                $prefix = \str_repeat($before, $repeat);
                foreach (self::MALFORMED as $name => $malformed) {
                    foreach ($options as $option) {
                        $expected = ASCII::to_ascii($prefix . $after, (string) $language, ...$option);
                        $result = ASCII::to_ascii($prefix . $malformed . $after, (string) $language, ...$option);

                        static::assertSame($expected, $result, "$name ($language, " . \json_encode($option) . ", x$repeat)");
                    }
                }
            }
        }
    }

    /**
     * No malformed byte reaches the output, also with $remove_unsupported_chars = false (before, that returned the
     * input unchanged); an overlong encoding never turns into the ASCII character that it encodes.
     */
    public function testNoMalformedBytesAreReturned(): void
    {
        foreach (self::MALFORMED as $name => $malformed) {
            foreach ([ASCII::ENGLISH_LANGUAGE_CODE, ASCII::GERMAN_LANGUAGE_CODE, ASCII::CENTRAL_KURDISH_LANGUAGE_CODE, 'xx'] as $language) {
                foreach ([true, false] as $remove_unsupported_chars) {
                    $result = ASCII::to_ascii('<a' . $malformed . 'b>', $language, $remove_unsupported_chars);

                    static::assertSame('<ab>', $result, "$name ($language)");
                }
            }
        }

        static::assertSame('ae中', ASCII::to_ascii("ä\xFF中", ASCII::GERMAN_LANGUAGE_CODE, false));
        static::assertSame('', ASCII::to_ascii("\xC0\xBC\xE0\x80\xAF\xC0\x80"));
    }

    /**
     * If PCRE fails (here: "pcre.recursion_limit" = 1 without JIT, where even "/[\x80-\xFF]/" fails), the ASCII
     * fast paths must not take the failure for "no non-ASCII byte" and return the input unchanged: the result is ""
     * (or, if the limit is not hit, the converted string), never malformed UTF-8, and is_ascii() is false.
     *
     * INFO: a separate process, because a pattern that was already compiled (with JIT) ignores the limit. The results
     *       are checked after the limits are restored, because PHPUnit itself uses PCRE.
     *
     * @runInSeparateProcess
     *
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
    public function testNoMalformedBytesAreReturnedIfPcreFails(): void
    {
        $inputs = ["ab\xFF", 'Düsseldorf' . "\xE2\x82", \str_repeat('a', 100) . "\xC0\xBC"];
        $results = [];

        $jit = (string) \ini_get('pcre.jit');
        $limit = (string) \ini_get('pcre.recursion_limit');
        \ini_set('pcre.jit', '0');
        \ini_set('pcre.recursion_limit', '1');

        try {
            foreach ($inputs as $input) {
                $results[] = [$input, 'is_ascii', ASCII::is_ascii($input)];
                $results[] = [$input, 'to_ascii', ASCII::to_ascii($input, ASCII::GERMAN_LANGUAGE_CODE)];
                $results[] = [$input, 'to_ascii (keep)', ASCII::to_ascii($input, ASCII::GERMAN_LANGUAGE_CODE, false)];
                $results[] = [$input, 'to_transliterate', ASCII::to_transliterate($input)];
                $results[] = [$input, 'to_slugify', ASCII::to_slugify($input)];
                $results[] = [$input, 'to_filename', ASCII::to_filename($input)];
            }
        } finally {
            \ini_set('pcre.jit', $jit);
            \ini_set('pcre.recursion_limit', $limit);
        }

        foreach ($results as [$input, $method, $result]) {
            $message = $method . '(' . \bin2hex($input) . ')';

            if ($method === 'is_ascii') {
                static::assertFalse($result, $message);

                continue;
            }

            static::assertIsString($result, $message);
            static::assertNotSame($input, $result, $message);
            static::assertSame(1, \preg_match('//u', $result), $message);
        }
    }
}
