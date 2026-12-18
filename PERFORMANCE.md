# portable-ascii performance (3.0 against 2.1.1)

Measured on 2026-12-17, PHP 8.3 CLI with OPcache, no JIT, as CPU instructions per call (valgrind callgrind): the count
is the same on every run, unlike wall-clock time. Every scenario calls 1000 different strings after two warm-up calls,
so no number is the first call of a process.

`ASCII::to_ascii()` has no cache keyed by the input string. Two caches are keyed by the *characters* of the input: the
map of a short string (by its non-ASCII characters) and the map of a long string (by its lead bytes). A benchmark that
calls one string again and again measures only the best case of these caches, so the scenarios below use different
strings.

## Different short strings (1-5 words of real text, up to 64 bytes)

| scenario | 2.1.1 | 3.0 | change |
|---|---:|---:|---:|
| `to_ascii()` fr | 6,350 | 6,198 | -2% |
| `to_ascii()` pl | 10,451 | 10,091 | -3% |
| `to_ascii()` es | 6,193 | 5,162 | -17% |
| `to_ascii()` tr | 13,587 | 13,931 | +3% |
| `to_ascii()` ru | 98,394 | 33,046 | -66% |
| `to_ascii()` uk | 98,093 | 39,739 | -59% |
| `to_ascii()` bg | 96,744 | 35,160 | -64% |
| `to_ascii()` el | 96,644 | 38,120 | -61% |
| `to_ascii()` ar | 87,158 | 29,645 | -66% |
| `to_ascii()` hi | 73,215 | 41,667 | -43% |
| `to_ascii()` zh | 121,293 | 113,752 | -6% |
| `to_slugify()` en | 8,184 | 6,846 | -16% |
| `to_slugify()` de | 13,089 | 12,896 | -1% |
| `to_slugify()` ru | 104,592 | 37,838 | -64% |

## The same characters again (one short string with a changing number at its end)

| scenario | 2.1.1 | 3.0 | change |
|---|---:|---:|---:|
| `to_ascii()` en `déjà vu` | 11,101 | 10,779 | -3% |
| `to_ascii()` de `déjà vu` | 11,102 | 10,377 | -7% |
| `to_ascii()` fr `Café déjà vu` | 11,999 | 11,231 | -6% |
| `to_ascii()` de `Größe der Kinder` | 11,385 | 10,584 | -7% |
| `to_ascii()` pl `Zażółć gęślą jaźń` | 17,010 | 16,191 | -5% |
| `to_ascii()` ru `Привет мир` | 16,681 | 15,933 | -4% |
| `to_ascii()` ar `مرحبا بالعالم` | 19,020 | 18,178 | -4% |
| `to_ascii()` hi `नमस्ते दुनिया` | 26,067 | 18,251 | -30% |
| `to_ascii()` uk `Привіт світ` | 17,485 | 18,109 | +4% |
| `to_ascii()` uk `Київ їжак` | 15,814 | 25,213 | +59% |
| `to_ascii()` el `Καλημέρα κόσμε` | 19,963 | 20,850 | +4% |
| `to_ascii()` en `Καλημέρα κόσμε` | 19,955 | 21,043 | +5% |
| `to_ascii()` en `déjà σσς iıii` | 14,325 | 14,717 | +3% |
| `to_ascii()` el `Ευρώπη μπάλα` | 18,957 | 24,521 | +29% |
| `to_ascii()` bg `Здравей свят` | 18,385 | 18,369 | 0% |
| `to_ascii()` hy `Բարև աշխարհ` | 17,666 | 23,879 | +35% |
| `to_ascii()` my `မင်္ဂလာပါ` | 17,352 | 23,895 | +38% |
| `to_ascii()` en `你好 x` | 16,509 | 15,552 | -6% |
| `to_slugify()` en `Using strings like fòô bàř` | 22,254 | 20,895 | -6% |
| `to_slugify()` en `Plain ascii title here` | 9,831 | 8,291 | -16% |

Ukrainian, Greek, Bulgarian and Armenian have word rules (new in 3.0: `Київ` -> `Kyiv`, ELOT 743 for Greek, BGN/PCGN
for Armenian). For `uk`, `el` and `bg` one check per call finds out whether a rule can match: without such a letter
the call costs 0-5% more than in 2.1.1 (also Greek text in the default language), with one the rules run (`Київ їжак`,
`Ευρώπη μπάλα`). The Armenian and Burmese rules run on every call, as nearly every word has one of their letters.
Other languages do not run the check.

## Long text

Against 2.1.1: de -61%, en -66%, ru -52%, el -36%, uk -34%. Languages with new word rules pay for them: `hy` about
+12%, `ckb` about +47%, `my` about +33% (876,442 -> 1,162,917 instructions for 3.3 KB; the rules changed the output,
see the CHANGELOG).

## First call per process

The maps are loaded on the first call that needs them (see the CHANGELOG for the numbers with and without OPcache).
The word rules of a language are compiled by PCRE on its first call: about 1.2 ms for `uk`, 0.4 ms for `hy`.

## How to reproduce

`PORTABLE_ASCII_RUN_PERFORMANCE_TESTS=1 ./vendor/bin/phpunit --filter PerformanceRegressionTest` prints a wall-clock
profile (median µs per call) and checks ratios between scenarios; its short scenarios call different strings too. To
compare two versions, run it for each and compare the printed profiles (see AGENTS.md). Wall-clock numbers vary by
10-20% between runs; for small differences count instructions:

```bash
valgrind --tool=callgrind --callgrind-out-file=/dev/null php -d opcache.enable_cli=1 -d opcache.jit=0 bench.php
```

with a script that calls the function N times, run for two values of N: the difference divided by the difference of
N is the cost per call.
