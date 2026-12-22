<?php

declare(strict_types=1);

/**
 * Letters that are written as two or three characters (a base letter and a mark, or a vowel sign in parts) and as one:
 * the key is the decomposed form, the value the composed one. Both forms have the same result
 * (voku/portable-ascii#225):
 * - build/generate_data.php adds the decomposed form of the keys with one of these letters to the language maps
 * - ASCII::to_transliterate() composes them first; ASCII::DECOMPOSED_LETTER_RX has to match every key of this list
 *
 * The list only has letters whose two forms would have different results otherwise. It does not have:
 * - Latin letters: most lose their mark in both forms, the others have keys for both in build/by_languages.php
 * - Greek letters: the word rules of build/word_rules.php read both forms
 * - "क़" to "य़" (U+0958 - U+095F) of Devanagari: the map of "hi" has keys for both forms
 *
 * Re-run build/generate_data.php after changing this file.
 */
return [
    // Cyrillic: "Ѐ", "Ё", "Ѓ", "Ї", "Ќ", "Й" and the letters of Chuvash and Mari
    "\u{0415}\u{0300}" => "\u{0400}", // Ѐ
    "\u{0415}\u{0308}" => "\u{0401}", // Ё
    "\u{0413}\u{0301}" => "\u{0403}", // Ѓ
    "\u{0406}\u{0308}" => "\u{0407}", // Ї
    "\u{041A}\u{0301}" => "\u{040C}", // Ќ
    "\u{0418}\u{0306}" => "\u{0419}", // Й
    "\u{0438}\u{0306}" => "\u{0439}", // й
    "\u{0435}\u{0300}" => "\u{0450}", // ѐ
    "\u{0435}\u{0308}" => "\u{0451}", // ё
    "\u{0433}\u{0301}" => "\u{0453}", // ѓ
    "\u{0456}\u{0308}" => "\u{0457}", // ї
    "\u{043A}\u{0301}" => "\u{045C}", // ќ
    "\u{0410}\u{0306}" => "\u{04D0}", // Ӑ
    "\u{0415}\u{0306}" => "\u{04D6}", // Ӗ
    "\u{0435}\u{0306}" => "\u{04D7}", // ӗ
    "\u{042B}\u{0308}" => "\u{04F8}", // Ӹ
    "\u{044B}\u{0308}" => "\u{04F9}", // ӹ

    // Arabic script: letters with madda or hamza
    "\u{0627}\u{0653}" => "\u{0622}", // آ
    "\u{0627}\u{0654}" => "\u{0623}", // أ
    "\u{0648}\u{0654}" => "\u{0624}", // ؤ
    "\u{0627}\u{0655}" => "\u{0625}", // إ
    "\u{064A}\u{0654}" => "\u{0626}", // ئ
    "\u{06D5}\u{0654}" => "\u{06C0}", // ۀ
    "\u{06C1}\u{0654}" => "\u{06C2}", // ۂ
    "\u{06D2}\u{0654}" => "\u{06D3}", // ۓ

    // Devanagari: "ऩ", "ऱ" and "ऴ"
    "\u{0928}\u{093C}" => "\u{0929}", // ऩ
    "\u{0930}\u{093C}" => "\u{0931}", // ऱ
    "\u{0933}\u{093C}" => "\u{0934}", // ऴ

    // Bengali: vowel signs in two parts; "ড়", "ঢ়" and "য়", which are never composed in NFC
    "\u{09C7}\u{09BE}" => "\u{09CB}", // ো
    "\u{09C7}\u{09D7}" => "\u{09CC}", // ৌ
    "\u{09A1}\u{09BC}" => "\u{09DC}", // ড়
    "\u{09A2}\u{09BC}" => "\u{09DD}", // ঢ়
    "\u{09AF}\u{09BC}" => "\u{09DF}", // য়

    // Gurmukhi: letters with a nukta, which are never composed in NFC
    "\u{0A32}\u{0A3C}" => "\u{0A33}", // ਲ਼
    "\u{0A38}\u{0A3C}" => "\u{0A36}", // ਸ਼
    "\u{0A16}\u{0A3C}" => "\u{0A59}", // ਖ਼
    "\u{0A17}\u{0A3C}" => "\u{0A5A}", // ਗ਼
    "\u{0A1C}\u{0A3C}" => "\u{0A5B}", // ਜ਼
    "\u{0A2B}\u{0A3C}" => "\u{0A5E}", // ਫ਼

    // Odia: vowel signs in two parts; "ଡ଼" and "ଢ଼", which are never composed in NFC
    "\u{0B47}\u{0B56}" => "\u{0B48}", // ୈ
    "\u{0B47}\u{0B3E}" => "\u{0B4B}", // ୋ
    "\u{0B47}\u{0B57}" => "\u{0B4C}", // ୌ
    "\u{0B21}\u{0B3C}" => "\u{0B5C}", // ଡ଼
    "\u{0B22}\u{0B3C}" => "\u{0B5D}", // ଢ଼

    // Tamil
    "\u{0B92}\u{0BD7}" => "\u{0B94}", // ஔ
    "\u{0BC6}\u{0BBE}" => "\u{0BCA}", // ொ
    "\u{0BC7}\u{0BBE}" => "\u{0BCB}", // ோ
    "\u{0BC6}\u{0BD7}" => "\u{0BCC}", // ௌ

    // Telugu and Kannada
    "\u{0C46}\u{0C56}" => "\u{0C48}", // ై
    "\u{0CBF}\u{0CD5}" => "\u{0CC0}", // ೀ
    "\u{0CC6}\u{0CD5}" => "\u{0CC7}", // ೇ
    "\u{0CC6}\u{0CD6}" => "\u{0CC8}", // ೈ
    "\u{0CC6}\u{0CC2}" => "\u{0CCA}", // ೊ
    "\u{0CC6}\u{0CC2}\u{0CD5}" => "\u{0CCB}", // ೋ

    // Malayalam
    "\u{0D46}\u{0D3E}" => "\u{0D4A}", // ൊ
    "\u{0D47}\u{0D3E}" => "\u{0D4B}", // ോ
    "\u{0D46}\u{0D57}" => "\u{0D4C}", // ൌ

    // Sinhala
    "\u{0DD9}\u{0DCA}" => "\u{0DDA}", // ේ
    "\u{0DD9}\u{0DCF}" => "\u{0DDC}", // ො
    "\u{0DD9}\u{0DCF}\u{0DCA}" => "\u{0DDD}", // ෝ
    "\u{0DD9}\u{0DDF}" => "\u{0DDE}", // ෞ

    // Burmese
    "\u{1025}\u{102E}" => "\u{1026}", // ဦ

    // Hiragana
    "\u{304B}\u{3099}" => "\u{304C}", // が
    "\u{304D}\u{3099}" => "\u{304E}", // ぎ
    "\u{304F}\u{3099}" => "\u{3050}", // ぐ
    "\u{3051}\u{3099}" => "\u{3052}", // げ
    "\u{3053}\u{3099}" => "\u{3054}", // ご
    "\u{3055}\u{3099}" => "\u{3056}", // ざ
    "\u{3057}\u{3099}" => "\u{3058}", // じ
    "\u{3059}\u{3099}" => "\u{305A}", // ず
    "\u{305B}\u{3099}" => "\u{305C}", // ぜ
    "\u{305D}\u{3099}" => "\u{305E}", // ぞ
    "\u{305F}\u{3099}" => "\u{3060}", // だ
    "\u{3061}\u{3099}" => "\u{3062}", // ぢ
    "\u{3064}\u{3099}" => "\u{3065}", // づ
    "\u{3066}\u{3099}" => "\u{3067}", // で
    "\u{3068}\u{3099}" => "\u{3069}", // ど
    "\u{306F}\u{3099}" => "\u{3070}", // ば
    "\u{306F}\u{309A}" => "\u{3071}", // ぱ
    "\u{3072}\u{3099}" => "\u{3073}", // び
    "\u{3072}\u{309A}" => "\u{3074}", // ぴ
    "\u{3075}\u{3099}" => "\u{3076}", // ぶ
    "\u{3075}\u{309A}" => "\u{3077}", // ぷ
    "\u{3078}\u{3099}" => "\u{3079}", // べ
    "\u{3078}\u{309A}" => "\u{307A}", // ぺ
    "\u{307B}\u{3099}" => "\u{307C}", // ぼ
    "\u{307B}\u{309A}" => "\u{307D}", // ぽ
    "\u{3046}\u{3099}" => "\u{3094}", // ゔ
    "\u{309D}\u{3099}" => "\u{309E}", // ゞ

    // Katakana
    "\u{30AB}\u{3099}" => "\u{30AC}", // ガ
    "\u{30AD}\u{3099}" => "\u{30AE}", // ギ
    "\u{30AF}\u{3099}" => "\u{30B0}", // グ
    "\u{30B1}\u{3099}" => "\u{30B2}", // ゲ
    "\u{30B3}\u{3099}" => "\u{30B4}", // ゴ
    "\u{30B5}\u{3099}" => "\u{30B6}", // ザ
    "\u{30B7}\u{3099}" => "\u{30B8}", // ジ
    "\u{30B9}\u{3099}" => "\u{30BA}", // ズ
    "\u{30BB}\u{3099}" => "\u{30BC}", // ゼ
    "\u{30BD}\u{3099}" => "\u{30BE}", // ゾ
    "\u{30BF}\u{3099}" => "\u{30C0}", // ダ
    "\u{30C1}\u{3099}" => "\u{30C2}", // ヂ
    "\u{30C4}\u{3099}" => "\u{30C5}", // ヅ
    "\u{30C6}\u{3099}" => "\u{30C7}", // デ
    "\u{30C8}\u{3099}" => "\u{30C9}", // ド
    "\u{30CF}\u{3099}" => "\u{30D0}", // バ
    "\u{30CF}\u{309A}" => "\u{30D1}", // パ
    "\u{30D2}\u{3099}" => "\u{30D3}", // ビ
    "\u{30D2}\u{309A}" => "\u{30D4}", // ピ
    "\u{30D5}\u{3099}" => "\u{30D6}", // ブ
    "\u{30D5}\u{309A}" => "\u{30D7}", // プ
    "\u{30D8}\u{3099}" => "\u{30D9}", // ベ
    "\u{30D8}\u{309A}" => "\u{30DA}", // ペ
    "\u{30DB}\u{3099}" => "\u{30DC}", // ボ
    "\u{30DB}\u{309A}" => "\u{30DD}", // ポ
    "\u{30A6}\u{3099}" => "\u{30F4}", // ヴ
    "\u{30EF}\u{3099}" => "\u{30F7}", // ヷ
    "\u{30F0}\u{3099}" => "\u{30F8}", // ヸ
    "\u{30F1}\u{3099}" => "\u{30F9}", // ヹ
    "\u{30F2}\u{3099}" => "\u{30FA}", // ヺ
    "\u{30FD}\u{3099}" => "\u{30FE}", // ヾ

    // half-width Katakana: the sound marks are always characters of their own
    "\u{FF66}\u{FF9E}" => "\u{30FA}", // ヺ
    "\u{FF73}\u{FF9E}" => "\u{30F4}", // ヴ
    "\u{FF76}\u{FF9E}" => "\u{30AC}", // ガ
    "\u{FF77}\u{FF9E}" => "\u{30AE}", // ギ
    "\u{FF78}\u{FF9E}" => "\u{30B0}", // グ
    "\u{FF79}\u{FF9E}" => "\u{30B2}", // ゲ
    "\u{FF7A}\u{FF9E}" => "\u{30B4}", // ゴ
    "\u{FF7B}\u{FF9E}" => "\u{30B6}", // ザ
    "\u{FF7C}\u{FF9E}" => "\u{30B8}", // ジ
    "\u{FF7D}\u{FF9E}" => "\u{30BA}", // ズ
    "\u{FF7E}\u{FF9E}" => "\u{30BC}", // ゼ
    "\u{FF7F}\u{FF9E}" => "\u{30BE}", // ゾ
    "\u{FF80}\u{FF9E}" => "\u{30C0}", // ダ
    "\u{FF81}\u{FF9E}" => "\u{30C2}", // ヂ
    "\u{FF82}\u{FF9E}" => "\u{30C5}", // ヅ
    "\u{FF83}\u{FF9E}" => "\u{30C7}", // デ
    "\u{FF84}\u{FF9E}" => "\u{30C9}", // ド
    "\u{FF8A}\u{FF9E}" => "\u{30D0}", // バ
    "\u{FF8A}\u{FF9F}" => "\u{30D1}", // パ
    "\u{FF8B}\u{FF9E}" => "\u{30D3}", // ビ
    "\u{FF8B}\u{FF9F}" => "\u{30D4}", // ピ
    "\u{FF8C}\u{FF9E}" => "\u{30D6}", // ブ
    "\u{FF8C}\u{FF9F}" => "\u{30D7}", // プ
    "\u{FF8D}\u{FF9E}" => "\u{30D9}", // ベ
    "\u{FF8D}\u{FF9F}" => "\u{30DA}", // ペ
    "\u{FF8E}\u{FF9E}" => "\u{30DC}", // ボ
    "\u{FF8E}\u{FF9F}" => "\u{30DD}", // ポ
    "\u{FF9C}\u{FF9E}" => "\u{30F7}", // ヷ
];
