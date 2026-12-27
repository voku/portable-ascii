# Changelog

### 3.1.6 (2026-12-27)

- output change: Mongolian (`mn`, `ASCII::MONGOLIAN_LANGUAGE_CODE`) has a language map of its own, after the national standard MNS 5217:2012 without its marks (voku/portable-ascii#248, thanks to @victor-studios): with "mn", "Чингис хаан" gave "Cingis xaan" and is now "Chingis khaan", "Баян-Өлгий" gave "Baian-Olgii" and is now "Bayan-Olgii". This map changes no other language. Slugs with "mn" change when they are generated again.
  - As for every language with a map, characters that the maps do not have (e.g. "א" or "°") are now removed with "mn" (unless `$remove_unsupported_chars` is `false`), and no longer get the value of `voku/portable-ascii-mapping-data`, except with `$use_transliterate = true`. With `$replace_extra_symbols = true`, "=", "%", "∆", "∞", "&" and "+" get their Mongolian names now, e.g. "&" is "ba"; other symbols are replaced as before.
- output change: Kyrgyz (`ky`, `ASCII::KIRGHIZ_LANGUAGE_CODE`) has a language map of its own, after BGN/PCGN 1979 without its marks (voku/portable-ascii#249, thanks to @victor-studios): with "ky", "Бишкек" gave "Biskek" and is now "Bishkek", "Жалал-Абад" gave "Zalal-Abad" and is now "Jalal-Abad", "Чүй" gave "Cui" and is now "Chuy". This map changes no other language. Slugs with "ky" change when they are generated again.
  - As for every language with a map, characters that the maps do not have (e.g. "א" or "°") are now removed with "ky" (unless `$remove_unsupported_chars` is `false`), and no longer get the value of `voku/portable-ascii-mapping-data`, except with `$use_transliterate = true`. With `$replace_extra_symbols = true`, "=", "%", "∑", "∆", "∞", "&" and "+" get their Kyrgyz names now, e.g. "&" is "jana"; other symbols that have a map entry are replaced as before.

### 3.1.5 (2026-12-25)

- output change: `ASCII::to_filename()` uses a `$fallback_char` with two or more characters as a whole. Before, each of its characters was a separator, so letters and digits of the name were lost: with "%20", "report 2020.pdf" gave "report%20.pdf" and is now "report%202020.pdf".
  - A sign of the fallback alone stays as it is: with "__", "my_file name.txt" gave "my__file__name.txt" and is now "my_file__name.txt". Next to whitespace or a whole fallback it is still part of the separator: "a _ b" gives "a__b".
  - At both ends, whole fallbacks and their signs are removed, but no letters or digits: with "%20", "x 20" gave "x" and is now "x%2020".
  - Two dots in the fallback, e.g. "..", are no character range anymore: "a b" with "..." is "a...b" without a PHP warning, and "foo bar" with "...z" gave an empty string and is now "foo...zbar".
  - Nothing changes for the default "-", an empty `$fallback_char` or any other single character, e.g. "_" or "–".

### 3.1.4 (2026-12-25)

- output change: with `$replace_extra_symbols`, four signs give the word of the language, without `@` for the letter "ə" (voku/portable-ascii#241): in Azerbaijani (`az`) `&` is now "ve" (was `v@`), `=` is "beraber" (was `b@rab@r`) and `∑` is "mebleg" (was `m@bl@g`), in Kazakh (`kk`) `&` is "zhane" (was `z@ne`). The slug of "a & b" was "a-v-b" / "a-z-ne-b" and is now "a-ve-b" / "a-zhane-b"
- fix: PHPStan accepts every string as `$language` in `ASCII::to_ascii()`, `ASCII::to_slugify()` and `ASCII::charsArrayWithOneLanguage()` (voku/portable-ascii#238, thanks to @binaryfire), e.g. "uk_UA", "de-AT" or the values of `ASCII::getAllLanguages()`: it reported an error for them, although these methods support them. In return, PHPStan no longer reports a mistyped language code. Only PHPDoc changes, and all results stay the same.

### 3.1.3 (2026-12-24)

- output change: `ASCII::to_ascii()` and `ASCII::to_slugify()` no longer drop the Georgian capitals `Ა` to `Ჰ` (U+1C90 - U+1CB0, voku/portable-ascii#231): "ᲡᲐᲥᲐᲠᲗᲕᲔᲚᲝ" gave an empty string and is now "SAQARTVELO", as "საქართველო" is "saqartvelo".
- output change: `ASCII::to_ascii()` and `ASCII::to_slugify()` read the presentation forms of Arabic letters (U+FB50 - U+FEFC, e.g. in text from PDF files) as the normal letters, for all languages with a map (voku/portable-ascii#231): "ﻣﺤﻤﺪ" gave an empty string and is now "mhmd", as "محمد". With `$remove_unsupported_chars = false`, a letter without a value (e.g. "ﭒ" with "ar") stays as the normal letter ("ٻ"). The signs for a whole word or phrase (U+FDF0 - U+FDFB and U+FDFD) have the values of `ASCII::to_transliterate()` instead, e.g. "Allah" for "ﷲ". Slugs that contained such characters change when they are generated again.

### 3.1.2 (2026-12-23)

- fix: `ASCII::to_slugify()` with numbers as keys of `$replacements`, e.g. `['1' => 'one']`, no longer throws a `TypeError`: PHP makes integers of such keys.
- fix: `ASCII::to_slugify()` with a `$separator` and `ASCII::to_filename()` with a `$fallback_char` outside of ASCII give valid UTF-8. Before, each byte of this character was allowed on its own: `to_slugify('🇩🇪0ŉ-ŉ', '🇪0')` gave invalid UTF-8, and `to_filename('foo bär – baz “x”.txt', false, '–')` an empty string.
- fix: `$1` or `\1` in `$separator` and `$fallback_char` is text, no back reference: `to_slugify('foo bar', '$1')` gave "foobar" and is now "foo$1bar".
- performance: `ASCII::to_filename()` takes 11 to 28% fewer CPU instructions with the default `$fallback_char`, `ASCII::to_slugify()` with many `$replacements` about 4%. What costs more: `ASCII::to_slugify()` with a separator of two or more bytes, for a short title 5 to 11% (`--`) or 14 to 27% (`·`), which is less than 0.5 µs, and with `·` 10% for 2,100 characters.

### 3.1.1 (2026-12-22)

- output change: Tajik (`tg`, `ASCII::TAJIK_LANGUAGE_CODE`) has a language map of its own, after BGN/PCGN 1994 without its marks: with "tg", "Тоҷикистон" gave "Tocikiston" and is now "Tojikiston", "Хуҷанд" gave "Xucand" and is now "Khujand", "Саъдӣ" gave "Saiedi" and is now "Sadi". This map changes no other language. Slugs with "tg" change when they are generated again.
  - As for every language with a map, characters that the maps do not have (e.g. "א" or "°") are now removed with "tg" (unless `$remove_unsupported_chars` is `false`), and no longer get the value of `voku/portable-ascii-mapping-data`, except with `$use_transliterate = true`. With `$replace_extra_symbols = true`, symbols are Tajik words now, e.g. "&" is "va".
- output change: `ASCII::to_ascii()` and `ASCII::to_slugify()` no longer drop the letters `Ʒ`, `ʒ`, `Ǯ` and `ǯ` of Skolt Sami (voku/portable-ascii#219): "ǯuâkk" gave "uakk" and is now "zuakk". Their value is the base letter `Z` / `z`, as for the other letters of this kind. For other language names (e.g. "ja"), `Ʒ` and `Ǯ` gave "ZH", `ʒ` "Z" and `ǯ` "zh", and they are now "Z" and "z", too. `ASCII::to_transliterate()` does not change, except without `voku/portable-ascii-mapping-data`: there, the four letters were unknown ("?") and are now "Z" and "z".
- output change: letters in their decomposed form (the letter, then a combining mark, e.g. in file names from macOS) have the value of the language, as the composed letters do (voku/portable-ascii#224). Before, they had the value of the default language:
  - "Й" and "Ё" in Russian, Kazakh and Tajik, and "Й" in Bulgarian: "Йошкар" gave "Ioshkar" and is now "Yoshkar" ("Joshkar" with `ru__gost_2000_b`)
  - "Й" and "Ї" in Ukrainian, which depend on their position in the word: "Олексій" gave "Oleksiy" and is now "Oleksii"
  - "Ѓ" and "Ќ" in Macedonian ("Gj" and "Kj"), "Å" in Danish ("Aa"), Norwegian and Portuguese ("AA"), and "Ĉ", "Ĝ", "Ĥ", "Ĵ", "Ŝ" and "Ŭ" in Esperanto ("Cx", ...)
- output change: decomposed letters of other scripts have the value of the composed letter, too (voku/portable-ascii#225), also in `ASCII::to_transliterate()`. In Bengali, Punjabi and Odia, this includes letters that normalized text (NFC) always has in this form:
  - Bengali "ড়", "ঢ়" and "য়": "বাড়ি" gave "baDi" and is now "baRi"
  - Punjabi "ਸ਼", "ਜ਼", "ਫ਼", ... and Odia "ଡ଼" and "ଢ଼": "ਸ਼ਹਿਰ" gave "s'hir" and is now "shhir", "ଓଡ଼ିଆ" gave "odd'iaa" and is now "orriaa"
  - Japanese letters with a sound mark: "ながさき" gave "nakasaki" and is now "nagasaki", "パン" gave "han" and is now "pan". This includes half-width letters, whose mark is always a character of its own: "ｶﾞﾝﾀﾞﾑ" gave "ka:nta:mu" and is now "gandamu"
  - Vowel signs of Bengali, Odia, Tamil, Telugu, Kannada, Malayalam and Sinhala: "பொங்கல்" gave "peaangkl" and is now "pongkl"
  - "ئ" and "ؤ" in Central Kurdish, "ဦ" in Burmese, "ऩ", "ऱ" and "ऴ" in Hindi, and "Ї", "Ѓ" and "Ќ" in all languages
  - For languages without a map, a madda or hamza of its own no longer gives an apostrophe: the Urdu "آزادیٔ" gave "azady'" and is now "azady".
- output change: a language name with a region or script has the map of the language, if the region has none of its own (voku/portable-ascii#222): with "uk_UA", "Київ" gave "Kiiv" and is now "Kyiv", as with "uk"; with "da_DK", "Ærø" gave "AEro" and is now "Aeroe". Before, only names such as "de_DE" and "ru_RU" worked, and some were cut in the middle ("kk_KZ" was "kkz"). Names with an encoding work, too, e.g. "de_DE.UTF-8", and regions with a map of their own (e.g. "de_AT") and variants (e.g. "ru__passport_2013") do not change.
  - Characters that the map of the language does not have are transliterated with these names, as before: with "uk_UA", "Київ 北京" is now "Kyiv Bei Jing". Only the language itself ("en", "uk", also as "de_DE") and regions with a map of their own (e.g. "de_AT") remove them, unless `$use_transliterate` is `true`. "en_US" and "en_GB" only change where "en" has rules: Greek is read as with "en" ("μπάλα" gave "mpala" and is now "bala"), and `$replace_extra_symbols` has the English names of the symbols.
- performance: Greek texts are faster again, with the same output. Since 3.1.0, the rule for "Θ" next to an upper-case letter took 25 µs instead of 0.5 µs on a text of 4,200 characters, and those for "Χ" and "Ψ" had the same problem. This also affected Greek text in the default language.
- fix: `ASCII::to_filename()` with an empty `$fallback_char` removes whitespace. Before, it always returned an empty string, with a PHP warning.
- docs: `ASCII::to_filename()` keeps the case of the name, as its example now shows, and removes forbidden characters such as "/" instead of replacing them, except for `$fallback_char`, which is always allowed; the readme names the data package as the only dependency.

### 3.1.0 (2026-12-22)

- output change: `ASCII::to_ascii()` and `ASCII::to_slugify()` no longer drop 213 Latin letters (voku/portable-ascii#208). 172 are accented letters such as `Ḥ`, `Ǩ` or `Ẇ`, which were only kept in their decomposed form, so "Ḥasan" gave "asan" or "Hasan" depending on how it was typed. 41 are letters of living alphabets, e.g. of Hausa, Fula, Serer, Ewe, Akan, Bambara, Kanuri and Skolt Sami: the slug of "ɗan" was "an" and is now "dan". No existing mapping changes. Slugs that contained such letters change when they are generated again.
- output change: `ASCII::to_ascii()` and `ASCII::to_slugify()` no longer drop 616 more letters, numbers and hyphens (voku/portable-ascii#208). No existing result changes for a language with a map of its own. For other language names (e.g. "ja"), some of these characters now get the value of the default language instead of the one of `voku/portable-ascii-mapping-data`. Slugs that contained such characters change when they are generated again.
  - 241 accented letters, mostly Cyrillic and ancient Greek, were only kept in their decomposed form: "Быкаў" gave "Byka" and is now "Bykau", "Ἑλλάς" gave "llas" and is now "Ellas".
  - The ASCII characters in full width, as Japanese and Chinese input methods write them: "Windows１１" gave "Windows" and is now "Windows11". This includes punctuation, as in "１０．５" ("10.5").
  - 274 letters and numbers in other forms, with the values of ICU: "Ludwig ⅩⅣ" gave "Ludwig" and is now "Ludwig XIV"; also "½" ("1/2" with a space before it), "㎞" and "ℕ".
  - Seven hyphens and minus signs, as already "–" and "—": "5−3" gave "53" and is now "5-3", "co‑operate" (with a non-breaking hyphen) keeps its hyphen.
- output change: `ASCII::to_ascii()` and `ASCII::to_slugify()` no longer drop 110 Cyrillic letters of other alphabets, e.g. Tajik, Bashkir, Tatar, Yakut, Chuvash, Abkhaz and Ossetian (voku/portable-ascii#214). "Тоҷикистон" gave "Toikiston" and is now "Tocikiston", "башҡортса" gave "basortsa" and is now "baskortsa". The values are those of ISO 9 without their marks, as already for "Ж" or "Ғ". No existing result changes for the default language or a language with a map of its own. For other language names (e.g. "tg", "tt" or "uz"), 45 of these letters had the value of `voku/portable-ascii-mapping-data` and now get the one of the default language: with "tg", "Тоҷикистон" gave "Toch'ikiston" (slug "tochikiston") and is now "Tocikiston" ("tocikiston").
- output change: ancient Greek vowel pairs have the same result as in modern spelling, no matter how the accents are typed (voku/portable-ascii#214). "αὐτός" gave "aytos" and is now "aftos", as "αυτός"; "τοῦ" gave "toy" and is now "tou"; in Greeklish, "αὐτός" is "autos". Also, "ἔμπορος" gave "eboros" and is now "emporos". Modern Greek in its usual (composed) form does not change.
- output change: `voku/portable-ascii-mapping-data` 1.0.2 is required now, which corrects 12 letters in `ASCII::to_transliterate()`: `Ə` and `Ǝ` give `E`, `ə` and `ǝ` `e`, `Ә` and `Ӛ` `A`, `ә` and `ӛ` `a`, `ة` and `ۃ` `h` (before `@`, and `3` for `Ǝ`), and `Ŋ` gives `NG` and `ŋ` `ng` (before the other way round).
- performance: short strings with decomposed letters (e.g. "a" + U+0308) are about 10 times faster, e.g. 3 instead of 35 µs for two Vietnamese words.
- fix: the result of `ASCII::to_transliterate()` no longer depends on earlier calls (voku/portable-ascii#209). With `$strict = true` and `ext-intl`, and without `voku/portable-ascii-mapping-data` also with `$strict = false`, characters that an earlier call had cached for the same `$unknown` were replaced before intl or the language maps saw the string. For example, strict "Ж" gave "Z", but "Zh" after a non-strict call, and `to_slugify()` with `$use_transliterate = true` changed later strict calls with `$unknown = null`. The default `$unknown = '?'` was not affected with the mapping data installed.
- fix: `ASCII::to_transliterate()` with a custom `$unknown` treats U+FFA0 (halfwidth Hangul filler) always as a space, as the default does (voku/portable-ascii#216). Before, it was removed or a space, depending on earlier calls.
- fix: a `$unknown` that is not ASCII or a control character is no longer converted or removed itself from the second call on (voku/portable-ascii#209). For example, "😀" with "中" gave "中", and then "Zhong ".
- fix: unknown languages no longer fill the memory of a long-running process (voku/portable-ascii#205, thanks to @MohannadElemary). `ASCII::to_ascii()` and all methods that pass a language on kept an index of about 165 KB for every language name they did not know, e.g. from an "Accept-Language" header. Unknown languages now share one index, and the results are the same.
  - Other spellings of a known language, e.g. "n-n-nl" for Dutch, share its index, too. There are more than 2,000 of them.
  - A language name with more than 255 bytes is always unknown. A name with 100,000 letters took more than 2 seconds.
- fix: the caches of `ASCII::to_transliterate()` have a limit now: 4,096 characters, and 32 different values of `$unknown`. Before, they kept every character that a long-running process had seen, and each call got slower with it: after 8,000 different Chinese characters, a call with "Жук" took 16 µs instead of 0.6 µs, and now it takes 1.2 µs. The results are the same.
- docs: `ASCII::to_transliterate()` says that `$strict = true` without `ext-intl` gives the same result as `false`.

### 3.0.1 (2026-12-18)

- fix: the Composer dist archive no longer ships ".sonarcloud.properties"

### 3.0.0 (2026-12-17)

## **Portable ASCII 3.0 – What's changed?**

- **Better Unicode handling:** Preserve valid characters in malformed UTF-8 input.
- **More accurate transliteration:** Improved language-specific mappings based on established standards and from native speakers pull requests.
- **Better performance:** UTF-8 cleanup up to 9× faster in specific scenarios, optimized caching, and precomputed replacement maps.
- **More robust processing:** Fixed PCRE error handling, infinite loops, and quadratic runtime behavior.
- **Smaller core:** Unicode transliteration banks moved into a dedicated Composer package.
- **Better quality assurance:** Extended regression tests, fuzz testing, mutation testing, and PHPStan integration.

**Breaking changes:** Public method signatures remain unchanged, but transliteration results may differ. Check your generated slugs, URLs, and assumptions about internal mapping before upgrading.

**Optional smaller install:** `ASCII::to_transliterate()` uses the Unicode transliteration banks from
[`voku/portable-ascii-mapping-data`](https://github.com/voku/portable-ascii-mapping-data),
which `composer require voku/portable-ascii` installs automatically. Applications that have
the `intl` extension, or do not use `to_transliterate()`, can leave the banks out in their
root `composer.json`:

```json
{
    "replace": {
        "voku/portable-ascii-mapping-data": "*"
    }
}
```

**PS:** The following detailed changelog was generated by AI agents. :)

#### Upgrade Notes

- **Major version & constraints:** No public method signatures change, but internal data files were moved/removed from `src/` and several transliteration outputs changed (marked **output change** below). Packages requiring `voku/portable-ascii` `^2.0` keep installing 2.1.x until they also allow `^3.0`.
- **Moved transliteration banks (`x*.php`):** The Unicode banks `src/voku/helper/data/x*.php` moved to the new required package `voku/portable-ascii-mapping-data` (plain array literals). Code that included them directly (internal data, never public API) should use `\Voku\PortableAsciiMappingData\BankMap::load('x0ff')` (bank name without `.php`). Applications can opt out via `"replace": {"voku/portable-ascii-mapping-data": "*"}` in their root `composer.json`; `ASCII::to_transliterate()` then falls back to language maps, `ext-intl`, and `$unknown` (`to_ascii()` and `to_slugify()` are unaffected).
- **Removed internal tables:** `src/voku/helper/data/ascii_ord.php` and `src/voku/helper/data/ascii_language_max_key.php` were removed. All remaining `src/voku/helper/data/ascii_*.php` files stay in this package and are generated in compact form from `build/`.
- **Malformed UTF-8 in `to_ascii()` / `to_slugify()` (output change):** Valid characters next to malformed byte sequences are now preserved instead of dropping all non-ASCII characters (e.g. `to_ascii("test\x80-\xBFöäü")` → `"test-oau"`, was `"test-"`; `to_ascii("ب\xFF", 'ckb')` → `"b"`, was `""`; `to_ascii("Düsseldorf\xE2\x82", 'de')` → `"Duesseldorf"`, was `"Dsseldorf"`). Malformed sequences (truncated, overlong, surrogates, above `U+10FFFF`) are removed via `ASCII::clean()` first—also when `$remove_unsupported_chars = false` (so invalid bytes are no longer returned unchanged). Known limitation: if `clean()`'s regex fails (e.g. PCRE JIT disabled with `pcre.recursion_limit <= 2`), such input returns `""`.

#### Output Changes (Language & Character Mappings)

- **Control characters `DLE` (`\x10`) and `DC3` (`\x13`):** Treated like all other control characters (`ASCII::is_ascii()` returns `false`; `to_ascii()` / `to_transliterate()` remove them unless `$remove_unsupported_chars` is `false`). They were previously allowed since 2017 (apparently intending LF/CR in decimal 10/13; tab, LF, and CR remain allowed). In `portable-utf8` this also changes `UTF8::is_ascii()`, `UTF8::to_ascii()`, and `UTF8::ucwords()`. Found by comparing with `webpatser/portable-ascii`.
- **Greek (`el`, `el__greeklish`) & default language (#4, #177, thanks to @gmponos and @sebdesign):**
  - `el` now follows ELOT 743 / ISO 843 (`γ` → `g`, `χ` → `ch`, `ξ` → `x`, `υ` → `y`, `ου` → `ou`, `ει`/`οι` → `ei`/`oi`, `αυ`/`ευ`/`ηυ` → `av`/`ev`/`iv` before vowels or `β γ δ ζ λ μ ν ρ` and `af`/`ef`/`if` otherwise, `γγ`/`γκ`/`γξ`/`γχ` → `ng`/`gk`/`nx`/`nch`, word-boundary `μπ` → `b`, uppercase `Θ`/`Χ`/`Ψ` → `TH`/`CH`/`PS` in uppercase words, accented/diaeresis separation e.g. `αϋπνία` → `aypnia`).
  - Uppercase `Β` → `V`, `Η` → `I`, `Χ` → `Kh`/`CH`, `Ώ`/`ώ` → `O`/`o` match lowercase; `Ου` → `U`.
  - The default language (`en`, and `to_slugify()` without a language) applies the `el` word rules to Greek text (~30% of words in Greek text change), and stray Greek keys in `latin` (`ου` → `oy`) were removed. `el__greeklish` is unchanged except fixing typo `Π` → `P` (was `N`).
  - Trade-off: long `el` text is ~20% slower (~45% in uppercase); long Greek text in `en` ~13% slower; other text is unaffected.
- **Armenian (`hy`, #177):** Follows BGN/PCGN 1981 positional rules (`ու` → `u`, word-initial `ո` → `vo` except `ով` → `ov` else `o`, word-initial/post-vowel `ե` → `ye` else `e`, `և` → `yev`/`ev`, uppercase-word forms). Default language keeps `ո` → `o` / `Ո` → `Vo` without word rules. Long `hy` text is ~12% slower; first `hy` call compiles patterns once (~0.4 ms).
- **Ukrainian (`uk`, #120, #14, thanks to @parnas and @Andr1yk0):** Updated to 2010 Resolution No. 55 (`ж` → `zh`, `Київ` → `Kyiv`, `Україна` → `Ukraina`, word-initial `є`/`ї`/`й`/`ю`/`я` → `ye`/`yi`/`y`/`yu`/`ya`, uppercase-word forms, `зг` → `zgh` in `uk`). Default language updates `Ю`/`Я`/`ї` to `Yu`/`Ya`/`i` (without `uk` word rules).
- **Bulgarian (`bg`, #122, #121, thanks to @boyanraichev):** `Ц`/`ц` → `Ts`/`ts` (was `C`/`c`) and word-final `ия` → `ia` (`София` → `Sofia`, `приятел` → `priyatel`).
- **Hindi / Devanagari (`hi`, #174, #5, thanks to @rohanAdhikari1):** Rewritten as consonant + vowel-sign / virama pairs via `build/generate_devanagari_map.php` (`नमस्ते` → `namaste`, `२०८३` → `2083`, nukta, anusvara, visarga, `ॐ`, danda). Also applies to the default language; `charsArrayWithMultiLanguageValues()['b']` gains `ब्` at index 1. Trade-off: first `to_ascii()` call per request is slightly slower (~131 µs / 281 KB → ~215 µs / 342 KB with OPcache on PHP-FPM 8.3).
- **Central Kurdish / Sorani (`ckb`, #190, thanks to @shahabzebare):** Added `ASCII::CENTRAL_KURDISH_LANGUAGE_CODE` based on BGN/PCGN 2007 + Wergor rules (`build/generate_ckb_sequences.php`), word-start `و`/`ی`, and Arabic keyboard normalization (`پياو` → `pyaw`; 99.84% match on 6,979 Wergor test words). Multi-letter `ckb` sequences apply to `ckb` only; single letters (`ە ێ ۆ ڵ ڕ ڤ ھ ۊ`) are no longer dropped in any language.
- **Burmese (`my`, #10, thanks to @keinpyisi):** Contextual inherent vowel `a` and silent `အ`, restored `ဥ`/`ဿ`/`ဈ`, fixed swapped `ုဒ်`/`ိုဒ်`, `ရှ` → `sh`. Default language gets the letter fixes without the contextual rules.
- **Arabic (`ar`, #26, thanks to @maher1337) & Persian digits:** `ج` → `j` (was `g`), `ق` → `q` (was `k`), `ة` (`h`), `ى` (`a`), `ٱ` (`a`) no longer dropped; Persian digits `۰`–`۹` converted in all languages (`۱۴۰۳` → `1403`).
- **Kazakh (`kk`, #15):** BGN/PCGN values for letters shared with Russian (`Шымкент` → `Shymkent`, `Жамбыл` → `Zhambyl`).
- **Russian (`ru__gost_2000_b`, `ru__passport_2013`) & uppercase fixes (#155, thanks to @EgorGruzdev):** `Й`/`й` → `J`/`j` in `ru__gost_2000_b`; uppercase fixes for `Й`, `Ј`, `Ķ`, `Ւ`, `Ꜻ` (all languages), `Ī`/`Ū` (`lv`), and `И` (`ru__*`).
- **German & Austrian (`de`, `de_at`, `de_ch`, `fr_at`, #114, #113, #156, thanks to @vladimir-chmykov-scayle):** `de_at` and `fr_at` now map `ß`/`ẞ` → `ss`/`SS` (consistent with `de` and `de_ch`); decomposed German umlauts (`a`/`o`/`u` + `U+0308`) match precomposed forms in `de`, `de_at`, `de_ch` while keeping 2.1.1 output in non-German languages.
- **Esperanto (`eo`, #20) & combining dot above (`U+0307`, #94, thanks to @rezaplus):** Uppercase `eo` letters give `Cx`, `Gx`, ...; `U+0307` is removed even with `$remove_unsupported_chars = false` (`mb_strtolower('İ')` → `i`).

#### Bug Fixes & Robustness

- **PCRE fail-closed fast paths:** `is_ascii()`, `to_ascii()`, `to_slugify()`, `to_filename()`, and `to_transliterate()` now check `preg_match(...) === 0` / `!== 0` so PCRE errors never pass ASCII fast paths as clean.
- **`ASCII::remove_invisible_characters()`:**
  - Linear-time stack pass removes nested URL escapes (`%0%0%000…`) and newly joined invisible UTF-8 bytes without quadratic blowup (voku/anti-xss#232).
  - Fixed potential infinite loop when a replacement leaves the string unchanged (#138).
  - With `$keep_basic_control_characters = false`, invalid UTF-8 no longer returns `""` (valid parts are cleaned, invalid bytes stay), and `%0C` with `$url_encoded = true` becomes a space (matching raw form feed).
  - Returns the input unchanged (with `preg_last_error()` set) on PCRE failure instead of `""`.
- **`ASCII::to_transliterate()` (#166, #165):** Preserved `2.1.1` whitespace normalization for `U+1680`, `U+3000`, and `U+FFA0` on the default `'?'` fallback without changing custom fallback behavior.
- **`ASCII::to_ascii()` combining-mark cache bug:** Fixed short strings with a combining mark (`U+0300`–`U+036F`) after an ASCII letter picking up a cached map from an earlier string without that letter (maps with combining marks are no longer cached).
- **`ASCII::getAllLanguages()`:** Filters strictly on `*_LANGUAGE_CODE` constants so private helper constants no longer leak (regression since `2.1.0`).

#### Performance

- **`ASCII::clean()` (thanks to @webpatser):** Invalid-bytes-only regex + PHP 8.3+ `mb_check_encoding()` early return + chunked fallback (fuzzed on PHP 7.4–8.5, PCRE JIT on/off): ~1.5× faster on 8–512 B valid input on PHP 7.4–8.2, 2–4.6× on PHP 8.3–8.5, 6–9× on 2–8 KB valid input on PHP 8.3+.
- **`ASCII::to_ascii()` & `to_slugify()`:**
  - Precomputed all-languages maps, key-prefix lookup (`ascii_key_prefixes.php`), and byte-mode word-rule patterns (`ascii_word_rules.php` for `uk`, `bg`, `ckb`, `my`, `el`), keeping first-call latency with OPcache around ~182 µs / 184 KB (#176).
  - Short-string optimization: printable-ASCII early return after `strtr()`, prefix-guided multi-char lookup (~50% faster on short Hindi), empty-map caching (`你好` ~6% faster), and avoiding redundant short-cache writes for >8 non-ASCII chars.
  - Long-string / non-Latin optimization: prunes unmatchable multi-char keys and caches by lead bytes (50–77% faster on long Latin, 46–84% on Hindi, 49–60% on short non-Latin).
  - Fast word-rule pre-checks for `uk`, `el`, `bg` (and Greek in `en`) skip regex passes when no rule letter is present (~4% vs 2.1.1 instead of 29–41%).
  - Single-step regex + `trim()` in `to_slugify()` for default `'-'` separator (~17% faster on short ASCII titles).
  - Trade-offs: first call without OPcache parses larger maps; first `uk` call compiles larger PCRE patterns (~1.1 ms with JIT); long text in `hy` (~+12%), `ckb` (~+45%), `el` (~+20%), and `my` trades speed for rule accuracy (all faster than 2.1.1 with `$replace_single_chars_only = true`).
- **`ASCII::to_transliterate()`:** Optimized ASCII fast paths and warm maps; replaced `ascii_ord.php` with `ord()` (~28 KB less memory without OPcache, #169); opt-out mode only creates the `ext-intl` transliterator when language maps leave non-ASCII bytes.

#### Packaging, Build & Tooling

- **Smaller & cleaner package:** Compacted all 6 generated `src/voku/helper/data/ascii_*.php` files (`267 KB` → `199 KB`, `-8%` instructions without OPcache) with readable sources in `build/` (`build/README.md`). Excluded `README.md`, `CHANGELOG.md`, `docs/`, and `build/` from Composer `dist` archives via `.gitattributes` (#176).
- **Documentation & contracts:** Pinned `voku/php-readme-helper` (`build/composer.lock`), regenerated `README.md` with full parameter/return types + CI `readme` check; documented `charsArrayWithMultiLanguageValues()` integer keys, `remove_invisible_characters()` modes/limits, and a proposed `TransliteratorPolyfill` contract (#159, no new runtime API).
- **CI & QA:** Added Infection mutation testing (`85%` min MSI/covered MSI, #138, #160, #163), `phpunit-legacy.xml` (PHPUnit 8/9), PHPStan 2.4 compatibility (#175), `tests-without-mapping-data` CI job, refreshed CI actions, and Renovate preset (#137).

### 2.1.1 (2026-04-24)

- fix long-string `ASCII::to_ascii()` regression coverage to match current degree-sign handling and lock in cache-order behavior across cleanup, transliteration, and retention modes

### 2.1.0 (2026-04-16)

- run all checks and tests up to PHP 8.5
- raise the minimum PHP version from 7.0 to 7.1
- update PHPUnit dev-dependency to support ~8.5 || ~9.6 || ~10.5 || ~11.5
- modernize CI: add a required PHPStan job, update the GitHub Actions matrix, and refresh the AppVeyor config
- optimize `ASCII::to_ascii()` / `ASCII::to_transliterate()` hot paths, add benchmark coverage, and document current benchmark results
- harden invalid UTF-8 handling in `clean()`, `to_ascii()`, and `to_transliterate()` for malformed, overlong, surrogate, and out-of-range sequences
- expand regression coverage for malformed UTF-8, transliteration boundaries, slug loops, and other edge cases

### 2.0.3 (2024-11-21)

- use modern phpdocs e.g. list<int> or conditional-return annotations 

### 2.0.2 (2024-11-21)

- small fix for PHP 8.4 (thanks to @gilbertoalbino)

### 2.0.1 (2022-03-08)

- "To people of Russia": There is a war in Ukraine right now. The forces of the Russian Federation are attacking civilians.
- optimize some phpdocs

### 2.0.0 (2022-01-24)

- prefer "Russian - Passport (2013), ICAO" instead of "Russian - GOST 7.79-2000(B)"
- fix "Ukrainian" char-mapping (thanks to @Andr1yk0)
- fix "Persian" char-mapping (thanks to @frost-cyber)

### 1.6.1 (2022-01-24)

- revert: prefer "Russian - Passport (2013), ICAO" instead of "Russian - GOST 7.79-2000(B)"
- revert: fix "Ukrainian" char-mapping (thanks to @Andr1yk0)
- revert: fix "Persian" char-mapping (thanks to @frost-cyber)

### 1.6.0 (2022-01-24)

- prefer "Russian - Passport (2013), ICAO" instead of "Russian - GOST 7.79-2000(B)"
- fix "Ukrainian" char-mapping (thanks to @Andr1yk0) 
- fix "Persian" char-mapping (thanks to @frost-cyber) 
- fix "ASCII::normalize_whitespace()" -> "CARRIAGE RETURN" is more like "<br>" and no "\n"
- add "ASCII::to_ascii_remap()" -> this method will return broken characters and is only for special cases

### 1.5.6 (2020-11-12)
    
- "ASCII::normalize_whitespace()" -> can now also remove "control characters" if needed v2

### 1.5.5 (2020-11-12)

- fix "Greeklish" char-mapping (thanks @sebdesign)
- "ASCII::normalize_whitespace()" -> can now also remove "control characters" if needed

### 1.5.4 (2020-11-08)

- add some missing replacements in U+23xx page (thanks @marcoffee)
- fix "Russian" char-mapping (thanks @ilyahoilik)
- running test with PHP 8.0 rc3

### 1.5.3 (2020-07-23)

- fix "Georgian" char-mapping (thanks @waska14)

### 1.5.2 (2020-06-16)

- add "Bengali" (bn) language support (thanks @eliyas5044)
- fix "Portuguese" char-mapping
- reduce the file size (removed extra comments from "avian2/unidecode")

### 1.5.1 (2020-05-26)

- fix merge ASCII transliterations from "avian2/unidecode" (python)
  -> https://github.com/avian2/unidecode/
  
### 1.5.0 (2020-05-24)

- merge ASCII transliterations from "avian2/unidecode" (python)
  -> https://github.com/avian2/unidecode/

### 1.4.11 (2020-05-23)

- "composer.json" -> remove "autoload-dev" stuff from "autoload"
- "voku/php-readme-helper" -> auto-generate the API documentation in the README

### 1.4.10 (2020-03-13)

- ASCII::to_ascii() -> fix extra symbol handling in the regex
- ASCII::to_ascii() -> fix for languages with multi-length-special-char (e.g. Greek -> 'ει' => 'i')

### 1.4.9 (2020-03-06)

- ASCII::to_slugify() -> fix php warning from empty "separator"

### 1.4.8 (2020-02-06)

- small optimization for "ASCII::to_ascii()" performance

### 1.4.7 (2020-01-27)

- fix possible wrong type from "getDataIfExists()" -> e.g. a bug reported where "/data/" was modified
- inline variables
- do not use "=== true" for "bool"-types

### 1.4.6 (2019-12-23)

- optimize "ASCII::to_ascii()" performance
- add "armenian" chars
- add "ASCII:getAllLanguages()"

### 1.4.5 (2019-12-19)

- use "@psalm-pure" v2

### 1.4.4 (2019-12-19)

- use "@psalm-pure"

### 1.4.3 (2019-12-19)

- use "@psalm-immutable"

### 1.4.2 (2019-12-13)

- optimize the performance v2
- more fixes for non-ascii regex

### 1.4.1 (2019-12-13)

- fix regex for non-ascii

### 1.4.0 (2019-12-13)

- optimize the performance, via single char replacements

### 1.3.6 (2019-12-13)

- "ascii_extras" -> convert the static content into ascii 
   -> e.g.: instead of replacing "+" with "più" we use "piu" (Italian), because we want to use ascii anyway

### 1.3.5 (2019-11-11)

- fix "ASCII::remove_invisible_characters()" -> do not remove invisible encoded url strings by default

### 1.3.4 (2019-10-14)

- fix static cache for "ASCII::charsArrayWithOneLanguage"

### 1.3.3 (2019-10-14)

- fix "Turkish" mapping -> 'ä' -> 'a'

### 1.3.2 (2019-10-14)

- fix language parameter usage with e.g. "de_DE"
- re-add missing "extra"-mapping chars

### 1.3.1 (2019-10-13)

- fix "ASCII::to_slugify" -> remove unicode chars
- add more test for ascii chars in the mapping
- fix non ascii chars in the mapping

### 1.3.0 (2019-10-12)

- add transliteration "fr" (was supported before, but with chars from other languages)
- add transliteration "ru" - Passport (2013), ICAO
- add transliteration "ru" - GOST 7.79-2000(B)
- add transliteration "el" - greeklish
- add transliteration "zh"
- add transliteration "nl"
- add transliteration "it"
- add transliteration "mk"
- add transliteration "pt"
- add constants -> ASCII::*LANGUAGE_CODES
- add more special latin chars / (currency) symbols
- add simple tests for all supported languages
- optimize "Russian" to ASCII (via "translit.ru")
- optimize performance of string replacement
- optimize performance of array merging
- optimize phpdoc comments
- "ASCII::to_transliterate" -> use "transliterator_create" + static cache
- "ASCII::to_ascii" -> fix "remove unsupported chars"
- "ASCII::to_ascii" -> add some more special chars
- run/fix static analyse via "pslam" + "phpstan" 
- auto fix code style via "php-cs-fixer"
- fix transliteration for "german"
- fix transliteration for "persian" (thanks @mardep)
- fix transliteration for "polish" (thanks @dariusz.drobisz)
- fix transliteration for "bulgarian" (thanks @mkosturkov)
- fix transliteration for "croatian" (thanks @ludifonovac)
- fix transliteration for "serbian" (thanks @ludifonovac)
- fix transliteration for "swedish" (thanks @nicholasruunu)
- fix transliteration for "france" (thanks @sharptsa)
- fix transliteration for "serbian" (thanks @nikolaposa)
- fix transliteration for "czech" (thanks @slepic)

### 1.2.3 (2019-09-10)

- fix language depending ASCII chars (the order matters)

### 1.2.2 (2019-09-10)

- fix bulgarian ASCII chars | thanks @bgphp

### 1.2.1 (2019-09-07)

- "charsArray()" -> add access to "ASCII::$ASCII_MAPS*""

### 1.2.0 (2019-09-07)

- "to_slugify()" -> use the extra ascii array

### 1.1.0 (2019-09-07)

- add + split extra ascii replacements

### 1.0.0 (2019-09-05)

- initial commit
