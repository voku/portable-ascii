# Changelog

### 3.0.0 (2026-12-17)

A major release because files were removed from `src/` (see the upgrade note) and the transliteration output changes for some characters and languages; see the entries marked "output change". No public method signatures change. Packages that require `voku/portable-ascii` `^2.0` keep installing 2.1.x until they also allow `^3.0`.

Upgrade note: the Unicode transliteration banks `src/voku/helper/data/x*.php` are no longer part of this package (internal data, never public API); code that included them directly can use `\Voku\PortableAsciiMappingData\BankMap::load('x0ff')` (bank name without `.php`) from the new required package `voku/portable-ascii-mapping-data` instead. The language maps stay here (of the `ascii_*.php` files, the unused internal tables `ascii_ord.php` and `ascii_language_max_key.php` were removed; all remaining `src/voku/helper/data/ascii_*.php` files are generated in compact form from `build/`).

Upgrade note: `ASCII::to_ascii()` and `ASCII::to_slugify()` no longer drop every non-ASCII character when the input contains malformed UTF-8. Only the malformed byte sequences are removed (as `ASCII::clean()` removes them), and the valid characters are converted as usual, e.g. `to_ascii("test\x80-\xBFöäü")` gives "test-oau" (was "test-"). With `$remove_unsupported_chars = false`, such input is no longer returned unchanged with its malformed bytes. The output is valid UTF-8, the supported characters are converted, and the unsupported ones are kept.

