<?php

declare(strict_types=1);

namespace voku\tests;

use PHPUnit\Framework\TestCase;
use voku\helper\ASCII;

/**
 * Letters that depend on their position in the word or syllable (build/word_rules.php), and language-map corrections.
 *
 * @internal
 */
final class AsciiWordRulesTest extends TestCase
{
    /**
     * ELOT 743 (#4)
     */
    private const GREEK_CASES = [
        // μπ: "b" at the start and the end of a word, "mp" inside
        'μπάλα'        => 'bala',
        'λάμπα'        => 'lampa',
        // "υ" is "v" before "μ", also if "μπ" at the end of the word is "b"
        'ευμπ'         => 'evb',
        'ΑΥΜΠ'         => 'AVB',
        // a decomposed tonos (U+0301) is like the composed one
        "αυ\u{0301}ριο" => 'avrio',
        "ΑΥ\u{0301}ΡΙΟ" => 'AVRIO',
        'Μπάμπης'      => 'Bampis',
        'ΜΠΑΜΠΑΣ'      => 'BAMPAS',
        '«μπάλα»'      => '<<bala>>',
        'λάμπ.'        => 'lab.',
        // αυ, ευ, ηυ: "v" before a vowel or β γ δ ζ λ μ ν ρ, else "f" (also at the end of a word)
        'αυτός'        => 'aftos',
        'αυγό'         => 'avgo',
        'Ευρώπη'       => 'Evropi',
        'ΕΥΡΩΠΗ'       => 'EVROPI',
        'ευχαριστώ'    => 'efcharisto',
        'αύριο'        => 'avrio',
        'εφηύρε'       => 'efivre',
        'ταυ'          => 'taf',
        // a diaeresis or an accent on the first vowel separates the two vowels
        'άυλος'        => 'aylos',
        'αϋπνία'       => 'aypnia',
        'Ευρωπαϊκή'    => 'Evropaiki',
        'κοροϊδεύω'    => 'koroidevo',
        'πρωτεΐνη'     => 'proteini',
        'διυλιστήρια'  => 'diylistiria',
        // vowel pairs
        'του'          => 'tou',
        'είναι'        => 'einai',
        'Πειραιάς'     => 'Peiraias',
        'Ηράκλειο'     => 'Irakleio',
        'υιοθεσία'     => 'yiothesia',
        // γ before γ κ ξ χ
        'άγγελος'      => 'angelos',
        'ανάγκη'       => 'anagki',
        'σφίγξ'        => 'sfinx',
        'έλεγχος'      => 'elenchos',
        'ΕΛΕΓΧΟΣ'      => 'ELENCHOS',
        // letters
        'Αγορά'        => 'Agora',
        'Ξάνθη'        => 'Xanthi',
        'Κέρκυρα'      => 'Kerkyra',
        'ντομάτα τσάι τζάκι' => 'ntomata tsai tzaki',
        // Θ Χ Ψ in upper-case words
        'Θεσσαλονίκη'  => 'Thessaloniki',
        'ΘΕΣΣΑΛΟΝΙΚΗ'  => 'THESSALONIKI',
        'ΧΑΝΙΑ'        => 'CHANIA',
        'Χανιά'        => 'Chania',
        'ΨΥΧΗ'         => 'PSYCHI',
        'Θ'            => 'Th',
    ];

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
            // BGN/PCGN 1994 without its marks and without the apostrophe for "ъ"
            'tg' => ['tg', [
                'Тоҷикистон'   => 'Tojikiston',
                'Душанбе'      => 'Dushanbe',
                'Хуҷанд'       => 'Khujand',
                'Бағдод'       => 'Baghdod',
                'Ғафуров'      => 'Ghafurov',
                'ҳуқуқ'        => 'huquq',
                'рӯзгор'       => 'ruzgor',
                'хӯрдан'       => 'khurdan',
                'Саъдӣ'        => 'Sadi',
                'сурайё'       => 'surayyo',
                'каждум'       => 'kazhdum',
                'чӣ'           => 'chi',
                'эй'           => 'ey',
                'Ягонагӣ июн'  => 'Yagonagi iyun',
                'Европа'       => 'Evropa',
                // spelling before 1998
                'цирк'         => 'tsirk',
                'борщ'         => 'borsh',
                'вырь'         => 'vir',
            ]],
            // BGN/PCGN 1979 without its marks and without the apostrophes for "ъ" and "ь"; the names are examples of its table
            'ky' => ['ky', [
                'Бишкек'         => 'Bishkek',
                'Гүлчө'          => 'Gulcho',
                'Дөң-Арык'       => 'Dong-Aryk',
                'Жалал-Абад'     => 'Jalal-Abad',
                'Кызыл-Суу'      => 'Kyzyl-Suu',
                'Чүй'            => 'Chuy',
                'Лейлек'         => 'Leylek',
                'Өзгөн'          => 'Ozgon',
                'Сүлүктү'        => 'Suluktu',
                'Фергана өрөөнү' => 'Fergana oroonu',
                'Халмион'        => 'Khalmion',
                'Шопоков'        => 'Shopokov',
                'Ысык-Көл'       => 'Ysyk-Kol',
                'Эркеч-Там'      => 'Erkech-Tam',
                'Ак-Моюн'        => 'Ak-Moyun',
                'Каныш-Кыя'      => 'Kanysh-Kyya',
                'ЫСЫК-КӨЛ'       => 'YSYK-KOL',
                'цирк, борщ'     => 'tsirk, borshch',
                'объект, альбом' => 'obekt, albom',
                'ёлка'           => 'yolka',
            ]],
            // MNS 5217:2012 without its marks; the entries with commas are examples of the standard
            'mn' => ['mn', [
                'Чингис хаан'             => 'Chingis khaan',
                'Сүхбаатар'               => 'Sukhbaatar',
                'Хөвсгөл'                 => 'Khovsgol',
                'Баян-Өлгий'              => 'Bayan-Olgii',
                'Говь'                    => 'Govi',
                'ПҮРЭВ'                   => 'PUREV',
                'Еэвэн, ерөөл'            => 'Yeeven, yerool',
                'Ёроол, оёдол'            => 'Yorool, oyodol',
                'Жуулчин, ажил, Жон'      => 'Juulchin, ajil, Jon',
                'Ийм, ээжийн'             => 'Iim, eejiin',
                'Өдөр, өнөөдөр, өөрөөсөө' => 'Odor, onoodor, ooroosoo',
                'Цацаг, цэцэг'            => 'Tsatsag, tsetseg',
                'Чимэг, чадал, ач'        => 'Chimeg, chadal, ach',
                'Щорс'                    => 'Shors',
                'Оръё, суръя, гаръя'      => 'Oriyo, suriya, gariya',
                'Хааны, ахын'             => 'Khaany, akhyn',
                'Харь, барь'              => 'Khari, bari',
                'Юм, юүдэн'               => 'Yum, yuuden',
                'Ямар, ядуу, ая'          => 'Yamar, yaduu, aya',
            ]],
            'eo' => ['eo', [
                'Ĉapelo'       => 'Cxapelo',
                'eĥoŝanĝo ĉiuĵaŭde' => 'ehxosxangxo cxiujxauxde',
            ]],
            // BGN/PCGN 1981: "ո" is "vo" at the start of a word (not "ով"), "o" inside; "ու" is "u"; "ե" is "ye" at the
            // start of a word and after a vowel; "և" is "yev" at the start of a word and after a vowel (not "ը")
            'hy' => ['hy', [
                'Երևան'        => 'Yerevan',
                'ԵՐԵՎԱՆ'       => 'YEREVAN',
                'Եղեգնաձոր'    => 'Yeghegnadzor',
                'Եղիշե'        => 'Yeghishe',
                'Գայանե'       => 'Gayane',
                'հայերեն'      => 'hayeren',
                'գաե Գաե ԳԱԵ'  => 'gaye Gaye GAYE',
                'ԵՍ'           => 'YES',
                'Էջմիածին'     => 'Ejmiatsin',
                'Գյումրի և Երևան' => 'Gyumri yev Yerevan',
                // a later rule sees the output of an earlier one: "ե" after a replaced "Ե" or "և", "Ո" after "VO"
                'աեե'          => 'ayeye',
                'Եե'           => 'Yeye',
                'ևե'           => 'yevye',
                'ևԵ'           => 'yevYe',
                'ԵԵ'           => 'YEYE',
                'ՈՈՐ'          => 'VOOR',
                'ՈԵՐ'          => 'VOYER',
                'աԵՈ'          => 'aYeO',
                'աև գև ըե'     => 'ayev gev yye',
                'ով Ով ՈՎ'     => 'ov Ov OV',
                'ովքեր'        => 'ovqer',
                'Աբովյան'      => 'Abovyan',
                'որ'           => 'vor',
                'Որ'           => 'Vor',
                'ՈՐ'           => 'VOR',
                'ոսկի'         => 'voski',
                'ՈՍԿԻ'         => 'VOSKI',
                'հոր'          => 'hor',
                'ՀՈՐ'          => 'HOR',
                'Ո'            => 'Vo',
                'օրը ոչ'       => 'ory voch',
                'ուր'          => 'ur',
                'ՈՒՐ'          => 'UR',
                'Ուրախ'        => 'Urakh',
                '«ոսկի»'       => '<<voski>>',
            ]],
            // ELOT 743 (#4); the default language reads Greek letters the same way
            'el' => ['el', self::GREEK_CASES],
            'en' => ['en', self::GREEK_CASES],
            // Greeklish is not changed by ELOT 743
            'el__greeklish' => ['el__greeklish', [
                'εφηύρε'       => 'efhyre',
                'άγγελος'      => 'aggelos',
                'έλεγχος'      => 'elegxos',
                'του'          => 'tou',
                'Ευρώπη'       => 'Eurwph',
                'μπάλα'        => 'mpala',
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

            // with $use_transliterate = true, long default-language input skipped the replacement map
            self::assertSame($expected, ASCII::to_ascii($input, $language, true, false, true), $input . ' (transliterate)');
            self::assertSame(\str_repeat($expected . ' ', 20), ASCII::to_ascii($long, $language, true, false, true), $input . ' (long, transliterate)');
        }
    }

