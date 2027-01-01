<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * @internal
 */
final class AsciiTest extends \PHPUnit\Framework\TestCase
{
    private const TIMEOUT_SECONDS = 1;

    public function testToAsciiRemap(): void
    {
        static::assertSame(['testi' . \chr(128) . 'g', 'testing'], ASCII::to_ascii_remap('testiñg', 'testing'));
    }

    public function testToAsciiRemapAssignsDistinctBytesPerUniqueMultibyteCharacter(): void
    {
        static::assertSame(
            ['a' . \chr(128) . \chr(129) . \chr(128), \chr(129) . \chr(128) . 'a'],
            ASCII::to_ascii_remap('añ😀ñ', '😀ña')
        );
    }

    public function testUtf8(): void
    {
        $str = 'testiñg';
        static::assertFalse(ASCII::is_ascii($str));
    }

    public function testAscii(): void
    {
        $str = 'testing';
        static::assertTrue(ASCII::is_ascii($str));
    }

    public function testInvalidChar(): void
    {
        $str = "tes\xe9ting";
        static::assertFalse(ASCII::is_ascii($str));
    }

    public function testEmptyStr(): void
    {
        $str = '';
        static::assertTrue(ASCII::is_ascii($str));
    }

    public function testNewLine(): void
    {
        $str = "a\nb\nc";
        static::assertTrue(ASCII::is_ascii($str));
    }

    public function testTab(): void
    {
        $str = "a\tb\tc";
        static::assertTrue(ASCII::is_ascii($str));
    }

    public function testUtf8ToAscii(): void
    {
        $str = 'testiñg';
        static::assertSame('testing', ASCII::to_ascii($str));
    }

    public function testAsciiToAscii(): void
    {
        $str = 'testing';
        static::assertSame('testing', ASCII::to_ascii($str));
    }

    public function testToAsciiEmptyLanguage(): void
    {
        $testsStrict = [
            ' '                                        => ' ',
            ''                                         => '',
            'أبز'                                      => 'abz',
            "\xe2\x80\x99"                             => '\'',
            'Ɓtest'                                    => 'Btest',
            '  -ABC-中文空白-  '                           => '  -ABC-Zhong Wen Kong Bai -  ',
            "      - abc- \xc2\x87"                    => '      - abc- ++',
            'STRAẞE'                                   => 'STRASSE',
            'abc'                                      => 'abc',
            'deja vu'                                  => 'deja vu',
            'déjà vu'                                  => 'deja vu',
            'déjà σσς iıii'                            => 'deja sss iiii',
            "test\x80-\xBFöäü"                         => 'test-oau',
            'Internationalizaetion'                    => 'Internationalizaetion',
            "中 - &#20013; - %&? - \xc2\x80"            => 'Zhong  - &#20013; - %&? - EUR',
            'Un été brûlant sur la côte'               => 'Un ete brulant sur la cote',
            'Αυτή είναι μια δοκιμή'                    => 'Afti einai mia dokimi',
            'أحبك'                                     => 'ahbk',
            'キャンパス'                                    => 'kiyanpasu',
            'биологическом'                            => 'biologiceskom',
            '정, 병호'                                    => 'jeong, byeongho',
            'ますだ, よしひこ'                                => 'masuda, yoshihiko',
            'मोनिच'                                    => 'monicha',
            'क्षȸ'                                     => 'kshadb',
            'أحبك 😀'                                   => 'ahbk ',
            'ذرزسشصضطظعغػؼؽؾؿ 5.99€'                   => 'thrzsshsdtthaagh 5.99EUR',
            'ذرزسشصضطظعغػؼؽؾؿ £5.99'                   => 'thrzsshsdtthaagh PS5.99',
            '׆אבגדהוזחטיךכלםמן $5.99'                  => 'nAbgdhvzKHtykklmmn $5.99',
            '日一国会人年大十二本中長出三同 ¥5990'                    => 'Ri Yi Guo Hui Ren Nian Da Shi Er Ben Zhong Chang Chu San Tong  YEN5990',
            '5.99€ 日一国会人年大十 $5.99'                     => '5.99EUR Ri Yi Guo Hui Ren Nian Da Shi  $5.99',
            'בגדה@ضطظعغػ.com'                          => 'bgdh@dtthaagh.com',
            '年大十@ضطظعغػ'                               => 'Nian Da Shi @dtthaagh',
            'בגדה & 年大十'                               => 'bgdh & Nian Da Shi ',
            '国&ם at ضطظعغػ.הוז'                        => 'Guo &m at dtthaagh.hvz',
            'my username is @בגדה'                     => 'my username is @bgdh',
            'The review gave 5* to ظعغػ'               => 'The review gave 5* to thaagh',
            'use 年大十@ضطظعغػ.הוז to get a 10% discount' => 'use Nian Da Shi @dtthaagh.hvz to get a 10% discount',
            '日 = הط^2'                                 => 'Ri  = ht^2',
            'ךכלם 国会 غػؼؽ 9.81 m/s2'                   => 'kklm Guo Hui  gh 9.81 m/s2',
            'The #会 comment at @בגדה = 10% of *&*'     => 'The #Hui  comment at @bgdh = 10% of *&*',
            '∀ i ∈ ℕ'                                  => ' i  N',
            '👍 💩 😄 ❤ 👍 💩 😄 ❤أحبك'                      => '       ahbk',
            'আমি'                                      => 'ami',
        ];

        foreach ($testsStrict as $before => $after) {
            static::assertSame($after, ASCII::to_ascii($before, ''), 'tested: ' . $before);
        }
    }

    public function testToAscii(): void
    {
        $testsStrict = [
            ' '                                        => ' ',
            ''                                         => '',
            'أبز'                                      => 'abz',
            "\xe2\x80\x99"                             => '\'',
            'Ɓtest'                                    => 'Btest',
            '  -ABC-中文空白-  '                           => '  -ABC--  ',
            "      - abc- \xc2\x87"                    => '      - abc- ',
            'STRAẞE'                                   => 'STRASSE',
            'abc'                                      => 'abc',
            'deja vu'                                  => 'deja vu',
            'déjà vu'                                  => 'deja vu',
            'déjà σσς iıii'                            => 'deja sss iiii',
            "test\x80-\xBFöäü"                         => 'test-oau',
            'Internationalizaetion'                    => 'Internationalizaetion',
            "中 - &#20013; - %&? - \xc2\x80"            => ' - &#20013; - %&? - ',
            'Un été brûlant sur la côte'               => 'Un ete brulant sur la cote',
            'Αυτή είναι μια δοκιμή'                    => 'Afti einai mia dokimi',
            'أحبك'                                     => 'ahbk',
            'キャンパス'                                    => '',
            'биологическом'                            => 'biologiceskom',
            '정, 병호'                                    => ', ',
            'ますだ, よしひこ'                                => ', ',
            'मोनिच'                                    => 'monicha',
            'क्षȸ'                                     => 'kshadb',
            'أحبك 😀'                                   => 'ahbk ',
            'ذرزسشصضطظعغػؼؽؾؿ 5.99€'                   => 'thrzsshsdtthaagh 5.99EUR',
            'ذرزسشصضطظعغػؼؽؾؿ £5.99'                   => 'thrzsshsdtthaagh PS5.99',
            '׆אבגדהוזחטיךכלםמן $5.99'                  => ' $5.99',
            '日一国会人年大十二本中長出三同 ¥5990'                    => ' YEN5990',
            '5.99€ 日一国会人年大十 $5.99'                     => '5.99EUR  $5.99',
            'בגדה@ضطظعغػ.com'                          => '@dtthaagh.com',
            '年大十@ضطظعغػ'                               => '@dtthaagh',
            'בגדה & 年大十'                               => ' & ',
            '国&ם at ضطظعغػ.הוז'                        => '& at dtthaagh.',
            'my username is @בגדה'                     => 'my username is @',
            'The review gave 5* to ظعغػ'               => 'The review gave 5* to thaagh',
            'use 年大十@ضطظعغػ.הוז to get a 10% discount' => 'use @dtthaagh. to get a 10% discount',
            '日 = הط^2'                                 => ' = t^2',
            'ךכלם 国会 غػؼؽ 9.81 m/s2'                   => '  gh 9.81 m/s2',
            'The #会 comment at @בגדה = 10% of *&*'     => 'The # comment at @ = 10% of *&*',
            '∀ i ∈ ℕ'                                  => ' i  N',
            '👍 💩 😄 ❤ 👍 💩 😄 ❤أحبك'                      => '       ahbk',
            'আমি   '                                   => 'ami   ',
        ];

        foreach ($testsStrict as $before => $after) {
            static::assertSame($after, ASCII::to_ascii($before, 'en', true), 'tested: ' . $before);
        }
    }

    public function testToAsciiHandlesMixedAsciiAndNonAsciiMapKeysAcrossLengthBuckets(): void
    {
        $short = \str_repeat('A̧', 10);
        $medium = \str_repeat('A̧', 30);

        static::assertSame(\str_repeat('A', 10), ASCII::to_ascii($short, '', false), 'tested: short mixed key');
        static::assertSame(\str_repeat('A', 30), ASCII::to_ascii($medium, '', false), 'tested: medium mixed key');
    }

    public function testToAsciiHandlesAdditionalMixedAsciiAndNonAsciiMapKeysAtLengthBoundary(): void
    {
        $cases = [
            '63-byte grave-accent C key' => [
                'input' => \str_repeat('C̀', 21),
                'expected' => \str_repeat('C', 21),
            ],
            '66-byte diaeresis c key' => [
                'input' => \str_repeat('c̈', 22),
                'expected' => \str_repeat('c', 22),
            ],
            '63-byte dot-above U key' => [
                'input' => \str_repeat('U̇', 21),
                'expected' => \str_repeat('U', 21),
            ],
            '66-byte cedilla u key' => [
                'input' => \str_repeat('u̧', 22),
                'expected' => \str_repeat('u', 22),
            ],
        ];

        foreach ($cases as $label => $case) {
            for ($pass = 1; $pass <= 2; ++$pass) {
                static::assertSame(
                    $case['expected'],
                    ASCII::to_ascii($case['input'], '', false),
                    $label . ' pass ' . $pass
                );
            }
        }
    }

    public function testToAsciiShortcutBranchesStayCorrectAcrossRepeatedCalls(): void
    {
        $cases = [
            'pure printable ASCII fast path' => [
                'arguments' => ['Plain ASCII text 123 test', 'en', true],
                'expected' => 'Plain ASCII text 123 test',
            ],
            'secondary 7-bit path without cleanup' => [
                'arguments' => ["a\n\tb\rc", 'en', false],
                'expected' => "a\n\tb\rc",
            ],
            'secondary 7-bit path with cleanup' => [
                'arguments' => ["a\n\tb\rc", 'en', true],
                'expected' => 'a  b c',
            ],
            'short single-char replacement path' => [
                'arguments' => ['Düsseldorf', 'de', true],
                'expected' => 'Duesseldorf',
            ],
            'short filtered-map path' => [
                'arguments' => ['déjà σσς iıii', 'en', true],
                'expected' => 'deja sss iiii',
            ],
            'invalid UTF-8 fallback path' => [
                'arguments' => ["a\xC0\xAFb", 'en', true],
                'expected' => 'ab',
            ],
            'english transliteration shortcut for non-latin input' => [
                'arguments' => ['中文空白測試', 'en', true, false, true],
                'expected' => 'Zhong Wen Kong Bai Ce Shi ',
            ],
        ];

        foreach ($cases as $label => $scenario) {
            for ($pass = 1; $pass <= 2; ++$pass) {
                static::assertSame(
                    $scenario['expected'],
                    \call_user_func_array([ASCII::class, 'to_ascii'], $scenario['arguments']),
                    $label . ' pass ' . $pass
                );
            }
        }
    }

