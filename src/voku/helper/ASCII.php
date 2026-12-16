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
     * Strings of up to 64 bytes with more non-ASCII characters use the replacement map of long strings, if it has at
     * most 256 entries.
     */
    private const SHORT_STRING_MAX_SCANNED_CHARS = 8;

    /**
     * For ASCII::WORD_RULES in byte mode (no "u" modifier): a letter or combining mark in ASCII or Greek, and an
     * upper-case letter in ASCII or Greek, as alternatives of a fixed length each (for lookbehinds). A "/u" pattern
     * checks the whole string for valid UTF-8 on every call; byte patterns only match exact byte sequences.
     */
    private const GREEK_WORD_LETTER = '[A-Za-z]|\xCE[\x86\x88-\xBF]|\xCF[\x80-\xBF]|\xCC[\x80-\xBF]|\xCD[\x80-\xAF]';

    private const GREEK_UPPER_LETTER = '[A-Z]|\xCE[\x86\x88-\x8A\x8C\x8E\x8F\x91-\xA1\xA3-\xAB]';

    /**
     * ELOT 743: "αυ", "ευ", "ηυ" are "av", "ev", "iv" before a vowel or one of β γ δ ζ λ μ ν ρ.
     */
    private const GREEK_BEFORE_V = 'α|ά|ε|έ|η|ή|ι|ί|ϊ|ΐ|ο|ό|υ|ύ|ϋ|ΰ|ω|ώ|β|γ|δ|ζ|λ|μ|ν|ρ|Α|Ά|Ε|Έ|Η|Ή|Ι|Ί|Ϊ|Ο|Ό|Υ|Ύ|Ϋ|Ω|Ώ|Β|Γ|Δ|Ζ|Λ|Μ|Ν|Ρ';

    /**
     * Byte mode: a letter or a mark ([\p{L}\p{M}]) from U+0080 to U+07FF (two UTF-8 bytes).
     */
    private const WORD_RULE_LETTER_OR_MARK = '(?:'
        . '\xC2[\xAA\xB5\xBA]'
        . '|\xC3[\x80-\x96\x98-\xB6\xB8-\xBF]'
        . '|[\xC4-\xCA\xCC\xD0\xD1\xD3\xDA][\x80-\xBF]'
        . '|\xCB[\x80\x81\x86-\x91\xA0-\xA4\xAC\xAE]'
        . '|\xCD[\x80-\xB4\xB6\xB7\xBA-\xBD\xBF]'
        . '|\xCE[\x86\x88-\x8A\x8C\x8E-\xA1\xA3-\xBF]'
        . '|\xCF[\x80-\xB5\xB7-\xBF]'
        . '|\xD2[\x80\x81\x83-\xBF]'
        . '|\xD4[\x80-\xAF\xB1-\xBF]'
        . '|\xD5[\x80-\x96\x99\xA0-\xBF]'
        . '|\xD6[\x80-\x88\x91-\xBD\xBF]'
        . '|\xD7[\x81\x82\x84\x85\x87\x90-\xAA\xAF-\xB2]'
        . '|\xD8[\x90-\x9A\xA0-\xBF]'
        . '|\xD9[\x80-\x9F\xAE-\xBF]'
        . '|\xDB[\x80-\x93\x95-\x9C\x9F-\xA8\xAA-\xAF\xBA-\xBC\xBF]'
        . '|\xDC[\x90-\xBF]'
        . '|\xDD[\x80-\x8A\x8D-\xBF]'
        . '|\xDE[\x80-\xB1]'
        . '|\xDF[\x8A-\xB5\xBA\xBD]'
        . ')';

    /**
     * Byte mode: an upper-case letter (\p{Lu}) from U+0080 to U+07FF (two UTF-8 bytes).
     */
    private const WORD_RULE_UPPER_LETTER = '(?:'
        . '\xC3[\x80-\x96\x98-\x9E]'
        . '|\xC4[\x80\x82\x84\x86\x88\x8A\x8C\x8E\x90\x92\x94\x96\x98\x9A\x9C\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB0\xB2\xB4\xB6\xB9\xBB\xBD\xBF]'
        . '|\xC5[\x81\x83\x85\x87\x8A\x8C\x8E\x90\x92\x94\x96\x98\x9A\x9C\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB0\xB2\xB4\xB6\xB8\xB9\xBB\xBD]'
        . '|\xC6[\x81\x82\x84\x86\x87\x89-\x8B\x8E-\x91\x93\x94\x96-\x98\x9C\x9D\x9F\xA0\xA2\xA4\xA6\xA7\xA9\xAC\xAE\xAF\xB1-\xB3\xB5\xB7\xB8\xBC]'
        . '|\xC7[\x84\x87\x8A\x8D\x8F\x91\x93\x95\x97\x99\x9B\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB1\xB4\xB6-\xB8\xBA\xBC\xBE]'
        . '|\xC8[\x80\x82\x84\x86\x88\x8A\x8C\x8E\x90\x92\x94\x96\x98\x9A\x9C\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB0\xB2\xBA\xBB\xBD\xBE]'
        . '|\xC9[\x81\x83-\x86\x88\x8A\x8C\x8E]'
        . '|\xCD[\xB0\xB2\xB6\xBF]'
        . '|\xCE[\x86\x88-\x8A\x8C\x8E\x8F\x91-\xA1\xA3-\xAB]'
        . '|\xCF[\x8F\x92-\x94\x98\x9A\x9C\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB4\xB7\xB9\xBA\xBD-\xBF]'
        . '|\xD0[\x80-\xAF]'
        . '|\xD1[\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB0\xB2\xB4\xB6\xB8\xBA\xBC\xBE]'
        . '|\xD2[\x80\x8A\x8C\x8E\x90\x92\x94\x96\x98\x9A\x9C\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB0\xB2\xB4\xB6\xB8\xBA\xBC\xBE]'
        . '|\xD3[\x80\x81\x83\x85\x87\x89\x8B\x8D\x90\x92\x94\x96\x98\x9A\x9C\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB0\xB2\xB4\xB6\xB8\xBA\xBC\xBE]'
        . '|\xD4[\x80\x82\x84\x86\x88\x8A\x8C\x8E\x90\x92\x94\x96\x98\x9A\x9C\x9E\xA0\xA2\xA4\xA6\xA8\xAA\xAC\xAE\xB1-\xBF]'
        . '|\xD5[\x80-\x96]'
        . ')';

    /**
     * Byte mode: a letter (\p{L}) from U+0080 to U+07FF (two UTF-8 bytes).
     */
    private const WORD_RULE_LETTER = '(?:'
        . '\xC2[\xAA\xB5\xBA]'
        . '|\xC3[\x80-\x96\x98-\xB6\xB8-\xBF]'
        . '|[\xC4-\xCA\xD0\xD1\xD3\xDA][\x80-\xBF]'
        . '|\xCB[\x80\x81\x86-\x91\xA0-\xA4\xAC\xAE]'
        . '|\xCD[\xB0-\xB4\xB6\xB7\xBA-\xBD\xBF]'
        . '|\xCE[\x86\x88-\x8A\x8C\x8E-\xA1\xA3-\xBF]'
        . '|\xCF[\x80-\xB5\xB7-\xBF]'
        . '|\xD2[\x80\x81\x8A-\xBF]'
        . '|\xD4[\x80-\xAF\xB1-\xBF]'
        . '|\xD5[\x80-\x96\x99\xA0-\xBF]'
        . '|\xD6[\x80-\x88]'
        . '|\xD7[\x90-\xAA\xAF-\xB2]'
        . '|\xD8[\xA0-\xBF]'
        . '|\xD9[\x80-\x8A\xAE\xAF\xB1-\xBF]'
        . '|\xDB[\x80-\x93\x95\xA5\xA6\xAE\xAF\xBA-\xBC\xBF]'
        . '|\xDC[\x90\x92-\xAF]'
        . '|\xDD[\x8D-\xBF]'
        . '|\xDE[\x80-\xA5\xB1]'
        . '|\xDF[\x8A-\xAA\xB4\xB5\xBA]'
        . ')';

    /**
     * Ukrainian: not after a letter or a mark, also not after a letter or a mark and an apostrophe (byte mode).
     */
    private const UKRAINIAN_WORD_START = '(?<![A-Za-z]|' . self::WORD_RULE_LETTER_OR_MARK . ')'
        . '(?<![A-Za-z]\'|' . self::WORD_RULE_LETTER_OR_MARK . '\''
        . '|[A-Za-z]’|' . self::WORD_RULE_LETTER_OR_MARK . '’'
        . '|[A-Za-z]ʼ|' . self::WORD_RULE_LETTER_OR_MARK . 'ʼ)';

    /**
     * Ukrainian: after an upper-case letter, also after an upper-case letter and an apostrophe (byte mode).
     */
    private const UKRAINIAN_AFTER_UPPER = '(?<=[A-Z]|' . self::WORD_RULE_UPPER_LETTER
        . '|[A-Z]\'|' . self::WORD_RULE_UPPER_LETTER . '\''
        . '|[A-Z]’|' . self::WORD_RULE_UPPER_LETTER . '’'
        . '|[A-Z]ʼ|' . self::WORD_RULE_UPPER_LETTER . 'ʼ)';

    /**
     * Rules for letters that depend on their position in the word or syllable, which a character map can not see.
     * They run in this order before the language map, for the given language only (pattern => replacement); the
     * default language ("en") also runs the Greek rules if the string has Greek letters.
     *
     * Most rules use byte mode (no "/u"): a "/u" rule costs about 1 us per KB of text even where nothing matches, more
     * than the search itself. In byte mode a letter is a fixed byte sequence, and "\p{L}" etc. are the
     * WORD_RULE_* byte classes, which know the letters up to U+07FF (Latin, Greek, Cyrillic, Armenian, Hebrew, Arabic
     * etc.); letters of other scripts count as no letter there.
     *
     * @var array<string, array<string, string>>
     */
    private const WORD_RULES = [
        // Central Kurdish: at the start of a word "و" before another letter (not "وو") is the consonant "w" and "ی"
        // before "و" / "ی" is "y" (a word that starts with a vowel is written with "ئ", e.g. وڵات "wlat", but
        // ئومێد "umed")
        self::CENTRAL_KURDISH_LANGUAGE_CODE => [
            '/(?<![A-Za-z]|' . self::WORD_RULE_LETTER_OR_MARK . '|\xE2\x80\x8C)و(?!و)(?=[A-Za-z]|' . self::WORD_RULE_LETTER . ')/' => 'w',
            '/(?<![A-Za-z]|' . self::WORD_RULE_LETTER_OR_MARK . '|\xE2\x80\x8C)ی(?=و|ی)/'                                         => 'y',
        ],
        // Bulgarian (Transliteration Act): "ия" at the end of a word is "ia", e.g. София "Sofia", but приятел "priyatel"
        self::BULGARIAN_LANGUAGE_CODE => [
            '/(?<=И|и)я(?![A-Za-z]|' . self::WORD_RULE_LETTER_OR_MARK . ')/' => 'a',
            '/(?<=И|и)Я(?![A-Za-z]|' . self::WORD_RULE_LETTER_OR_MARK . ')/' => 'A',
        ],
        // Ukrainian (Resolution No. 55 of 2010): lower-case letters at the start of a word, then upper-case letters
        // inside of an upper-case word (an apostrophe does not start a new word). One rule per letter is faster than a
        // character class or one preg_replace_callback(): PCRE can search for the fixed letter.
        self::UKRAINIAN_LANGUAGE_CODE => [
            '/' . self::UKRAINIAN_WORD_START . 'є/' => 'ye',
            '/' . self::UKRAINIAN_WORD_START . 'ї/' => 'yi',
            '/' . self::UKRAINIAN_WORD_START . 'й/' => 'y',
            '/' . self::UKRAINIAN_WORD_START . 'ю/' => 'yu',
            '/' . self::UKRAINIAN_WORD_START . 'я/' => 'ya',
            '/' . self::UKRAINIAN_AFTER_UPPER . 'Є/' => 'IE',
            '/' . self::UKRAINIAN_AFTER_UPPER . 'Ї/' => 'I',
            '/' . self::UKRAINIAN_AFTER_UPPER . 'Й/' => 'I',
            '/' . self::UKRAINIAN_AFTER_UPPER . 'Ю/' => 'IU',
            '/' . self::UKRAINIAN_AFTER_UPPER . 'Я/' => 'IA',
        ],
        // Greek (ELOT 743), in byte mode: "μπ" is "b" at the start and the end of a word, e.g. μπάλα "bala", but λάμπα
        // "lampa"; the "υ" of "αυ", "ευ", "ηυ" is "v" before a vowel or a voiced consonant, e.g. Ευρώπη "Evropi", but
        // αυτός "aftos" (the language map has "af", "ef", "if"); "Θ", "Χ", "Ψ" next to an upper-case letter are "TH",
        // "CH", "PS", e.g. ΘΕΣΣΑΛΟΝΙΚΗ "THESSALONIKI" (not "Χ" after "Γ": "ΓΧ" is "NCH" in the language map)
        self::GREEK_LANGUAGE_CODE => [
            // before "μπ" becomes "b": "υ" before "μ" is "v" (ευμπ "evb"); also with a decomposed tonos (U+0301)
            '/(?<=α|ε|η|Α|Ε|Η)(?:υ|ύ)(?:\xCC\x81)?(?=' . self::GREEK_BEFORE_V . ')/'                       => 'v',
            '/(?<=Α|Ε|Η)(?:Υ|Ύ)(?:\xCC\x81)?(?=' . self::GREEK_BEFORE_V . ')/'                             => 'V',
            '/(?<!' . self::GREEK_WORD_LETTER . ')μπ|μπ(?!' . self::GREEK_WORD_LETTER . ')/'               => 'b',
            '/(?<!' . self::GREEK_WORD_LETTER . ')Μ(?:π|Π)|ΜΠ(?!' . self::GREEK_WORD_LETTER . ')/'         => 'B',
            '/Θ(?=' . self::GREEK_UPPER_LETTER . ')|(?<=' . self::GREEK_UPPER_LETTER . ')Θ/'               => 'TH',
            '/(?<!Γ)Χ(?=' . self::GREEK_UPPER_LETTER . ')|(?<=' . self::GREEK_UPPER_LETTER . ')(?<!Γ)Χ/'  => 'CH',
            '/Ψ(?=' . self::GREEK_UPPER_LETTER . ')|(?<=' . self::GREEK_UPPER_LETTER . ')Ψ/'               => 'PS',
        ],
        // Burmese (with "/u": in byte mode these rules are slower for Burmese text)
        self::MYANMAR_LANGUAGE_CODE => [
            // the tone mark "dot below" is not written, and it can separate a consonant from its "asat"
            '/\x{1037}/u' => '',
            // a consonant (with its medials) has the inherent vowel "a", if no vowel sign, virama, asat or final
            // consonant follows
            '/([\x{1000}-\x{1020}\x{103F}][\x{103B}-\x{103E}]*+)(?![\x{102B}-\x{1036}\x{1039}\x{103A}]|[\x{1000}-\x{1020}]\x{103A})/u' => '$1a',
            // "အ" only carries the vowel that follows
            '/\x{1021}(?=[\x{102B}-\x{1036}\x{103B}-\x{103E}]|[\x{1000}-\x{1020}]\x{103A})/u' => '',
        ],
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
     * @param string $language              [optional] <p>Language of the source string e.g.: en, de_at, or de-ch.
     *                                      (default is 'en') | ASCII::*_LANGUAGE_CODE</p>
     * @param bool   $replace_extra_symbols [optional] <p>Add some more replacements e.g. "£" with " pound ".</p>
     * @param bool   $asOrigReplaceArray    [optional] <p>TRUE === return {orig: list<string>, replace: list<string>}
     *                                      array</p>
     *
     * @psalm-pure
     *
     * @return ($asOrigReplaceArray is true ? array{orig: list<string>, replace: list<string>} : array<string, string>)
     *
     * @phpstan-param ASCII::*_LANGUAGE_CODE $language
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

            $char = (string) \substr($stack, $size - 3, 3);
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
     * EXAMPLE: <code>
     * ASCII::to_ascii('�Düsseldorf�', 'en'); // Dusseldorf
     * </code>
     *
     * @param string    $str                       <p>The input string.</p>
     * @param string    $language                  [optional] <p>Language of the source string.
     *                                             (default is 'en') | ASCII::*_LANGUAGE_CODE</p>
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
     *
     * @phpstan-param ASCII::*_LANGUAGE_CODE $language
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

        // the output of short strings is cached by the input: the same short string again (e.g. a tag, a category
        // name or a slug) costs one array lookup instead of the regexes and strtr() below
        static $SHORT_RESULT_CACHE = [];
        static $SHORT_RESULT_CACHE_COUNT = 0;
        $resultCacheFlags = null;
        if (!$replace_extra_symbols && !isset($str[64])) {
            $resultCacheFlags = ($remove_unsupported_chars ? 1 : 0) | ($use_transliterate ? 2 : 0) | ($replace_single_chars_only ? 4 : 0);
            if (isset($SHORT_RESULT_CACHE[$language][$resultCacheFlags][$str])) {
                return $SHORT_RESULT_CACHE[$language][$resultCacheFlags][$str];
            }
        }
        $input = $str;
        $inputLanguage = $language;

        $language = self::get_language($language);
        /** @phpstan-var ASCII::*_LANGUAGE_CODE $language - hack for phpstan */

        $isValidUtf8Checked = false;
        // the input of the Greek rules of the default language (null: no Greek rules); the rules can replace all its
        // Greek letters (e.g. "μπ" at the end of a word), so the check for Greek letters below looks at it
        $greekRulesInput = null;
        if (!$replace_single_chars_only) {
            $wordRulesLanguage = null;
            // the default language first: it has no rules of its own (and is the most common)
            if ($language !== self::ENGLISH_LANGUAGE_CODE) {
                if (isset(self::WORD_RULES[$language])) {
                    $wordRulesLanguage = $language;
                }
            } elseif (\strpos($str, "\xCE") !== false || \strpos($str, "\xCF") !== false) {
                // the default language reads Greek letters (lead bytes 0xCE / 0xCF: U+0380-U+03FF) as "el" does;
                // two strpos() calls cost about 0.1 us for 2 KB of text, strpbrk() about 6 us
                $wordRulesLanguage = self::GREEK_LANGUAGE_CODE;
                $greekRulesInput = $str;
            }

            if ($wordRulesLanguage !== null) {
                // the rules work on bytes: a malformed byte sequence inside a word would look like the end of the word,
                // so invalid UTF-8 is cleaned first (as below); the rules replace whole characters with ASCII, so the
                // result is valid UTF-8, and the check below is not needed again
                if (\preg_match('//u', $str) !== 1) {
                    return self::to_ascii(
                        self::clean($str, false, false, false, false),
                        $language,
                        $remove_unsupported_chars,
                        $replace_extra_symbols,
                        $use_transliterate,
                        $replace_single_chars_only
                    );
                }

                $str = self::apply_word_rules($str, $wordRulesLanguage);
                $isValidUtf8Checked = true;
            }
        }

        if (
            !$replace_extra_symbols
            &&
            \strlen($str) <= 64
        ) {
            $isValidUtf8 = true;
            $str = self::to_ascii_replace($str, $language, $replace_extra_symbols, $replace_single_chars_only, $isValidUtf8);

            if ($isValidUtf8) {
                self::prepareAsciiMaps();
                if (!isset(self::$ASCII_MAPS[$language])) {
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

                if ($resultCacheFlags !== null) {
                    // at most 1000 strings (about 150 KB); then the cache starts again
                    if (++$SHORT_RESULT_CACHE_COUNT > 1000) {
                        $SHORT_RESULT_CACHE = [];
                        $SHORT_RESULT_CACHE_COUNT = 1;
                    }
                    $SHORT_RESULT_CACHE[$inputLanguage][$resultCacheFlags][$input] = $str;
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
        if (!$isValidUtf8Checked && \preg_match('//u', $str) !== 1) {
            return self::to_ascii(
                self::clean($str, false, false, false, false),
                $language,
                $remove_unsupported_chars,
                $replace_extra_symbols,
                $use_transliterate,
                $replace_single_chars_only
            );
        }

        self::prepareAsciiMaps();
        if (!isset(self::$ASCII_MAPS[$language])) {
            $use_transliterate = true;
        }

        // For English transliteration mode, going directly through
        // to_transliterate() avoids an expensive replacement-map pass that
        // rarely contributes useful substitutions for non-Latin long strings.
        // Greek letters need the map: the default language reads them as "el" does ("αυτός" is "aftos", not "autos");
        // other characters with the same lead bytes (Coptic, Greek symbols, U+0387) keep this path
        if (
            $use_transliterate
            &&
            !$replace_extra_symbols
            &&
            !$replace_single_chars_only
            &&
            $language === self::ENGLISH_LANGUAGE_CODE
            &&
            (
                $greekRulesInput === null
                ||
                \preg_match('/' . self::GREEK_LETTER_BYTES . '/', $greekRulesInput) !== 1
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
     * ASCII::to_filename('שדגשדג.png', true)); // 'shdgshdg.png'
     * </code>
     *
     * @param string $str               <p>The string input.</p>
     * @param bool   $use_transliterate <p>ASCII::to_transliterate() is used by default - unsafe characters are
     *                                  simply replaced with hyphen otherwise.</p>
     * @param string $fallback_char     <p>The fallback character. - "-" is the default</p>
     *
     * @psalm-pure
     *
     * @return string
     *                <p>A string that contains only safe characters for a filename.</p>
     */
    public static function to_filename(
        string $str,
        bool $use_transliterate = true,
        string $fallback_char = '-'
    ): string {
        if ($use_transliterate) {
            $str = self::to_transliterate($str, $fallback_char);
        }

        $fallback_char_escaped = \preg_quote($fallback_char, '/');

        $str = (string) \preg_replace(
            [
                '/[^' . $fallback_char_escaped . '.\\-a-zA-Z\d\\s]/', // 1) remove un-needed chars
                '/\s+/u',                                             // 2) convert spaces to $fallback_char
                '/[' . $fallback_char_escaped . ']+/u',               // 3) remove double $fallback_char's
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
     * @param string                $language              [optional] <p>Language of the source string.
     *                                                     (default is 'en') | ASCII::*_LANGUAGE_CODE</p>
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
     *
     * @phpstan-param ASCII::*_LANGUAGE_CODE $language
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

        foreach ($replacements as $from => $to) {
            $str = \str_replace($from, $to, $str);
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

        $str = \str_replace('@', $separator, $str);

        if ($use_str_to_lower) {
            $str = \strtolower($str);
            $str = (string) \preg_replace(
                '/[^a-z\\d\\s\\-_' . \preg_quote($separator, '/') . ']/',
                '',
                $str
            );
        } else {
            $str = (string) \preg_replace(
                '/[^a-zA-Z\\d\\s\\-_' . \preg_quote($separator, '/') . ']/',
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
        $str = (string) \preg_replace('/[\\-_\\s]+/', $separator, $str);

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
     * @param bool        $strict  [optional] <p>Use "transliterator_transliterate()" from PHP-Intl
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
            // Prefix the cache key so unknown=null does not collide with an
            // explicit fallback string such as "\x00".
            $unknownCacheKey = $unknown === null
                ? "\x00null"
                : "\x01" . $unknown;

            if ($SUPPORT_INTL === null) {
                $SUPPORT_INTL = \extension_loaded('intl');
            }

            $warmPathAlreadyApplied = false;
            if (
                $unknown !== '?'
                &&
                isset($WARM_MAPS[$unknownCacheKey])
                &&
                \preg_match('//u', $str) === 1
            ) {
                $str = \strtr($str, $WARM_MAPS[$unknownCacheKey]);
                $warmPathAlreadyApplied = true;
            }

            // Keep warm-path ASCII hits on the single return below for mutation stability.
            if (\preg_match('/' . self::$REGEX_ASCII . '/', $str) !== 0) {
                // only run the heavy clean() regex when the string has invalid UTF-8
                if (\preg_match('//u', $str) === 1) {
                    $str = self::pre_clean_transliteration_input($str, $unknown);
                } else {
                    $str = self::clean($str);
                }

                $hasBanks = self::hasTransliterationBanks();

                if (
                    !$hasBanks
                    &&
                    \preg_match('/[^\x00-\x7F]/', $str) === 1
                ) {
                    // without the banks: first the language maps of to_ascii(), then intl (below) for the rest
                    $str = \strtr($str, self::charsArrayWithSingleLanguageValues(false, false));
                }

                if (
                    (
                        $strict
                        ||
                        // without "voku/portable-ascii-mapping-data", intl replaces the banks
                        !$hasBanks
                    )
                    &&
                    $SUPPORT_INTL === true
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
                if (
                    !$warmPathAlreadyApplied
                    &&
                    isset($WARM_MAPS[$unknownCacheKey])
                ) {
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
                                $UTF8_TO_TRANSLIT[$bank] = $hasBanks ? \Voku\PortableAsciiMappingData\BankMap::load(\sprintf('x%03x', $bank)) : [];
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

                    // merge new entries into the warm map for future calls
                    if ($charMap !== []) {
                        if (isset($WARM_MAPS[$unknownCacheKey])) {
                            foreach ($charMap as $k => $v) {
                                $WARM_MAPS[$unknownCacheKey][$k] = $v;
                            }
                        } else {
                            $WARM_MAPS[$unknownCacheKey] = $charMap;
                        }

                        $str = \strtr($str, $WARM_MAPS[$unknownCacheKey]);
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
     * Apply the rules of a language for letters that depend on their position in the word (see "WORD_RULES").
     */
    private static function apply_word_rules(string $str, string $language): string
    {
        // The Kurdish rules and letter sequences (see build/generate_ckb_sequences.php) need the Kurdish letters, not
        // their Arabic keyboard forms: "ك" ("\xD9\x83"), "ى" ("\xD9\x89") and "ي" ("\xD9\x8A")
        if (
            $language === self::CENTRAL_KURDISH_LANGUAGE_CODE
            &&
            \preg_match('/\xD9[\x83\x89\x8A]/', $str)
        ) {
            $str = \str_replace(['ي', 'ى', 'ك'], ['ی', 'ی', 'ک'], $str);
        }

        $rules = self::WORD_RULES[$language];

        // INFO: the caller checked for valid UTF-8, so "null" here is only a PCRE limit (then without these rules)
        return \preg_replace(\array_keys($rules), \array_values($rules), $str) ?? $str;
    }

    /**
     * Apply the cached ASCII replacement map to a string via strtr().
     *
     * For medium and long UTF-8 inputs, filtering the replacement table by bytes
     * present in the input avoids feeding the full replacement table to strtr()
     * without introducing per-input cache growth.
     *
     * @phpstan-param ASCII::*_LANGUAGE_CODE $language
     * @param-out bool $isValidUtf8
     */
    private static function to_ascii_replace(
        string $str,
        string $language,
        bool $replace_extra_symbols,
        bool $replace_single_chars_only,
        ?bool &$isValidUtf8 = null
    ): string {
        static $REPLACE_HELPER_CACHE = [];
        static $MAP_BY_FIRST_BYTE = [];
        // the lead bytes with more than 256 keys (e.g. 0xE0: Devanagari, with its consonant clusters)
        static $LARGE_FIRST_BYTES = [];
        static $SHORT_FILTERED_MAP_CACHE = [];
        // short-cache keys whose map is still the map of long strings (see below)
        static $SHORT_FILTERED_MAP_WIDE = [];
        // the sequences of 2-4 characters that start a longer key, in any map (generated by build/generate_data.php)
        static $KEY_PREFIXES = null;
        $cacheKey = $language . '-' . (int) $replace_extra_symbols . '-' . (int) $replace_single_chars_only;

        if (!isset($REPLACE_HELPER_CACHE[$cacheKey])) {
            $langAll = self::getAsciiAllReplacementMap($replace_extra_symbols, $replace_single_chars_only);

            $langSpecific = self::getAsciiLanguageReplacementMap($language, $replace_extra_symbols, $replace_single_chars_only);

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
                $cache = $REPLACE_HELPER_CACHE[$cacheKey];
                $chars = $matches[0];
                $shortCacheKey = $cacheKey . ':' . \implode('|', $chars);

                if (isset($SHORT_FILTERED_MAP_CACHE[$shortCacheKey])) {
                    if (isset($SHORT_FILTERED_MAP_WIDE[$shortCacheKey])) {
                        // the same string again: strtr() prepares every key of its map on each call, so the map is
                        // narrowed once to the keys in this string (about 1-4 us; strtr() then saves 0.3-0.7 us a call)
                        $SHORT_FILTERED_MAP_CACHE[$shortCacheKey] = self::to_ascii_replace_map_narrowed(
                            $str,
                            $chars,
                            $cacheKey,
                            $MAP_BY_FIRST_BYTE[$cacheKey]
                        );
                        unset($SHORT_FILTERED_MAP_WIDE[$shortCacheKey]);
                    }
                    $filteredMap = $SHORT_FILTERED_MAP_CACHE[$shortCacheKey];
                } else {
                    $filteredMap = [];
                    $charCount = \count($chars);
                    $longStringMap = null;
                    if ($charCount > self::SHORT_STRING_MAX_SCANNED_CHARS) {
                        // the keys of the lead byte of the first character alone can be too many: then the scan below
                        // follows directly (a guess which path is faster, both give the same output)
                        if (!isset($LARGE_FIRST_BYTES[$cacheKey][$chars[0][0]])) {
                            $longStringMap = self::to_ascii_replace_map($str, $cacheKey, $MAP_BY_FIRST_BYTE[$cacheKey]);
                        }
                    }

                    if ($longStringMap !== null && \count($longStringMap) <= 256) {
                        // e.g. Cyrillic or Greek text: the map of long strings (cached by the lead bytes) is faster
                        // than the scan of all character sequences below; a larger map (e.g. Devanagari, with its
                        // consonant clusters) would make each strtr() call slower than the scan
                        $filteredMap = $longStringMap;
                        $SHORT_FILTERED_MAP_WIDE[$shortCacheKey] = true;
                    } elseif (
                        !$replace_single_chars_only
                        &&
                        \preg_match('/[A-Za-z][\x{0300}-\x{036F}]/u', $str) === 1
                    ) {
                        $filteredMap = $cache;
                    } else {
                        if (!$replace_single_chars_only) {
                            if ($KEY_PREFIXES === null) {
                                $KEY_PREFIXES = self::getData('ascii_key_prefixes');
                            }

                            // the keys of 2-5 characters: a sequence is only extended while it starts a longer key
                            // (about 100 such sequences; building every sequence of 3-5 characters took most of the time
                            // of short Hindi strings)
                            for ($idx = 0; isset($chars[$idx + 1]); ++$idx) {
                                $candidate = $chars[$idx] . $chars[$idx + 1];
                                if (isset($cache[$candidate])) {
                                    $filteredMap[$candidate] = $cache[$candidate];
                                }

                                // (the prefixes have up to 4 characters: a candidate has up to 5, as the keys)
                                for ($next = $idx + 2; isset($chars[$next], $KEY_PREFIXES[$candidate]); ++$next) {
                                    $candidate .= $chars[$next];
                                    if (isset($cache[$candidate])) {
                                        $filteredMap[$candidate] = $cache[$candidate];
                                    }
                                }
                            }
                        }

                        foreach ($chars as $char) {
                            if (isset($cache[$char])) {
                                $filteredMap[$char] = $cache[$char];
                            }
                        }
                    }

                    if ($filteredMap !== []) {
                        $SHORT_FILTERED_MAP_CACHE[$shortCacheKey] = $filteredMap;
                        if (\count($SHORT_FILTERED_MAP_CACHE) > 256) {
                            // the oldest entry: arrays keep the order of insertion (array_shift() on a separate queue
                            // renumbered all 256 entries on every call)
                            $oldestKey = '';
                            foreach ($SHORT_FILTERED_MAP_CACHE as $oldestKey => $unused) {
                                break;
                            }
                            unset($SHORT_FILTERED_MAP_CACHE[$oldestKey], $SHORT_FILTERED_MAP_WIDE[$oldestKey]);
                        }
                    }
                }

                if ($filteredMap !== []) {
                    $str = \strtr($str, $filteredMap);
                }
            }
        } else {
            $isValidUtf8 = true;

            $filteredMap = self::to_ascii_replace_map($str, $cacheKey, $MAP_BY_FIRST_BYTE[$cacheKey], $keysByFirstChar, true);
            if ($filteredMap !== []) {
                $str = \strtr($str, $filteredMap);
            }
        }

        return $str;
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
     * @param array<string, array<string, string>>|null $keysByFirstChar <p>out: the keys of the map that are not one
     *                                                                   non-ASCII character, by their first character
     *                                                                   ("" for an ASCII one)</p>
     * @param bool                                 $leaveOutAbsentKeys <p>leave out the keys of more than one character
     *                                                                 that do not occur in the string (if there are
     *                                                                 up to 8)</p>
     *
     * @return array<string, string>
     *
     * @param-out array<string, array<string, string>> $keysByFirstChar
     */
    private static function to_ascii_replace_map(
        string $str,
        string $cacheKey,
        array $mapByFirstByte,
        ?array &$keysByFirstChar = null,
        bool $leaveOutAbsentKeys = false
    ): array {
        // by the language and options, then by the lead bytes of the string: the map, its keys by their first
        // character, a literal pattern for each key of more than one character (if there are up to 8) and the maps
        // without the keys of more than one character that do not occur (by a bit mask of those keys)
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

        $keysByFirstChar = $LONG_FILTERED_MAP_CACHE[$cacheKey][$signature]['keys'];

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
     * @return array{map: array<string, string>, keys: array<string, array<string, string>>, patterns: array<string, string>, variants: array<int, array<string, string>>}
     */
    private static function to_ascii_replace_map_for_lead_bytes(string $signature, array $mapByFirstByte): array
    {
        $filteredMap = [];
        $filteredKeys = [];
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
                        if ($firstCharLength === 1) {
                            $filteredKeys[''][$k] = $v;
                        }
                    }
                } elseif ($k[$firstCharLength] < "\x80" || \strpos($signature, $k[$firstCharLength]) !== false) {
                    $filteredMap[$k] = $v;
                    $filteredKeys[$firstCharLength === 1 ? '' : \substr($k, 0, $firstCharLength)][$k] = $v;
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

        return ['map' => $filteredMap, 'keys' => $filteredKeys, 'patterns' => $patterns, 'variants' => []];
    }

    /**
     * The map without the keys of more than one character that do not occur in the string (see
     * ASCII::to_ascii_replace_map()); the variants are cached in the entry.
     *
     * @param array{map: array<string, string>, keys: array<string, array<string, string>>, patterns: array<string, string>, variants: array<int, array<string, string>>} $entry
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
     * The entries of the replacement map that occur in this string (for strtr()).
     *
     * @param string[]                              $chars          <p>the characters of the string that are not
     *                                                              printable ASCII</p>
     * @param array<string, array<string, string>> $mapByFirstByte <p>the replacement map, by the first byte of the
     *                                                              key</p>
     *
     * @return array<string, string>
     */
    private static function to_ascii_replace_map_narrowed(
        string $str,
        array $chars,
        string $cacheKey,
        array $mapByFirstByte
    ): array {
        $map = self::to_ascii_replace_map($str, $cacheKey, $mapByFirstByte, $keysByFirstChar);

        $charSet = \array_flip($chars);
        // the keys of one non-ASCII character: those of the string
        $narrowed = \array_intersect_key($map, $charSet);
        // the other keys: those that start with a character of the string (or with ASCII) and occur in it
        $groups = \array_intersect_key($keysByFirstChar, $charSet);
        if (isset($keysByFirstChar[''])) {
            $groups[] = $keysByFirstChar[''];
        }
        foreach ($groups as $group) {
            foreach ($group as $k => $v) {
                if (\strpos($str, (string) $k) !== false) {
                    $narrowed[$k] = $v;
                }
            }
        }

        return $narrowed;
    }

    /**
     * Get the language from a string.
     *
     * e.g.: de_at -> de_at
     *       de_DE -> de
     *       DE_DE -> de
     *       de-de -> de
     *
     * @return string
     */
    private static function get_language(string $language)
    {
        if ($language === '') {
            return '';
        }

        static $LANGUAGE_CACHE = [];
        if (!isset($LANGUAGE_CACHE[$language])) {
            if (
                \strpos($language, '_') === false
                &&
                \strpos($language, '-') === false
            ) {
                $LANGUAGE_CACHE[$language] = \strtolower($language);
            } else {
                $language_tmp = \str_replace('-', '_', \strtolower($language));

                $regex = '/(?<first>[a-z]+)_\g{first}/';

                $normalizedLanguage = \preg_replace($regex, '$1', $language_tmp);
                $LANGUAGE_CACHE[$language] = $normalizedLanguage ?? $language_tmp;
            }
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
     * @phpstan-param ASCII::*_LANGUAGE_CODE $language
     *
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
     * Whether "voku/portable-ascii-mapping-data" is installed. Applications can
     * leave it out via "replace" in their root composer.json; resolved once.
     */
    private static function hasTransliterationBanks(): bool
    {
        static $HAS_BANKS = null;

        if ($HAS_BANKS === null) {
            $HAS_BANKS = \class_exists(\Voku\PortableAsciiMappingData\BankMap::class);
        }

        return $HAS_BANKS;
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
     * @param string|null $_unknown
     */
    private static function pre_clean_transliteration_input(string $str, ?string $_unknown): string
    {
        // 2.1.1 normalized these three extra Unicode whitespace sequences for
        // the default fallback. Keep custom fallbacks on the original fast path.
        // Select a cached PCRE pattern instead of scanning the input twice.
        $cleanupPattern = $_unknown === '?'
            ? '/[\xC2\xE2\x00-\x08\x0B\x0C\x0E-\x1F\x7F]|\xE1\x9A\x80|\xE3\x80\x80|\xEF\xBE\xA0/'
            : '/[\xC2\xE2\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/';
        if (\preg_match($cleanupPattern, $str) === 1) {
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