    public function testDefaultLanguageTransliterationKeepsNonGreekCharactersOfTheGreekBlock(): void
    {
        $prefix = \str_repeat('x', 70);
        // Coptic, a Greek symbol and the Greek ano teleia share the lead bytes of Greek letters
        foreach (["\u{03E2}", "\u{03D0}", "\u{0387}"] as $char) {
            self::assertSame(
                ASCII::to_transliterate($prefix . $char . 'ж', null, false),
                ASCII::to_ascii($prefix . $char . 'ж', 'en', true, false, true),
                $char
            );
        }
        // with a Greek letter, the text takes the replacement map, like "el"
        self::assertSame($prefix . 'aftos z', ASCII::to_ascii($prefix . 'αυτός ж', 'en', true, false, true));
        // also if the Greek rules replace all Greek letters ("μπ" at the end of a word)
        self::assertSame($prefix . ' b z', ASCII::to_ascii($prefix . ' μπ ж', 'en', true, false, true));
        self::assertSame($prefix . ' b z', ASCII::to_ascii($prefix . ' μπ ж', 'el', true, false, true));
        // also with Greek letters of the lead byte 0xCF only ("υ" is "u" in to_transliterate())
        self::assertSame($prefix . ' yp z', ASCII::to_ascii($prefix . ' υπ ж', 'en', true, false, true));
    }

