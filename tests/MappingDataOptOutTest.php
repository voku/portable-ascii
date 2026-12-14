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

    public function testLanguageMapsAreUsedWithoutTheBanks()
    {
        static::assertSame('Dusseldorf', ASCII::to_transliterate('Düsseldorf'));
        static::assertSame('Ellinika', ASCII::to_transliterate('Ελληνικά'));
        static::assertSame('russkii iazyk', ASCII::to_transliterate('русский язык'));
        static::assertSame('namaste', ASCII::to_transliterate('नमस्ते'));
    }

    public function testIntlOrUnknownForTheRest()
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

    public function testWhitespaceNormalisationStillApplies()
    {
        static::assertSame('a b c d', ASCII::to_transliterate("a\u{3000}b\u{1680}c\u{FFA0}d"));
    }

    public function testOutputIsAsciiOnly()
    {
        $str = 'Düsseldorf Ελληνικά русский 中文 नमस्ते 😀 ① ﬁ Ǆ ŉ ẞ ﬃ ﹏ ℃';

        static::assertSame(1, \preg_match('/^[\x00-\x7F]*$/', ASCII::to_transliterate($str)));
        static::assertSame(1, \preg_match('/^[\x00-\x7F]*$/', ASCII::to_transliterate($str, '?', true)));
    }

    public function testToAsciiDoesNotUseTheBanks()
    {
        static::assertSame('Duesseldorf', ASCII::to_ascii('Düsseldorf', 'de'));
        static::assertSame('namaste', ASCII::to_slugify('नमस्ते'));
    }

    public function testToAsciiKeepsValidCharactersNextToMalformedBytes()
    {
        static::assertSame('Duesseldorf', ASCII::to_ascii("Düsseldorf\xE2\x82", 'de'));
        static::assertSame('hewler', ASCII::to_ascii("هەولێر\xFF", 'ckb'));
        static::assertSame('b', ASCII::to_ascii("ب\xFF"));
    }
}
