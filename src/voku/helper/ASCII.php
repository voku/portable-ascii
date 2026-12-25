<?php

declare(strict_types=1);

namespace voku\helper;

/**
 * ## 🇷🇺 Русским гражданам
 * В Украине сейчас идет война. Силами РФ наносятся удары по гражданской инфраструктуре в [Харькове][1], [Киеве][2], [Чернигове][3], [Сумах][4], [Ирпене][5] и десятках других городов. Гибнут люди - и гражданское население, и военные, в том числе российские призывники, которых бросили воевать. Чтобы лишить собственный народ доступа к информации, правительство РФ запретило называть войну войной, закрыло независимые СМИ и принимает сейчас ряд диктаторских законов. Эти законы призваны заткнуть рот всем, кто против войны. За обычный призыв к миру сейчас можно получить несколько лет тюрьмы.
 * Не молчите! Молчание - знак вашего согласия с политикой российского правительства.
 *  **Вы можете сделать выбор НЕ МОЛЧАТЬ.**
 * ---
 * ## 🇺🇸 To people of Russia
 * There is a war in Ukraine right now. The forces of the Russian Federation are attacking civilian infrastructure in [Kharkiv][1], [Kyiv][2], [Chernihiv][3], [Sumy][4], [Irpin][5] and dozens of other cities. People are dying – both civilians and military servicemen, including Russian conscripts who were thrown into the fighting. In order to deprive its own people of access to information, the government of the Russian Federation has forbidden calling a war a war, shut down independent media and is passing a number of dictatorial laws. These laws are meant to silence all those who are against war. You can be jailed for multiple years for simply calling for peace.
 * Do not be silent! Silence is a sign that you accept the Russian government's policy.
 * **You can choose NOT TO BE SILENT.**
 * ---
 * - [1] https://cloudfront-us-east-2.images.arcpublishing.com/reuters/P7K2MSZDGFMIJPDD7CI2GIROJI.jpg "Kharkiv under attack"
 * - [2] https://gdb.voanews.com/01bd0000-0aff-0242-fad0-08d9fc92c5b3_cx0_cy5_cw0_w1023_r1_s.jpg "Kyiv under attack"
 * - [3] https://ichef.bbci.co.uk/news/976/cpsprodpb/163DD/production/_123510119_hi074310744.jpg "Chernihiv under attack"
 * - [4] https://www.youtube.com/watch?v=8K-bkqKKf2A "Sumy under attack"
 * - [5] https://cloudfront-us-east-2.images.arcpublishing.com/reuters/K4MTMLEHTRKGFK3GSKAT4GR3NE.jpg "Irpin under attack"
 *
 * @psalm-immutable
 */
final class ASCII
{
    //
    // INFO: https://en.wikipedia.org/wiki/List_of_ISO_639-1_codes
    //

    const UZBEK_LANGUAGE_CODE = 'uz';

    const TURKMEN_LANGUAGE_CODE = 'tk';

    const THAI_LANGUAGE_CODE = 'th';

    const PASHTO_LANGUAGE_CODE = 'ps';

    const ORIYA_LANGUAGE_CODE = 'or';

    const MONGOLIAN_LANGUAGE_CODE = 'mn';

    const KOREAN_LANGUAGE_CODE = 'ko';

    const KIRGHIZ_LANGUAGE_CODE = 'ky';

    const ARMENIAN_LANGUAGE_CODE = 'hy';

    const BENGALI_LANGUAGE_CODE = 'bn';

    const BELARUSIAN_LANGUAGE_CODE = 'be';

    const AMHARIC_LANGUAGE_CODE = 'am';

    const JAPANESE_LANGUAGE_CODE = 'ja';

    const CHINESE_LANGUAGE_CODE = 'zh';

    const DUTCH_LANGUAGE_CODE = 'nl';

    const ITALIAN_LANGUAGE_CODE = 'it';

    const MACEDONIAN_LANGUAGE_CODE = 'mk';

    const PORTUGUESE_LANGUAGE_CODE = 'pt';

    const GREEKLISH_LANGUAGE_CODE = 'el__greeklish';

    const GREEK_LANGUAGE_CODE = 'el';

    const HINDI_LANGUAGE_CODE = 'hi';

    const SWEDISH_LANGUAGE_CODE = 'sv';

    const TURKISH_LANGUAGE_CODE = 'tr';

    const BULGARIAN_LANGUAGE_CODE = 'bg';

    const HUNGARIAN_LANGUAGE_CODE = 'hu';

    const MYANMAR_LANGUAGE_CODE = 'my';

    const CROATIAN_LANGUAGE_CODE = 'hr';

    const FINNISH_LANGUAGE_CODE = 'fi';

    const GEORGIAN_LANGUAGE_CODE = 'ka';

    const RUSSIAN_LANGUAGE_CODE = 'ru';

    const RUSSIAN_PASSPORT_2013_LANGUAGE_CODE = 'ru__passport_2013';

    const RUSSIAN_GOST_2000_B_LANGUAGE_CODE = 'ru__gost_2000_b';

    const UKRAINIAN_LANGUAGE_CODE = 'uk';

    const KAZAKH_LANGUAGE_CODE = 'kk';

    public const TAJIK_LANGUAGE_CODE = 'tg';

    const CZECH_LANGUAGE_CODE = 'cs';

    const DANISH_LANGUAGE_CODE = 'da';

    const POLISH_LANGUAGE_CODE = 'pl';

    const ROMANIAN_LANGUAGE_CODE = 'ro';

    const ESPERANTO_LANGUAGE_CODE = 'eo';

    const ESTONIAN_LANGUAGE_CODE = 'et';

    const LATVIAN_LANGUAGE_CODE = 'lv';

    const LITHUANIAN_LANGUAGE_CODE = 'lt';

    const NORWEGIAN_LANGUAGE_CODE = 'no';

    const VIETNAMESE_LANGUAGE_CODE = 'vi';

    const ARABIC_LANGUAGE_CODE = 'ar';

    const PERSIAN_LANGUAGE_CODE = 'fa';

    const CENTRAL_KURDISH_LANGUAGE_CODE = 'ckb';

    const SERBIAN_LANGUAGE_CODE = 'sr';

    const SERBIAN_CYRILLIC_LANGUAGE_CODE = 'sr__cyr';

    const SERBIAN_LATIN_LANGUAGE_CODE = 'sr__lat';

    const AZERBAIJANI_LANGUAGE_CODE = 'az';

    const SLOVAK_LANGUAGE_CODE = 'sk';

    const FRENCH_LANGUAGE_CODE = 'fr';

    const FRENCH_AUSTRIAN_LANGUAGE_CODE = 'fr_at';

    const FRENCH_SWITZERLAND_LANGUAGE_CODE = 'fr_ch';

    const GERMAN_LANGUAGE_CODE = 'de';

    const GERMAN_AUSTRIAN_LANGUAGE_CODE = 'de_at';

    const GERMAN_SWITZERLAND_LANGUAGE_CODE = 'de_ch';

    const ENGLISH_LANGUAGE_CODE = 'en';

    const EXTRA_LATIN_CHARS_LANGUAGE_CODE = 'latin';

    const EXTRA_WHITESPACE_CHARS_LANGUAGE_CODE = ' ';

    const EXTRA_MSWORD_CHARS_LANGUAGE_CODE = 'msword';

    /**
     * @var array<string, array<string, string>>|null
     */
    private static $ASCII_MAPS;

    /**
     * @var array<string, array<string, string>>|null
     */
    private static $ASCII_MAPS_AND_EXTRAS;

    /**
     * @var array<string, array<string, string>>|null
     */
    private static $ASCII_EXTRAS;

    /**
     * url: https://en.wikipedia.org/wiki/Wikipedia:ASCII#ASCII_printable_characters
     *
     * @var string
     */
    private static $REGEX_ASCII = "[^\x09\x0A\x0D\x20-\x7E]";

    private const REGEX_PRINTABLE_ASCII = '[^\x20-\x7E]';

    /**
     * UTF-8 continuation bytes (10xxxxxx), e.g. for "strspn()".
     *
     * @var string
     */
    private static $UTF8_CONTINUATION_BYTES = "\x80\x81\x82\x83\x84\x85\x86\x87\x88\x89\x8A\x8B\x8C\x8D\x8E\x8F"
        . "\x90\x91\x92\x93\x94\x95\x96\x97\x98\x99\x9A\x9B\x9C\x9D\x9E\x9F"
        . "\xA0\xA1\xA2\xA3\xA4\xA5\xA6\xA7\xA8\xA9\xAA\xAB\xAC\xAD\xAE\xAF"
        . "\xB0\xB1\xB2\xB3\xB4\xB5\xB6\xB7\xB8\xB9\xBA\xBB\xBC\xBD\xBE\xBF";

    /**
     * bidirectional text chars
     *
     * url: https://www.w3.org/International/questions/qa-bidi-unicode-controls
     *
     * @var array<int, string>
     */
    private static $BIDI_UNI_CODE_CONTROLS_TABLE = [
        // LEFT-TO-RIGHT EMBEDDING (use -> dir = "ltr")
        8234 => "\xE2\x80\xAA",
        // RIGHT-TO-LEFT EMBEDDING (use -> dir = "rtl")
        8235 => "\xE2\x80\xAB",
        // POP DIRECTIONAL FORMATTING // (use -> </bdo>)
        8236 => "\xE2\x80\xAC",
        // LEFT-TO-RIGHT OVERRIDE // (use -> <bdo dir = "ltr">)
        8237 => "\xE2\x80\xAD",
        // RIGHT-TO-LEFT OVERRIDE // (use -> <bdo dir = "rtl">)
        8238 => "\xE2\x80\xAE",
        // LEFT-TO-RIGHT ISOLATE // (use -> dir = "ltr")
        8294 => "\xE2\x81\xA6",
        // RIGHT-TO-LEFT ISOLATE // (use -> dir = "rtl")
        8295 => "\xE2\x81\xA7",
        // FIRST STRONG ISOLATE // (use -> dir = "auto")
        8296 => "\xE2\x81\xA8",
        // POP DIRECTIONAL ISOLATE
        8297 => "\xE2\x81\xA9",
    ];

    /**
     * Transliteration placeholders used by the generated data tables.
     *
     * @var array<string, true>
     */
    private const UNKNOWN_TRANSLITERATION_MARKERS = [
        '[?]' => true,
        '[?] ' => true,
    ];

    /**
     * Match exactly the structurally valid multibyte UTF-8 sequences defined by RFC 3629.
     *
     * The ranges mirror those used in clean() and deliberately exclude:
     *   - 0xC0/0xC1 lead bytes (overlong 2-byte sequences such as "\xC0\xAF" for "/")
     *   - \xE0 followed by \x80–\x9F (overlong 3-byte sequences)
     *   - \xED followed by \xA0–\xBF (UTF-16 surrogate halves U+D800–U+DFFF)
     *   - \xF0 followed by \x80–\x8F (overlong 4-byte sequences)
     *   - \xF4 followed by \x90–\xBF, and \xF5–\xFF (code points above U+10FFFF)
     *
     * Without this strictness the later ordinal arithmetic (ord – 192/224/240) would
     * silently decode overlong sequences into their ASCII equivalents (e.g. "\xC0\xAF" → "/"),
     * introducing an input-sanitization bypass even though clean() already strips them.
     *
     * @var string
     */
    /**
     * A valid multibyte UTF-8 sequence (no overlong forms, no surrogates, nothing above U+10FFFF); the alternatives
     * start with different lead bytes, the common 2- and 3-byte ones are tried first.
     */
    private const UTF8_MULTIBYTE_SEQUENCE = '[\xC2-\xDF][\x80-\xBF]|[\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}|\xE0[\xA0-\xBF][\x80-\xBF]|\xED[\x80-\x9F][\x80-\xBF]|\xF0[\x90-\xBF][\x80-\xBF]{2}|[\xF1-\xF3][\x80-\xBF]{3}|\xF4[\x80-\x8F][\x80-\xBF]{2}';

    private const UTF8_MULTIBYTE_SEQUENCE_RX = '/' . self::UTF8_MULTIBYTE_SEQUENCE . '/';