    public function testWordRulesDoNotApplyToTheDefaultLanguage(): void
    {
        self::assertSame('Sofiia', ASCII::to_ascii('София'));
        self::assertSame('iama mozg', ASCII::to_ascii('яма мозг'));
        // the letters that Kazakh shares with Russian keep their default value
        self::assertSame('z s shh iu ia e ie', ASCII::to_ascii('ж ш щ ю я ё ъ'));
    }

    /**
     * voku/portable-ascii#214: composed, decomposed and modern spelling have the same result
     */
    public function testAncientGreekVowelPairsAreLikeModernOnes(): void
    {
        $words = [
            // composed, decomposed, modern, "el", "el__greeklish"
            ['εὐαγγέλιον', "ευ\u{0313}αγγε\u{0301}λιον", 'ευαγγέλιον', 'evangelion', 'euaggelion'],
            ['αὐτός', "αυ\u{0313}το\u{0301}ς", 'αυτός', 'aftos', 'autos'],
            ['Εὐρώπη', "Ευ\u{0313}ρω\u{0301}πη", 'Ευρώπη', 'Evropi', 'Eurwph'],
            ['οὐρανός', "ου\u{0313}ρανο\u{0301}ς", 'ουρανός', 'ouranos', 'ouranos'],
            ['τοῦ', "του\u{0342}", 'του', 'tou', 'tou'],
            ['ηὗρον', "ηυ\u{0314}\u{0342}ρον", 'ηύρον', 'ivron', 'hyron'],
            ['Ζεὺς', "Ζευ\u{0300}ς", 'Ζευς', 'Zefs', 'Zeus'],
            ['ΑὙΤΟῦ', "ΑΥ\u{0314}ΤΟυ\u{0342}", 'ΑΥΤΟυ', 'AFTOu', 'AUTOu'],
            // a vowel with an accent of ancient Greek is a vowel, too
            ['εὐῆ', "ευ\u{0313}η\u{0342}", 'ευή', 'evi', 'euh'],
            // a diaeresis separates the two vowels
            ['ἀϋτή', "α\u{0313}υ\u{0308}τη\u{0301}", 'αϋτή', 'ayti', 'ayth'],
            ['πραΰς', "πραυ\u{0308}\u{0301}ς", 'πραΰς', 'prays', 'prays'],
            ['ΑΫΤΗ', "ΑΥ\u{0308}ΤΗ", 'ΑΫΤΗ', 'AYTI', 'AYTH'],
            // as does a breathing on the first vowel
            ['ἄυλος', "α\u{0313}\u{0301}υλος", 'άυλος', 'aylos', 'aylos'],
            // no "μπ" at the start of a word
            ['ἔμπορος', "ε\u{0313}\u{0301}μπορος", 'έμπορος', 'emporos', 'emporos'],
            // "Θ" next to an upper-case letter
            ['ἈΘΗΝᾶ', "Α\u{0313}ΘΗΝα\u{0342}", 'ΑΘΗΝα', 'ATHINa', null],
        ];
        foreach ($words as [$composed, $decomposed, $modern, $greek, $greeklish]) {
            foreach ([$composed, $decomposed, $modern] as $word) {
                self::assertSame($greek, ASCII::to_ascii($word, 'el'), $word);
                self::assertSame($greek, ASCII::to_ascii($word), $word);
                self::assertSame(\str_repeat($greek . ' ', 20), ASCII::to_ascii(\str_repeat($word . ' ', 20)), $word);
                if ($greeklish !== null) {
                    self::assertSame($greeklish, ASCII::to_ascii($word, 'el__greeklish'), $word);
                }
            }
        }

        // every accented "υ" that is one character
        foreach (['ὐ', 'ὑ', 'ὒ', 'ὓ', 'ὔ', 'ὕ', 'ὖ', 'ὗ', 'ὺ', "\u{1F7B}", 'ῠ', 'ῡ', 'ῦ'] as $upsilon) {
            self::assertSame('afto', ASCII::to_ascii('α' . $upsilon . 'το'), $upsilon);
            self::assertSame('outo', ASCII::to_ascii('ο' . $upsilon . 'το'), $upsilon);
        }
        foreach (['Ὑ', 'Ὓ', 'Ὕ', 'Ὗ', 'Ὺ', "\u{1FEB}", 'Ῠ', 'Ῡ'] as $upsilon) {
            self::assertSame('AFTO', ASCII::to_ascii('Α' . $upsilon . 'ΤΟ'), $upsilon);
            self::assertSame('OUTO', ASCII::to_ascii('Ο' . $upsilon . 'ΤΟ'), $upsilon);
        }
        // more marks after a composed letter
        foreach (["ύ\u{0301}", "ύ\u{0313}", "ὐ\u{0301}", "ὑ\u{0342}"] as $upsilon) {
            self::assertSame('avrio', ASCII::to_ascii('α' . $upsilon . 'ριο'), $upsilon);
            self::assertSame('ourio', ASCII::to_ascii('ο' . $upsilon . 'ριο'), $upsilon);
        }
        foreach (["ύ\u{0308}", "υ\u{0301}\u{0308}", "υ\u{0344}", "υ\u{0313}\u{0344}"] as $upsilon) {
            self::assertSame('ayto', ASCII::to_ascii('α' . $upsilon . 'το'), $upsilon);
        }
        // code points without a character are no letters
        foreach (["\u{1F5A}", "\u{1F5C}", "\u{1F5E}"] as $unassigned) {
            self::assertSame('ATO', ASCII::to_ascii('Α' . $unassigned . 'ΤΟ', 'el'));
            self::assertSame('Th', ASCII::to_ascii('Θ' . $unassigned, 'el'));
        }
        foreach (["\u{1F16}", "\u{1F46}", "\u{1F5A}", "\u{1F7E}", "\u{1FB5}", "\u{1FC5}", "\u{1FD4}", "\u{1FF5}"] as $unassigned) {
            self::assertSame('af', ASCII::to_ascii('αυ' . $unassigned, 'el'));
        }
        // the letter before "Θ", "Χ" or "Ψ" is an upper-case one
        foreach (['ἈΘ' => "Α\u{0313}Θ", 'ἘΧ' => "Ε\u{0313}Χ", 'ἸΨ' => "Ι\u{0313}Ψ", 'ΑΫΘ' => "ΑΥ\u{0308}Θ", 'ΆΥΧ' => "Α\u{0301}ΥΧ", 'ῬΘ' => "Ρ\u{0314}Θ"] as $composed => $decomposed) {
            self::assertSame(ASCII::to_ascii($composed, 'el'), ASCII::to_ascii($decomposed, 'el'), $composed);
        }
        self::assertSame('ATH ACH APS', ASCII::to_ascii("Ἀ\u{0301}Θ Ά\u{0313}Χ ᾼ\u{0301}Ψ", 'el'));
        self::assertSame('ATH ECH IPS AYTH AYCH', ASCII::to_ascii('ἈΘ ἘΧ ἸΨ ΑΫΘ ΆΥΧ', 'el'));
        // ... also if it is "Θ", "Χ" or "Ψ" with a mark itself
        self::assertSame('ATHTH ACHCH APSPS', ASCII::to_ascii("ΑΘ\u{0301}Θ ΑΧ\u{0301}Χ ΑΨ\u{0301}Ψ", 'el'));

        foreach (['ΰ', 'ῢ', "\u{1FE3}", 'ῧ'] as $upsilon) {
            self::assertSame('ayto', ASCII::to_ascii('α' . $upsilon . 'το'), $upsilon);
        }
    }

