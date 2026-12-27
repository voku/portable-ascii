<?php

declare(strict_types=1);

namespace voku\tests;

use voku\helper\ASCII;

/**
 * Applications can leave out "voku/portable-ascii-mapping-data" via "replace" in
 * their root composer.json. These tests run in CI's opt-out job; with the
 * banks installed they are skipped (the other tests cover that mode).
 *
 * The output in this mode is different from the bank tables, but reasonable:
 * language maps of to_ascii() first, then intl (if installed), then $unknown.
 *
 * @internal
 */
final class MappingDataOptOutTest extends \PHPUnit\Framework\TestCase
{
    protected function setUp(): void
    {
        if (\class_exists(\Voku\PortableAsciiMappingData\BankMap::class)) {
            static::markTestSkipped('"voku/portable-ascii-mapping-data" is installed');
        }
    }

    public function testLanguageMapsAreUsedWithoutTheBanks(): void
    {
        static::assertSame('Dusseldorf', ASCII::to_transliterate('Düsseldorf'));
        static::assertSame('Ellinika', ASCII::to_transliterate('Ελληνικά'));
        static::assertSame('russkii iazyk', ASCII::to_transliterate('русский язык'));
        static::assertSame('namaste', ASCII::to_transliterate('नमस्ते'));
    }

    /**
     * Without the banks, the language maps have the decomposed letters, and intl composes the others.
     */
    public function testDecomposedLettersHaveTheSameResult(): void
    {
        static::assertSame('baRi', ASCII::to_transliterate("ব\u{09BE}\u{09A1}\u{09BC}\u{09BF}"));
        static::assertSame(ASCII::to_transliterate('が'), ASCII::to_transliterate("\u{304B}\u{3099}"));
        static::assertSame(ASCII::to_ascii('が', 'ja'), ASCII::to_ascii("\u{304B}\u{3099}", 'ja'));
    }

    public function testIntlOrUnknownForTheRest(): void
    {
        if (\extension_loaded('intl')) {
            static::assertSame('zhong wen kong bai', ASCII::to_transliterate('中文空白'));
            static::assertSame('DZ fi 1', ASCII::to_transliterate('Ǆ ﬁ ①'));
        } else {
            static::assertSame('????', ASCII::to_transliterate('中文空白'));
            static::assertSame('[?][?]', ASCII::to_transliterate('中文', '[?]'));
            static::assertSame('中文', ASCII::to_transliterate('中文', null));
        }

        static::assertSame('? ok', ASCII::to_transliterate('😀 ok'));
    }

    /**
     * intl is skipped only if the language maps left no non-ASCII byte; if that check fails (here:
     * "pcre.recursion_limit" = 1 without JIT), intl still runs.
     *
     * INFO: a separate process, because a pattern that was already compiled (with JIT) ignores the limit.
     *
     * @runInSeparateProcess
     *
     * @return void
     */
    #[\PHPUnit\Framework\Attributes\RunInSeparateProcess]
    public function testIntlRunsIfTheAsciiCheckFails(): void
    {
        if (!\extension_loaded('intl')) {
            static::markTestSkipped('intl is not loaded');
        }

        $jit = (string) \ini_get('pcre.jit');
        $limit = (string) \ini_get('pcre.recursion_limit');
        \ini_set('pcre.jit', '0');
        \ini_set('pcre.recursion_limit', '1');

        try {
            $result = ASCII::to_transliterate('中文');
        } finally {
            \ini_set('pcre.jit', $jit);
            \ini_set('pcre.recursion_limit', $limit);
        }

        static::assertSame('zhong wen', $result);
    }

    /**
     * @return void
     */
    public function testResultDoesNotDependOnEarlierCalls(): void
    {
        // the language maps know "L" + U+0302, but not U+0302 alone
        ASCII::to_transliterate("\u{302}", '!');
        static::assertSame('L', ASCII::to_transliterate("L\u{302}", '!'));

        // intl turns the fullwidth sign into U+00A2, which only the language maps know
        ASCII::to_transliterate("\u{FFE0}", '!');
        static::assertSame('c', ASCII::to_transliterate("\u{A2}", '!'));
        static::assertSame('c', ASCII::to_transliterate("\u{A2}", '!', true));
    }

    public function testWhitespaceNormalisationStillApplies(): void
    {
        static::assertSame('a b c d', ASCII::to_transliterate("a\u{3000}b\u{1680}c\u{FFA0}d"));
    }

    public function testOutputIsAsciiOnly(): void
    {
        $str = 'Düsseldorf Ελληνικά русский 中文 नमस्ते 😀 ① ﬁ Ǆ ŉ ẞ ﬃ ﹏ ℃';

        static::assertSame(1, \preg_match('/^[\x00-\x7F]*$/', ASCII::to_transliterate($str)));
        static::assertSame(1, \preg_match('/^[\x00-\x7F]*$/', ASCII::to_transliterate($str, '?', true)));
    }

    public function testToAsciiDoesNotUseTheBanks(): void
    {
        static::assertSame('Duesseldorf', ASCII::to_ascii('Düsseldorf', 'de'));
        static::assertSame('namaste', ASCII::to_slugify('नमस्ते'));
    }

    public function testToAsciiKeepsValidCharactersNextToMalformedBytes(): void
    {
        static::assertSame('Duesseldorf', ASCII::to_ascii("Düsseldorf\xE2\x82", 'de'));
        static::assertSame('hewler', ASCII::to_ascii("هەولێر\xFF", 'ckb'));
        static::assertSame('b', ASCII::to_ascii("ب\xFF"));
    }
}
