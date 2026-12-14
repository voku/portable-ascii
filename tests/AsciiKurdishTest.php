<?php

declare(strict_types=1);

namespace voku\tests;

use PHPUnit\Framework\TestCase;
use voku\helper\ASCII;

/**
 * Central Kurdish (Sorani, "ckb") in Arabic script, also used for Badini.
 *
 * @internal
 */
final class AsciiKurdishTest extends TestCase
{
    public function testCentralKurdishLanguageCode(): void
    {
        self::assertSame('ckb', ASCII::CENTRAL_KURDISH_LANGUAGE_CODE);
        self::assertSame('ckb', ASCII::getAllLanguages()['central_kurdish']);
    }

    public function testCentralKurdishToAscii(): void
    {
        $cases = [
            // cities
            ['هەولێر', 'hewler'],
            ['ھەولێر', 'hewler'], // heh doachashmee, as used on Kurdish Wikipedia
            ['دهۆک', 'dhok'],
            ['سلێمانی', 'slemani'],
            ['کەرکووک', 'kerkuk'],
            ['زاخۆ', 'zaxo'],
            ['هەڵەبجە', 'helebce'],
            ['چەمچەماڵ', 'chemchemal'],
            ['قەرەداغ', 'qeredagh'],
            // words and names
            ['ڕۆژ', 'roj'],
            ['ڤیان', 'vyan'],
            ['گوڵ', 'gul'],
            ['کوردستان', 'kurdstan'],
            ['نەورۆز', 'newroz'],
            ['پێشمەرگە', 'peshmerge'],
            ['شێخ', 'shex'],
            ['ژیان', 'jyan'],
            ['خوێندن', 'xwendn'],
            ['ئاڤ', 'av'],
            ['عەلی', 'eli'],
            // و and ی as consonants or vowels
            ['ئاو', 'aw'],
            ['شەو', 'shew'],
            ['یەک', 'yek'],
            ['دوو', 'du'],
            ['ڕووناک', 'runak'],
            ['کاروان', 'karwan'],
            ['ئەوەی', 'ewey'],
            ['نوێی', 'nwey'],
            ['دوای', 'dway'],
            ['پیاو', 'pyaw'],
            ['مێژووی', 'mejuy'],
            ['بووە', 'buwe'],
            ['کوردییەکان', 'kurdiyekan'],
            ['ووەی', 'uwey'],
            ['هاتووە', 'hatuwe'],
            ['کوردییە', 'kurdiye'],
            ['ئەنستیتوی', 'enstituy'],
            // the start of a word: "و" before another letter is "w", "ی" before "و" / "ی" is "y"
            // (a word that starts with a vowel is written with "ئ")
            ['وڵات', 'wlat'],
            ['ویست', 'wist'],
            ['یورد', 'yurd'],
            ['و', 'u'],
            ['نان و ئاو', 'nan u aw'],
            ['ئومێد', 'umed'],
            ['(وڵات)', '(wlat)'],
            // Arabic keyboard forms of ک and ی
            ['كوردي', 'kurdi'],
            ['كۆيە', 'koye'],
            ['ڤيان', 'vyan'],
            ['پياو', 'pyaw'],
            ['مێژووي', 'mejuy'],
            ['كوردى', 'kurdi'], // dotless final yeh
            ['يورد', 'yurd'],
            // sentence and digits
            ['ڕۆژی نەورۆز لە هەولێر', 'roji newroz le hewler'],
            ['١٢٣', '123'],
        ];

        foreach ($cases as [$input, $expected]) {
            self::assertSame($expected, ASCII::to_ascii($input, ASCII::CENTRAL_KURDISH_LANGUAGE_CODE), $input);
        }
    }