    /**
     * A Greek letter as UTF-8 bytes: U+0386, U+0388-U+038A, U+038C, U+038E-U+03A1, U+03A3-U+03CE.
     */
    private const GREEK_LETTER_BYTES = '\xCE[\x86\x88-\x8A\x8C\x8E-\xA1\xA3-\xBF]|\xCF[\x80-\x8E]';

    /**
     * "α", "ε", "η", "ο" (or upper case), then "υ" (or upper case) with an accent or breathing of ancient Greek (U+1F50 -
     * U+1F5F, U+1F7A, U+1F7B, U+1FE0, U+1FE1, U+1FE6, U+1FE8 - U+1FEB) or with a combining mark (U+0300 - U+036F), as
     * bytes for a regex.
     */
    private const GREEK_ACCENTED_VOWEL_PAIR = '(?<=\xCE[\x91\x95\x97\x9F\xB1\xB5\xB7\xBF])\xE1(?:\xBD[\x90-\x9F\xBA\xBB]|\xBF[\xA0\xA1\xA6\xA8-\xAB])|(?<=\xCE[\x91\x95\x97\x9F\xB1\xB5\xB7\xBF](?:\xCF[\x85\x8D]|\xCE[\x8E\xA5]))[\xCC\xCD]';

    /**
     * The names in the maps with one underscore. For all others, a part after "_" is a region or script without a map of
     * its own (see ASCII::get_language()). The list avoids to load the maps for the name.
     */
    private const NAMES_WITH_UNDERSCORE = [
        self::GERMAN_AUSTRIAN_LANGUAGE_CODE    => true,
        self::GERMAN_SWITZERLAND_LANGUAGE_CODE => true,
        self::FRENCH_AUSTRIAN_LANGUAGE_CODE    => true,
        self::FRENCH_SWITZERLAND_LANGUAGE_CODE => true,
        'currency_short'                       => true,
        'latin_symbols'                        => true,
    ];

    /**
     * Matches every string with a decomposed letter of data/ascii_compositions.php (generated from
     * build/compositions.php), so that ASCII::to_transliterate() only loads and uses the list where it is needed; a test
     * compares it with the list. It is written in bytes and starts with a byte that is rare in the text of the script, not
     * with the first byte of its letters: "\xE0" is a part of every Hindi letter. That makes it 3 times faster there.
     */
    private const DECOMPOSED_LETTER_RX = '/'
        // the sign nukta: Bengali, Gurmukhi and Odia; Devanagari
        . '\xBC(?<=\xE0[\xA6\xA8\xAC]\xBC|[\xA8\xB0\xB3]\xE0\xA4\xBC)'
        // Japanese: U+3099, U+309A; half-width: U+FF9E, U+FF9F
        . '|(?<=\xE3\x82)[\x99\x9A]|\xEF\xBE[\x9E\x9F]'
        // Cyrillic with U+0300, U+0301, U+0306 or U+0308; Arabic script: U+0653 - U+0655
        . '|\xCC[\x80\x81\x86\x88](?<=[\xD0\xD1][\x80-\xBF]..)|(?<=\xD9)[\x93-\x95]'
        . '|(?<=\xE0)(?:'
        // vowel signs (if the mark is also a letter of its own, with the first part): Bengali, Odia, Tamil
        . '\xA7\x87\xE0(?:\xA6\xBE|\xA7\x97)|\xAD(?:[\x96\x97]|\x87\xE0\xAC\xBE)|\xAF(?:\x97|[\x86\x87]\xE0\xAE\xBE)'
        // Telugu, Kannada, Malayalam, Sinhala
        . '|\xB1\x96|\xB3(?:[\x95\x96]|\x86\xE0\xB3\x82)|\xB5(?:\x97|[\x86\x87]\xE0\xB4\xBE)|\xB7\x99\xE0\xB7[\x8A\x8F\x9F]'
        . ')'
        // Burmese
        . '|\xAE(?<=\xE1\x80\xA5\xE1\x80\xAE)'
        . '/s';

    /**
     * Strings of up to 64 bytes with more non-ASCII characters use the replacement map of long strings, if it has at
     * most 256 entries.
     */
    private const SHORT_STRING_MAX_SCANNED_CHARS = 8;

    /**
     * The languages with rules for letters that depend on their position in the word, which run before the language
     * map: their patterns are generated from build/word_rules.php into data/ascii_word_rules.php.
     *
     * The value is a pattern that matches every string in which a rule of the language can match ("": the rules always
     * run), so that the rules only run where they are needed: one preg_match() instead of e.g. the ten rules of
     * Ukrainian. It is written in bytes (PCRE then compares one byte of every letter, not ten letters), and a test
     * compares it with the rules.
     */
    private const WORD_RULE_LANGUAGES = [
        self::CENTRAL_KURDISH_LANGUAGE_CODE => '',
        // "и" / "И", then "я" / "Я"
        self::BULGARIAN_LANGUAGE_CODE       => '/\xD0[\x98\xB8](?:\xD1\x8F|\xD0\xAF)/',
        // "Є", "Ї", "Й", "й", "Ю", "Я" or "ю", "я", "є", "ї" ("Й" and "Ї" also decomposed: with U+0306 or U+0308)
        self::UKRAINIAN_LANGUAGE_CODE       => '/\xD0[\x84\x87\x99\xAE\xAF\xB9]|\xD1[\x8E\x8F\x94\x97]|\xCC[\x86\x88]/',
        self::ARMENIAN_LANGUAGE_CODE        => '',
        // "α", "ε", "η" (or upper case), then "υ", "ύ" (or upper case); "μ" / "Μ", then "π" / "Π"; "Θ", "Χ", "Ψ"; or a
        // vowel pair as below
        self::GREEK_LANGUAGE_CODE           => '/\xCE[\x91\x95\x97\xB1\xB5\xB7](?:\xCF[\x85\x8D]|\xCE[\x8E\xA5])|\xCE[\x9C\xBC](?:\xCF\x80|\xCE\xA0)|\xCE[\x98\xA7\xA8]|' . self::GREEK_ACCENTED_VOWEL_PAIR . '/',
        self::GREEKLISH_LANGUAGE_CODE       => '/' . self::GREEK_ACCENTED_VOWEL_PAIR . '/',
        self::MYANMAR_LANGUAGE_CODE         => '',
    ];

    /**
     * Get all languages from the constants "ASCII::.*LANGUAGE_CODE".
     *
     * @return array<string, string>
     *                                 <p>An associative array where the key is the constant name in lowercase,
     *                                 without "_LANGUAGE_CODE" (e.g. "german_austrian"; the "EXTRA_*" constants
     *                                 keep their full name), and the value is the language code (e.g. "de_at").</p>
     */
    public static function getAllLanguages(): array
    {
        // init
        static $LANGUAGES = null;

        if ($LANGUAGES === null) {
            $LANGUAGES = [];

            foreach ((new \ReflectionClass(__CLASS__))->getConstants() as $constant => $lang) {
                // getConstants() also returns the private helper constants (regexes, marker lists)
                if (\substr($constant, -14) !== '_LANGUAGE_CODE') {
                    continue;
                }

                if (\strpos($constant, 'EXTRA') !== false) {
                    $LANGUAGES[\strtolower($constant)] = $lang;
                } else {
                    $LANGUAGES[\strtolower(\str_replace('_LANGUAGE_CODE', '', $constant))] = $lang;
                }
            }
        }

        return $LANGUAGES;
    }

    /**
     * Returns an replacement array for ASCII methods.
     *
     * EXAMPLE: <code>
     * $array = ASCII::charsArray();
     * var_dump($array['ru']['б']); // 'b'
     * </code>
     *
     * @param bool $replace_extra_symbols [optional] <p>Add some more replacements e.g. "£" with " pound ".</p>
     *
     * @psalm-pure
     *
     * @return array<string, array<string , string>>
     *                                               <p>An array where the key is the language code, and the value is
     *                                               an associative array mapping original characters to their replacements.</p>
     */
    public static function charsArray(bool $replace_extra_symbols = false): array
    {
        if ($replace_extra_symbols) {
            self::prepareAsciiAndExtrasMaps();

            return self::$ASCII_MAPS_AND_EXTRAS ?? [];
        }

        self::prepareAsciiMaps();

        return self::$ASCII_MAPS ?? [];
    }

    /**
     * Returns an replacement array for ASCII methods with a mix of multiple languages.
     *
     * EXAMPLE: <code>
     * $array = ASCII::charsArrayWithMultiLanguageValues();
     * var_dump($array['b']); // ['β', 'б', 'ဗ', 'ბ', 'ب']
     * </code>
     *
     * @param bool $replace_extra_symbols [optional] <p>Add some more replacements e.g. "£" with " pound ".</p>
     *
     * @psalm-pure
     *
     * @return array<int|string, list<string>>
     *                                         <p>An array where the key is the replacement and the value is the list of
     *                                         characters replaced by it. Numeric replacements such as "0" or "1000"
     *                                         become integer keys, as PHP stores numeric string keys as integers.</p>
     */
    public static function charsArrayWithMultiLanguageValues(bool $replace_extra_symbols = false): array
    {
        static $CHARS_ARRAY = [];

        if (!isset($CHARS_ARRAY[$replace_extra_symbols])) {
            // init
            $return = [];
            $language_all_chars = self::charsArrayWithSingleLanguageValues(
                $replace_extra_symbols,
                false
            );

            /* @noinspection AlterInForeachInspection | ok here */
            foreach ($language_all_chars as $key => &$value) {
                $return[$value][] = $key;
            }

            $CHARS_ARRAY[$replace_extra_symbols] = $return;
        }

        return $CHARS_ARRAY[$replace_extra_symbols];
    }