    public function testToAsciiLongSevenBitOnlyPathStaysCorrectAcrossRepeatedCalls(): void
    {
        $input = \str_repeat("a\n\tb\rc\x7F", 20);

        static::assertSame($input, ASCII::to_ascii($input, 'en', false), 'without cleanup');
        static::assertSame($input, ASCII::to_ascii($input, 'en', false), 'without cleanup warm');

        static::assertSame(\str_repeat('a  b c', 20), ASCII::to_ascii($input, 'en', true), 'with cleanup');
        static::assertSame(\str_repeat('a  b c', 20), ASCII::to_ascii($input, 'en', true), 'with cleanup warm');
    }
    
    public function testToAsciiLongDefaultPathDropsDegreeSymbolAcrossRepeatedCalls(): void
    {
        $input = 'Webinaire des transitions n°34 - Agir et mobiliser pour la biodiversité dans son entreprise';
        $expected = 'Webinaire des transitions n34 - Agir et mobiliser pour la biodiversite dans son entreprise';

        // Warm the transliteration and extra-symbol paths first to ensure they do
        // not leak degree-sign expansion into the default cleanup-only path.
        static::assertSame(
            'Webinaire des transitions ndeg34 - Agir et mobiliser pour la biodiversite dans son entreprise',
            ASCII::to_ascii($input, 'en', true, false, true),
            'transliteration warmup'
        );
        static::assertSame('20 Celsius ', ASCII::to_ascii('20°C', 'temperature', false, true), 'extra-symbol warmup');

        static::assertSame($expected, ASCII::to_ascii($input, 'en'), 'with cleanup');
        static::assertSame($expected, ASCII::to_ascii($input, 'en'), 'with cleanup warm');
    }

    public function testToAsciiLongEnglishTransliterationShortcutStaysCorrectAcrossRepeatedCalls(): void
    {
        $input = \str_repeat('中文空白測試 ', 8);
        $expected = \str_repeat('Zhong Wen Kong Bai Ce Shi  ', 8);

        static::assertSame($expected, ASCII::to_ascii($input, 'en', true, false, true), 'cold');
        static::assertSame($expected, ASCII::to_ascii($input, 'en', true, false, true), 'warm');
    }

    public function testToAsciiLongTransliterationExpandsDegreeSymbolAcrossRepeatedCalls(): void
    {
        // Regression test for https://github.com/voku/portable-ascii/issues/135
        // The transliteration-enabled path should keep expanding "°" to "deg"
        // regardless of the order in which other long-string paths were warmed.
        $input = 'Webinaire des transitions n°34 - Agir et mobiliser pour la biodiversité dans son entreprise';
        $expected = 'Webinaire des transitions ndeg34 - Agir et mobiliser pour la biodiversite dans son entreprise';

        static::assertSame(
            'Webinaire des transitions n34 - Agir et mobiliser pour la biodiversite dans son entreprise',
            ASCII::to_ascii($input, 'en'),
            'default-path warmup'
        );

        static::assertSame($expected, ASCII::to_ascii($input, 'en', true, false, true), 'first transliteration call');
        static::assertSame($expected, ASCII::to_ascii($input, 'en', true, false, true), 'second transliteration call (warm)');
    }

    public function testToAsciiLongRetentionPathKeepsDegreeSymbolAcrossRepeatedCalls(): void
    {
        $input = 'Webinaire des transitions n°34 - Agir et mobiliser pour la biodiversité dans son entreprise';
        $expected = 'Webinaire des transitions n°34 - Agir et mobiliser pour la biodiversite dans son entreprise';

        static::assertSame(
            'Webinaire des transitions ndeg34 - Agir et mobiliser pour la biodiversite dans son entreprise',
            ASCII::to_ascii($input, 'en', true, false, true),
            'transliteration warmup'
        );

        static::assertSame($expected, ASCII::to_ascii($input, 'en', false), 'first retention call');
        static::assertSame($expected, ASCII::to_ascii($input, 'en', false), 'second retention call (warm)');
    }

    public function testToAsciiUsesLanguageSpecificMultiCharacterMappings(): void
    {
        static::assertSame('EF', ASCII::to_ascii('ΕΥ', 'el', false), 'cold');
        static::assertSame('EF', ASCII::to_ascii('ΕΥ', 'el', false), 'warm');
    }

    public function testToAsciiUsesFiveCodepointLanguageSpecificMappings(): void
    {
        static::assertSame('nub', ASCII::to_ascii('န်ုပ်', 'my', false), 'cold');
        static::assertSame('nub', ASCII::to_ascii('န်ုပ်', 'my', false), 'warm');
    }

    public function testRemoveInvisibleCharactersHandlesCleanStrings(): void
    {
        $this->assertRemoveInvisibleCharactersSame('already clean', 'already clean');
    }

    public function testRemoveInvisibleCharactersHandlesReplacementMatchingPattern(): void
    {
        $this->assertRemoveInvisibleCharactersSame("\0a", "\0a", false, "\0");
        $this->assertRemoveInvisibleCharactersSame('%00a', '%00a', true, '%00');
    }

    public function testRemoveInvisibleCharacters(): void
    {
        $testArray = [
            "κόσ\0με"                                                                          => 'κόσμε',
            "Κόσμε\x20"                                                                        => 'Κόσμε ',
            "öäü-κόσμ\x0εκόσμε-äöü"                                                            => 'öäü-κόσμεκόσμε-äöü',
            'öäü-κόσμεκόσμε-äöüöäü-κόσμεκόσμε-äöü'                                             => 'öäü-κόσμεκόσμε-äöüöäü-κόσμεκόσμε-äöü',
            'äöüäöüäöü-κόσμεκόσμεäöüäöüäöü-Κόσμεκόσμεäöüäöüäöü-κόσμεκόσμεäöüäöüäöü-κόσμεκόσμε' => 'äöüäöüäöü-κόσμεκόσμεäöüäöüäöü-Κόσμεκόσμεäöüäöüäöü-κόσμεκόσμεäöüäöüäöü-κόσμεκόσμε',
            '  '                                                                               => '  ',
            ''                                                                                 => '',
        ];

        foreach ($testArray as $before => $after) {
            $this->assertRemoveInvisibleCharactersSame($after, $before, false, '', true, 'error by ' . $before);
            $this->assertRemoveInvisibleCharactersSame($after, $before, true, '', true, 'error by ' . $before);
            $this->assertRemoveInvisibleCharactersSame($after, $before, false, '', false, 'error by ' . $before);
        }

        $this->assertRemoveInvisibleCharactersSame('äöüäöüäöü-κόσμεκόσμεäöüäöüäöü κόσμεκόσμεäöüäöüäöü-κόσμεκόσμε', "äöüäöüäöü-κόσμεκόσμεäöüäöüäöü\xe1\x9a\x80κόσμεκόσμεäöüäöüäöü-κόσμεκόσμε");

        $this->assertRemoveInvisibleCharactersSame('%*ł€! ‎| | ', '%*ł€! ‎| | ');
        $this->assertRemoveInvisibleCharactersSame('%*ł€! |' . "\n|\t " . "\t", '%*ł€! ‎| | ' . "\t", false, '', false);

        $this->assertRemoveInvisibleCharactersSame('κόσ?με 	%00 | tes%20öäü%20\u00edtest', "κόσ\0με 	%00 | tes%20öäü%20\u00edtest", false, '?');
        $this->assertRemoveInvisibleCharactersSame('κόσμε 	 | tes%20öäü%20\u00edtest', "κόσ\0με 	%00 | tes%20öäü%20\u00edtest", true, '');
        static::assertSame('%00foo', ASCII::remove_invisible_characters('%00foo'));
        static::assertSame('foo', ASCII::remove_invisible_characters('%00foo', true));

        // documented limits: url-encoded tab / newline / carriage return stay ...
        static::assertSame('a%09b%0Ac%0Dd', ASCII::remove_invisible_characters('a%09b%0Ac%0Dd', true));
        // ... and only the strict mode removes C1 controls and format characters
        foreach (["\u{0080}", "\u{200B}", "\u{200D}", "\u{FEFF}", "\u{00AD}"] as $char) {
            static::assertSame('a' . $char . 'b', ASCII::remove_invisible_characters('a' . $char . 'b'));
            static::assertSame('ab', \str_replace(' ', '', ASCII::remove_invisible_characters('a' . $char . 'b', false, '', false)));
        }
    }

    private function assertRemoveInvisibleCharactersSame(
        string $expected,
        string $input,
        bool $urlEncoded = false,
        string $replacement = '',
        bool $keepBasicControlCharacters = true,
        string $message = ''
    ): void {
        if ($this->isPcntlAvailable()) {
            \pcntl_async_signals(true);
            \pcntl_signal(\SIGALRM, static function (): void {
                throw new \RuntimeException('ASCII::remove_invisible_characters() timed out.');
            });
            \pcntl_alarm(self::TIMEOUT_SECONDS);
        }

        try {
            static::assertSame(
                $expected,
                ASCII::remove_invisible_characters($input, $urlEncoded, $replacement, $keepBasicControlCharacters),
                $message
            );
        } finally {
            if ($this->isPcntlAvailable()) {
                \pcntl_alarm(0);
                \pcntl_async_signals(false);
            }
        }
    }

    private function invokeToAsciiReplace(
        string $str,
        string $language,
        bool $replaceExtraSymbols,
        bool $replaceSingleCharsOnly,
        ?bool &$isValidUtf8
    ): string {
        $reflection = new \ReflectionClass(ASCII::class);
        $method = $reflection->getMethod('to_ascii_replace');
        self::makeAccessible($method);

        return $method->invokeArgs(null, [$str, $language, $replaceExtraSymbols, $replaceSingleCharsOnly, &$isValidUtf8]);
    }

    private function isPcntlAvailable(): bool
    {
        return \function_exists('pcntl_async_signals')
            && \function_exists('pcntl_alarm')
            && \function_exists('pcntl_signal');
    }