    /**
     * Every run of up to 4 vowel letters / و / ی gives the result of the rule in build/generate_ckb_sequences.php,
     * between consonants, at the start and at the end of a word, also with the Arabic keyboard form "ي" of "ی".
     */
    public function testCentralKurdishLetterSequencesFollowTheRule(): void
    {
        require_once __DIR__ . '/../build/generate_ckb_sequences.php';

        $alphabet = ['و', 'ی', 'ا', 'ە', 'ێ', 'ۆ'];
        $inputs = [];
        $expected = [];
        $runs = [''];
        for ($length = 1; $length <= 4; ++$length) {
            $longerRuns = [];
            foreach ($runs as $run) {
                foreach ($alphabet as $letter) {
                    $longerRuns[] = $run . $letter;
                }
            }
            $runs = $longerRuns;

            foreach ($runs as $run) {
                $rule = \ckb_rule($run);

                // the start of a word: "و" before another letter (not "وو") is "w", "ی" before "و" / "ی" is "y",
                // then the rest of the run follows a consonant
                $ruleAtTheStart = $rule;
                if (\strpos($run, 'و') === 0 && \strpos($run, 'وو') !== 0) {
                    $ruleAtTheStart = 'w' . \ckb_rule(\substr($run, \strlen('و')));
                } elseif (\strpos($run, 'یو') === 0 || \strpos($run, 'یی') === 0) {
                    $ruleAtTheStart = 'y' . \ckb_rule(\substr($run, \strlen('ی')));
                }

                foreach (
                    [
                        'ب' . $run . 'ب' => 'b' . $rule . 'b',
                        'ب' . $run => 'b' . $rule,
                        $run . 'ب' => $ruleAtTheStart . 'b',
                        'ب' . \str_replace('ی', 'ي', $run) . 'ب' => 'b' . $rule . 'b',
                    ] as $input => $output
                ) {
                    $input = (string) $input;
                    self::assertSame($output, ASCII::to_ascii($input, 'ckb'), $input);
                    $inputs[] = $input;
                    $expected[] = $output;
                }
            }
        }

        // inputs longer than 64 bytes take a different replacement path
        self::assertSame(\implode(' ', $expected), ASCII::to_ascii(\implode(' ', $inputs), 'ckb'));
    }

    /**
     * Laravel's Str::slug() and Str::ascii() call to_ascii() with "en" by default: the Kurdish letters are kept, but
     * the Kurdish rules for multiple letters (و and ی as w and y next to a vowel) need "ckb", e.g.
     * Str::slug($title, '-', 'ckb'), because in the all-languages map they would slow down long Arabic and Persian text.
     */
    public function testKurdishLettersAreKeptForTheDefaultLanguage(): void
    {
        $cases = [
            ['هەولێر', 'heoler'],
            ['دهۆک', 'dhok'],
            ['سلێمانی', 'slemany'],
            ['ڕۆژ', 'rozh'],
            ['ڤیان', 'vyan'],
            ['گوڵ', 'gol'],
        ];

        foreach ($cases as [$input, $expected]) {
            self::assertSame($expected, ASCII::to_ascii($input), $input);
        }
    }

    public function testCentralKurdishSlugify(): void
    {
        self::assertSame('roji-newroz-le-hewler', ASCII::to_slugify('ڕۆژی نەورۆز لە هەولێر', '-', 'ckb'));
    }

    public function testCentralKurdishExtraSymbols(): void
    {
        self::assertSame('2  ko  2  yeksan  4', ASCII::to_ascii('2 + 2 = 4', 'ckb', true, true));
    }