    public function testGreekAccentedVowelPairsAreLikeUnaccentedOnes(): void
    {
        $pairs = [['ού', 'ου'], ['αί', 'αι'], ['εί', 'ει'], ['οί', 'οι'], ['υί', 'υι'], ['αύ', 'αυ'], ['εύ', 'ευ'], ['ηύ', 'ηυ']];
        foreach ($pairs as [$accented, $plain]) {
            foreach (['ρ', 'τ', ''] as $next) {
                $words = [
                    'τ' . $accented . $next => 'τ' . $plain . $next,
                    \mb_convert_case('τ' . $accented . $next, \MB_CASE_TITLE, 'UTF-8') => \mb_convert_case('τ' . $plain . $next, \MB_CASE_TITLE, 'UTF-8'),
                    \mb_strtoupper('τ' . $accented . $next, 'UTF-8') => \mb_strtoupper('τ' . $plain . $next, 'UTF-8'),
                ];
                foreach ($words as $a => $b) {
                    foreach (['el', 'en'] as $language) {
                        self::assertSame(ASCII::to_ascii((string) $b, $language), ASCII::to_ascii((string) $a, $language), $a . ' ' . $language);
                    }
                }
            }
        }
    }

    public function testGreekSlugs(): void
    {
        self::assertSame('thessaloniki-evropi-bampis', ASCII::to_slugify('ΘΕΣΣΑΛΟΝΙΚΗ Ευρώπη Μπάμπης'));
        self::assertSame('thessaloniki-evropi-bampis', ASCII::to_slugify('ΘΕΣΣΑΛΟΝΙΚΗ Ευρώπη Μπάμπης', '-', 'el'));
        // other languages use the Greek letters of the language map, without the rules of "el"
        self::assertSame('Efropi Mpampis', ASCII::to_ascii('Ευρώπη Μπάμπης', 'de'));
    }

