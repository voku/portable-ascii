<?php

declare(strict_types=1);

/**
 * Precomputes data that ASCII.php would otherwise build on the first call of
 * every request, and writes it as plain array literals (OPcache keeps them as
 * immutable arrays in shared memory, so loading them costs no CPU).
 *
 * Re-run this after changing build/by_languages.php, build/extras_by_languages.php, build/compositions.php,
 * build/arabic_presentation_forms.php, or build/word_rules.php.
 *
 * Usage:
 *   php build/generate_data.php          write the generated files
 *   php build/generate_data.php --check  exit 1 if a generated file is outdated
 */

$targetDir = __DIR__ . '/../src/voku/helper/data/';
$check = \in_array('--check', $argv, true);

/**
 * @param array<array-key, mixed> $data
 */
function export_array(array $data): string
{
    $lines = [];
    $isList = $data === [] || \array_keys($data) === \range(0, \count($data) - 1);
    foreach ($data as $key => $value) {
        $line = $isList ? '' : export_scalar($key) . '=>';
        $line .= \is_array($value) ? export_array($value) : export_scalar($value);
        $lines[] = $line;
    }

    return '[' . \implode(',', $lines) . ']';
}

/**
 * @param mixed $value
 */
function export_scalar($value): string
{
    if (\is_string($value) && \preg_match('/[^\x20-\x7E\x80-\xFF]/', $value) === 0 && \preg_match('//u', $value) === 1) {
        return "'" . \str_replace(['\\', "'"], ['\\\\', "\\'"], $value) . "'";
    }

    if (\is_string($value)) {
        // control chars or invalid UTF-8: use an escaped double-quoted string
        $out = '';
        foreach (\str_split($value) as $char) {
            $ord = \ord($char);
            if ($ord < 0x20 || $ord >= 0x7F || $char === '"' || $char === '\\' || $char === '$') {
                $out .= \sprintf('\\x%02X', $ord);
            } else {
                $out .= $char;
            }
        }

        return '"' . $out . '"';
    }

    return \var_export($value, true);
}

// same merge as ASCII::prepareAsciiAndExtrasMaps(), then all languages into one map (later languages win)
$maps = include __DIR__ . '/by_languages.php'; // NOSONAR: include returns the data array; include_once would return true on a second load
$extras = include __DIR__ . '/extras_by_languages.php'; // NOSONAR: include returns the data array; include_once would return true on a second load

// These keys apply to their language only, so they are left out of the all-languages map:
// - letters with a combining mark, e.g. "a" + U+0308 as "ae" in German: a decomposed
//   "ä" would be "ae" in French or the default language, too, as their precomposed "ä" is "a" (the keys of "latin" are for
//   all languages)
// - the multi-letter keys of Kurdish (e.g. "وو" or "ەو" in Arabic script) and Ukrainian ("зг"), which would change the
//   output for the other languages of the script; their longer keys would also slow down strtr() for all long text in
//   that script (it pre-filters by first byte). Their single letters stay.
$mapsForAll = $maps;
foreach ($mapsForAll as $language => $map) {
    if ($language === 'latin') {
        continue;
    }

    $languageOnly = $language === 'ckb' || $language === 'uk' ? '/^..+$/su' : '/^\p{L}[\x{0300}-\x{036F}]+$/u';
    foreach ($map as $key => $value) {
        if (\preg_match($languageOnly, (string) $key) === 1) {
            unset($mapsForAll[$language][$key]);
        }
    }
}

$compositions = include __DIR__ . '/compositions.php'; // NOSONAR: include returns the data array; include_once would return true on a second load

/**
 * Adds the decomposed form of the keys with a composed letter (e.g. "ড" + U+09BC for "ড়") where it would have another
 * result otherwise: most letters only lose their mark.
 *
 * @param array<array-key, string> $map
 * @param array<array-key, string> $mapForAll    the map of all languages, which applies to all other keys
 * @param array<string, string>    $compositions decomposed => composed
 *
 * @return array<array-key, string>
 */