    /**
     * The Kurdish map must not change Persian, Arabic, Urdu or Pashto output.
     */
    public function testOtherArabicScriptLanguagesKeepTheirOutput(): void
    {
        // [language, input, output for the language, output for "en"]
        $cases = [
            ['fa', 'او', 'ao', 'ao'],
            ['fa', 'طاووس', 'taoos', 'taoos'],
            ['fa', 'خواهر', 'khoahr', 'khoahr'],
            ['fa', 'پاییز', 'payyz', 'payyz'],
            ['fa', 'عنوان', 'anoan', 'aanoan'],
            ['fa', 'دانشگاه تهران', 'danshgah thran', 'danshgah thran'],
            ['ar', 'والتي', 'oalty', 'oalty'],
            ['ar', 'كانوا', 'kanoa', 'kanoa'],
            ['ar', 'طاووس', 'taoos', 'taoos'],
            ['ar', 'السلام عليكم', 'alslam aalykm', 'alslam aalykm'],
            // the start of a word and "ى" are Kurdish rules ("ckb") only
            ['ar', 'وزير', 'ozyr', 'ozyr'],
            ['ar', 'موسى', 'mos', 'mos'],
            ['ur', 'اور', 'aor', 'aor'],
            ['ur', 'ہوائی', 'hoayy', 'oayy'],
            ['ur', 'اردو زبان', 'ardo zban', 'ardo zban'],
            ['ps', 'ښوونکی', 'Soonky', 'oonky'],
            ['ps', 'پښتو', 'pSto', 'pto'],
            ['ps', 'او', 'ao', 'ao'],
        ];

        foreach ($cases as [$language, $input, $expected, $expectedEn]) {
            self::assertSame($expected, ASCII::to_ascii($input, $language), "$input ($language)");
            self::assertSame($expected, ASCII::to_ascii($input, $language, true, false, false, true), "$input ($language, single chars only)");
            self::assertSame($expected, ASCII::to_ascii($input, $language, true, true), "$input ($language, extra symbols)");
            self::assertSame($expectedEn, ASCII::to_ascii($input), "$input (en)");

            // inputs longer than 64 bytes take a different replacement path
            $long = \str_repeat($input . ' ', 12);
            self::assertSame(\str_repeat($expected . ' ', 12), ASCII::to_ascii($long, $language), "$input ($language, long)");
            self::assertSame(\str_repeat($expectedEn . ' ', 12), ASCII::to_ascii($long), "$input (en, long)");
        }
    }

    /**
     * Multi-character keys made only of letters that Persian and Arabic also use
     * must give the same result as replacing letter by letter, except for "ckb".
     */
    public function testSharedLetterSequencesStayLetterByLetterForOtherLanguages(): void
    {
        $sequences = ['وا', 'او', 'وو', 'یی', 'یا', 'ای', 'وای', 'واو', 'یای', 'یاو', 'ووا', 'ووی', 'ووو', 'اوا', 'ییا'];
        foreach (\array_keys(ASCII::charsArrayWithSingleLanguageValues(false, false)) as $key) {
            $key = (string) $key;
            if (
                \preg_match('/^[\x{0600}-\x{06FF}]{2,}$/u', $key) === 1
                &&
                \preg_match('/[ەێۆڵڕڤھۊ]/u', $key) !== 1
            ) {
                $sequences[] = $key;
            }
        }

        foreach (\array_unique($sequences) as $sequence) {
            $letters = \preg_split('//u', $sequence, -1, \PREG_SPLIT_NO_EMPTY);
            foreach (['en', 'fa', 'ar', 'ur', 'ps'] as $language) {
                $letterByLetter = '';
                foreach ($letters as $letter) {
                    $letterByLetter .= ASCII::to_ascii($letter, $language);
                }

                self::assertSame($letterByLetter, ASCII::to_ascii($sequence, $language), "$sequence ($language)");
            }
        }
    }

    /**
     * ڤ (Arabic loanwords) and ھ (Urdu) were dropped for "en" before; they are mapped now.
     */
    public function testLettersThatWereDroppedBeforeAreNowTransliterated(): void
    {
        self::assertSame('vydyo', ASCII::to_ascii('ڤيديو', 'ar'));
        self::assertSame('vydyo', ASCII::to_ascii('ڤيديو'));
        self::assertSame('bhy', ASCII::to_ascii('بھی'));
        self::assertSame('bhy', ASCII::to_ascii('بھی', 'ur'));
    }
}
