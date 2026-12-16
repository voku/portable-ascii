<?php

declare(strict_types=1);

namespace voku\tests;

use PHPUnit\Framework\TestCase;
use voku\helper\ASCII;

/**
 * Letters that depend on their position in the word or syllable ("ASCII::WORD_RULES"), and language-map corrections.
 *
 * @internal
 */
final class AsciiWordRulesTest extends TestCase
{
    /**
     * @return array<string, array{0: string, 1: array<string, string>}>
     */
    public static function languageProvider(): array
    {
        return [
            // "ия" is "ia" at the end of a word only (Transliteration Act, #121)
            'bg' => ['bg', [
                'София'      => 'Sofia',
                'БЪЛГАРИЯ'   => 'BALGARIA',
                'приятел'    => 'priyatel',
                'линията'    => 'liniyata',
                'ия, ия'     => 'ia, ia',
                'Ия'         => 'Ia',
                'ИЯ'         => 'IA',
                'Иян'        => 'Iyan',
                'цар'        => 'tsar',
                'моя'        => 'moya',
                'шофьор'     => 'shofyor',
                'Мария-Луиза' => 'Maria-Luiza',
            ]],
            // examples of the Resolution No. 55 of 2010 (#14)
            'uk' => ['uk', [
                'яма'        => 'yama',
                'пісня'      => 'pisnia',
                'єнот'       => 'yenot',
                'їжак'       => 'yizhak',
                'йод'        => 'yod',
                'юний'       => 'yunyi',
                'моя юність' => 'moia yunist',
                'Згурський'  => 'Zghurskyi',
                'Розгон'     => 'Rozghon',
                'ЗГОДА'      => 'ZGHODA',
                'ЧОРНИЙ'     => 'ChORNYI',
                'УКРАЇНА'    => 'UKRAINA',
                'МАРІЯ'      => 'MARIIA',
                'Знам’янка'  => "Znam'ianka",
                "Знам'янка"  => "Znam'ianka",
                "'яма'"      => "'yama'",
            ]],
            'ar' => ['ar', [
                'جامعة' => 'jamaah',
                'قطر'   => 'qtr',
                'موسى'  => 'mosa',
            ]],
            'fa' => ['fa', [
                '۰۱۲۳۴۵۶۷۸۹' => '0123456789',
                'جمهوری'     => 'jmhory',
            ]],
            'kk' => ['kk', [
                'Шымкент'      => 'Shymkent',
                'Жамбыл'       => 'Zhambyl',
                'Қостанай'     => 'Qostanay',
                'Ақтөбе'       => 'Aqtobe',
                'тәуелсіздік'  => 'tauelsizdik',
                'Байқоңыр'     => 'Bayqonyr',
                'горох'        => 'gorokh',
            ]],
            'eo' => ['eo', [
                'Ĉapelo'       => 'Cxapelo',
                'eĥoŝanĝo ĉiuĵaŭde' => 'ehxosxangxo cxiujxauxde',
            ]],
            'my' => ['my', [
                'မြန်မာ'         => 'myanma',
                'ရန်ကုန်'         => 'yankon',
                'မန္တလေး'        => 'mantale',
                'နေပြည်တော်'      => 'nepyitaw',
                'မင်္ဂလာပါ'       => 'mingalapa',
                'အောင်ဆန်းစုကြည်' => 'aungsansukyi',
                'ရှမ်း'           => 'shan',
                'ဗုဒ္ဓ'           => 'budda',
                'ဦး'            => 'u',
                'အမေ'           => 'ame',
                'ဈေး'           => 'ze',
            ]],
        ];
    }

    /**
     * @dataProvider languageProvider
     *
     * @param array<string, string> $cases
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('languageProvider')]
    public function testLanguage(string $language, array $cases): void
    {
        foreach ($cases as $input => $expected) {
            self::assertSame($expected, ASCII::to_ascii($input, $language), $input);
            self::assertSame($expected, ASCII::to_ascii($input . "\xFF", $language), $input . ' (malformed UTF-8)');

            // inputs longer than 64 bytes take a different replacement path
            $long = \str_repeat($input . ' ', 20);
            self::assertSame(\str_repeat($expected . ' ', 20), ASCII::to_ascii($long, $language), $input . ' (long)');
        }
    }

    public function testWordRulesDoNotApplyToTheDefaultLanguage(): void
    {
        self::assertSame('Sofiia', ASCII::to_ascii('София'));
        self::assertSame('iama mozg', ASCII::to_ascii('яма мозг'));
        // the letters that Kazakh shares with Russian keep their default value
        self::assertSame('z s shh iu ia e ie', ASCII::to_ascii('ж ш щ ю я ё ъ'));
    }

    public function testWordRulesAreSkippedForSingleCharsOnly(): void
    {
        self::assertSame('Sofiya', ASCII::to_ascii('София', 'bg', true, false, false, true));
        self::assertSame('iama', ASCII::to_ascii('яма', 'uk', true, false, false, true));
    }

    public function testDottedLowerCaseI(): void
    {
        // mb_strtolower('İ') is "i" + U+0307 (#94)
        foreach (['tr', 'az', 'en'] as $language) {
            self::assertSame('ingiltere imalat', ASCII::to_ascii("i\u{0307}ngiltere i\u{0307}malat", $language, false), $language);
            self::assertSame('Istanbul', ASCII::to_ascii("I\u{0307}stanbul", $language, false), $language);
            self::assertSame('ingiltere-imalat', ASCII::to_slugify("i\u{0307}ngiltere i\u{0307}malat", '-', $language), $language);
        }
    }
}