function add_decomposed_keys(array $map, array $mapForAll, array $compositions): array
{
    $decompositions = \array_flip(\array_reverse($compositions));
    $effective = $map + $mapForAll;
    foreach ($effective as $key => $value) {
        $decomposed = \strtr((string) $key, $decompositions);
        if (
            $decomposed !== (string) $key
            &&
            \preg_replace('/[^\x00-\x7F]/', '', \strtr($decomposed, $effective)) !== $value
        ) {
            $map[$decomposed] = $value;
        }
    }

    return $map;
}

$allLanguages = add_decomposed_keys(\array_merge([], ...\array_values($mapsForAll)), [], $compositions);
$allLanguagesAndExtras = \array_merge([], ...\array_values(\array_merge_recursive($mapsForAll, $extras)));
foreach ($maps as $language => $map) {
    $maps[$language] = add_decomposed_keys($map, $allLanguages, $compositions);
}

$generated = [
    'ascii_by_languages'         => $maps,
    'ascii_extras_by_languages'  => $extras,
    'ascii_compositions'         => $compositions,
    'ascii_arabic_forms'         => include __DIR__ . '/arabic_presentation_forms.php', // NOSONAR: include returns the data array; include_once would return true on a second load
    'ascii_all_languages'        => $allLanguages,
    'ascii_all_languages_extras' => add_decomposed_keys($allLanguagesAndExtras, [], $compositions),
];

// The sequences of 2-4 characters that start a longer key, in any map (all languages, with the extras): a short string
// only builds the sequences of 3-5 characters that continue one of them (ASCII::to_ascii_replace()). A sequence that
// starts a longer key of one map only makes the other maps look up a few more sequences.
$keyPrefixes = [];
foreach ([$maps, $extras, [$allLanguages]] as $mapsByLanguage) {
    foreach ($mapsByLanguage as $map) {
        foreach ($map as $key => $unused) {
            $chars = \preg_split('//u', (string) $key, -1, \PREG_SPLIT_NO_EMPTY);
            if ($chars === false) {
                \fwrite(\STDERR, 'Invalid UTF-8 in the key ' . \bin2hex((string) $key) . ".\n");
                exit(1);
            }

            for ($length = 2; $length < \count($chars) && $length <= 4; ++$length) {
                $keyPrefixes[\implode('', \array_slice($chars, 0, $length))] = true;
            }
        }
    }
}
\ksort($keyPrefixes, \SORT_STRING);
$generated['ascii_key_prefixes'] = $keyPrefixes;

// the word rules of build/word_rules.php with their placeholders replaced (see build/generate_word_rules.php); the byte
// classes depend on the Unicode version of PCRE, so a PCRE older than Unicode 11 (e.g. PHP 7.1 and 7.2, where U+0560 is
// no letter) neither writes nor checks this file
require_once __DIR__ . '/generate_word_rules.php';
if (\preg_match('/^\p{L}$/u', "\u{0560}") === 1) {
    $generated['ascii_word_rules'] = generate_word_rules();
} else {
    echo "Skipped ascii_word_rules: the PCRE of this PHP version has a Unicode version older than 11.\n";
}

$outdated = 0;
foreach ($generated as $name => $data) {
    $php = "<?php\n\n// Generated by build/generate_data.php - do not edit.\n"
        . 'return ' . export_array($data) . ";\n";

    $file = $targetDir . $name . '.php';
    if (!\is_file($file) || \file_get_contents($file) !== $php) {
        ++$outdated;
        if (!$check) {
            \file_put_contents($file, $php);
        }
    }

    // the generated file must load to exactly the generated array (keys, values, order)
    if (!$check && (include $file) !== $data) { // NOSONAR: include returns the data array; include_once would return true on a second load
        \fwrite(\STDERR, "Generated {$file} does not round-trip.\n");
        exit(1);
    }
}

if ($check) {
    echo $outdated === 0 ? "Generated data is up to date.\n" : "{$outdated} generated data file(s) are outdated, run: php build/generate_data.php\n";
    exit($outdated === 0 ? 0 : 1);
}

echo "Wrote {$outdated} data file(s).\n";