- output change: `ASCII::to_ascii()` (and `to_slugify()`) keep the valid characters of input with malformed UTF-8. Before, one malformed byte made a known language skip its map and drop every non-ASCII character (e.g. `to_ascii("ب\xFF", 'ckb')` gave "", `to_ascii("Düsseldorf\xE2\x82", 'de')` gave "Dsseldorf"); now only the malformed byte sequences (truncated or invalid sequences, overlong encodings, surrogates, code points above U+10FFFF) are removed with `ASCII::clean()`, then the input is converted as valid input ("b", "Duesseldorf"), also with and without "voku/portable-ascii-mapping-data". An overlong encoding never turns into the character that it encodes. Valid input takes the same path as before. Known limitation (accepted): if the regex of `clean()` fails (measured with PCRE JIT disabled and `pcre.recursion_limit` of 2 or lower; the default is 100000), such input gives "", like `clean()` itself; before, a known language kept the ASCII part of the input.
- output change: `ASCII::is_ascii()`, `ASCII::to_ascii()` and `ASCII::to_transliterate()` treat the control characters DLE (`\x10`) and DC3 (`\x13`) like all other control characters: `is_ascii()` returns false, and `to_ascii()` / `to_transliterate()` remove them (unless `$remove_unsupported_chars` is false). The pattern listed them as allowed since 2017, apparently meaning LF/CR in decimal (10/13); tab, LF and CR stay allowed. In portable-utf8 this also changes `UTF8::is_ascii()`, `UTF8::to_ascii()` and `UTF8::ucwords()` ("a\x10b c" now becomes "A\x10B C", as with `\x01`). Found by comparing with the webpatser/portable-ascii fork
- fix the ASCII fast paths of `ASCII::is_ascii()`, `to_ascii()`, `to_slugify()`, `to_filename()` and `to_transliterate()` taking a PCRE failure for "no non-ASCII byte": `is_ascii()` returned true and the others returned the input unchanged, malformed UTF-8 included (e.g. with PCRE JIT disabled and `pcre.recursion_limit=1`, where even `/[\x80-\xFF]/` fails). A fast path is now only taken if the regex returned 0; on a failure `is_ascii()` returns false and the others take the normal path, which fails closed (""). The output with working PCRE is unchanged.
- `ASCII::clean()` removes invalid UTF-8 faster, with the same output as before (fuzzed on PHP 7.4-8.5, PCRE JIT on and off): a new regex only matches the invalid bytes and skips the valid characters before them (whole ASCII runs at once), and since PHP 8.3 valid input returns early after `mb_check_encoding()` (if mbstring is loaded). Compared with the previous regex, on input typical for GET/POST values (8-512 bytes): valid input about 1.5x faster on PHP 7.4-8.2 and 2-4.6x on PHP 8.3-8.5, invalid input about 1.1-1.9x; 2-8 KB input 1.7-2.5x, valid 2-8 KB input on PHP 8.3+ 6-9x. If PCRE fails on very long input (e.g. `pcre.backtrack_limit` without JIT), the old chunked regex is used, and if that fails too, `clean()` returns `""` as before (it never returns invalid UTF-8). Prompted by comparing with webpatser/portable-ascii (thanks to @webpatser)
- fix `ASCII::remove_invisible_characters()` with `$url_encoded = true` needing quadratic time for nested escapes (`%0%0%000…`): what a removal forms (a new escape, or with `$keep_basic_control_characters = false` a new invisible character from the bytes around it) is now removed in the same linear pass (voku/anti-xss#232)
- fix `ASCII::remove_invisible_characters()` with `$keep_basic_control_characters = false` returning `""` for invalid UTF-8: the valid parts are cleaned (also the characters that a removal joins), the invalid bytes stay
- fix `ASCII::remove_invisible_characters()` returning `""` if PCRE fails (e.g. `pcre.backtrack_limit`): it returns the input unchanged, and `preg_last_error()` reports the failure
- `ASCII::remove_invisible_characters()` with `$url_encoded = true` and `$keep_basic_control_characters = false` replaces `%0C` (form feed, whitespace in HTML) by a space, like a raw form feed stays whitespace
- docs: `ASCII::charsArrayWithMultiLanguageValues()` documents its integer keys (numeric replacements such as `"0"`), and `ASCII::remove_invisible_characters()` says what each mode removes, that URL-encoded control characters stay unless `$url_encoded` is true, and that it is not a complete protection against code injection
- fix `ASCII::getAllLanguages()` returning the private helper constants `regex_printable_ascii`, `unknown_transliteration_markers` (an array) and `utf8_multibyte_sequence_rx` next to the languages (since 2.1.0); it now returns only the `*_LANGUAGE_CODE` constants, as documented
- output change: rewrite the Hindi/Devanagari (`hi`) map as consonant + vowel-sign / virama pairs, generated by `build/generate_devanagari_map.php`; vowel signs, virama, nukta consonants, anusvara, visarga, `ॐ`, danda and Devanagari digits are no longer dropped or garbled (e.g. `नमस्ते` -> `namaste`, `२०८३` -> `2083`). This also applies to the default language, because it falls back to all language maps. `charsArrayWithMultiLanguageValues()['b']` gains `ब्` at index 1 (#174, #5, thanks to @rohanAdhikari1)
- note: the larger Hindi map makes the first `ASCII::to_ascii()` call per request slower (measured on PHP-FPM 8.3 with OPcache: about 131 µs / 281 KB -> 215 µs / 342 KB); later calls are unaffected
- output change: fix upper-case characters that transliterated to lower case (`Й`, `Ј`, `Ķ`, `Ւ`, `Ꜻ` in all languages including the default, plus `Ου` in `el`, `Ī`/`Ū` in `lv`, `И` in `ru__gost_2000_b`/`ru__passport_2013`), and use `j` for `й` in `ru__gost_2000_b` as GOST 7.79-2000 system B specifies (#155, thanks to @EgorGruzdev)
- output change: complete the Ukrainian (`uk`) map following the 2010 national transliteration rules (e.g. `ж` -> `zh` instead of `z`, `Київ` -> `Kyiv`, `Україна` -> `Ukraina`); upper-case `Є`/`Ї`/`Й`/`Ю`/`Я` use the word-initial forms, lower case the other forms. In the default language, upper-case `Ю`/`Я` now give `Yu`/`Ya` (was `Iu`/`Ia`) and `ї` gives `i` (was `yi`) (#120, #14, thanks to @parnas)
- output change: Bulgarian (`bg`) `Ц`/`ц` -> `Ts`/`ts` (was `C`/`c`) as the Bulgarian Transliteration Act specifies (#122, #121, thanks to @boyanraichev)
- output change: Austrian (`de_at`, `fr_at`) `ß`/`ẞ` -> `ss`/`SS` (was `sz`/`SZ`), consistent with `de` and `de_ch` (#114, #113, thanks to @vladimir-chmykov-scayle)
- output change: Armenian (`hy`) follows BGN/PCGN 1981 for the letters that depend on their position (as the CLDR transform Armenian-Latin/BGN): `ու` -> `u` (was `vou`); `ո` -> `vo` at the start of a word (except `ով` -> `ov`) and `o` inside (was always `vo`); `ե` -> `ye` at the start of a word and after a vowel (was always `e`); `և` -> `yev` at the start of a word and after a vowel (was always `ev`); in upper-case words also upper case. E.g. `Երևան` -> `Yerevan` (was `Erevan`), `որ` -> `vor`, `հոր` -> `hor` (was `hvor`), `ՀՈՐ` -> `HOR` (was `HVoR`), `Գյումրի և Երևան` -> `Gyumri yev Yerevan`; `hy` now has word rules (see below): long Armenian text is about 12% slower, the first Armenian call per process compiles them once (about 0.4 ms). The default language has no Armenian word rules: it gives `o` for `ո` and `Vo` for `Ո` (the more frequent forms); Greek (`el`) upper case now matches lower case (`Β` -> `V`, `Η` -> `I`, `Χ` -> `Kh`, `Ώ`/`ώ` -> `O`/`o`); the Armenian and Greek changes also apply to the default language. Greeklish (`el__greeklish`) only: typo `Π` -> `N` fixed to `P` (#177)
- precompute the all-languages replacement map at build time (`build/generate_data.php`), so the first `ASCII::to_ascii()`/`to_slugify()` call per request is back to about 182 µs / 184 KB (with OPcache; without it, e.g. in one-shot CLI scripts, parsing the larger precomputed map makes that first call about 0.5-0.7 ms slower than in 2.1.1); README, CHANGELOG and docs are no longer shipped in the Composer package (#176)
- perf: without `voku/portable-ascii-mapping-data`, `ASCII::to_transliterate()` only creates and runs intl's transliterator if the language maps leave non-ASCII characters; intl leaves ASCII unchanged, so the output is the same (checked against the previous code on 135,462 calls, with and without the banks). Latin, Cyrillic and Greek text (PHP 8.3 CLI, no OPcache): first call per request about 8-9 ms -> 0.7 ms, later calls 15-26 µs -> about 8 µs. The README said creating the transliterator costs about 0.7 ms; measured, it is about 8 ms, plus about 100 ms for ICU's Han data on the first CJK call
- move the Unicode transliteration banks (`x*.php`, used by `ASCII::to_transliterate()`) into the new required package `voku/portable-ascii-mapping-data`, shipped as plain array literals. A normal installation behaves exactly as before; applications can now leave the banks out via `"replace": {"voku/portable-ascii-mapping-data": "*"}` in their root `composer.json`, and `to_transliterate()` then falls back to the language maps, intl and `$unknown` (different but reasonable output). `to_ascii()` and `to_slugify()` are not affected
- output change: Bulgarian (`bg`) `ия` at the end of a word gives `ia` as the Bulgarian Transliteration Act specifies, e.g. `София` -> `Sofia` (was `Sofiya`), but `приятел` -> `priyatel` (#121, thanks to @boyanraichev)
- output change: Ukrainian (`uk`) now sees the position in the word: lower-case `є`/`ї`/`й`/`ю`/`я` at the start of a word give `ye`/`yi`/`y`/`yu`/`ya` (`яма` -> `yama`, `пісня` -> `pisnia`), upper-case words use the other forms inside (`УКРАЇНА` -> `UKRAINA`, was `UKRAYiNA`), and `зг` gives `zgh` (`розгін` -> `rozghin`). The default language is not affected (#14, thanks to @Andr1yk0)
- output change: Arabic (`ar`) `ج` -> `j` (was `g`, the Egyptian pronunciation) and `ق` -> `q` (was `k`); `ة` (`h`), `ى` (`a`) and `ٱ` (`a`) are no longer dropped, e.g. `جامعة` -> `jamaah` (was `gamaa`), `قطر` -> `qtr` (was `ktr`). This also applies to the default language (#26, thanks to @maher1337)
- output change: the Persian digits `۰`-`۹` are no longer dropped in any language, e.g. `۱۴۰۳` -> `1403` (was "")
- output change: Kazakh (`kk`) maps the letters it shares with Russian after BGN/PCGN, instead of using the mixed values of the default language, e.g. `Шымкент` -> `Shymkent` (was `Symkent`), `Жамбыл` -> `Zhambyl` (was `Zambyl`) (#15)
- output change: Burmese (`my`) adds the inherent vowel only where no vowel follows, and `အ` is silent before a vowel, e.g. `ရန်ကုန်` -> `yankon` (was `yaankon`), `မင်္ဂလာပါ` -> `mingalapa` (was `minglapa`), `အောင်ဆန်းစုကြည်` -> `aungsansukyi` (was `aaungsaansukyi`); `ဥ`, `ဿ`, `ဈ` are no longer dropped, the swapped rhymes `ုဒ်` / `ိုဒ်` are fixed, and `ရှ` gives `sh`. The default language gets the corrected letters, but not the rules for the inherent vowel and `အ` (#10, thanks to @keinpyisi)
- output change: Esperanto (`eo`) upper-case letters give `Cx`, `Gx`, ... (was `CX`, `GX`, ...), e.g. `Ĉapelo` -> `Cxapelo` (#20)
- output change: the combining dot above (U+0307) is removed also with `$remove_unsupported_chars = false`, so the `i̇` that `mb_strtolower('İ')` returns gives `i` (#94, thanks to @rezaplus)
- output change: Greek (`el`) follows ELOT 743 / ISO 843 (transcription), the system of Greek passports and road signs, and the default language gives the same output for Greek text: `γ` -> `g` (was `gh`), `χ` -> `ch` (was `kh`), `ξ` -> `x` (was `ks`), `υ` -> `y` (was `i`), `ου` -> `ou` (was `u`), `ει` / `οι` -> `ei` / `oi` (was `i`), `αυ` / `ευ` / `ηυ` -> `av` / `ev` / `iv` before a vowel or β γ δ ζ λ μ ν ρ and `af` / `ef` / `if` otherwise, `γγ` / `γκ` / `γξ` / `γχ` -> `ng` / `gk` / `nx` / `nch`, `μπ` -> `b` at the start and the end of a word, and `Θ` / `Χ` / `Ψ` -> `TH` / `CH` / `PS` in upper-case words; a diaeresis or an accent on the first vowel separates two vowels (`αϋπνία` -> `aypnia`). E.g. `Χανιά` -> `Chania` (was `Khania`), `του` -> `tou` (was `tu`; the default language gave `toy`), `είναι` -> `einai` (was `inai`), `Ευρώπη` -> `Evropi` (was `Efropi`), `μπορεί` -> `borei` (was `mpori`), `ΘΕΣΣΑΛΟΝΙΚΗ` -> `THESSALONIKI` (was `ThESSALONIKI`). Accented and unaccented vowel pairs now give the same output (`ού` and `ου` gave `ou` and `u`). In the default language (`en`, also `to_slugify()` without a language) about 30% of the words of Greek text change; it now applies the `el` rules when the string contains Greek letters, and the stray Greek keys of the `latin` map (`ου` -> `oy`) are removed. Other languages (e.g. `de`) use the new Greek letters without the word rules. `el__greeklish` is unchanged. Long `el` text is about 20% slower (about 45% in upper case), long Greek text in the default language about 13%; other text is not affected. The Greek rules are byte-mode regexes: a `/u` regex checks the whole string for valid UTF-8 on every call (#4, thanks to @gmponos and @sebdesign)
- the word rules of `uk`, `bg`, `ckb` and `my` are byte-mode regexes too: long Ukrainian text is about 40% faster in `to_ascii()`, Bulgarian about 20%, Central Kurdish about 10%, Burmese about 10%. The output is the same, except that a letter of a script above U+07FF (e.g. Samaritan or Georgian) right next to the word now counts as no letter for these rules. In each process, the first Ukrainian call compiles larger patterns once (about 1.1 ms more with PCRE JIT). Malformed UTF-8 is cleaned before the word rules, as before (with `/u` a rule skipped such input)
- the word rules are written in `build/word_rules.php`, with placeholders for the letter classes; `build/generate_data.php` replaces them with the byte patterns and writes the rules into the internal `src/voku/helper/data/ascii_word_rules.php`, loaded by the first call that needs word rules (`el`, `uk`, `bg`, `hy`, `ckb`, `my`, or Greek letters in the default language). The output is the same; `ASCII.php` is about 150 lines shorter
- the word rules of `uk`, `el` and `bg` (and those of `el` for Greek text in the default language) only run for a string with a letter that one of them can replace: one byte-pattern check per call in `ASCII::to_ascii()`, only for these languages (and for Greek letters in the default language). A short Ukrainian or Greek string without such a letter (`Привіт світ`, `Καλημέρα κόσμε`) is about 4% slower than in 2.1.1 (before the check: 41% and 29%); with one (`Київ їжак`, `Ευρώπη μπάλα`) the rules cost 30-60% of a short call
- fix `ASCII::to_ascii()` for a short string with a combining mark after an ASCII letter (e.g. a decomposed `ä`), if a string with the same non-ASCII characters but without that letter came before in the same process: `to_ascii("é a\u{0308}", 'de')` gave `e a` after `to_ascii("é \u{0308}", 'de')`, now always `e ae` (the cached map of the first string had no key for the letter with its mark; also in 2.1.1). Maps for strings with a combining mark (U+0300 - U+036F) are no longer cached
- `ASCII::to_ascii()` also caches the empty map of a short string whose characters have no key (e.g. Chinese in the default language): `你好` is 6% faster than in 2.1.1 instead of 8% slower
- `ASCII::to_ascii()` (and `to_slugify()`) are faster for strings of more than 64 bytes and for short non-Latin strings, with the same output (compared on 370,000 strings of 42 languages): `strtr()` tries every key length at every position where a key can start, so the replacement map for a string now leaves out the keys that can not match (a key of more than one character whose second character starts with a byte that is not in the string, e.g. "S" + U+0300 in German text, and keys without effect like "i" => "i"; if the map has up to 8 keys of more than one character, also those that do not occur in the string, e.g. "ьо" in most Russian text, found with one literal `preg_match()` each), and it is cached by the lead bytes of the string instead of being built on every call. Strings of up to 64 bytes with more than 8 non-ASCII characters use this map too, if it has at most 256 entries. Measured (`to_ascii()`, 100 B - 5 KB): Latin-script text (de, en, fr, pl) 50-77% faster, Hindi 46-84%, Cyrillic, Greek and Arabic 5-49% (Russian, Ukrainian and Bulgarian a further 20-23%), Chinese 4-15%; different short Cyrillic, Greek or Arabic strings 49-60% faster, the same short string again as fast as before (Ukrainian and Greek about 0.8 us slower, for their word rules); the first long call per process is unchanged (Hindi 0.4 ms slower)
- `ASCII::to_ascii()` (and `to_slugify()`): a string of up to 64 bytes whose non-ASCII characters all have a replacement of printable ASCII (e.g. most German, French or Polish words) returns right after `strtr()`, without the regexes that look for characters to transliterate or to remove: about 9% faster for such strings; the output is the same
- `ASCII::to_ascii()` (and `to_slugify()`) look up the keys of several characters in a short string only where a key can start: a sequence of characters is only extended while it starts a longer key (about 130 such sequences in all maps, precomputed by `build/generate_data.php` into the internal `src/voku/helper/data/ascii_key_prefixes.php`). Different short Hindi strings are about 50% faster, Arabic 3%; the output is the same
- `ASCII::to_ascii()` (and `to_slugify()`): a short string that uses the map of long strings (more than 8 non-ASCII characters, e.g. Cyrillic, Greek or Arabic text) no longer also caches it under its characters, as that map is already cached by the lead bytes of the string. Different such strings are 8-10% faster. When the same characters come again (e.g. the same string), the small map of only these characters is built and cached, as for other short strings: such strings are then as fast as in 2.1.1 (Polish, Russian, Arabic: about 5% faster; Ukrainian and Greek about 40% and 30% slower, for their word rules). The output is the same
- `ASCII::to_slugify()` with the default separator `-` joins the words and trims the separators in one step (`preg_replace()` and `trim()` instead of three regexes and two checks): a short ASCII title is about 17% faster, short German or Russian text 6-8%; the output is the same (other separators take the previous steps)
- remove the byte table `src/voku/helper/data/ascii_ord.php` (internal data): `ASCII::to_transliterate()` uses `ord()`, with the same output and about 28 KB less memory on the first call without OPcache (#169)
- ci: keep the PHPStan `possiblyImpure.functionCall` ignore working with PHPStan 2.4 (#175)
- output change: new language `ASCII::CENTRAL_KURDISH_LANGUAGE_CODE` (`ckb`, Central Kurdish / Sorani in Arabic script, also used for Badini), based on the BGN/PCGN 2007 romanization of Kurdish, folded to ASCII. The Kurdish letters ە ێ ۆ ڵ ڕ ڤ ھ ۊ are no longer dropped in any language (e.g. "ڤيديو" gave "ydyo", now "vydyo"). Kurdish rules for several letters (و and ی as w and y next to a vowel, وو as u) apply with `ckb` only: `to_ascii('هەولێر', 'ckb')` gives "hewler", the default language "heoler". `build/generate_data.php` keeps them out of the all-languages map, where they would make long Arabic and Persian text about a third slower in every language. Thanks to @shahabzebare (from their fork, shahabzebare/portable-ascii). The `ckb` letter sequences are generated by `build/generate_ckb_sequences.php` from one rule for و / ی / وو, after the Wergor rules (S. Ahmadi, "A rule-based Kurdish text transliteration system", ACM TALLIP 2019; also in KLPT), for every run of up to 4 such letters (e.g. `ووەی` -> "uwey"); with `ckb`, `to_ascii()` also reads و / ی at the start of a word as w / y (`وڵات` -> "wlat") and the Arabic keyboard forms ي / ى / ك as ی / ک (`پياو` -> "pyaw"). On the 6979 words of the Wergor test data, folded to ASCII, 99.84% match (98.70% with hand-written sequences); `ckb` is about 45% slower on long text, other languages are not affected
- docs: pin the README generator (`voku/php-readme-helper` 0.7.*, locked in `build/composer.lock`) and regenerate `README.md`; it now lists parameters and precise return types the old README lacked (e.g. `ASCII::clean()`'s `$remove_invalid_utf8`). A new CI job fails when `README.md` is outdated
- fix `ASCII::to_transliterate()` dropping certain Unicode word separators (U+1680, U+3000, U+FFA0) with the default fallback; retain 2.1.1 whitespace semantics without changing custom fallback behavior (#166, #165)
- fix `ASCII::remove_invisible_characters()` potentially repeating forever when a replacement does not change the input (#138)
- fix `ASCII::to_ascii()` with language `de` so decomposed German umlauts (`a` + combining diaeresis, etc.) transliterate like their precomposed equivalents; note that the resulting output for these inputs changes (#156); also `de_at` and `de_ch`. Other languages and the default language keep 2.1.1's output for them (`a` + U+0308 -> `a` in `fr` or `en`, as `ä`): the German keys are left out of the all-languages map
- optimize and refactor `ASCII::to_ascii()` replacement-map caches and multicharacter matching, with additional cold/warm-call, combining-mark, and language-specific regression tests
- optimize `ASCII::to_transliterate()` for ASCII input and cached transliteration maps, with expanded tests for malformed UTF-8, control bytes, and unknown-character fallbacks
- add Infection mutation testing with PHPStan integration and an 85% minimum MSI/covered MSI, preserving recent PHPStan support (#138, #160, #163)
- add legacy PHPUnit coverage configuration for PHPUnit 8/9 and refresh CI actions (checkout, cache, setup-php, Codecov)
- migrate Renovate configuration to the recommended preset (#137)
- document a bounded, proposed `TransliteratorPolyfill` package contract; no new polyfill runtime API is included in this release (#159)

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