    public function testGetSupportedLanguages(): void
    {
        $languages = ASCII::getAllLanguages();

        static::assertArrayHasKey('german', $languages, \print_r($languages, true));
        static::assertSame('de', $languages['german']);
        static::assertArrayHasKey('extra_latin_chars_language_code', $languages, \print_r($languages, true));
        static::assertSame('latin', $languages['extra_latin_chars_language_code']);

        $languages = ASCII::getAllLanguages();
        static::assertSame('de', $languages['german']);
        static::assertSame('latin', $languages['extra_latin_chars_language_code']);

        // only the "*_LANGUAGE_CODE" constants, not the private helper constants
        static::assertArrayNotHasKey('regex_printable_ascii', $languages);
        static::assertArrayNotHasKey('unknown_transliteration_markers', $languages);
        static::assertArrayNotHasKey('utf8_multibyte_sequence_rx', $languages);
        static::assertContainsOnly('string', $languages);

        $reflection = new \ReflectionClass(ASCII::class);
        $codes = \array_filter(
            $reflection->getConstants(),
            static function (string $name): bool {
                return \substr($name, -14) === '_LANGUAGE_CODE';
            },
            \ARRAY_FILTER_USE_KEY
        );
        static::assertSame(\array_values($codes), \array_values($languages));
    }

    public function testInvalidCharToAscii(): void
    {
        $str = "tes\xe9ting";
        static::assertSame('testing', ASCII::to_transliterate($str));

        // ---

        $str = "tes\xe9ting";
        static::assertSame('testing', ASCII::to_ascii($str));
    }

    public function testMalformedUtf8ToAsciiViaTransliteration(): void
    {
        static::assertSame('', ASCII::to_ascii("\xC0\xAF", 'en', true, false, true));
        static::assertSame('', ASCII::to_ascii("\xED\xA0\x80", 'en', true, false, true));
    }

    /**
     * Overlong sequences and UTF-16 surrogate halves must never be decoded into
     * ASCII characters by to_transliterate() (or to_ascii() when transliteration
     * is used). The raw-byte regex UTF8_MULTIBYTE_SEQUENCE_RX now uses the same
     * strict grammar as clean(), so these sequences are never matched and therefore
     * cannot be fed to the ordinal arithmetic that would otherwise convert them into
     * their ASCII equivalents (e.g. "\xC0\xAF" → "/").
     */
    public function testOverlongAndSurrogateSequencesAreNotDecodedToAscii(): void
    {
        // --- 2-byte overlong sequences (C0/C1 lead bytes) ---
        // "\xC0\xAF" would decode to U+002F = "/" via (0xC0-0xC0)*64+(0xAF-0x80) without the fix
        static::assertSame('', ASCII::to_transliterate("\xC0\xAF", null, false));
        static::assertSame('', ASCII::to_transliterate("\xC1\x81", null, false));
        // must not silently become "/" with an unknown fallback either
        static::assertNotSame('/', ASCII::to_transliterate("\xC0\xAF", '?', false));

        // --- 3-byte overlong sequences (E0 + 80–9F …) ---
        static::assertSame('', ASCII::to_transliterate("\xE0\x80\xAF", null, false));
        static::assertSame('', ASCII::to_transliterate("\xE0\x9F\xBF", null, false));
        static::assertNotSame('/', ASCII::to_transliterate("\xE0\x80\xAF", '?', false));

        // --- 4-byte overlong sequences (F0 + 80–8F …) ---
        static::assertSame('', ASCII::to_transliterate("\xF0\x80\x80\x80", null, false));
        static::assertSame('', ASCII::to_transliterate("\xF0\x8F\xBF\xBF", null, false));

        // --- UTF-16 surrogate halves (ED A0–BF …) ---
        static::assertSame('', ASCII::to_transliterate("\xED\xA0\x80", null, false)); // U+D800
        static::assertSame('', ASCII::to_transliterate("\xED\xBF\xBF", null, false)); // U+DFFF

        // --- Code points above U+10FFFF ---
        static::assertSame('', ASCII::to_transliterate("\xF4\x90\x80\x80", null, false));

        // --- Mixed: invalid bytes embedded in otherwise valid ASCII ---
        static::assertSame('hello world', ASCII::to_transliterate("hello\xC0\xAF world", null, false));
        static::assertSame('hello world', ASCII::to_transliterate("hello\xE0\x80\xAF world", null, false));

        // --- Sanity: valid sequences still transliterate correctly ---
        static::assertSame('deja vu', ASCII::to_transliterate('déjà vu', null, false));
        static::assertSame('/', ASCII::to_transliterate('/', null, false));
    }

    public function testEmptyStrToAscii(): void
    {
        $str = '';
        static::assertSame('', ASCII::to_ascii($str));
    }

    public function testNulAndNon7Bit(): void
    {
        $str = "a\x00ñ\x00c";
        static::assertSame('anc', ASCII::to_ascii($str));
    }

    public function testNul(): void
    {
        $str = "a\x00b\x00c";
        static::assertSame('abc', ASCII::to_ascii($str));
    }

    public function testNewLineToAscii(): void
    {
        $str = "a\nb\nc";
        static::assertSame("a\nb\nc", ASCII::to_transliterate($str));

        // ---

        $str = "\xc2\x92\x00\n\x01\n\x7f\xe2\x80\x99";
        static::assertSame("'\n\n'", ASCII::to_transliterate($str));

        // ---

        $str = "a\nb\nc";
        static::assertSame("a\nb\nc", ASCII::to_ascii($str, 'en', false));

        // ---

        $str = "a\nb\nc";
        static::assertSame('a b c', ASCII::to_ascii($str, 'en', true));

        // ---

        $str = 'ä-ö-ü';
        static::assertSame('ae-oe-ue', ASCII::to_ascii($str, 'de', true));
    }

    public function testTabToAscii(): void
    {
        $str = "a\tb\tc";
        static::assertSame("a\tb\tc", ASCII::to_transliterate($str));

        // ---

        $str = "a\tb\tc";
        static::assertSame("a\tb\tc", ASCII::to_ascii($str, 'en', false));

        // ---

        $str = "a\tb\tc";
        static::assertSame('a b c', ASCII::to_ascii($str, 'en', true));
    }

    public function testToAsciiSingleCharOnlyUsesExpectedMappings(): void
    {
        static::assertSame('Ayti einai mia dokimi ', ASCII::to_ascii('Αυτή είναι μια δοκιμή ', 'el', true, false, false, true));
        static::assertSame('ttyniungyth ', ASCII::to_ascii('တတျနိုငျသ ', 'my', true, false, false, true));
    }

    /**
     * When language='' or 'en', to_ascii() merges ALL language replacement maps,
     * which includes Myanmar (my, maxKey=5) and Bengali (bn, maxKey=5).  The old code
     * used a per-language maxKeyLength lookup (0 for 'en' and '')
     * and only bumped that value to 2 — causing the 3/4/5-char replacement loops to be
     * skipped entirely, so multi-character Myanmar/Bengali ligatures were transliterated
     * character-by-character and produced wrong output instead of the correct merged-map
     * replacement.
     *
     * Expected fix: when the requested language causes the full merged map to be used
     * (language='' or 'en'), maxKeyLength should reflect the true maximum key length
     * present in that merged map (5).
     */
    public function testMergedLanguageMapUsesCorrectMaxKeyLength(): void
    {
        // Myanmar 4-char ligature "ောင်" (e180b1 e180ac e18084 e180ba) => "aung"
        // With language='my' this works.  With 'en' or '' the merged map still
        // contains the key, but the maxKeyLength gate previously prevented it.
        static::assertSame(
            'aung',
            ASCII::to_ascii('ောင်', 'en', false),
            'Myanmar 4-char key must be found when language=en uses merged map'
        );
        static::assertSame(
            'aung',
            ASCII::to_ascii('ောင်', '', false),
            'Myanmar 4-char key must be found when language="" uses merged map'
        );

        // Myanmar 5-char ligature "န်ုပ်" => "nub"
        static::assertSame(
            'nub',
            ASCII::to_ascii('န်ုပ်', 'en', false),
            'Myanmar 5-char key must be found when language=en uses merged map'
        );
        static::assertSame(
            'nub',
            ASCII::to_ascii('န်ုပ်', '', false),
            'Myanmar 5-char key must be found when language="" uses merged map'
        );

        // Bengali 3-char ligature "ভ্ল" => "vl"
        static::assertSame(
            'vl',
            ASCII::to_ascii('ভ্ল', 'en', false),
            'Bengali 3-char key must be found when language=en uses merged map'
        );
        static::assertSame(
            'vl',
            ASCII::to_ascii('ভ্ল', '', false),
            'Bengali 3-char key must be found when language="" uses merged map'
        );
    }

    /**
     * The extra-symbols replacement map (replace_extra_symbols=true) contains keys
     * up to 3 characters long (e.g. temperature units: "°De" => " Delisle ",
     * "°Re" => " Reaumur ", "°Ro" => " Romer ").
     *
     * The old code bumped maxKeyLength to at most 2 when replace_extra_symbols=true,
     * so 3-character extra-symbol keys were silently skipped and the string was
     * processed character-by-character instead, yielding "degDe" instead of
     * " Delisle ".
     *
     * Expected fix: when replace_extra_symbols=true, maxKeyLength must be at least 3
     * to accommodate the longest extra-symbol keys.
     */
    public function testExtraSymbolsThreeCharKeysAreReplaced(): void
    {
        // "°De" (U+00B0 + "De") is a 3-char key in the temperature extras map.
        static::assertSame(
            '350 Delisle ',
            ASCII::to_ascii('350°De', 'temperature', false, true),
            '3-char extra-symbol key °De must be replaced when replace_extra_symbols=true'
        );
        static::assertSame(
            '100 Reaumur ',
            ASCII::to_ascii('100°Re', 'temperature', false, true),
            '3-char extra-symbol key °Re must be replaced when replace_extra_symbols=true'
        );
        static::assertSame(
            '0 Romer ',
            ASCII::to_ascii('0°Ro', 'temperature', false, true),
            '3-char extra-symbol key °Ro must be replaced when replace_extra_symbols=true'
        );

        // Sanity: 2-char extra-symbol keys should still work as before.
        static::assertSame(
            '20 Celsius ',
            ASCII::to_ascii('20°C', 'temperature', false, true),
            '2-char extra-symbol key °C must still be replaced'
        );
        static::assertSame(
            '98 Fahrenheit ',
            ASCII::to_ascii('98°F', 'temperature', false, true),
            '2-char extra-symbol key °F must still be replaced'
        );
    }