    /**
     * Returns an replacement array for ASCII methods with one language.
     *
     * For example, German will map 'ä' to 'ae', while other languages
     * will simply return e.g. 'a'.
     *
     * EXAMPLE: <code>
     * $array = ASCII::charsArrayWithOneLanguage('ru');
     * $tmpKey = \array_search('yo', $array['replace']);
     * echo $array['orig'][$tmpKey]; // 'ё'
     * </code>
     *
     * @param string $language              [optional] <p>Language of the source string e.g.: en, de_at, or de-ch. A
     *                                      region without a map of its own has the map of the language, e.g. "uk"
     *                                      for "uk_UA". (default is 'en') | ASCII::*_LANGUAGE_CODE</p>
     * @param bool   $replace_extra_symbols [optional] <p>Add some more replacements e.g. "£" with " pound ".</p>
     * @param bool   $asOrigReplaceArray    [optional] <p>TRUE === return {orig: list<string>, replace: list<string>}
     *                                      array</p>
     *
     * @psalm-pure
     *
     * @return ($asOrigReplaceArray is true ? array{orig: list<string>, replace: list<string>} : array<string, string>)
     */
    public static function charsArrayWithOneLanguage(
        string $language = self::ENGLISH_LANGUAGE_CODE,
        bool $replace_extra_symbols = false,
        bool $asOrigReplaceArray = true
    ): array {
        $language = self::get_language($language);

        // init
        static $CHARS_ARRAY = [];

        // check static cache
        if (!isset($CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language])) {
            if ($replace_extra_symbols) {
                self::prepareAsciiAndExtrasMaps();

                if (isset(self::$ASCII_MAPS_AND_EXTRAS[$language])) {
                    $tmpArray = self::$ASCII_MAPS_AND_EXTRAS[$language];

                    if ($asOrigReplaceArray) {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = [
                            'orig'    => \array_keys($tmpArray),
                            'replace' => \array_values($tmpArray),
                        ];
                    } else {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = $tmpArray;
                    }
                } else {
                    if ($asOrigReplaceArray) {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = [
                            'orig'    => [],
                            'replace' => [],
                        ];
                    } else {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = [];
                    }
                }
            } else {
                self::prepareAsciiMaps();

                if (isset(self::$ASCII_MAPS[$language])) {
                    $tmpArray = self::$ASCII_MAPS[$language];

                    if ($asOrigReplaceArray) {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = [
                            'orig'    => \array_keys($tmpArray),
                            'replace' => \array_values($tmpArray),
                        ];
                    } else {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = $tmpArray;
                    }
                } else {
                    if ($asOrigReplaceArray) {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = [
                            'orig'    => [],
                            'replace' => [],
                        ];
                    } else {
                        $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language] = [];
                    }
                }
            }
        }

        return $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray][$language];
    }

    /**
     * Returns an replacement array for ASCII methods with multiple languages.
     *
     * EXAMPLE: <code>
     * $array = ASCII::charsArrayWithSingleLanguageValues();
     * $tmpKey = \array_search('hnaik', $array['replace']);
     * echo $array['orig'][$tmpKey]; // '၌'
     * </code>
     *
     * @param bool $replace_extra_symbols [optional] <p>Add some more replacements e.g. "£" with " pound ".</p>
     * @param bool $asOrigReplaceArray    [optional] <p>TRUE === return {orig: list<string>, replace: list<string>}
     *                                    array</p>
     *
     * @psalm-pure
     *
     * @return ($asOrigReplaceArray is true ? array{orig: list<string>, replace: list<string>} : array<string, string>)
     */
    public static function charsArrayWithSingleLanguageValues(
        bool $replace_extra_symbols = false,
        bool $asOrigReplaceArray = true
    ): array {
        // init
        static $CHARS_ARRAY = [];

        if (!isset($CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray])) {
            // precomputed by build/generate_data.php: all language maps merged (later languages win)
            $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray] = self::getData(
                $replace_extra_symbols ? 'ascii_all_languages_extras' : 'ascii_all_languages'
            );

            if ($asOrigReplaceArray) {
                $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray] = [
                    'orig'    => \array_keys($CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray]),
                    'replace' => \array_values($CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray]),
                ];
            }
        }

        return $CHARS_ARRAY[$replace_extra_symbols][$asOrigReplaceArray];
    }

    /**
     * Accepts a string and removes all non-UTF-8 characters from it + extras if needed.
     *
     * @param string $str                         <p>The string to be sanitized.</p>
     * @param bool   $normalize_whitespace        [optional] <p>Set to true, if you need to normalize the
     *                                            whitespace.</p>
     * @param bool   $normalize_msword            [optional] <p>Set to true, if you need to normalize MS Word chars
     *                                            e.g.: "…"
     *                                            => "..."</p>
     * @param bool   $keep_non_breaking_space     [optional] <p>Set to true, to keep non-breaking-spaces, in
     *                                            combination with
     *                                            $normalize_whitespace</p>
     * @param bool   $remove_invisible_characters [optional] <p>Set to false, if you not want to remove invisible
     *                                            characters e.g.: "\0"</p>
     * @param bool   $remove_invalid_utf8         [optional] <p>Set to true to discard malformed UTF-8 byte
     *                                            sequences before other normalization steps.</p>
     *
     * @psalm-pure
     *
     * @return string
     *                <p>A clean UTF-8 string.</p>
     */
    public static function clean(
        string $str,
        bool $normalize_whitespace = true,
        bool $keep_non_breaking_space = false,
        bool $normalize_msword = true,
        bool $remove_invisible_characters = true,
        bool $remove_invalid_utf8 = true
    ): string {
        if ($remove_invalid_utf8) {
            /**
             * @psalm-suppress ImpureStaticVariable
             *
             * @var bool|null
             */
            static $SUPPORT_MB_CHECK = null;

            if ($SUPPORT_MB_CHECK === null) {
                $SUPPORT_MB_CHECK = \PHP_VERSION_ID >= 80300 && \extension_loaded('mbstring');
            }

            // since PHP 8.3, "mb_check_encoding()" is fast enough to return valid input (the usual case) early;
            // on older versions the regex alone is faster than any check before it
            if ($SUPPORT_MB_CHECK !== true || !\mb_check_encoding($str, 'UTF-8')) {
                // remove overlong forms, surrogates, code points above U+10FFFF, truncated sequences and stray bytes:
                // only the invalid bytes match, the valid characters before them (whole ASCII runs at once) are skipped
                $str_tmp = \preg_replace('/\G(?:[\x00-\x7F]++|' . self::UTF8_MULTIBYTE_SEQUENCE . ')*+\K[\x80-\xFF]/', '', $str);

                if ($str_tmp === null) {
                    // PCRE can fail on very long input (e.g. "pcre.backtrack_limit" without JIT): use the old regex,
                    // its chunks of at most 100 characters per match keep it from hitting the limit
                    //
                    // http://stackoverflow.com/questions/1401317/remove-non-utf8-characters-from-string
                    $regex = '/
                      (
                        (?: [\x00-\x7F]                           # single-byte sequences   0xxxxxxx
                        |   [\xC2-\xDF][\x80-\xBF]                # double-byte sequences   110xxxxx 10xxxxxx
                        |   \xE0[\xA0-\xBF][\x80-\xBF]            # triple-byte sequences   excluding overlongs
                        |   [\xE1-\xEC\xEE-\xEF][\x80-\xBF]{2}    # triple-byte sequences   excluding surrogates
                        |   \xED[\x80-\x9F][\x80-\xBF]            # triple-byte sequences   excluding surrogates
                        |   \xF0[\x90-\xBF][\x80-\xBF]{2}         # quadruple-byte sequences excluding overlongs
                        |   [\xF1-\xF3][\x80-\xBF]{3}             # quadruple-byte sequences
                        |   \xF4[\x80-\x8F][\x80-\xBF]{2}         # quadruple-byte sequences up to U+10FFFF
                        ){1,100}                                  # ...one or more times
                      )
                    | ( [\x80-\xBF] )                             # invalid byte in range 10000000 - 10111111
                    | ( [\xC0-\xFF] )                             # invalid byte in range 11000000 - 11111111
                    /x';

                    // if PCRE fails anyway, return "" as before: never invalid UTF-8, and the regex calls below
                    // reset "preg_last_error()", so the caller could not notice the failure
                    $str_tmp = \preg_replace($regex, '$1', $str) ?? '';
                }

                $str = $str_tmp;
            }
        }

        if ($normalize_whitespace) {
            $str = self::normalize_whitespace($str, $keep_non_breaking_space);
        }

        if ($normalize_msword) {
            $str = self::normalize_msword($str);
        }

        if ($remove_invisible_characters) {
            $str = self::remove_invisible_characters($str);
        }

        return $str;
    }

    /**
     * Checks if a string is 7-bit ASCII.
     *
     * EXAMPLE: <code>
     * ASCII::is_ascii('白'); // false
     * </code>
     *
     * @param string $str <p>The string to check.</p>
     *
     * @psalm-pure
     *
     * @return bool
     *              <p>
     *              <strong>true</strong> if it is ASCII<br>
     *              <strong>false</strong> otherwise
     *              </p>
     */
    public static function is_ascii(string $str): bool
    {
        if ($str === '') {
            return true;
        }

        return \preg_match('/' . self::$REGEX_ASCII . '/', $str) === 0;
    }

    /**
     * Returns a string with smart quotes, ellipsis characters, and dashes from
     * Windows-1252 (commonly used in Word documents) replaced by their ASCII
     * equivalents.
     *
     * EXAMPLE: <code>
     * ASCII::normalize_msword('„Abcdef…”'); // '"Abcdef..."'
     * </code>
     *
     * @param string $str <p>The string to be normalized.</p>
     *
     * @psalm-pure
     *
     * @return string
     *                <p>A string with normalized characters for commonly used chars in Word documents.</p>
     */
    public static function normalize_msword(string $str): string
    {
        if ($str === '') {
            return '';
        }

        static $MSWORD_CACHE = ['orig' => [], 'replace' => []];

        if (empty($MSWORD_CACHE['orig'])) {
            self::prepareAsciiMaps();

            $map = self::$ASCII_MAPS[self::EXTRA_MSWORD_CHARS_LANGUAGE_CODE] ?? [];

            $MSWORD_CACHE = [
                'orig'    => \array_keys($map),
                'replace' => \array_values($map),
            ];
        }

        return \str_replace($MSWORD_CACHE['orig'], $MSWORD_CACHE['replace'], $str);
    }

    /**
     * Normalize the whitespace.
     *
     * EXAMPLE: <code>
     * ASCII::normalize_whitespace("abc-\xc2\xa0-öäü-\xe2\x80\xaf-\xE2\x80\xAC", true); // "abc-\xc2\xa0-öäü- -"
     * </code>
     *
     * @param string $str                          <p>The string to be normalized.</p>
     * @param bool   $keepNonBreakingSpace         [optional] <p>Set to true, to keep non-breaking-spaces.</p>
     * @param bool   $keepBidiUnicodeControls      [optional] <p>Set to true, to keep non-printable (for the web)
     *                                             bidirectional text chars.</p>
     * @param bool   $normalize_control_characters [optional] <p>Set to true, to convert e.g. LINE-, PARAGRAPH-SEPARATOR with "\n" and LINE TABULATION with "\t".</p>
     *
     * @psalm-pure
     *
     * @return string
     *                <p>A string with normalized whitespace.</p>
     */
    public static function normalize_whitespace(
        string $str,
        bool $keepNonBreakingSpace = false,
        bool $keepBidiUnicodeControls = false,
        bool $normalize_control_characters = false
    ): string {
        if ($str === '') {
            return '';
        }

        static $WHITESPACE_CACHE = [];
        $cacheKey = (int) $keepNonBreakingSpace;

        if ($normalize_control_characters) {
            $str = \str_replace(
                [
                    "\x0d\x0c",     // 'END OF LINE'
                    "\xe2\x80\xa8", // 'LINE SEPARATOR'
                    "\xe2\x80\xa9", // 'PARAGRAPH SEPARATOR'
                    "\x0c",         // 'FORM FEED' // "\f"
                    "\x0b",         // 'VERTICAL TAB' // "\v"
                ],
                [
                    "\n",
                    "\n",
                    "\n",
                    "\n",
                    "\t",
                ],
                $str
            );
        }

        if (!isset($WHITESPACE_CACHE[$cacheKey])) {
            self::prepareAsciiMaps();

            $WHITESPACE_CACHE[$cacheKey] = self::$ASCII_MAPS[self::EXTRA_WHITESPACE_CHARS_LANGUAGE_CODE] ?? [];

            if ($keepNonBreakingSpace) {
                unset($WHITESPACE_CACHE[$cacheKey]["\xc2\xa0"]);
            }

            $WHITESPACE_CACHE[$cacheKey] = array_keys($WHITESPACE_CACHE[$cacheKey]);
        }

        if (!$keepBidiUnicodeControls) {
            static $BIDI_UNICODE_CONTROLS_CACHE = null;

            if ($BIDI_UNICODE_CONTROLS_CACHE === null) {
                $BIDI_UNICODE_CONTROLS_CACHE = self::$BIDI_UNI_CODE_CONTROLS_TABLE;
            }

            $str = \str_replace($BIDI_UNICODE_CONTROLS_CACHE, '', $str);
        }

        return \str_replace($WHITESPACE_CACHE[$cacheKey], ' ', $str);
    }

    /**
     * Remove invisible characters from a string.
     *
     * By default, this removes the ASCII control characters (00-08, 11, 12, 14-31 and 127, e.g. null bytes) and keeps
     * tab, newline and carriage return. It does not remove C1 control characters or Unicode format characters such
     * as the zero width space; use $keep_basic_control_characters = false for those.
     *
     * URL-encoded control characters (e.g. "%00") stay unless $url_encoded is true, so a later URL decode can still
     * restore them. This is one step of input cleaning, not a complete protection against code injection.
     *
     * What a removal forms is removed, too: "%0%000" becomes "%00", then "", and (with
     * $keep_basic_control_characters = false) "\xE2%00\x80\x8B" joins to a zero width space. This needs linear time,
     * also for deeply nested input. Invalid UTF-8 is not erased: its valid parts are cleaned, also the characters that
     * a removal joins, and the invalid bytes stay. If PCRE fails (see preg_last_error()), the input is returned
     * unchanged.
     *
     * Based on remove_invisible_characters() from CodeIgniter:
     * https://github.com/bcit-ci/CodeIgniter/blob/develop/system/core/Common.php
     *
     * @param string $str                           <p>The input string.</p>
     * @param bool   $url_encoded                   [optional] <p>Also remove URL-encoded control characters ("%00" to
     *                                              "%08", "%0B", "%0C", "%0E" to "%1F"); "%09", "%0A" and "%0D"
     *                                              stay. With $keep_basic_control_characters = false, "%0C" (form
     *                                              feed, whitespace in HTML) becomes a space, not $replacement.</p>
     * @param string $replacement                   [optional] <p>The string to insert instead of the removed
     *                                              characters.</p>
     * @param bool   $keep_basic_control_characters [optional] <p>true (default): remove only the ASCII control
     *                                              characters listed above. false: normalize all whitespace first
     *                                              (see normalize_whitespace()), then remove every remaining Unicode
     *                                              control, format, private-use, surrogate or unassigned character
     *                                              (category "C").</p>
     *
     * @psalm-pure
     *
     * @return string
     */
    public static function remove_invisible_characters(
        string $str,
        bool $url_encoded = false,
        string $replacement = '',
        bool $keep_basic_control_characters = true
    ): string {
        /**
         * @psalm-suppress ImpureStaticVariable
         *
         * @var array<string, string>|null
         */
        static $URL_ENCODED_CONTROL_CHARACTERS = null;
        if ($URL_ENCODED_CONTROL_CHARACTERS === null) {
            // url encoded 00-08, 11, 12, 14-31 (any case)
            $URL_ENCODED_CONTROL_CHARACTERS = [];
            foreach (['0' => '012345678bcefBCEF', '1' => '0123456789abcdefABCDEF'] as $first => $seconds) {
                foreach (\str_split($seconds) as $second) {
                    $URL_ENCODED_CONTROL_CHARACTERS['%' . $first . $second] = '';
                }
            }
        }

        $replacements = [];
        if ($url_encoded) {
            $replacements = \array_fill_keys(\array_keys($URL_ENCODED_CONTROL_CHARACTERS), $replacement);
            if (!$keep_basic_control_characters) {
                // "%0C" (form feed) is whitespace in HTML
                $replacements['%0C'] = ' ';
                $replacements['%0c'] = ' ';
            }
        }

        $invalid_utf8 = false;
        if ($keep_basic_control_characters) {
            // 00-08, 11, 12, 14-31, 127
            $str_new = \preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/S', $replacement, $str);
        } else {
            $str_new = self::normalize_whitespace($str, false, false, true);

            if (\preg_match('//u', $str_new) === 1) {
                $str_new = \preg_replace('/[^\P{C}\s]/u', $replacement, $str_new);
            } else {
                // INFO: Invalid UTF-8 (before: "") or PCRE failed: the valid parts are cleaned on their own (in parts
                //       of at most 64 characters, so that PCRE needs no deep recursion). Removing something between
                //       invalid bytes can join them to a new character (e.g. "\xE2\x00\x80\x8B" => "\u{200B}"): if a
                //       second pass still changes something, the stack below checks every character.
                $invalid_utf8 = true;
                $str_cleaned = $str_new;
                foreach ([1, 2] as $_) {
                    $str_before = $str_cleaned;
                    $parts = \preg_split(
                        '/((?:[\x00-\x7F]|[\xC2-\xDF][\x80-\xBF]|\xE0[\xA0-\xBF][\x80-\xBF]'
                        . '|[\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}|\xED[\x80-\x9F][\x80-\xBF]|\xF0[\x90-\xBF][\x80-\xBF]{2}'
                        . '|[\xF1-\xF3][\x80-\xBF]{3}|\xF4[\x80-\x8F][\x80-\xBF]{2}){1,64}+)/',
                        $str_cleaned,
                        -1,
                        \PREG_SPLIT_DELIM_CAPTURE
                    );
                    // INFO: PHP < 7.3 returns the rest of the string as the last part (not false) if PCRE fails; on
                    //       success, the last part holds only invalid bytes (or nothing), so a valid character there
                    //       means PCRE failed: "ENT_SUBSTITUTE" turns invalid bytes into U+FFFD, so a U+FFFD that is
                    //       already there is checked first
                    if (
                        $parts === false
                        ||
                        \strpos($parts[\count($parts) - 1], "\u{FFFD}") !== false
                        ||
                        \str_replace(
                            "\u{FFFD}",
                            '',
                            \htmlspecialchars($parts[\count($parts) - 1], \ENT_NOQUOTES | \ENT_SUBSTITUTE, 'UTF-8')
                        ) !== ''
                    ) {
                        return $str;
                    }

                    for ($i = 1, $count = \count($parts); $i < $count; $i += 2) {
                        $part = \preg_replace(
                            '/[^\P{C}\s]/u',
                            $replacement,
                            self::normalize_whitespace($parts[$i], false, false, true)
                        );
                        if ($part === null) {
                            return $str;
                        }

                        $parts[$i] = $part;
                    }

                    $str_cleaned = \strtr(\implode('', $parts), $replacements);
                    if ($str_cleaned === $str_before) {
                        return $str_cleaned;
                    }
                }
            }
        }

        if ($str_new === null) {
            // INFO: PCRE failed (e.g. "pcre.backtrack_limit"): the input is returned unchanged (before: ""),
            //       "preg_last_error()" tells the caller about it
            return $str;
        }

        // INFO: One pass for the escapes of the input. Unless removing them formed a new escape (e.g. "%0%000"), this
        //       is the result: in valid UTF-8, removing something cannot join bytes to a new character.
        $str_escapes_removed = \strtr($str_new, $replacements);
        if (!$invalid_utf8 && \strtr($str_escapes_removed, $replacements) === $str_escapes_removed) {
            return $str_escapes_removed;
        }

        // INFO: A stack removes everything that a removal forms in the same pass, e.g. "%0%000" => "" or
        //       "\xE2%00\x80\xAE" => "" (U+202E), so nested input needs linear time (before: one pass per level).
        //       An inserted replacement is not checked by itself, so e.g. "%00" as replacement cannot loop.
        $length = \strlen($str_new);
        // INFO: the stack is overwritten from the start, and it grows by itself if a replacement is longer than what
        //       it replaces
        $stack = $str_new;
        $size = 0;
        for ($i = 0; $i < $length; ++$i) {
            $stack[$size++] = $str_new[$i];

            // (all escapes have 3 bytes: none ends at the first two bytes)
            $char = $size >= 3 ? (string) \substr($stack, $size - 3, 3) : '';
            if (isset($replacements[$char])) {
                $insert = $replacements[$char];
            } else {
                $ord = \ord($str_new[$i]);
                if (!$invalid_utf8 || ($ord >= 0x20 && $ord < 0x7F)) {
                    continue;
                }

                // INFO: the character that ends here: its lead byte and at most 3 continuation bytes (10xxxxxx)
                $char = (string) \substr($stack, \max(0, $size - 4), \min(4, $size));
                $char = (string) \substr($char, -1 - \strspn(\strrev($char), self::$UTF8_CONTINUATION_BYTES));
                if (\htmlspecialchars($char, \ENT_NOQUOTES, 'UTF-8') === '') {
                    continue;
                }

                $insert = \preg_replace(
                    '/[^\P{C}\s]/u',
                    $replacement,
                    self::normalize_whitespace($char, false, false, true)
                );
                if ($insert === null) {
                    // INFO: PCRE failed, see above
                    return $str;
                }
            }

            $size -= \strlen($char);
            // INFO: an escape that starts before an inserted part and ends in it is removed too (e.g. "%0%00" with
            //       "0" as replacement => "0"), an escape wholly inside one part is not; if a removal cuts a
            //       replacement, its rest is inserted as a part of its own after the new replacement
            $inserts = [$insert];
            $inserts_count = 1;
            while ($inserts_count > 0) {
                $insert = $inserts[--$inserts_count];
                $insert_start = $size;
                for ($j = 0, $insert_length = \strlen($insert); $j < $insert_length; ++$j) {
                    $stack[$size++] = $insert[$j];

                    if ($size - 3 < $insert_start && $size >= 3) {
                        $char = (string) \substr($stack, $size - 3, 3);
                        if (isset($replacements[$char])) {
                            $size -= 3;
                            $inserts[$inserts_count++] = (string) \substr($insert, $j + 1);
                            $inserts[$inserts_count++] = $replacements[$char];

                            break;
                        }
                    }
                }
            }
        }

        return (string) \substr($stack, 0, $size);
    }

    /**
     * WARNING: This method will return broken characters and is only for special cases.
     *
     * Convert two UTF-8 encoded strings to a single-byte strings suitable for
     * functions that need the same string length after the conversion.
     *
     * The function simply uses (and updates) a tailored dynamic encoding
     * (in/out map parameter) where non-ascii characters are remapped to
     * the range [128-255] in order of appearance.
     *
     * @return array{0: string, 1: string}
     */
    public static function to_ascii_remap(string $str1, string $str2): array
    {
        $charMap = [];
        $str1 = self::to_ascii_remap_intern($str1, $charMap);
        $str2 = self::to_ascii_remap_intern($str2, $charMap);

        return [$str1, $str2];
    }

    /**
     * Returns an ASCII version of the string. A set of non-ASCII characters are
     * replaced with their closest ASCII counterparts, and the rest are removed
     * by default. The language or locale of the source string can be supplied
     * for language-specific transliteration in any of the following formats:
     * en, en_GB, or en-GB. For example, passing "de" results in "äöü" mapping
     * to "aeoeue" rather than "aou" as in other languages. Malformed UTF-8 byte
     * sequences are removed, the valid characters around them are converted.
     *
     * A name with a region that has no map of its own (e.g. "en_US" or "uk_UA", but
     * not "de_AT" or "de_DE") uses the map of the language, and
     * ASCII::to_transliterate() for the characters that the map does not have.
     *
     * EXAMPLE: <code>
     * ASCII::to_ascii('�Düsseldorf�', 'en'); // Dusseldorf
     * </code>
     *
     * @param string    $str                       <p>The input string.</p>
     * @param string    $language                  [optional] <p>Language of the source string, also with a region,
     *                                             e.g. "uk_UA". (default is 'en') | ASCII::*_LANGUAGE_CODE</p>
     * @param bool      $remove_unsupported_chars  [optional] <p>Whether to remove the
     *                                             unsupported characters.</p>
     * @param bool      $replace_extra_symbols     [optional]  <p>Add some more replacements e.g. "£" with " pound
     *                                             ".</p>
     * @param bool      $use_transliterate         [optional]  <p>Use ASCII::to_transliterate() for unknown chars.</p>
     * @param bool      $replace_single_chars_only [optional]  <p>Single char replacement is better for the
     *                                             performance, but some languages need to replace more than one char
     *                                             at the same time. If FALSE === auto-setting, depended on the
     *                                             language</p>
     *
     * @psalm-pure
     *
     * @return string
     *                <p>A string that contains only ASCII characters.</p>
     */
    public static function to_ascii(
        string $str,
        string $language = self::ENGLISH_LANGUAGE_CODE,
        bool $remove_unsupported_chars = true,
        bool $replace_extra_symbols = false,
        bool $use_transliterate = false,
        bool $replace_single_chars_only = false
    ): string {
        if ($str === '') {
            return '';
        }

        // fast path: pure printable ASCII — single regex covers is_ascii + no-control-chars
        if (
            !$replace_extra_symbols
            &&
            \preg_match('/' . self::REGEX_PRINTABLE_ASCII . '/', $str) === 0
        ) {
            return $str;
        }

        $languageName = $language;
        $language = self::get_language($language);

        // "en_US" or "uk_UA", not "en", "de-AT" or "de_DE": only the language has a map, so the characters without a
        // mapping are transliterated as in a language without a map
        $isRegionOnly = $languageName !== $language
            &&
            !\in_array(\str_replace('-', '_', \strtolower($languageName)), [$language, $language . '_' . $language], true);

        // Presentation forms of Arabic letters (U+FB50 - U+FEFC, e.g. in text from PDF files) are the same letters for a
        // language map and its word rules. Without a map, ASCII::to_transliterate() has their values.
        if (
            \strpos($str, "\xEF") !== false
            &&
            \preg_match('/\xEF(?:\xAD[\x90-\xBF]|[\xAE-\xB7\xB9\xBA]|\xBB[\x80-\xBC])/', $str) === 1
        ) {
            self::prepareAsciiMaps();
            if (isset(self::$ASCII_MAPS[$language])) {
                static $ARABIC_FORMS = null;
                if ($ARABIC_FORMS === null) {
                    $ARABIC_FORMS = self::getData('ascii_arabic_forms');
                }
                $str = \strtr($str, $ARABIC_FORMS);
            }
        }

        // the input of the word rules (null: the rules did not run; else valid UTF-8): for the default language these are
        // the Greek rules, which can replace all its Greek letters (e.g. "μπ" at the end of a word), so the check for
        // Greek letters below looks at it
        $wordRulesInput = null;
        if (
            !$replace_single_chars_only
            &&
            (
                isset(self::WORD_RULE_LANGUAGES[$language])
                ||
                // the default language has no rules of its own, but those of "el" for Greek letters (lead bytes 0xCE /
                // 0xCF: U+0380-U+03FF). Two strpos() calls cost about 0.1 us for 2 KB of text, strpbrk() about 6 us.
                (
                    $language === self::ENGLISH_LANGUAGE_CODE
                    &&
                    (\strpos($str, "\xCE") !== false || \strpos($str, "\xCF") !== false)
                )
            )
        ) {
            // The check of the language (see ASCII::WORD_RULE_LANGUAGES), here, as a call of ASCII::apply_word_rules()
            // costs more than the check in a short string: no letter that a rule could replace (e.g. "Привіт світ" in
            // Ukrainian), no rules. A string that is not valid UTF-8 is cleaned below, and ASCII::to_ascii() checks
            // the cleaned string again.
            $wordRuleCheck = self::WORD_RULE_LANGUAGES[$language] ?? self::WORD_RULE_LANGUAGES[self::GREEK_LANGUAGE_CODE];
            if ($wordRuleCheck === '' || \preg_match($wordRuleCheck, $str) === 1) {
                $str = self::apply_word_rules($str, $language, $wordRulesInput);
            }
        }

        if (
            !$replace_extra_symbols
            &&
            \strlen($str) <= 64
        ) {
            $isValidUtf8 = true;
            $str = self::to_ascii_replace(
                $str,
                $language,
                $replace_extra_symbols,
                $replace_single_chars_only,
                $isValidUtf8,
                $isPrintableAscii
            );
            if ($isPrintableAscii) {
                // nothing is left to transliterate or to remove (e.g. "Größe" -> "Groesse")
                return $str;
            }

            if ($isValidUtf8) {
                self::prepareAsciiMaps();
                if ($isRegionOnly || !isset(self::$ASCII_MAPS[$language])) {
                    $use_transliterate = true;
                }

                if ($use_transliterate) {
                    $str = self::to_transliterate($str, null, false);
                }

                if (
                    $remove_unsupported_chars
                    &&
                    \preg_match('/' . self::REGEX_PRINTABLE_ASCII . '/', $str) !== 0
                ) {
                    $str = (string) \str_replace(["\r\n", "\n", "\r", "\t"], ' ', $str);
                    $str = (string) \preg_replace('/' . self::$REGEX_ASCII . '/', '', $str);
                }

                return $str;
            }
        }

        // secondary fast path: only 7-bit bytes (no multibyte UTF-8).
        // Strings with control chars (\x00-\x1F, \x7F) but no high bytes
        // still need $remove_unsupported_chars cleanup, but never need the
        // strtr replacement map because all replaceable characters are ≥ 0x80.
        if (
            !$replace_extra_symbols
            &&
            \preg_match('/[\x80-\xFF]/', $str) === 0
        ) {
            if ($remove_unsupported_chars) {
                $str = (string) \str_replace(["\r\n", "\n", "\r", "\t"], ' ', $str);
                $str = (string) \preg_replace('/' . self::$REGEX_ASCII . '/', '', $str);
            }

            return $str;
        }

        // invalid UTF-8: strtr() could match a part of a malformed byte sequence against a valid key, so only the
        // malformed byte sequences are removed (as in ASCII::clean()), then the valid characters are converted as usual
        if ($wordRulesInput === null && \preg_match('//u', $str) !== 1) {
            return self::to_ascii(
                self::clean($str, false, false, false, false),
                $languageName,
                $remove_unsupported_chars,
                $replace_extra_symbols,
                $use_transliterate,
                $replace_single_chars_only
            );
        }

        self::prepareAsciiMaps();
        if ($isRegionOnly || !isset(self::$ASCII_MAPS[$language])) {
            $use_transliterate = true;
        }

        // For English transliteration mode, going directly through
        // to_transliterate() avoids an expensive replacement-map pass that
        // rarely contributes useful substitutions for non-Latin long strings.
        // Greek letters need the map: the default language reads them as "el" does ("αυτός" is "aftos", not "autos");
        // other characters with the same lead bytes (Coptic, Greek symbols, U+0387) keep this path. Not for "en_US": it
        // would have other results for short and long strings (e.g. "Þ").
        if (
            $use_transliterate
            &&
            !$isRegionOnly
            &&
            !$replace_extra_symbols
            &&
            !$replace_single_chars_only
            &&
            $language === self::ENGLISH_LANGUAGE_CODE
            &&
            (
                (\strpos($str, "\xCE") === false && \strpos($str, "\xCF") === false && $wordRulesInput === null)
                ||
                \preg_match('/' . self::GREEK_LETTER_BYTES . '/', $wordRulesInput ?? $str) !== 1
            )
        ) {
            $str = self::to_transliterate($str, null, false);
        } else {
            // Apply the ASCII replacement map via strtr().
            $str = self::to_ascii_replace($str, $language, $replace_extra_symbols, $replace_single_chars_only);

            if ($use_transliterate) {
                $str = self::to_transliterate($str, null, false);
            }
        }

        if ($remove_unsupported_chars) {
            if (\preg_match('/' . self::REGEX_PRINTABLE_ASCII . '/', $str) === 0) {
                return $str;
            }

            $str = (string) \str_replace(["\r\n", "\n", "\r", "\t"], ' ', $str);
            $str = (string) \preg_replace('/' . self::$REGEX_ASCII . '/', '', $str);
        }

        return $str;
    }

    /**
     * Convert given string to safe filename (and keep string case).
     *
     * EXAMPLE: <code>
     * ASCII::to_filename('שדגשדג.png', true); // 'SHdgSHdg.png'
     * </code>
     *
     * @param string $str               <p>The string input.</p>
     * @param bool   $use_transliterate [optional] <p>Use ASCII::to_transliterate() first (default), otherwise
     *                                  characters outside of ASCII are removed. Forbidden characters, e.g. "/", are
     *                                  removed in both cases, so that the result is one name and no path. ".." stays:
     *                                  check it before you use the result in a path.</p>
     * @param string $fallback_char     [optional] <p>Replaces whitespace and, with $use_transliterate, characters
     *                                  that have no ASCII form. It is also allowed in the name, so do not use a
     *                                  forbidden character such as "/". Two or more characters, e.g. "%20", are
     *                                  used as a whole. (default is "-")</p>
     *
     * @psalm-pure
     *
     * @return string
     *                <p>A string that contains only ASCII letters, digits, ".", "-" and the characters of
     *                $fallback_char.</p>
     */
    public static function to_filename(
        string $str,
        bool $use_transliterate = true,
        string $fallback_char = '-'
    ): string {
        if ($use_transliterate) {
            $str = self::to_transliterate($str, $fallback_char);
        }

        if ($fallback_char === '') {
            return (string) \preg_replace('/[^.\\-a-zA-Z\d]/', '', $str);
        }

        $modifier = '';
        $fallback_char_escaped = \preg_quote($fallback_char, '/');
        if (isset($fallback_char[1])) {
            if (\preg_match('/[^\x00-\x7F]/u', $fallback_char) === 1 && !self::is_ascii($str)) {
                // "/u", so that the character is allowed and not each of its bytes: this needs
                // valid UTF-8 (an invalid $fallback_char does not match above)
                $modifier = 'u';
                $str = self::clean($str, false, false, false, false);
            }

            if (\preg_match('/^.\z/su', $fallback_char) !== 1) {
                // More than one character, e.g. "%20": only the whole text and its signs ("%") are separators.
                // Its letters and digits ("2" and "0") can be part of the name, as in "report 2020".
                $sign = '(?![\pL\pM\pN\s])[' . $fallback_char_escaped . ']';
                $separator = '(?:' . $fallback_char_escaped . '|\s|' . $sign . ')';

                return (string) \preg_replace(
                    [
                        // 1) remove un-needed chars
                        '/[^' . $fallback_char_escaped . '.\\-a-zA-Z0-9\\s]/' . $modifier,
                        // 2) remove separators at both ends ("(*SKIP)" checks each group only once: long names)
                        '/\A' . $separator . '++|' . $separator . '++(*SKIP)\z/' . $modifier,
                        // 3) convert each group of separators to one $fallback_char, but keep a group that has
                        //    only signs, e.g. "_" in "my_file" with "__"
                        '/(?<!' . $sign . ')(?:(?!' . $fallback_char_escaped . ')' . $sign . ')*+'
                        . '(?:' . $fallback_char_escaped . '|\s)' . $separator . '*+/' . $modifier,
                    ],
                    [
                        '',
                        '',
                        \addcslashes($fallback_char, '\\$'), // "$1" is no back reference
                    ],
                    $str
                );
            }
        }

        $str = (string) \preg_replace(
            [
                '/[^' . $fallback_char_escaped . '.\\-a-zA-Z0-9\\s]/' . $modifier, // 1) remove un-needed chars
                '/\s+/' . $modifier,                                               // 2) convert spaces to $fallback_char
                '/[' . $fallback_char_escaped . ']+/' . $modifier,                 // 3) remove double $fallback_char's
            ],
            [
                '',
                $fallback_char,
                $fallback_char,
            ],
            $str
        );

        return \trim($str, $fallback_char);
    }

    /**
     * Converts a string into a URL-friendly slug.
     *
     * - This includes replacing non-ASCII characters with their closest ASCII equivalents, removing remaining
     *   non-ASCII and non-alphanumeric characters, and replacing whitespace with $separator.
     * - The separator defaults to a single dash, and the string is also converted to lowercase.
     * - The language of the source string can also be supplied for language-specific transliteration.
     *
     * @param string                $str                   <p>The string input.</p>
     * @param string                $separator             [optional] <p>The string used to replace whitespace.</p>
     * @param string                $language              [optional] <p>Language of the source string, also with a
     *                                                     region, e.g. "uk_UA". (default is 'en') |
     *                                                     ASCII::*_LANGUAGE_CODE</p>
     * @param array<string, string> $replacements          [optional] <p>A map of replaceable strings.</p>
     * @param bool                  $replace_extra_symbols [optional] <p>Add some more replacements e.g. "£" with "
     *                                                     pound ".</p>
     * @param bool                  $use_str_to_lower      [optional] <p>Use "string to lower" for the input.</p>
     * @param bool                  $use_transliterate     [optional] <p>Use ASCII::to_transliterate() for unknown
     *                                                     chars.</p>
     * @psalm-pure
     *
     * @return string
     *                <p>The URL-friendly slug.</p>
     */
    public static function to_slugify(
        string $str,
        string $separator = '-',
        string $language = self::ENGLISH_LANGUAGE_CODE,
        array $replacements = [],
        bool $replace_extra_symbols = false,
        bool $use_str_to_lower = true,
        bool $use_transliterate = false
    ): string {
        if ($str === '') {
            return '';
        }

        if ($replacements !== []) {
            // one after the other, in the order of the array
            $str = \str_replace(\array_keys($replacements), $replacements, $str);
        }

        if (
            !$replace_extra_symbols
            &&
            !$use_transliterate
            &&
            self::get_language($language) === self::ENGLISH_LANGUAGE_CODE
            &&
            \preg_match('/' . self::REGEX_PRINTABLE_ASCII . '/', $str) === 0
        ) {
            // Pure printable ASCII does not need transliteration or remapping.
        } else {
            $str = self::to_ascii(
                $str,
                $language,
                false,
                $replace_extra_symbols,
                $use_transliterate
            );
        }

        $modifier = '';
        $replacement = $separator;
        if (isset($separator[1])) {
            $replacement = \addcslashes($separator, '\\$'); // "$1" is no back reference
            if (\preg_match('/[^\x00-\x7F]/u', $separator) === 1 && !self::is_ascii($str)) {
                // "/u", so that the characters of the separator are allowed and not each of their bytes: this needs
                // valid UTF-8 (an invalid $separator does not match above)
                $modifier = 'u';
                $str = self::clean($str, false, false, false, false);
            }
        }

        $str = \str_replace('@', $separator, $str);

        if ($use_str_to_lower) {
            $str = \strtolower($str);
            $str = (string) \preg_replace(
                '/[^a-z0-9\\s\\-_' . \preg_quote($separator, '/') . ']/' . $modifier,
                '',
                $str
            );
        } else {
            $str = (string) \preg_replace(
                '/[^a-zA-Z0-9\\s\\-_' . \preg_quote($separator, '/') . ']/' . $modifier,
                '',
                $str
            );
            $str = (string) \preg_replace('/\\B([A-Z])/', '-\1', $str);
        }

        if ($separator === '-') {
            // the default separator, the same as the steps below (about 20% of the time of a short slug): a leading or
            // trailing run of "-", "_" and whitespace becomes one "-", and "'" can not occur here
            return \trim((string) \preg_replace('/[\\-_\\s]+/', '-', $str), '-');
        }

        $str = (string) \preg_replace(['/^[\'\\s]+/', '/[\'\\s]+$/'], '', $str);
        $str = (string) \preg_replace('/[\\-_\\s]+/' . $modifier, $replacement, $str);

        $l = \strlen($separator);
        if ($l && \strpos($str, $separator) === 0) {
            $str = (string) \substr($str, $l);
        }

        if (\substr($str, -$l) === $separator) {
            $str = (string) \substr($str, 0, \strlen($str) - $l);
        }

        return $str;
    }

    /**
     * Returns an ASCII version of the string. A set of non-ASCII characters are
     * replaced with their closest ASCII counterparts, and the rest are removed
     * unless instructed otherwise.
     *
     * EXAMPLE: <code>
     * ASCII::to_transliterate('déjà σσς iıii'); // 'deja sss iiii'
     * </code>
     *
     * @param string      $str     <p>The input string.</p>
     * @param string|null $unknown [optional] <p>Character use if character unknown. (default is '?')
     *                             But you can also use NULL to keep the unknown chars.</p>
     * @param bool        $strict  [optional] <p>Use "transliterator_transliterate()" from PHP-Intl.
     *                             Without the "intl" extension, the result is the same as with FALSE.</p>
     *
     * @psalm-pure
     *
     * @return string
     *                <p>A String that contains only ASCII characters.</p>
     */
    public static function to_transliterate(
        string $str,
        $unknown = '?',
        bool $strict = false
    ): string {
        static $UTF8_TO_TRANSLIT = null;

        static $TRANSLITERATOR = null;

        static $SUPPORT_INTL = null;

        static $HAS_BANKS = null;

        static $COMPOSITIONS = null;

        /** @var array<string, string|false> */
        static $TRANSLIT_CHAR_CACHE = [];
        /** @var array<string, array<string, string>> */
        static $WARM_MAPS = [];

        if (
            isset($str[63])
            &&
            \preg_match('/' . self::REGEX_PRINTABLE_ASCII . '/', $str) === 0
        ) {
            return $str;
        }

        if (\preg_match('/' . self::$REGEX_ASCII . '/', $str) !== 0) {
            // the banks convert character by character, so letters in several characters are composed first
            if (
                (
                    !isset($str[64])
                    ||
                    // in a long string, the search for bytes of these scripts is up to 13 times faster
                    \strpos($str, "\xE3\x82") !== false
                    ||
                    \strpos($str, "\xEF\xBE") !== false
                    ||
                    \strpos($str, "\xCC") !== false
                    ||
                    \strpos($str, "\xD9") !== false
                    ||
                    \strpos($str, "\xE0") !== false
                    ||
                    \strpos($str, "\xE1\x80") !== false
                )
                &&
                \preg_match(self::DECOMPOSED_LETTER_RX, $str) === 1
            ) {
                if ($COMPOSITIONS === null) {
                    $COMPOSITIONS = self::getData('ascii_compositions');
                }
                $str = \strtr($str, $COMPOSITIONS);
            }

            // Prefix the cache key so unknown=null does not collide with an
            // explicit fallback string such as "\x00".
            $unknownCacheKey = $unknown === null
                ? "\x00null"
                : "\x01" . $unknown;

            if ($SUPPORT_INTL === null) {
                $SUPPORT_INTL = \extension_loaded('intl');
            }

            if ($HAS_BANKS === null) {
                $HAS_BANKS = \class_exists(\Voku\PortableAsciiMappingData\BankMap::class);
            }

            $useIntl = $SUPPORT_INTL === true
                &&
                (
                    $strict
                    ||
                    // without "voku/portable-ascii-mapping-data", intl replaces the banks
                    !$HAS_BANKS
                );

            // The warm map holds single characters. Only the banks work like that: intl and the language
            // maps (without the banks) have to see the original string first, because they also convert
            // sequences, and an earlier call may have cached another result for one of the characters.
            //
            // strtr() reads the whole map on every call: with a large map (e.g. of Chinese characters), a string is
            // faster without it if it has less than 1 byte per 16 entries.
            $useWarmMap = isset($WARM_MAPS[$unknownCacheKey])
                &&
                (
                    \count($WARM_MAPS[$unknownCacheKey]) <= 512
                    ||
                    isset($str[\count($WARM_MAPS[$unknownCacheKey]) >> 4])
                );
            if (
                $useWarmMap
                &&
                $unknown !== '?'
                &&
                $HAS_BANKS
                &&
                !$useIntl
                &&
                \preg_match('//u', $str) === 1
            ) {
                $str = \strtr($str, $WARM_MAPS[$unknownCacheKey]);
                $useWarmMap = false;
            }

            // Keep warm-path ASCII hits on the single return below for mutation stability.
            if (\preg_match('/' . self::$REGEX_ASCII . '/', $str) !== 0) {
                // only run the heavy clean() regex when the string has invalid UTF-8
                if (\preg_match('//u', $str) === 1) {
                    $str = self::pre_clean_transliteration_input($str);
                } else {
                    $str = self::clean($str);
                }

                if (
                    !$HAS_BANKS
                    &&
                    \preg_match('/[^\x00-\x7F]/', $str) === 1
                ) {
                    // without the banks: first the language maps of to_ascii(), then intl (below) for the rest
                    $str = \strtr($str, self::charsArrayWithSingleLanguageValues(false, false));
                }

                if (
                    $useIntl
                    &&
                    // intl's rules leave ASCII unchanged: skip creating the transliterator (several ms per request)
                    // when the language maps already converted every character; a PCRE failure is not "ASCII only"
                    \preg_match('/[^\x00-\x7F]/', $str) !== 0
                ) {
                    if (!isset($TRANSLITERATOR)) {
                        // INFO: see "*-Latin" rules via "transliterator_list_ids()"
                        $TRANSLITERATOR = \transliterator_create('NFKC; [:Nonspacing Mark:] Remove; NFKC; Any-Latin; Latin-ASCII;');
                    }

                    // INFO: https://unicode.org/cldr/utility/character.jsp
                    $str_tmp = \transliterator_transliterate($TRANSLITERATOR, $str);

                    if ($str_tmp !== false) {
                        $str = $str_tmp;
                    }
                }

                // warm path: if we already built a map for this $unknown value, try it first
                if ($useWarmMap) {
                    $str = \strtr($str, $WARM_MAPS[$unknownCacheKey]);
                }

                // collect non-ASCII characters and build a strtr map
                if (\preg_match_all(self::UTF8_MULTIBYTE_SEQUENCE_RX, $str, $nonAsciiMatches)) {
                    $charMap = [];

                    // Manual deduplication preserves array_unique() behavior without an equivalent unwrap mutant.
                    $seenChars = [];
                    foreach ($nonAsciiMatches[0] as $c) {
                        if (isset($seenChars[$c])) {
                            continue;
                        }
                        $seenChars[$c] = true;

                        if (!\array_key_exists($c, $TRANSLIT_CHAR_CACHE)) {
                            if (\count($TRANSLIT_CHAR_CACHE) >= 4096) {
                                $TRANSLIT_CHAR_CACHE = [];
                            }

                            $ordC0 = \ord($c[0]);
                            $ordC1 = \ord($c[1]);

                            if ($ordC0 < 224) {
                                $ord = (($ordC0 - 192) << 6) + ($ordC1 - 128);
                            } elseif ($ordC0 < 240) {
                                $ord = (($ordC0 - 224) << 12) + (($ordC1 - 128) << 6) + (\ord($c[2]) - 128);
                            } else {
                                $ord = (($ordC0 - 240) << 18) + (($ordC1 - 128) << 12) + ((\ord($c[2]) - 128) << 6) + (\ord($c[3]) - 128);
                            }

                            $bank = $ord >> 8;
                            if (!isset($UTF8_TO_TRANSLIT[$bank])) {
                                $UTF8_TO_TRANSLIT[$bank] = $HAS_BANKS ? \Voku\PortableAsciiMappingData\BankMap::load(\sprintf('x%03x', $bank)) : [];
                            }

                            $bankPos = $ord & 255;

                            if (
                                isset($UTF8_TO_TRANSLIT[$bank][$bankPos])
                                &&
                                !isset(self::UNKNOWN_TRANSLITERATION_MARKERS[$UTF8_TO_TRANSLIT[$bank][$bankPos]])
                            ) {
                                $TRANSLIT_CHAR_CACHE[$c] = $UTF8_TO_TRANSLIT[$bank][$bankPos];
                            } else {
                                $TRANSLIT_CHAR_CACHE[$c] = false;
                            }
                        }

                        $cached = $TRANSLIT_CHAR_CACHE[$c];

                        if ($cached === false) {
                            if ($unknown !== null) {
                                $charMap[$c] = $unknown;
                            }
                        } elseif ($cached !== '' || $unknown !== null) {
                            // an empty mapping with $unknown === null keeps the original char
                            $charMap[$c] = $cached;
                        }
                    }

                    if ($charMap !== []) {
                        $str = \strtr($str, $charMap);

                        // Merge the new entries into the warm map for future calls, but not with a fallback that the
                        // next call would convert or remove, too (it applies the map first).
                        if ($unknown === null || \preg_match('/' . self::$REGEX_ASCII . '/', $unknown) !== 1) {
                            if (!isset($WARM_MAPS[$unknownCacheKey]) && \count($WARM_MAPS) >= 32) {
                                $WARM_MAPS = [];
                            }

                            foreach ($charMap as $k => $v) {
                                $WARM_MAPS[$unknownCacheKey][$k] = $v;
                            }

                            if (\count($WARM_MAPS[$unknownCacheKey]) > 4096) {
                                $WARM_MAPS[$unknownCacheKey] = \array_slice($charMap, 0, 4096);
                            }
                        }
                    }
                }
            }
        }

        return $str;
    }

    /**
     * WARNING: This method will return broken characters and is only for special cases.
     *
     * Convert a UTF-8 encoded string to a single-byte string suitable for
     * functions that need the same string length after the conversion.
     *
     * The function simply uses (and updates) a tailored dynamic encoding
     * (in/out map parameter) where non-ascii characters are remapped to
     * the range [128-255] in order of appearance.
     *
     * Thus, it supports up to 128 different multibyte code points max over
     * the whole set of strings sharing this encoding.
     *
     * Source: https://github.com/KEINOS/mb_levenshtein
     *
     * @param string $str <p>UTF-8 string to be converted to extended ASCII.</p>
     * @param array  $map <p>Internal-Map of code points to ASCII characters.</p>
     *
     * @return string
     *                <p>Mapped broken string.</p>
     *
     * @phpstan-param array<string, string> $map
     */
    private static function to_ascii_remap_intern(string $str, array &$map): string
    {
        // find all utf-8 characters
        $matches = [];
        if (!\preg_match_all('/[\xC0-\xF7][\x80-\xBF]+/', $str, $matches)) {
            return $str; // plain ascii string
        }

        // update the encoding map with the characters not already met
        $mapCount = \count($map);
        foreach ($matches[0] as $mbc) {
            if (!isset($map[$mbc])) {
                $map[$mbc] = \chr(128 + $mapCount);
                $mapCount += 1;
            }
        }

        // finally, remap non-ascii characters
        return \strtr($str, $map);
    }


    /**
     * Apply the rules of the language for letters that depend on their position in the word (see build/word_rules.php); the
     * default language applies the Greek rules to text with Greek letters.
     *
     * @param string $language <p>a language with rules, or the default language (for a string with Greek letters), whose
     *                         check (ASCII::WORD_RULE_LANGUAGES) matched the string</p>
     *
     * @param string|null $wordRulesInput <p>out: the input of the rules (valid UTF-8)</p>
     *
     * @param-out string $wordRulesInput
     */
    private static function apply_word_rules(string $str, string $language, ?string &$wordRulesInput): string
    {
        if ($language === self::ENGLISH_LANGUAGE_CODE) {
            // the default language reads Greek letters as "el" does (the caller checked that there are some)
            $language = self::GREEK_LANGUAGE_CODE;
        }

        // the rules work on bytes: a malformed byte sequence inside a word would look like the end of the word, so
        // invalid UTF-8 is cleaned first (as in ASCII::to_ascii()); the rules replace whole characters with ASCII, so
        // the result is valid UTF-8
        if (\preg_match('//u', $str) !== 1) {
            $str = self::clean($str, false, false, false, false);
        }
        $wordRulesInput = $str;

        // The Kurdish rules and letter sequences (see build/generate_ckb_sequences.php) need the Kurdish letters, not
        // their Arabic keyboard forms: "ك" ("\xD9\x83"), "ى" ("\xD9\x89") and "ي" ("\xD9\x8A"); and the composed
        // letters "ئ" and "ؤ", not "ي" and "و" with U+0654 ("\xD9\x94")
        if (
            $language === self::CENTRAL_KURDISH_LANGUAGE_CODE
            &&
            \preg_match('/\xD9[\x83\x89\x8A\x94]/', $str)
        ) {
            $str = \str_replace(
                ["ي\u{0654}", "و\u{0654}", 'ي', 'ى', 'ك'],
                ['ئ', 'ؤ', 'ی', 'ی', 'ک'],
                $str
            );
        }

        // the Ukrainian rules need the composed letters "й" and "ї", not "и" + U+0306 ("\xCC\x86") and "і" + U+0308
        // ("\xCC\x88")
        if (
            $language === self::UKRAINIAN_LANGUAGE_CODE
            &&
            \strpos($str, "\xCC") !== false
        ) {
            $str = \str_replace(
                ["И\u{0306}", "и\u{0306}", "І\u{0308}", "і\u{0308}"],
                ['Й', 'й', 'Ї', 'ї'],
                $str
            );
        }

        static $WORD_RULES = null;
        if ($WORD_RULES === null) {
            $WORD_RULES = self::getData('ascii_word_rules');
        }
        /** @var array<string, string> $rules - pattern => replacement */
        $rules = $WORD_RULES[$language];

        // INFO: the string is valid UTF-8, so "null" here is only a PCRE limit (then without these rules)
        return \preg_replace(\array_keys($rules), \array_values($rules), $str) ?? $str;
    }

    /**
     * Apply the cached ASCII replacement map to a string via strtr().
     *
     * For medium and long UTF-8 inputs, filtering the replacement table by bytes
     * present in the input avoids feeding the full replacement table to strtr()
     * without introducing per-input cache growth.
     *
     * @param bool|null $isValidUtf8      <p>out: false if a short string is not valid UTF-8 (then it is returned as it is)</p>
     * @param bool|null $isPrintableAscii <p>out: true if the output is known to be printable ASCII</p>
     *
     * @param-out bool $isValidUtf8
     * @param-out bool $isPrintableAscii
     */
    private static function to_ascii_replace(
        string $str,
        string $language,
        bool $replace_extra_symbols,
        bool $replace_single_chars_only,
        ?bool &$isValidUtf8 = null,
        ?bool &$isPrintableAscii = null
    ): string {
        static $REPLACE_HELPER_CACHE = [];
        static $MAP_BY_FIRST_BYTE = [];
        // the lead bytes with more than 256 keys (e.g. 0xE0: Devanagari, with its consonant clusters)
        static $LARGE_FIRST_BYTES = [];
        // the maps of short strings (see ASCII::to_ascii_replace_map_of_chars()) and whether their output is printable
        // ASCII, by the characters of the string
        static $SHORT_FILTERED_MAP_CACHE = [];
        // the characters of short strings that used the map of long strings once
        static $SHORT_SEEN_ONCE = [];
        $isPrintableAscii = false;

        // unknown languages share the fallback index
        if (
            !isset(self::$ASCII_MAPS[$language])
            &&
            !isset(self::charsArray($replace_extra_symbols)[$language])
        ) {
            $language = '';
        }

        $cacheKey = $language . '-' . (int) $replace_extra_symbols . '-' . (int) $replace_single_chars_only;

        if (!isset($REPLACE_HELPER_CACHE[$cacheKey])) {
            $langAll = self::getAsciiAllReplacementMap($replace_extra_symbols, $replace_single_chars_only);

            $langSpecific = $language === ''
                ? []
                : self::getAsciiLanguageReplacementMap($language, $replace_extra_symbols, $replace_single_chars_only);

            if ($langSpecific === []) {
                $REPLACE_HELPER_CACHE[$cacheKey] = $langAll;
            } else {
                $REPLACE_HELPER_CACHE[$cacheKey] = \array_merge([], $langAll, $langSpecific);
            }

            // Pre-index by first byte so long-string calls can cheaply skip most of
            // the replacement table instead of feeding the full language map to strtr().
            $MAP_BY_FIRST_BYTE[$cacheKey] = [];
            foreach ($REPLACE_HELPER_CACHE[$cacheKey] as $key => $val) {
                $MAP_BY_FIRST_BYTE[$cacheKey][$key[0]][$key] = $val;
            }
            $LARGE_FIRST_BYTES[$cacheKey] = [];
            foreach ($MAP_BY_FIRST_BYTE[$cacheKey] as $byte => $entries) {
                if (\count($entries) > 256) {
                    $LARGE_FIRST_BYTES[$cacheKey][$byte] = true;
                }
            }
        }

        if (
            !$replace_extra_symbols
            &&
            // Same as strlen($str) < 65, but avoids function call overhead in this hot replacement path.
            !isset($str[64])
        ) {
            $matchResult = \preg_match_all('/' . self::REGEX_PRINTABLE_ASCII . '/u', $str, $matches);
            $isValidUtf8 = $matchResult !== false;

            if ($matchResult) {
                $chars = $matches[0];
                $shortCacheKey = $cacheKey . ':' . \implode('|', $chars);
                if (isset($SHORT_FILTERED_MAP_CACHE[$shortCacheKey])) {
                    // these characters again (e.g. the same string): a map of only their keys
                    [$filteredMap, $isPrintableAscii] = $SHORT_FILTERED_MAP_CACHE[$shortCacheKey];
                } else {
                    $filteredMap = null;
                    if (
                        !$replace_single_chars_only
                        &&
                        \preg_match('/[A-Za-z][\x{0300}-\x{036F}]/u', $str) === 1
                    ) {
                        // an ASCII letter with a combining mark (e.g. "a" + U+0308) is a key, too, but not a part of
                        // $chars: the map of long strings has it
                        $filteredMap = self::to_ascii_replace_map($str, $cacheKey, $MAP_BY_FIRST_BYTE[$cacheKey], true);
                    } elseif (
                        \count($chars) > self::SHORT_STRING_MAX_SCANNED_CHARS
                        &&
                        // the keys of the lead byte of the first character alone can be too many: then the scan below
                        // follows directly (a guess which path is faster, both give the same output)
                        !isset($LARGE_FIRST_BYTES[$cacheKey][$chars[0][0]])
                        &&
                        // the second time, the scan below builds the map of these characters for the cache
                        !isset($SHORT_SEEN_ONCE[$shortCacheKey])
                    ) {
                        // e.g. Cyrillic or Greek text, seen for the first time: the map of long strings (cached by
                        // the lead bytes) is faster than the scan of all character sequences below; a larger map
                        // (e.g. Devanagari, with its consonant clusters) would make each strtr() call slower than
                        // the scan
                        if (\count($SHORT_SEEN_ONCE) >= 256) {
                            $SHORT_SEEN_ONCE = [];
                        }
                        $SHORT_SEEN_ONCE[$shortCacheKey] = true;
                        $filteredMap = self::to_ascii_replace_map($str, $cacheKey, $MAP_BY_FIRST_BYTE[$cacheKey]);
                        if (\count($filteredMap) > 256) {
                            $filteredMap = null;
                        }
                    }

                    if ($filteredMap === null) {
                        $filteredMap = self::to_ascii_replace_map_of_chars(
                            $str,
                            $chars,
                            $REPLACE_HELPER_CACHE[$cacheKey],
                            $replace_single_chars_only
                        );
                        // every character has a key of its own, and all replacements are printable ASCII: then
                        // so is the output, e.g. of German or French words (the caller skips its own checks)
                        $isPrintableAscii = $filteredMap !== []
                                            &&
                                            \preg_match('/' . self::REGEX_PRINTABLE_ASCII . '/', \implode('', $filteredMap)) === 0;
                        if ($isPrintableAscii) {
                            foreach ($chars as $char) {
                                if (!isset($filteredMap[$char])) {
                                    $isPrintableAscii = false;

                                    break;
                                }
                            }
                        }

                        // A combining mark (U+0300 - U+036F) can form a key with the ASCII letter before it, which
                        // is not part of the cache key: "é ̈" and "é ä" (decomposed) have the same characters, but
                        // not the same map. So a map for a string with such a mark is not cached; all others are,
                        // also an empty one (e.g. Chinese in a language without keys for it).
                        if (\preg_match('/\xCC[\x80-\xBF]|\xCD[\x80-\xAF]/', $shortCacheKey) !== 1) {
                            $SHORT_FILTERED_MAP_CACHE[$shortCacheKey] = [$filteredMap, $isPrintableAscii];
                            if (\count($SHORT_FILTERED_MAP_CACHE) > 256) {
                                // the oldest entry: arrays keep the order of insertion (array_shift() on a separate
                                // queue renumbered all 256 entries on every call)
                                $oldestKey = '';
                                foreach ($SHORT_FILTERED_MAP_CACHE as $oldestKey => $unused) {
                                    break;
                                }
                                unset($SHORT_FILTERED_MAP_CACHE[$oldestKey]);
                            }
                        }
                    }
                }

                if ($filteredMap !== []) {
                    $str = \strtr($str, $filteredMap);
                }
            }
        } else {
            $isValidUtf8 = true;

            $filteredMap = self::to_ascii_replace_map($str, $cacheKey, $MAP_BY_FIRST_BYTE[$cacheKey], true);
            if ($filteredMap !== []) {
                $str = \strtr($str, $filteredMap);
            }
        }

        return $str;
    }

    /**
     * The entries of the replacement map for the character sequences of a short string (for strtr()).
     *
     * @param string[]              $chars <p>the characters of the string that are not printable ASCII</p>
     * @param array<string, string> $map   <p>the replacement map</p>
     *
     * @return array<string, string>
     */
    private static function to_ascii_replace_map_of_chars(
        string $str,
        array $chars,
        array $map,
        bool $replace_single_chars_only
    ): array {
        // the sequences of 2-4 characters that start a longer key, in any map (generated by build/generate_data.php)
        static $KEY_PREFIXES = null;

        $filteredMap = [];
        if (!$replace_single_chars_only) {
            if ($KEY_PREFIXES === null) {
                $KEY_PREFIXES = self::getData('ascii_key_prefixes');
            }

            // the keys of 2-5 characters: a sequence is only extended while it starts a longer key (about 100 such
            // sequences; building every sequence of 3-5 characters took most of the time of short Hindi strings)
            for ($idx = 0; isset($chars[$idx + 1]); ++$idx) {
                $candidate = $chars[$idx] . $chars[$idx + 1];
                if (isset($map[$candidate])) {
                    $filteredMap[$candidate] = $map[$candidate];
                }

                // (the prefixes have up to 4 characters: a candidate has up to 5, as the keys)
                for ($next = $idx + 2; isset($chars[$next], $KEY_PREFIXES[$candidate]); ++$next) {
                    $candidate .= $chars[$next];
                    if (isset($map[$candidate])) {
                        $filteredMap[$candidate] = $map[$candidate];
                    }
                }
            }
        }

        foreach ($chars as $char) {
            if (isset($map[$char])) {
                $filteredMap[$char] = $map[$char];
            }
        }

        return $filteredMap;
    }

    /**
     * The entries of the replacement map that can match in this string (for strtr()).
     *
     * strtr() tries every key length at every position where a key can start, so a key that can not match still costs
     * time, e.g. "S" + U+0300 at every "S" of a German text.
     *
     * strtr() also looks up every key length that the map has at every such position: a map with up to 8 keys of more
     * than one character can leave out those that do not occur in the string (e.g. "ьо" in Russian text, "зг" in
     * Ukrainian text: one lookup per letter instead of two). One literal byte-mode preg_match() per key finds them
     * (PCRE JIT: 0.1-0.3 us per KB; strpos() takes about 1.2 us per KB here, as the first byte of the key starts
     * every Cyrillic letter).
     *
     * @param array<string, array<string, string>> $mapByFirstByte     <p>the replacement map, by the first byte of the
     *                                                                 key</p>
     * @param bool                                 $leaveOutAbsentKeys <p>leave out the keys of more than one character
     *                                                                 that do not occur in the string (if there are
     *                                                                 up to 8)</p>
     *
     * @return array<string, string>
     */
    private static function to_ascii_replace_map(
        string $str,
        string $cacheKey,
        array $mapByFirstByte,
        bool $leaveOutAbsentKeys = false
    ): array {
        // by the language and options, then by the lead bytes of the string: the map, a literal pattern for each key
        // of more than one character (if there are up to 8) and the maps without the keys of more than one character
        // that do not occur (by a bit mask of those keys)
        static $LONG_FILTERED_MAP_CACHE = [];
        static $LONG_FILTERED_MAP_CACHE_QUEUE = [];

        // The map for this string only has the keys that start with ASCII or with a lead byte of the string, and of
        // the keys of more than one character only those whose second character starts with ASCII or with a lead byte
        // of the string. It is cached by the lead bytes of the string (0xC0-0xFF; its ASCII letters vary too much).
        $signature = '';
        // count_chars() returns the bytes in ascending order, the lead bytes at the end
        $bytes = \count_chars($str, 3);
        for ($i = \strlen($bytes) - 1; $i >= 0 && $bytes[$i] >= "\xC0"; --$i) {
            $signature .= $bytes[$i];
        }

        if (!isset($LONG_FILTERED_MAP_CACHE[$cacheKey][$signature])) {
            if (\count($LONG_FILTERED_MAP_CACHE_QUEUE) >= 32) {
                $oldest = \array_shift($LONG_FILTERED_MAP_CACHE_QUEUE);
                unset($LONG_FILTERED_MAP_CACHE[$oldest[0]][$oldest[1]]);
            }
            $LONG_FILTERED_MAP_CACHE[$cacheKey][$signature] = self::to_ascii_replace_map_for_lead_bytes($signature, $mapByFirstByte);
            $LONG_FILTERED_MAP_CACHE_QUEUE[] = [$cacheKey, $signature];
        }

        if ($leaveOutAbsentKeys) {
            return self::to_ascii_replace_map_without_absent_keys($str, $LONG_FILTERED_MAP_CACHE[$cacheKey][$signature]);
        }

        return $LONG_FILTERED_MAP_CACHE[$cacheKey][$signature]['map'];
    }

    /**
     * The map for strings with these lead bytes (see ASCII::to_ascii_replace_map()).
     *
     * @param string                                $signature      <p>the lead bytes (0xC0-0xFF) of the string</p>
     * @param array<string, array<string, string>> $mapByFirstByte <p>the replacement map, by the first byte of the
     *                                                              key</p>
     *
     * @return array{map: array<string, string>, patterns: array<string, string>, variants: array<int, array<string, string>>}
     */
    private static function to_ascii_replace_map_for_lead_bytes(string $signature, array $mapByFirstByte): array
    {
        $filteredMap = [];
        $multiCharKeys = [];
        foreach ($mapByFirstByte as $byte => $entries) {
            $byte = (string) $byte;
            if ($byte >= "\x80" && \strpos($signature, $byte) === false) {
                continue;
            }

            // the length of the first UTF-8 character, from its lead byte
            $lead = \ord($byte);
            $firstCharLength = $lead < 0xC0 ? 1 : ($lead < 0xE0 ? 2 : ($lead < 0xF0 ? 3 : 4));
            foreach ($entries as $k => $v) {
                $k = (string) $k;
                if (!isset($k[$firstCharLength])) {
                    // a key without effect (e.g. "i" => "i") only makes strtr() stop at every "i"
                    if ($k !== $v) {
                        $filteredMap[$k] = $v;
                    }
                } elseif ($k[$firstCharLength] < "\x80" || \strpos($signature, $k[$firstCharLength]) !== false) {
                    $filteredMap[$k] = $v;
                    $multiCharKeys[] = $k;
                }
            }
        }

        $patterns = [];
        if (\count($multiCharKeys) <= 8) {
            foreach ($multiCharKeys as $k) {
                $patterns[$k] = '/' . \preg_quote($k, '/') . '/';
            }
        }

        return ['map' => $filteredMap, 'patterns' => $patterns, 'variants' => []];
    }

    /**
     * The map without the keys of more than one character that do not occur in the string (see
     * ASCII::to_ascii_replace_map()); the variants are cached in the entry.
     *
     * @param array{map: array<string, string>, patterns: array<string, string>, variants: array<int, array<string, string>>} $entry
     *
     * @return array<string, string>
     */
    private static function to_ascii_replace_map_without_absent_keys(string $str, array &$entry): array
    {
        $absent = 0;
        $bit = 1;
        foreach ($entry['patterns'] as $pattern) {
            // only a key that is surely not in the string is left out (not on a PCRE error)
            if (\preg_match($pattern, $str) === 0) {
                $absent |= $bit;
            }
            $bit <<= 1;
        }

        if ($absent === 0) {
            return $entry['map'];
        }

        if (!isset($entry['variants'][$absent])) {
            $variant = $entry['map'];
            $bit = 1;
            foreach ($entry['patterns'] as $k => $pattern) {
                if (($absent & $bit) !== 0) {
                    unset($variant[$k]);
                }
                $bit <<= 1;
            }
            $entry['variants'][$absent] = $variant;
        }

        return $entry['variants'][$absent];
    }

    /**
     * Get the language from a string.
     *
     * e.g.: de_at -> de_at
     *       de_DE -> de
     *       de-de -> de
     *       uk_UA -> uk
     *       sr_Latn_RS -> sr
     *
     * @return string
     */
    private static function get_language(string $language)
    {
        // a longer name is never a known language
        if ($language === '' || isset($language[255])) {
            return '';
        }

        static $LANGUAGE_CACHE = [];
        if (!isset($LANGUAGE_CACHE[$language])) {
            if (\count($LANGUAGE_CACHE) >= 256) {
                $LANGUAGE_CACHE = [];
            }

            $name = \str_replace('-', '_', \strtolower($language));

            // A region (or a script) without a map of its own: the map of the language, e.g. "uk" for "uk_UA",
            // "sr_Latn_RS" is "sr" and "de_AT.UTF-8" is "de_at". Two underscores are a variant of the language (e.g.
            // "ru__passport_2013") and stay.
            if (\preg_match('/^(([a-z]+)_[a-z0-9]+)/', $name, $matches) === 1) {
                $name = isset(self::NAMES_WITH_UNDERSCORE[$matches[1]]) ? $matches[1] : $matches[2];
            }

            $LANGUAGE_CACHE[$language] = $name;
        }

        return $LANGUAGE_CACHE[$language];
    }

    /**
     * @return array<string, string>
     */
    private static function getAsciiAllReplacementMap(
        bool $replace_extra_symbols,
        bool $replace_single_chars_only
    ): array {
        static $CACHE = [];
        $cacheKey = (int) $replace_extra_symbols . '-' . (int) $replace_single_chars_only;

        if (!isset($CACHE[$cacheKey])) {
            $CACHE[$cacheKey] = self::filterAsciiReplacementMap(
                self::charsArrayWithSingleLanguageValues($replace_extra_symbols, false),
                $replace_single_chars_only
            );
        }

        return $CACHE[$cacheKey];
    }

    /**
     * @return array<string, string>
     */
    private static function getAsciiLanguageReplacementMap(
        string $language,
        bool $replace_extra_symbols,
        bool $replace_single_chars_only
    ): array {
        static $CACHE = [];
        $cacheKey = $language . '-' . (int) $replace_extra_symbols . '-' . (int) $replace_single_chars_only;

        if (!isset($CACHE[$cacheKey])) {
            $CACHE[$cacheKey] = self::filterAsciiReplacementMap(
                self::charsArrayWithOneLanguage($language, $replace_extra_symbols, false),
                $replace_single_chars_only
            );
        }

        return $CACHE[$cacheKey];
    }

    /**
     * Get data from "/data/*.php".
     *
     * @return array<array-key,mixed>
     */
    private static function getData(string $file)
    {
        // skipcq: PHP-A1001 - every caller passes a fixed file name from this class, never user input
        return include __DIR__ . '/data/' . $file . '.php'; // NOSONAR: include returns the data array; include_once would return true on a second load
    }

    /**
     * @param array<string, string> $map
     *
     * @return array<string, string>
     */
    private static function filterAsciiReplacementMap(array $map, bool $replace_single_chars_only): array
    {
        if ($replace_single_chars_only === false) {
            return $map;
        }

        foreach ($map as $char => $replacement) {
            // Single UTF-8 code points are at most 4 bytes, so 5+ bytes
            // can be rejected without the regex check.
            if (
                isset($char[4])
                ||
                \preg_match('/^.$/us', $char) !== 1
            ) {
                unset($map[$char]);
            }
        }

        return $map;
    }

    /**
     * Normalize whitespace and typographic punctuation and remove control characters, if there are any.
     */
    private static function pre_clean_transliteration_input(string $str): string
    {
        // 0xC2 and 0xE2: the first byte of all whitespace and punctuation here, except for U+1680, U+3000 and U+FFA0
        if (\preg_match('/[\xC2\xE2\x00-\x08\x0B\x0C\x0E-\x1F\x7F]|\xE1\x9A\x80|\xE3\x80\x80|\xEF\xBE\xA0/', $str) === 1) {
            $str = self::normalize_whitespace($str);
            $str = self::normalize_msword($str);

            $str = self::remove_invisible_characters($str);
        }

        return $str;
    }

    /**
     * @return void
     */
    private static function prepareAsciiAndExtrasMaps()
    {
        if (self::$ASCII_MAPS_AND_EXTRAS === null) {
            self::prepareAsciiMaps();
            self::prepareAsciiExtras();

            self::$ASCII_MAPS_AND_EXTRAS = \array_merge_recursive(
                self::$ASCII_MAPS ?? [],
                self::$ASCII_EXTRAS ?? []
            );
        }
    }

    /**
     * @return void
     */
    private static function prepareAsciiMaps()
    {
        if (self::$ASCII_MAPS === null) {
            self::$ASCII_MAPS = self::getData('ascii_by_languages');
        }
    }

    /**
     * @return void
     */
    private static function prepareAsciiExtras()
    {
        if (self::$ASCII_EXTRAS === null) {
            self::$ASCII_EXTRAS = self::getData('ascii_extras_by_languages');
        }
    }
}