    public function testWordRulesAreSkippedForSingleCharsOnly(): void
    {
        self::assertSame('mpala Eyropi', ASCII::to_ascii('μπάλα Ευρώπη', 'el', true, false, false, true));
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

    public function testWordRulesSeeInvalidUtf8AsCleanedFirst(): void
    {
        // a malformed byte inside a word is removed before the rules run, so it does not start a new word
        self::assertSame('aia', ASCII::to_ascii("а\x80я", 'uk'));
        self::assertSame('Mariana', ASCII::to_ascii("Мар\x80яна", 'uk'));
        self::assertSame('liniyata', ASCII::to_ascii("линия\xFFта", 'bg'));
        self::assertSame('lampa', ASCII::to_ascii("λά\x80μπα", 'el'));
        self::assertSame('lampa', ASCII::to_ascii("λά\x80μπα"));
        self::assertSame(\str_repeat('x', 70) . 'lampa', ASCII::to_ascii(\str_repeat('x', 70) . "λά\x80μπα", 'el'));
        // a letter of a rule that only the cleaned string has ("μ", then "π": no rule looks at the string before)
        self::assertSame('b', ASCII::to_ascii("μ\xFFπ", 'el'));
        self::assertSame('b', ASCII::to_ascii("μ\xFFπ"));
        self::assertSame(\str_repeat('x', 70) . ' b', ASCII::to_ascii(\str_repeat('x', 70) . " μ\xFFπ"));
        self::assertSame(' ya', ASCII::to_ascii("\xD1\xFF\x8F я", 'uk'));
    }

    /**
     * src/voku/helper/data/ascii_word_rules.php is generated from build/word_rules.php (php build/generate_data.php).
     */
    public function testGeneratedWordRulesAreUpToDate(): void
    {
        require_once __DIR__ . '/../build/generate_word_rules.php';

        // the byte classes depend on the Unicode version of PCRE: U+0560 (Armenian, Unicode 11) is a letter since then
        if (\preg_match('/^\p{L}$/u', "\u{0560}") !== 1) {
            self::markTestSkipped('The PCRE of this PHP version has a Unicode version older than 11.');
        }

        self::assertSame(\generate_word_rules(), include __DIR__ . '/../src/voku/helper/data/ascii_word_rules.php');
    }

    public function testWordRuleLanguagesAreTheLanguagesOfTheGeneratedRules(): void
    {
        $languages = (new \ReflectionClassConstant(ASCII::class, 'WORD_RULE_LANGUAGES'))->getValue();
        self::assertIsArray($languages);

        self::assertSame(
            \array_keys(include __DIR__ . '/../src/voku/helper/data/ascii_word_rules.php'),
            \array_keys($languages)
        );
    }

    /**
     * The check of a language (the value in ASCII::WORD_RULE_LANGUAGES) must match wherever one of its rules matches:
     * every rule is tried on all strings of up to three characters of the letters in its pattern (with a space, ASCII
     * letters, an apostrophe and a combining mark), and on random strings of up to eight of them.
     */
    public function testWordRuleChecksMatchWhereARuleMatches(): void
    {
        $checks = (new \ReflectionClassConstant(ASCII::class, 'WORD_RULE_LANGUAGES'))->getValue();
        self::assertIsArray($checks);
        $wordRules = include __DIR__ . '/../build/word_rules.php';

        \mt_srand(20261217);
        $tried = 0;
        $missed = [];
        foreach ($checks as $language => $check) {
            if ($check === '') {
                continue;
            }

            // the letters that the source of the rules names (the generated byte classes stand for all letters)
            \preg_match_all('/[^\x00-\x7F]/u', \implode('', \array_keys($wordRules['rules'][$language])), $matches);
            $alphabet = \array_values(\array_unique($matches[0]));
            if ($language === 'el') {
                $alphabet = \array_merge($alphabet, \preg_split('//u', 'αηοπτςΑΗΟΠΤ', -1, \PREG_SPLIT_NO_EMPTY) ?: []);
            }
            $alphabet = \array_merge($alphabet, [' ', 'a', 'B', "'", "\u{0301}"]);
            $count = \count($alphabet);

            $strings = [];
            foreach ($alphabet as $first) {
                $strings[] = $first;
                foreach ($alphabet as $second) {
                    $strings[] = $first . $second;
                    foreach ($alphabet as $third) {
                        $strings[] = $first . $second . $third;
                    }
                }
            }
            for ($i = 0; $i < 20000; ++$i) {
                $str = '';
                for ($length = \mt_rand(4, 8); $length > 0; --$length) {
                    $str .= $alphabet[\mt_rand(0, $count - 1)];
                }
                $strings[] = $str;
            }

            $rules = (include __DIR__ . '/../src/voku/helper/data/ascii_word_rules.php')[$language];
            foreach ($strings as $str) {
                ++$tried;
                if (
                    \preg_replace(\array_keys($rules), \array_values($rules), $str) !== $str
                    &&
                    \preg_match($check, $str) !== 1
                ) {
                    $missed[] = $language . ': ' . $str;
                }
            }
        }

        self::assertGreaterThan(60000, $tried);
        self::assertSame([], $missed);
    }

    public function testWordRulesAreSkippedWithoutALetterOfARule(): void
    {
        // no rule can match (no "й", "я", ... / no "αυ", "μπ", "Θ", ...): the output is that of the language map
        self::assertSame('Pryvit svit', ASCII::to_ascii('Привіт світ', 'uk'));
        self::assertSame('Kalimera kosme', ASCII::to_ascii('Καλημέρα κόσμε', 'el'));
        self::assertSame('Kalimera kosme', ASCII::to_ascii('Καλημέρα κόσμε'));
        self::assertSame('Zdravey svyat', ASCII::to_ascii('Здравей свят', 'bg'));
        // ... and with one
        self::assertSame('Yizhak', ASCII::to_ascii('Їжак', 'uk'));
        self::assertSame('yizhak', ASCII::to_ascii('їжак', 'uk'));
        self::assertSame('Evropi', ASCII::to_ascii('Ευρώπη', 'el'));
        self::assertSame('Sofia', ASCII::to_ascii('София', 'bg'));
    }

    /**
     * The byte classes of the word rules must match the Unicode properties they stand for, for every code point with
     * two UTF-8 bytes (U+0080 - U+07FF); a code point that is unassigned in the PCRE of this PHP version is skipped.
     *
     * @return iterable<string, array{0: string}>
     */
    public static function provideWordRuleByteClasses(): iterable
    {
        yield 'letter or mark' => ['[\p{L}\p{M}]'];
        yield 'upper-case letter' => ['\p{Lu}'];
        yield 'letter' => ['\p{L}'];
    }

    /**
     * @dataProvider provideWordRuleByteClasses
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('provideWordRuleByteClasses')]
    public function testWordRuleByteClasses(string $property): void
    {
        require_once __DIR__ . '/../build/generate_word_rules.php';
        $byteClass = \utf8_byte_class($property);

        $wrong = [];
        for ($codePoint = 0x80; $codePoint <= 0x7FF; ++$codePoint) {
            $char = \mb_convert_encoding(\pack('N', $codePoint), 'UTF-8', 'UTF-32BE');
            if (\preg_match('/^\p{Cn}$/u', $char) === 1) {
                continue;
            }

            if (\preg_match('/^' . $byteClass . '$/', $char) !== \preg_match('/^' . $property . '$/u', $char)) {
                $wrong[] = \sprintf('U+%04X', $codePoint);
            }
        }

        self::assertSame([], $wrong);
        // a byte of a character of three or more bytes is no letter: the classes match whole two-byte characters only
        self::assertSame(0, \preg_match('/' . $byteClass . '/', "\u{0800}\u{FFFF}"));
    }
}