    /**
     * ASCII::clean() must strip every byte-sequence that is not valid UTF-8
     * per RFC 3629, while preserving sequences that are valid.
     *
     * Categories covered:
     *  - C0/C1 overlong double-byte: security classic (e.g. C0 AF → "/" bypass)
     *  - E0 80..9F overlong triple-byte: known attack vector against BMP chars
     *  - ED A0..BF UTF-16 surrogates: can crash JSON parsers / PCRE
     *  - F0 80..8F overlong quad-byte
     *  - F5–F7 completely outside Unicode range
     *  - Valid sequences must survive unchanged (regression guard)
     *  - Mixed strings: invalid bytes removed, valid bytes kept
     *
     * @dataProvider provideInvalidUtf8Sequences
     */
    public function testCleanRemovesInvalidUtf8Sequences(string $input, string $expected): void
    {
        static::assertSame($expected, ASCII::clean($input));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideInvalidUtf8Sequences(): array
    {
        return [
            // --- Overlong double-byte (C0/C1 are never valid lead bytes) ---
            'overlong C0 80 (overlong U+0000)' => ["\xC0\x80", ''],
            'overlong C1 BF (overlong U+007F)' => ["\xC1\xBF", ''],

            // --- Overlong triple-byte via E0 (second byte must be A0..BF) ---
            'overlong E0 80 80 (overlong U+0000)' => ["\xE0\x80\x80", ''],
            'overlong E0 9F BF (overlong U+07FF)' => ["\xE0\x9F\xBF", ''],

            // --- UTF-16 surrogates via ED (second byte must be 80..9F) ---
            'surrogate ED A0 80 (U+D800)' => ["\xED\xA0\x80", ''],
            'surrogate ED BF BF (U+DFFF)' => ["\xED\xBF\xBF", ''],

            // --- Overlong quad-byte via F0 (second byte must be 90..BF) ---
            'overlong F0 80 80 80 (overlong U+0000)' => ["\xF0\x80\x80\x80", ''],
            'overlong F0 8F BF BF (overlong U+FFFF)' => ["\xF0\x8F\xBF\xBF", ''],

            // --- Out-of-range quad-byte: F5–F7 exceed U+10FFFF ---
            'out-of-range F5 80 80 80' => ["\xF5\x80\x80\x80", ''],
            'out-of-range F7 BF BF BF' => ["\xF7\xBF\xBF\xBF", ''],

            // --- Valid sequences must be preserved (regression guard) ---
            'valid ascii'                  => ['Hello', 'Hello'],
            'valid 2-byte U+00C4 (Ä)'      => ["\xC3\x84", "\xC3\x84"],
            'valid 3-byte U+20AC (€)'      => ["\xE2\x82\xAC", "\xE2\x82\xAC"],
            'valid 4-byte U+1F600 (😀)'    => ["\xF0\x9F\x98\x80", "\xF0\x9F\x98\x80"],
            'valid max codepoint U+10FFFF' => ["\xF4\x8F\xBF\xBF", "\xF4\x8F\xBF\xBF"],

            // --- Mixed strings: invalid bytes removed, valid bytes kept ---
            'mixed valid and overlong C0'     => ["Hello\xC0\x80World", 'HelloWorld'],
            'mixed valid and surrogate ED'    => ["\xED\xA0\x80Hallo", 'Hallo'],
            'mixed valid and out-of-range F5' => ["Test\xF5\x80\x80\x80End", 'TestEnd'],
        ];
    }

    public function testToSlugifyWithCustomSeparator(): void
    {
        // Test with underscore separator
        static::assertSame('hello_world', ASCII::to_slugify('Hello World', '_'));

        // Test with underscore and no lowercase (CamelCase)
        // 'CamelCase' -> 'Camel-Case' -> 'Camel_Case'
        static::assertSame('Camel_Case', ASCII::to_slugify('CamelCase', '_', 'en', [], false, false));
    }

    public function testToSlugifyWithSpecialCharsInSeparator(): void
    {
        // Test with separator that needs regex quoting (e.g. '.')
        static::assertSame('hello.world', ASCII::to_slugify('Hello World', '.'));
        static::assertSame('Camel.Case', ASCII::to_slugify('CamelCase', '.', 'en', [], false, false));
    }

    /**
     * The characters of a separator outside of ASCII are allowed, not each of their bytes.
     */
    public function testToSlugifyWithCharactersOutsideOfAsciiInSeparator(): void
    {
        static::assertSame('foo·bar·n·baz', ASCII::to_slugify('foo bär ŉ baz', '·'));
        static::assertSame('foo–Bar–n–baz', ASCII::to_slugify('foo Bär – ŉ baz', '–', 'en', [], false, false));
        // each byte of the separator was allowed: invalid UTF-8
        static::assertSame('n🇪0n', ASCII::to_slugify('🇩🇪0ŉ-ŉ', '🇪0'));
        static::assertSame('foo·bar', ASCII::to_slugify("foo\xFF bar\xC2", '·'));
    }

    /**
     * "$1" and "\1" in the separator are text.
     */
    public function testSeparatorIsNoBackReference(): void
    {
        static::assertSame('foo$1bar', ASCII::to_slugify('foo bar', '$1'));
        static::assertSame('foo\\1bar', ASCII::to_slugify('foo bar', '\\1'));
        static::assertSame('foo$1bar.txt', ASCII::to_filename('foo bar.txt', true, '$1'));
        static::assertSame('foo\\1bar.txt', ASCII::to_filename('foo bar.txt', false, '\\1'));
    }

    /**
     * Numbers work as keys of $replacements.
     */
    public function testToSlugifyWithNumbersAsReplacementKeys(): void
    {
        // PHP makes integers of the keys "1" and "2"
        static::assertSame('one-two', ASCII::to_slugify('1 2', '-', 'en', ['1' => 'one', '2' => 'two']));
        // one after the other, in the order of the array
        static::assertSame('c', ASCII::to_slugify('a', '-', 'en', ['a' => 'b', 'b' => 'c']));
    }

    /**
     * The same rules for the separator of slugs and filenames.
     */
    public function testToFilenameWithCharacterOutsideOfAsciiAsFallback(): void
    {
        static::assertSame('foo–br–baz–x.txt', ASCII::to_filename('foo bär – baz “x”.txt', false, '–'));

        // an invalid separator can not be used with "/u"
        static::assertSame("foo-\xB7-bar", ASCII::to_slugify('foo bar', "-\xB7-"));
        static::assertSame("foo-\xB7-bar", ASCII::to_filename('foo bar', true, "-\xB7-"));
        // an invalid string has to become valid for a separator outside of ASCII
        static::assertSame('fo·bar', ASCII::to_slugify("f\xE4o bar", '·', ASCII::ENGLISH_LANGUAGE_CODE, [], false, true, false));
        static::assertSame('fo·bar', ASCII::to_filename("f\xE4o bar", false, '·'));
        static::assertSame('foo–bar.txt', ASCII::to_filename("foo\xE4 bar.txt", false, '–'));
    }

    /**
     * Two dots are no character range in $fallback_char.
     */
    public function testToFilenameWithTwoDotsInTheFallback(): void
    {
        $warnings = [];
        \set_error_handler(static function (int $type, string $message) use (&$warnings): bool {
            $warnings[] = $message;

            return true;
        });

        try {
            static::assertSame('a..b..c', ASCII::to_filename(' a b c ', false, '..'));
            static::assertSame('a...b', ASCII::to_filename('...a b...', false, '...'));
            // only "a", "." and "z" are removed at both ends, not every letter from "a" to "z"
            static::assertSame('ba..zc', ASCII::to_filename('b c', false, 'a..z'));
            static::assertSame('fooz..abar', ASCII::to_filename('foo bar', false, 'z..a'));
            // valid ranges, so there was no warning, only a wrong result
            static::assertSame('a-..-b', ASCII::to_filename('.a b.', false, '-..-'));
            static::assertSame('foo...zbar', ASCII::to_filename('foo bar', false, '...z'));
        } finally {
            \restore_error_handler();
        }

        static::assertSame([], $warnings);
    }

    /**
     * A $fallback_char with more than one character is used as a whole.
     *
     * @dataProvider provideFallbacksWithMoreThanOneCharacter
     */
    public function testToFilenameWithMoreThanOneCharacterAsFallback(string $str, string $fallback, string $expected): void
    {
        static::assertSame($expected, ASCII::to_filename($str, false, $fallback));
        static::assertSame($expected, ASCII::to_filename($str, true, $fallback));
        // a second call changes nothing
        static::assertSame($expected, ASCII::to_filename($expected, false, $fallback));
    }

    public static function provideFallbacksWithMoreThanOneCharacter(): array
    {
        return [
            // the letters and digits of the name stay
            ['report 2020.pdf', '%20', 'report%202020.pdf'],
            ['Jahr 2020 Teil 2.pdf', '%20', 'Jahr%202020%20Teil%202.pdf'],
            ['x 20', '%20', 'x%2020'],
            ['20 x', '%20', '20%20x'],
            ['Tom and Dan', ' and ', 'Tom and Dan'],
            ['foo box', '_x_', 'foo_x_box'],
            // one fallback for whitespace and what is next to it
            ["a \t %20%% b", '%20', 'a%20b'],
            ['a%20%20b', '%20', 'a%20b'],
            ['x - y', '--', 'x--y'],
            ['a - b', ' - ', 'a - b'],
            // a sign of the fallback alone is part of the name
            ['my_file name.txt', '__', 'my_file__name.txt'],
            ['a%b.txt', '%20', 'a%b.txt'],
            ['a___b', '__', 'a__b'],
            // both ends
            [' %20%report%20 % ', '%20', 'report'],
            ['_-my file-_', '-_', 'my-_file'],
            ['__', '__', ''],
            // "$1" and "\1" are text
            ['foo 1', '$1', 'foo$11'],
            ['foo 1', '\\1', 'foo\\11'],
        ];
    }

    /**
     * The same for characters outside of ASCII.
     */
    public function testToFilenameWithMoreThanOneCharacterOutsideOfAsciiAsFallback(): void
    {
        static::assertSame('foo – br–baz', ASCII::to_filename("– foo \u{2003} bär–baz –", false, ' – '));
        static::assertSame('caféé·bar', ASCII::to_filename("café bar\xC3", false, 'é·'));
        static::assertSame('foo··bar', ASCII::to_filename('foo bar', false, '··'));
    }

    /**
     * Long names take milliseconds: if the time grew faster than the length, this test would take minutes.
     */
    public function testToFilenameWithLongNameAndMoreThanOneCharacterAsFallback(): void
    {
        foreach ([' ', '_', '%', '%2', '%20', '_ '] as $part) {
            $long = \str_repeat($part, \intdiv(200000, \strlen($part)));
            foreach (['%20', '__', '_%'] as $fallback) {
                $result = ASCII::to_filename('a' . $long . 'b', false, $fallback);
                static::assertSame('a', $result[0]);
                static::assertSame('b', \substr($result, -1));
            }
        }
        static::assertSame('a%20b', ASCII::to_filename('a' . \str_repeat(' ', 200000) . 'b', false, '%20'));
        static::assertSame('a', ASCII::to_filename('a' . \str_repeat('%', 200000), false, '%20'));
    }

    public function testToSlugifyEnglishDefaultDoesNotStartTransliteratingDroppedUnicode(): void
    {
        // Regression guard: a pure-ASCII fast path in to_slugify() must not
        // change the behavior for English inputs that still contain Unicode.
        static::assertSame('a', ASCII::to_slugify('A中'));
        static::assertSame('coxi', ASCII::to_slugify('ç😊中ö!xi'));
        static::assertSame('iaxzozc-ezssa-ups', ASCII::to_slugify("İäxzözC é🚀Жßà-ü£\n"));
    }

    public function testToSlugifyShortcutBranchesStayCorrectAcrossRepeatedCalls(): void
    {
        $cases = [
            'pure printable ASCII English shortcut' => [
                'arguments' => ['Using strings like foo bar'],
                'expected' => 'using-strings-like-foo-bar',
            ],
            'localized slugify path still goes through transliteration' => [
                'arguments' => ['Fußgängerübergänge in Düsseldorf Altstadt', '-', 'de'],
                'expected' => 'fussgaengeruebergaenge-in-duesseldorf-altstadt',
            ],
            'english unicode input still follows legacy dropping rules' => [
                'arguments' => ['A中'],
                'expected' => 'a',
            ],
        ];

        foreach ($cases as $label => $scenario) {
            for ($pass = 1; $pass <= 2; ++$pass) {
                static::assertSame(
                    $scenario['expected'],
                    \call_user_func_array([ASCII::class, 'to_slugify'], $scenario['arguments']),
                    $label . ' pass ' . $pass
                );
            }
        }
    }

    public function testToSlugifyWithTheDefaultSeparatorAsWithOtherSeparators(): void
    {
        // "-" takes a shorter path: the same output as another separator (in input without it)
        $inputs = [
            '', ' ', '-', '--', '_', ' - _ ', "\t\n\r\x0B\x0C", "'", " ' ", "'a'", " 'a' ", "a ' b", '-a-', '_a_', ' a ',
            '--a--b--', 'a - b', 'a_-_b', "a\tb\nc", 'Hello World!', 'Größere Äpfel über Straßen', "it's", 'C\'est la vie',
            '@home', 'a@b', 'CamelCaseWord', ' Leading and trailing ', '___', '1 - 2', 'Съешь ещё', '- ж -',
        ];
        foreach ($inputs as $input) {
            foreach ([true, false] as $lower) {
                static::assertSame(
                    \str_replace('~', '-', ASCII::to_slugify($input, '~', 'en', [], false, $lower)),
                    ASCII::to_slugify($input, '-', 'en', [], false, $lower),
                    \var_export([$input, $lower], true)
                );
            }
        }
        static::assertSame('its', ASCII::to_slugify(" it's "));
        static::assertSame('a-b', ASCII::to_slugify("\t-a_ _b- "));
    }

    public function testToSlugifyReplacesAtSignsWithSeparator(): void
    {
        static::assertSame('foo-bar', ASCII::to_slugify('foo@bar'));
        static::assertSame('foo_bar', ASCII::to_slugify('foo@bar', '_'));
        static::assertSame('zhong-wen', ASCII::to_slugify('中文', '-', 'en', [], false, true, true));
    }

    public function testToAsciiWithExtraSymbols(): void
    {
        // This uses the new to_ascii_replace logic
        $str = 'test © test';
        // Note: the map for '©' is ' (c) ', so with spaces around it in input, we get double spaces.
        // This is consistent with the mapping data.
        static::assertSame('test  (c)  test', ASCII::to_ascii($str, 'en', false, true));
    }

    public function testToAsciiWithExtraSymbolsAndCleanup(): void
    {
        $str = 'test © test';
        // Cleanup (remove_unsupported_chars=true) doesn't collapse spaces.
        static::assertSame('test  (c)  test', ASCII::to_ascii($str, 'en', true, true));
    }

    public function testToAsciiWithExtraSymbolsAndSingleCharsOnly(): void
    {
        $str = 'test © test';
        static::assertSame('test  (c)  test', ASCII::to_ascii($str, 'en', false, true, false, true));
    }

    public function testToSlugifyWithExtraSymbols(): void
    {
        $str = 'test © test';
        // to_slugify collapses multiple separators/spaces.
        static::assertSame('test-c-test', ASCII::to_slugify($str, '-', 'en', [], true));
    }

    public function testToTransliterateWithStrict(): void
    {
        // If intl is available, it should use it.
        $str = 'déjà vu';
        static::assertSame('deja vu', ASCII::to_transliterate($str, '?', true));
    }

    public function testToTransliterateWithUnknownNull(): void
    {
        // When unknown is null, it should keep the original character if it can't transliterate.
        // But for many emojis, it DOES have a transliteration (to empty string or space sometimes).
        // Let's find a character that is NOT in the maps.
        // U+10FFFF is likely not in any map.
        $str = "\xF4\x8F\xBF\xBF";
        // If it's valid UTF-8 but not in map, and unknown is null, it should be kept.
        static::assertSame($str, ASCII::to_transliterate($str, null, false));

        // If it's NOT valid UTF-8, it should be removed by clean() even if unknown is null.
        static::assertSame('', ASCII::to_transliterate("\xC0\xAF", null, false));
    }

    public function testCleanWithRemoveInvalidUtf8False(): void
    {
        $invalidUtf8 = "a\xC0\xAFb";
        // Default is true, so it's removed
        static::assertSame('ab', ASCII::clean($invalidUtf8));
        // If false, it should be kept (by the regex part that matches single bytes if they are not part of a valid sequence)
        static::assertSame($invalidUtf8, ASCII::clean($invalidUtf8, true, false, true, true, false));
    }

    public function testCleanRemovesInvisibleCharsByDefault(): void
    {
        static::assertSame('hello', ASCII::clean("\x01hello"));
        static::assertSame('hello', ASCII::clean("hell\x00o", true, false, true));
        static::assertSame("\x01hello", ASCII::clean("\x01hello", true, false, true, false));
    }

    public function testToAsciiRemapStillWorks(): void
    {
        static::assertSame(['testi' . \chr(128) . 'g', 'testing'], ASCII::to_ascii_remap('testiñg', 'testing'));
    }

    public function testToAsciiWithMalformedUtf8(): void
    {
        // Test how to_ascii handles malformed UTF-8 with its new fast paths
        $invalidUtf8 = "a\xC0\xAFb";
        // to_ascii calls clean() by default if it's not pure ASCII.
        // \xC0\xAF is not pure ASCII.
        static::assertSame('ab', ASCII::to_ascii($invalidUtf8));
    }

    public function testToAsciiReplaceMarksInvalidUtf8InShortPath(): void
    {
        $isValidUtf8 = null;
        $input = \str_repeat('a', 62) . "\xC0\xAF";

        static::assertSame($input, $this->invokeToAsciiReplace($input, 'en', false, false, $isValidUtf8));
        static::assertFalse($isValidUtf8);
    }

    public function testToAsciiExactly64ByteBoundaryStaysCorrect(): void
    {
        $input64 = \str_repeat('a', 62) . 'ñ';
        $input65 = \str_repeat('a', 63) . 'ñ';

        static::assertSame(\str_repeat('a', 62) . 'n', ASCII::to_ascii($input64, 'en', true), '64-byte path');
        static::assertSame(\str_repeat('a', 63) . 'n', ASCII::to_ascii($input65, 'en', true), '65-byte path');
    }

    public function testToTransliterateWithEmptyUnknown(): void
    {
        $str = '😀';
        static::assertSame('', ASCII::to_transliterate($str, '', false));
    }

    public function testToTransliteratePrefixesUnknownWarmMapCacheKeys(): void
    {
        $collisionTestKey = "\x00null";

        // "null" and this string must not share their replacements, in any order
        for ($call = 1; $call <= 2; ++$call) {
            static::assertSame($collisionTestKey, ASCII::to_transliterate('😀', $collisionTestKey, false));
            static::assertSame('😀Zh', ASCII::to_transliterate('😀Ж', null, false));
        }

        static::assertSame('[?]', ASCII::to_transliterate('😀', '[?]', false));

        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('to_transliterate');
        self::makeAccessible($method);

        $warmMaps = $method->getStaticVariables()['WARM_MAPS'];
        static::assertArrayHasKey("\x01[?]", $warmMaps);
        static::assertArrayNotHasKey('[?]', $warmMaps);
        static::assertArrayNotHasKey("[?]\x01", $warmMaps);
        // a fallback with a control character is not cached
        static::assertArrayNotHasKey("\x01" . $collisionTestKey, $warmMaps);
    }

    public function testToAsciiWithUnsupportedChars(): void
    {
        // Emoji is not in the 'en' replacement map.
        $str = 'hello 😀';
        // By default, it's removed.
        static::assertSame('hello ', ASCII::to_ascii($str, 'en', true));
        // If remove_unsupported_chars=false, it's kept?
        // No, to_ascii only keeps ASCII.
        // Wait, what does to_ascii do if remove_unsupported_chars=false?
        // It should NOT run the final cleanup.
        static::assertSame('hello 😀', ASCII::to_ascii($str, 'en', false));

        // If use_transliterate=true, it should use to_transliterate for the emoji.
        static::assertSame('hello ', ASCII::to_ascii($str, 'en', true, false, true));
    }

    public function testToAsciiWithLongStringAndFilteredMap(): void
    {
        // A long string to exercise the MAP_BY_FIRST_BYTE optimization
        $str = \str_repeat('abc ', 100) . '©' . \str_repeat(' def', 100);
        $result = ASCII::to_ascii($str, 'en', true, true);
        static::assertStringContainsString('(c)', $result);
    }

    public function testToAsciiPrivateShortHelperAsciiOnlyInputAndQueueEviction(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $replace = $rc->getMethod('to_ascii_replace');
        self::makeAccessible($replace);

        $isValidUtf8 = null;
        static::assertSame(
            'Plain ASCII text 123 test',
            $replace->invokeArgs(null, ['Plain ASCII text 123 test', 'de', false, false, &$isValidUtf8])
        );
        static::assertTrue($isValidUtf8);

        $accented = ['à', 'á', 'â', 'ã', 'ä', 'å', 'ā', 'ă', 'ą', 'ç', 'ć', 'ĉ', 'ċ', 'č', 'ď', 'đ', 'è', 'é', 'ê', 'ë', 'ē', 'ĕ', 'ė', 'ę'];
        $pairs = [];
        foreach ($accented as $left) {
            foreach ($accented as $right) {
                if ($left === $right) {
                    continue;
                }
                $pairs[] = $left . $right;
                if (\count($pairs) === 257) {
                    break 2;
                }
            }
        }

        foreach ($pairs as $pair) {
            $valid = null;
            $out = $replace->invokeArgs(null, [$pair, 'de', false, false, &$valid]);
            static::assertNotSame($pair, $out, 'pair should be remapped: ' . $pair);
            static::assertTrue($valid);
        }

        $staticVars = $replace->getStaticVariables();
        $shortCache = $staticVars['SHORT_FILTERED_MAP_CACHE'];

        static::assertCount(256, $shortCache);

        \preg_match_all('/./u', $pairs[0], $firstPairChars);
        \preg_match_all('/./u', $pairs[1], $secondPairChars);
        \preg_match_all('/./u', $pairs[256], $lastPairChars);

        $firstShortCacheKey = 'de-0-0:' . \implode('|', $firstPairChars[0]);
        $secondShortCacheKey = 'de-0-0:' . \implode('|', $secondPairChars[0]);
        $lastShortCacheKey = 'de-0-0:' . \implode('|', $lastPairChars[0]);

        static::assertArrayNotHasKey($firstShortCacheKey, $shortCache);
        static::assertArrayHasKey($secondShortCacheKey, $shortCache);
        static::assertArrayHasKey($lastShortCacheKey, $shortCache);
        // the cache keeps the order of insertion: the oldest entry is the next to go
        static::assertSame($secondShortCacheKey, \array_keys($shortCache)[0]);
        static::assertSame($lastShortCacheKey, \array_keys($shortCache)[255]);
    }

    public function testAsciiLanguageReplacementMapCacheIsHitOnRepeatedLookup(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('getAsciiLanguageReplacementMap');
        self::makeAccessible($method);

        $first = $method->invoke(null, 'de', false, false);
        $second = $method->invoke(null, 'de', false, false);

        static::assertSame($first, $second);
        static::assertArrayHasKey('ü', $second);
    }

    public function testGetLanguageNormalizesVariantsAcrossRepeatedLookups(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('get_language');
        self::makeAccessible($method);

        static::assertSame('de', $method->invoke(null, 'DE'));
        static::assertSame('de', $method->invoke(null, 'de-DE'));
        static::assertSame('de_at', $method->invoke(null, 'de_at'));
        static::assertSame('en', $method->invoke(null, 'EN-us'));
        static::assertSame('de_at', $method->invoke(null, 'de_AT.UTF-8'));
        static::assertSame('uk', $method->invoke(null, 'uk_UA'));
        static::assertSame('sr', $method->invoke(null, 'sr-Latn-RS'));
        static::assertSame('ru__passport_2013', $method->invoke(null, 'ru--passport-2013'));

        static::assertSame('de', $method->invoke(null, 'DE'));
        static::assertSame('en', $method->invoke(null, 'EN-us'));

        $cache = $method->getStaticVariables()['LANGUAGE_CACHE'];
        static::assertSame('de', $cache['DE']);
        static::assertSame('de', $cache['de-DE']);
        static::assertSame('de_at', $cache['de_at']);
        static::assertSame('en', $cache['EN-us']);
    }

    /**
     * ASCII::NAMES_WITH_UNDERSCORE is a copy of the names in the maps.
     */
    public function testTheNamesWithOneUnderscoreAreTheOnesOfTheMaps(): void
    {
        $names = \preg_grep('/^[a-z]+_[a-z0-9]+$/', \array_keys(ASCII::charsArray(true)));
        self::assertIsArray($names);
        $expected = (new \ReflectionClassConstant(ASCII::class, 'NAMES_WITH_UNDERSCORE'))->getValue();
        self::assertIsArray($expected);

        self::assertEqualsCanonicalizing(\array_values($names), \array_keys($expected));
    }

    /**
     * A name with a region has the map of the language, if the region has none of its own (voku/portable-ascii#222).
     */
    public function testLanguageWithARegionUsesTheMapOfTheLanguage(): void
    {
        $cases = [
            ['uk', 'Київ щастя', 'Kyiv shchastia', ['uk_UA', 'uk-UA', 'UK_ua', 'uk_UA.UTF-8', 'uk_Cyrl_UA']],
            ['el', 'Αθήνα μπάλα', 'Athina bala', ['el_GR', 'el-CY']],
            ['da', 'Ærø Århus', 'Aeroe Aarhus', ['da_DK', 'da_GL']],
            ['de', 'Größe', 'Groesse', ['de_DE', 'de_LU', 'de_DE.UTF-8', 'de_DE@euro']],
            // the old names of these regions were cut in the middle: "kkz", "srs", "hin" and "enz"
            ['kk', 'Жамбыл', 'Zhambyl', ['kk_KZ', 'kk-Cyrl-KZ']],
            ['sr', 'Ђорђе', 'Djordje', ['sr_RS', 'sr_Latn_RS']],
            ['hi', 'हिन्दी', 'hindi', ['hi_IN']],
            ['en', 'μπάλα', 'bala', ['en_NZ', 'en_US', 'en_GB', 'en_001']],
            // regions with a map of their own
            ['de_at', 'Größe', 'Groesse', ['de-AT', 'de_AT.UTF-8', 'de_AT_1996']],
            ['de_ch', 'Größe', 'Groesse', ['de-CH']],
            // two underscores: a variant of the language, not a region
            ['ru__passport_2013', 'Юлия', 'Iuliia', ['RU__passport_2013', 'ru--passport-2013']],
            ['el__greeklish', 'Αυτός', 'Autos', ['EL__greeklish']],
        ];

        foreach ($cases as [$language, $str, $expected, $names]) {
            static::assertSame($expected, ASCII::to_ascii($str, $language), $language);
            foreach ($names as $name) {
                static::assertSame($expected, ASCII::to_ascii($str, $name), $name);
                static::assertSame(
                    ASCII::to_slugify($str, '-', $language, [], true),
                    ASCII::to_slugify($str, '-', $name, [], true),
                    $name
                );
                static::assertSame(
                    ASCII::charsArrayWithOneLanguage($language, true),
                    ASCII::charsArrayWithOneLanguage($name, true),
                    $name
                );
            }
        }

        // still unknown: a language without a map, and a variant that does not exist
        static::assertSame('Grosse', ASCII::to_ascii('Größe', 'zz_ZZ'));
        static::assertSame('Grosse', ASCII::to_ascii('Größe', 'de__foo'));
        // a part of the extra symbols, not "latin"
        static::assertSame(
            ASCII::charsArray(true)['latin_symbols'],
            ASCII::charsArrayWithOneLanguage('latin_symbols', true, false)
        );
    }

    /**
     * With a region that has no map of its own, characters without a mapping are transliterated, not removed.
     */
    public function testLanguageWithARegionKeepsOtherScripts(): void
    {
        $cases = [
            ['en_US', '北京', 'Bei Jing ', 'bei-jing'],
            ['en-GB', 'Москва 北京', 'Moskva Bei Jing ', 'moskva-bei-jing'],
            ['uk_UA', 'Київ 北京', 'Kyiv Bei Jing ', 'kyiv-bei-jing'],
            ['da_DK', 'Ærø 北京', 'Aeroe Bei Jing ', 'aeroe-bei-jing'],
            ['de_DE.UTF-8', 'Größe 北京', 'Groesse Bei Jing ', 'groesse-bei-jing'],
            // the language itself, also as "de_DE", and a region with a map of its own
            ['en', '北京', '', ''],
            ['uk', 'Київ 北京', 'Kyiv ', 'kyiv'],
            ['de', 'Größe 北京', 'Groesse ', 'groesse'],
            ['de_DE', 'Größe 北京', 'Groesse ', 'groesse'],
            ['de-de', 'Größe 北京', 'Groesse ', 'groesse'],
            ['de_AT', 'Größe 北京', 'Groesse ', 'groesse'],
        ];
        // the values of "voku/portable-ascii-mapping-data"
        if (!\class_exists(\Voku\PortableAsciiMappingData\BankMap::class)) {
            static::markTestSkipped('"voku/portable-ascii-mapping-data" is not installed');
        }

        foreach ($cases as [$language, $str, $expected, $slug]) {
            static::assertSame($expected, ASCII::to_ascii($str, $language), $language);
            static::assertSame($slug, ASCII::to_slugify($str, '-', $language), $language);
            // a long string, and one with a malformed byte
            $long = \str_repeat('x', 64);
            static::assertSame($long . $expected, ASCII::to_ascii($long . $str, $language), $language);
            static::assertSame($expected, ASCII::to_ascii("\xFF" . $str, $language), $language);
            static::assertSame($expected, ASCII::to_ascii($str . "\xFF", $language), $language);
        }

        // short and long strings have the same result
        static::assertSame('TH', ASCII::to_ascii('Þ', 'en_US'));
        static::assertSame($long . 'TH', ASCII::to_ascii($long . 'Þ', 'en_US'));
    }

    public function testGetLanguageEmptyInputDoesNotPopulateCache(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('get_language');
        self::makeAccessible($method);

        $before = $method->getStaticVariables()['LANGUAGE_CACHE'] ?? [];

        static::assertSame('', $method->invoke(null, ''));

        $after = $method->getStaticVariables()['LANGUAGE_CACHE'] ?? [];
        static::assertSame($before, $after);
        static::assertArrayNotHasKey('', $after);
    }

    public function testAsciiAllReplacementMapCacheSeparatesExtraAndSingleCharacterFlags(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('getAsciiAllReplacementMap');
        self::makeAccessible($method);

        $baseMap = $method->invoke(null, false, false);
        $singleCharBaseMap = $method->invoke(null, false, true);
        $extraMap = $method->invoke(null, true, false);
        $singleCharExtraMap = $method->invoke(null, true, true);

        static::assertSame('EUR', $baseMap['€']);
        static::assertSame('EUR', $singleCharBaseMap['€']);
        static::assertArrayNotHasKey('∞', $baseMap);
        static::assertArrayNotHasKey('∞', $singleCharBaseMap);

        static::assertSame(' Euro ', $extraMap['€']);
        static::assertSame(' Euro ', $singleCharExtraMap['€']);
        static::assertSame('∞', $extraMap['∞']);
        static::assertSame('∞', $singleCharExtraMap['∞']);

        static::assertGreaterThan(\count($baseMap), \count($extraMap));
        static::assertGreaterThan(\count($singleCharExtraMap), \count($extraMap));
        static::assertGreaterThan(\count($singleCharBaseMap), \count($baseMap));
    }

    public function testAsciiAllReplacementMapCacheRemainsSeparatedAcrossWarmLookups(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('getAsciiAllReplacementMap');
        self::makeAccessible($method);

        $method->invoke(null, true, true);
        $baseMap = $method->invoke(null, false, false);
        $method->invoke(null, false, true);
        $extraMap = $method->invoke(null, true, false);
        $singleCharBaseMap = $method->invoke(null, false, true);
        $singleCharExtraMap = $method->invoke(null, true, true);

        static::assertSame('EUR', $baseMap['€']);
        static::assertSame(' Euro ', $extraMap['€']);
        static::assertSame('EUR', $singleCharBaseMap['€']);
        static::assertSame(' Euro ', $singleCharExtraMap['€']);

        static::assertArrayNotHasKey('∞', $baseMap);
        static::assertArrayNotHasKey('∞', $singleCharBaseMap);
        static::assertSame('∞', $extraMap['∞']);
        static::assertSame('∞', $singleCharExtraMap['∞']);

        $cache = $method->getStaticVariables()['CACHE'];
        static::assertSame('EUR', $cache['0-0']['€']);
        static::assertSame('EUR', $cache['0-1']['€']);
        static::assertSame(' Euro ', $cache['1-0']['€']);
        static::assertSame(' Euro ', $cache['1-1']['€']);
    }

    public function testAsciiLanguageReplacementMapCacheSeparatesLanguageAndExtraFlags(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('getAsciiLanguageReplacementMap');
        self::makeAccessible($method);

        $germanBase = $method->invoke(null, 'de', false, false);
        $germanExtra = $method->invoke(null, 'de', true, false);
        $dutchExtra = $method->invoke(null, 'nl', true, false);
        $germanSingleCharBase = $method->invoke(null, 'de', false, true);

        static::assertSame('ae', $germanBase['ä']);
        static::assertArrayNotHasKey('∞', $germanBase);

        static::assertSame('ae', $germanExtra['ä']);
        static::assertSame(' undendlich ', $germanExtra['∞']);

        static::assertSame('a', $dutchExtra['ä']);
        static::assertSame(' oneindig ', $dutchExtra['∞']);

        static::assertSame('ae', $germanSingleCharBase['ä']);
        static::assertArrayNotHasKey('∞', $germanSingleCharBase);
    }

    public function testAsciiLanguageReplacementMapCacheHandlesNumericLanguageSuffixes(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('getAsciiLanguageReplacementMap');
        self::makeAccessible($method);

        $method->invoke(null, 'ru__gost_2000_b', true, true);
        $gostBase = $method->invoke(null, 'ru__gost_2000_b', false, false);
        $passportExtra = $method->invoke(null, 'ru__passport_2013', true, false);
        $passportSingleBase = $method->invoke(null, 'ru__passport_2013', false, true);
        $gostExtra = $method->invoke(null, 'ru__gost_2000_b', true, false);

        static::assertSame('Shh', $gostBase['Щ']);
        static::assertArrayNotHasKey('∞', $gostBase);

        static::assertSame('Shh', $gostExtra['Щ']);
        static::assertSame(' beskonecnost\' ', $gostExtra['∞']);

        static::assertSame('Shch', $passportExtra['Щ']);
        static::assertSame(' beskonecnost\' ', $passportExtra['∞']);

        static::assertSame('Shch', $passportSingleBase['Щ']);
        static::assertArrayNotHasKey('∞', $passportSingleBase);

        $cache = $method->getStaticVariables()['CACHE'];
        static::assertSame('Shh', $cache['ru__gost_2000_b-0-0']['Щ']);
        static::assertSame(' beskonecnost\' ', $cache['ru__gost_2000_b-1-0']['∞']);
        static::assertSame('Shch', $cache['ru__passport_2013-0-1']['Щ']);
        static::assertSame(' beskonecnost\' ', $cache['ru__passport_2013-1-0']['∞']);
    }

    public function testToAsciiReplaceCacheSeparatesNumericLanguageSuffixesAndFlags(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('to_ascii_replace');
        self::makeAccessible($method);

        $valid = null;
        $method->invokeArgs(null, ['Щ∞', 'ru__gost_2000_b', true, true, &$valid]);

        $valid = null;
        $gostBase = $method->invokeArgs(null, ['Щ∞', 'ru__gost_2000_b', false, false, &$valid]);
        static::assertTrue($valid);
        static::assertSame('Shh∞', $gostBase);

        $valid = null;
        $passportExtra = $method->invokeArgs(null, ['Щ∞', 'ru__passport_2013', true, false, &$valid]);
        static::assertTrue($valid);
        static::assertSame('Shch beskonecnost\' ', $passportExtra);

        $valid = null;
        $passportSingleBase = $method->invokeArgs(null, ['Щ∞', 'ru__passport_2013', false, true, &$valid]);
        static::assertTrue($valid);
        static::assertSame('Shch∞', $passportSingleBase);

        $valid = null;
        $gostExtra = $method->invokeArgs(null, ['Щ∞', 'ru__gost_2000_b', true, false, &$valid]);
        static::assertTrue($valid);
        static::assertSame('Shh beskonecnost\' ', $gostExtra);
    }

    public function testFilterAsciiReplacementMapKeepsOnlySingleUtf8CodePoints(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('filterAsciiReplacementMap');
        self::makeAccessible($method);

        $filtered = $method->invoke(null, [
            'ä' => 'ae',
            '😀' => 'smile',
            '😀😀' => 'double-emoji',
            'A̧' => 'combining',
            'abc' => 'ascii-string',
        ], true);

        static::assertSame([
            'ä' => 'ae',
            '😀' => 'smile',
        ], $filtered);
    }

    public function testFilterAsciiReplacementMapKeepsDotAllNewlineKeys(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('filterAsciiReplacementMap');
        self::makeAccessible($method);

        $filtered = $method->invoke(null, [
            "\n" => 'newline',
            "\n\n" => 'two-newlines',
            "😀\n" => 'emoji-plus-newline',
            'abcde' => 'five-bytes',
        ], true);

        static::assertSame([
            "\n" => 'newline',
            "\n\n" => 'two-newlines',
        ], $filtered);
    }

    public function testPrepareAsciiAndExtrasMapsInitializesBaseAndExtraMaps(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $method = $rc->getMethod('prepareAsciiAndExtrasMaps');
        self::makeAccessible($method);

        $mapsProperty = $rc->getProperty('ASCII_MAPS');
        $mapsAndExtrasProperty = $rc->getProperty('ASCII_MAPS_AND_EXTRAS');
        $extrasProperty = $rc->getProperty('ASCII_EXTRAS');
        self::makeAccessible($mapsProperty);
        self::makeAccessible($mapsAndExtrasProperty);
        self::makeAccessible($extrasProperty);

        $originalMaps = $mapsProperty->getValue();
        $originalMapsAndExtras = $mapsAndExtrasProperty->getValue();
        $originalExtras = $extrasProperty->getValue();

        $mapsProperty->setValue(null, null);
        $mapsAndExtrasProperty->setValue(null, null);
        $extrasProperty->setValue(null, null);

        try {
            $method->invoke(null);

            $maps = $mapsProperty->getValue();
            $mapsAndExtras = $mapsAndExtrasProperty->getValue();
            $extras = $extrasProperty->getValue();

            static::assertIsArray($maps);
            static::assertIsArray($mapsAndExtras);
            static::assertIsArray($extras);
            static::assertSame('ae', $maps['de']['ä']);
            static::assertSame(' undendlich ', $extras['de']['∞']);
            static::assertSame('ae', $mapsAndExtras['de']['ä']);
            static::assertSame(' undendlich ', $mapsAndExtras['de']['∞']);
        } finally {
            $mapsProperty->setValue(null, $originalMaps);
            $mapsAndExtrasProperty->setValue(null, $originalMapsAndExtras);
            $extrasProperty->setValue(null, $originalExtras);
        }
    }

    public function testCharsArrayWithExtraSymbolsIncludesBaseAndExtraMappings(): void
    {
        $dutch = ASCII::charsArrayWithOneLanguage('nl', true, false);

        static::assertSame('a', $dutch['ä']);
        static::assertSame(' oneindig ', $dutch['∞']);
    }

    public function testCharsArrayInitializesBaseMapsWhenEmpty(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $mapsProperty = $rc->getProperty('ASCII_MAPS');
        self::makeAccessible($mapsProperty);

        $originalMaps = $mapsProperty->getValue();
        $mapsProperty->setValue(null, null);

        try {
            $maps = ASCII::charsArray();

            static::assertIsArray($maps);
            static::assertSame('b', $maps['ru']['б']);
            static::assertIsArray($mapsProperty->getValue());
        } finally {
            $mapsProperty->setValue(null, $originalMaps);
        }
    }

    public function testCharsArrayWithExtraSymbolsInitializesMergedMapsWhenEmpty(): void
    {
        $rc = new \ReflectionClass(ASCII::class);
        $mapsProperty = $rc->getProperty('ASCII_MAPS');
        $mapsAndExtrasProperty = $rc->getProperty('ASCII_MAPS_AND_EXTRAS');
        $extrasProperty = $rc->getProperty('ASCII_EXTRAS');
        self::makeAccessible($mapsProperty);
        self::makeAccessible($mapsAndExtrasProperty);
        self::makeAccessible($extrasProperty);

        $originalMaps = $mapsProperty->getValue();
        $originalMapsAndExtras = $mapsAndExtrasProperty->getValue();
        $originalExtras = $extrasProperty->getValue();

        $mapsProperty->setValue(null, null);
        $mapsAndExtrasProperty->setValue(null, null);
        $extrasProperty->setValue(null, null);

        try {
            $maps = ASCII::charsArray(true);

            static::assertIsArray($maps);
            static::assertSame('b', $maps['ru']['б']);
            static::assertSame(' i ', $maps['ru']['&']);
            static::assertIsArray($mapsProperty->getValue());
            static::assertIsArray($mapsAndExtrasProperty->getValue());
            static::assertIsArray($extrasProperty->getValue());
        } finally {
            $mapsProperty->setValue(null, $originalMaps);
            $mapsAndExtrasProperty->setValue(null, $originalMapsAndExtras);
            $extrasProperty->setValue(null, $originalExtras);
        }
    }

    public function testToAsciiWithLanguageSpecificExtraSymbols(): void
    {
        // '∞' in Dutch (nl) is ' oneindig '
        // '∞' in Italian (it) is ' infinito '
        $str = '∞';
        static::assertSame(' oneindig ', ASCII::to_ascii($str, 'nl', true, true));
        static::assertSame(' infinito ', ASCII::to_ascii($str, 'it', true, true));
    }

    /**
     * @dataProvider latinLettersOfLivingAlphabetsProvider
     *
     * @param string $str      <p>the string to convert</p>
     * @param string $expected <p>the ASCII string</p>
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('latinLettersOfLivingAlphabetsProvider')]
    public function testLatinLettersOfLivingAlphabetsAreNotDropped(string $str, string $expected): void
    {
        foreach (['en', 'de', 'fr'] as $language) {
            static::assertSame($expected, ASCII::to_ascii($str, $language), $language);
            // the path of long strings
            static::assertSame(\str_repeat('x', 65) . $expected, ASCII::to_ascii(\str_repeat('x', 65) . $str, $language), $language);
        }

        static::assertSame(\strtolower(\str_replace(' ', '-', $expected)), ASCII::to_slugify($str));
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function latinLettersOfLivingAlphabetsProvider(): array
    {
        return [
            'Hausa'                => ['ɗan Ɗan Ƙasa ƙasa ɓera Ƴar ƴar', 'dan Dan Kasa kasa bera Yar yar'],
            'Ewe'                  => ['Eʋegbe Ʋegbe Ɖeka ɖeka Ƒe ƒe Ɣe ɣe', 'Evegbe Vegbe Deka deka Fe fe Ge ge'],
            'Akan'                 => ['Ɔdɔ Ɛna ɛna', 'Odo Ena ena'],
            'Bambara'              => ['Ɲama ɲama', 'Nama nama'],
            'Kabiye'               => ['Ɩ ɩ', 'I i'],
            'Kanuri'               => ['Kǝla Ǝ Ɍa aɍa', 'Kela E Ra ara'],
            'Serer'                => ['ƈ Ƈ ƥ Ƥ ƭ Ƭ', 'c C p P t T'],
            'Skolt Sami'           => ['ǩiõll ǥ Ǥ ǯuâkk viʒʒ Ʒ Ǯ', 'kioll g G zuakk vizz Z Z'],
            'Jarai'                => ['Ƀôn ƀôn', 'Bon bon'],
            'Croatian digraph'     => ['Ǆungla ǅungla ǆep', 'DZungla Dzungla dzep'],
            'romanized Arabic'     => ['Ḥasan ḥasan Ḏ ḏ Ḫ ḫ', 'Hasan hasan D d H h'],
            'romanized Indic'      => ['Mahābhārata Ṛgveda ṝ ḷ ṁ ṅ', 'Mahabharata Rgveda r l m n'],
            'Irish, old spelling'  => ['Ḃ ḃ Ċ ċ Ḋ ḋ Ḟ ḟ Ṁ ṁ Ṗ ṗ', 'B b C c D d F f M m P p'],
            'caron'                => ['Ǧ ǧ Ȟ ȟ ǰ', 'G g H h j'],
        ];
    }

    /**
     * voku/portable-ascii#214
     */
    public function testCyrillicLettersOfOtherAlphabetsAreNotDropped(): void
    {
        $cases = [
            'Tajik'    => ['Тоҷикистон Ҳисор', 'Tocikiston Hisor', 'tocikiston-hisor'],
            'Bashkir'  => ['башҡортса Ҫыҙма', 'baskortsa Syzma', 'baskortsa-syzma'],
            'Tatar'    => ['Җәлил', 'Zalil', 'zalil'],
            'Yakut'    => ['Аҕа саҥа', 'Aga sana', 'aga-sana'],
            'Abkhaz'   => ['Аҧсуа ҩба', 'Apsua wba', 'apsua-wba'],
            'Ossetian' => ['Ирӕттӕ', 'Iraettae', 'iraettae'],
            'Kurdish'  => ['Ԛԝ ԛԝ', 'Qw qw', 'qw-qw'],
        ];
        foreach ($cases as $label => [$str, $expected, $slug]) {
            static::assertSame($expected, ASCII::to_ascii($str), $label);
            static::assertSame($slug, ASCII::to_slugify($str), $label);
        }

        // signs, a letter without a base letter ("Ӏ") and letters of Church Slavonic
        $dropped = ['Ь', 'ь', 'Ѹ', 'ѹ', 'Ѻ', 'ѻ', 'Ѽ', 'ѽ', 'Ҁ', 'ҁ', 'Ҍ', 'ҍ', 'Ӏ', 'ӏ'];
        for ($codePoint = 0x400; $codePoint <= 0x52F; ++$codePoint) {
            $char = \chr(0xC0 | ($codePoint >> 6)) . \chr(0x80 | ($codePoint & 0x3F));
            if (\preg_match('/^\p{L}$/u', $char) !== 1) {
                continue;
            }
            if (\in_array($char, $dropped, true)) {
                static::assertSame('', ASCII::to_ascii($char), $char);
            } else {
                static::assertSame(1, \preg_match('/^[A-Za-z]+$/', ASCII::to_ascii($char)), $char);
            }
        }
    }

    public function testAccentedLatinLettersMatchTheirDecomposedForm(): void
    {
        if (!\class_exists(\Normalizer::class)) {
            static::markTestSkipped('intl is not loaded');
        }

        $checked = 0;
        for ($codePoint = 0xC0; $codePoint <= 0x212B; ++$codePoint) {
            $char = (string) \json_decode(\sprintf('"\\u%04X"', $codePoint));
            $decomposed = (string) \Normalizer::normalize($char, \Normalizer::FORM_D);
            if (\preg_match('/^[A-Za-z]\p{Mn}+$/u', $decomposed) !== 1) {
                continue;
            }

            ++$checked;
            static::assertSame(ASCII::to_ascii($decomposed), ASCII::to_ascii($char), \sprintf('U+%04X', $codePoint));
            static::assertSame(1, \preg_match('/^[A-Za-z]+$/', ASCII::to_ascii($char)), \sprintf('U+%04X', $codePoint));
        }

        static::assertGreaterThan(480, $checked);
    }

    /**
     * Unicode defines both forms as equivalent, so a letter must not get lost in only one of them.
     */
    public function testAccentedLettersAreNotDroppedInAnyLanguage(): void
    {
        if (!\class_exists(\Normalizer::class)) {
            static::markTestSkipped('intl is not loaded');
        }

        $languages = ['en', 'de', 'el', 'el__greeklish', 'uk', 'ru', 'ru__gost_2000_b', 'ru__passport_2013', 'bg', 'mk', 'kk', 'ky', 'mn', 'tg', 'da'];
        $checked = 0;
        foreach ([[0xC0, 0x24F], [0x370, 0x52F], [0x1E00, 0x1FFC], [0x2126, 0x212B]] as [$first, $last]) {
            for ($codePoint = $first; $codePoint <= $last; ++$codePoint) {
                $char = (string) \json_decode(\sprintf('"\\u%04X"', $codePoint));
                $decomposed = (string) \Normalizer::normalize($char, \Normalizer::FORM_D);
                if ($decomposed === $char || \preg_match('/^\p{L}/u', $decomposed) !== 1) {
                    continue;
                }

                foreach ($languages as $language) {
                    if ($language === 'ru__passport_2013' && ($char === 'Ї' || $char === 'ї')) {
                        // the passport table leaves out "і", but not the Ukrainian letter "ї"
                        continue;
                    }

                    // the values can differ (e.g. "ї" in Ukrainian), but only both forms can be left out
                    static::assertSame(
                        ASCII::to_ascii($char, $language) === '',
                        ASCII::to_ascii($decomposed, $language) === '',
                        \sprintf('U+%04X %s', $codePoint, $language)
                    );
                }

                ++$checked;
            }
        }

        static::assertGreaterThan(780, $checked);
    }

    /**
     * @dataProvider lettersAndNumbersInOtherFormsProvider
     *
     * @param string $str      <p>the string to convert</p>
     * @param string $expected <p>the ASCII string</p>
     * @param string $slug     <p>the slug</p>
     * @param string $language <p>the language</p>
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('lettersAndNumbersInOtherFormsProvider')]
    public function testLettersAndNumbersInOtherFormsAreNotDropped(string $str, string $expected, string $slug, string $language = 'en'): void
    {
        static::assertSame($expected, ASCII::to_ascii($str, $language));
        // the path of long strings
        static::assertSame(\str_repeat('x', 65) . $expected, ASCII::to_ascii(\str_repeat('x', 65) . $str, $language));
        static::assertSame($slug, ASCII::to_slugify($str, '-', $language));
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string, 3?: string}>
     */
    public static function lettersAndNumbersInOtherFormsProvider(): array
    {
        return [
            'Belarusian'              => ['Быкаў ў Менску', 'Bykau u Mensku', 'bykau-u-mensku'],
            'Uzbek'                   => ['Ўзбекистон', 'Uzbekiston', 'uzbekiston'],
            'Chuvash'                 => ['Чӑваш', 'Cavas', 'cavas'],
            'Ancient Greek'           => ['Ἑλλάς Ὀδυσσεύς', 'Ellas Odyssefs', 'ellas-odyssefs'],
            'Ancient Greek, "el"'     => ['Ἀθῆναι', 'Athinai', 'athinai', 'el'],
            'Ancient Greek, Greeklish' => ['ἦν ὥρα', 'hn wra', 'hn-wra', 'el__greeklish'],
            'Ukrainian'               => ['ӣ ѝ', 'y y', 'y-y', 'uk'],
            'full width'              => ['ｉＰｈｏｎｅ １５', 'iPhone 15', 'iphone-15'],
            'full width, number'      => ['Windows１１', 'Windows11', 'windows11'],
            'full width, hyphen'      => ['０３－１２３４', '03-1234', '03-1234'],
            'full width, date'        => ['２０２６／１２／２１', '2026/12/21', '20261221'],
            'Roman numerals'          => ['Ludwig ⅩⅣ', 'Ludwig XIV', 'ludwig-xiv'],
            'fraction'                => ['1½', '1 1/2', '1-12'],
            'units'                   => ['5㎞ 3㎏ 10㎧', '5km 3kg 10m/s', '5km-3kg-10ms'],
            'mathematical letters'    => ['ℕ ℝ ℌ', 'N R H', 'n-r-h'],
            'numero sign'             => ['№5', 'No5', 'no5'],
            'hyphen'                  => ['co‐operate', 'co-operate', 'co-operate'],
            'non-breaking hyphen'     => ['co‑operate', 'co-operate', 'co-operate'],
            'minus sign'              => ['5−3', '5-3', '5-3'],
        ];
    }

    public function testExtraSymbolsOfAzerbaijaniAndKazakhAreWordsOfTheLanguage(): void
    {
        $tests = [
            ['az', '&', 'və', 've'],
            ['az', '=', 'bərabər', 'beraber'],
            ['az', '∑', 'məbləğ', 'mebleg'],
            ['kk', '&', 'және', 'zhane'],
        ];

        foreach ($tests as [$language, $symbol, $word, $expected]) {
            // the symbol gives what the word itself gives
            static::assertSame($expected, ASCII::to_ascii($word, $language));

            foreach ([$language, $language . '_XX', $language . '-XX', \strtoupper($language)] as $name) {
                foreach (['1', \str_repeat('1', 100)] as $number) {
                    static::assertSame(
                        "{$number}  {$expected}  2",
                        ASCII::to_ascii("{$number} {$symbol} 2", $name, true, true),
                        "{$name} {$symbol}"
                    );
                }

                static::assertSame("1-{$expected}-2", ASCII::to_slugify("1 {$symbol} 2", '-', $name, [], true));
            }
        }

        // "@" stands for no letter
        foreach (ASCII::charsArray(true) as $language => $map) {
            if ($language !== 'latin_symbols' && isset($map['&'])) {
                static::assertStringNotContainsString('@', \implode('', $map), $language);
            }
        }
    }

    public function testExtraSymbolsKeepTheirValues(): void
    {
        static::assertSame(' No. 5', ASCII::to_ascii('№5', 'en', true, true));
        static::assertSame('≠', ASCII::to_ascii('≠', 'en', false));
        static::assertSame('', ASCII::to_ascii('©×≠'));
    }

    /**
     * An ASCII letter with a combining mark is a key of the map, too, in short and in long strings.
     */
    public function testShortAndLongStringsWithCombiningMarksAreTheSame(): void
    {
        $strings = [
            "Vie\u{0323}\u{0302}t Nam đa\u{0302}\u{0301}t nu\u{031B}o\u{031B}\u{0301}c",
            "Gro\u{0308}\u{00DF}e u\u{0308}ber A\u{0308}pfel ж",
            "e\u{0308}\u{00E9} хорошо e\u{0301}",
            "a\u{030A}\u{0301} क्षत्रिय o\u{0308}",
        ];
        foreach (['en', 'de', 'da', 'ru', 'vi', 'hi'] as $language) {
            foreach ($strings as $str) {
                static::assertLessThanOrEqual(64, \strlen($str));
                foreach ([false, true] as $singleCharsOnly) {
                    static::assertSame(
                        \str_repeat('x', 65) . ' ' . ASCII::to_ascii($str, $language, true, false, false, $singleCharsOnly),
                        ASCII::to_ascii(\str_repeat('x', 65) . ' ' . $str, $language, true, false, false, $singleCharsOnly),
                        $language . ' ' . $str
                    );
                }
            }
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
