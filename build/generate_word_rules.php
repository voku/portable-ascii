<?php

declare(strict_types=1);

/**
 * The word rules of build/word_rules.php with their placeholders replaced: the byte classes of the Unicode properties
 * (computed with the PCRE of this PHP version: unassigned code points are no letter), then the parts. Used by
 * build/generate_data.php (and by the tests, to check that src/voku/helper/data/ascii_word_rules.php is up to date).
 *
 * @return array<string, array<string, string>>
 */
function generate_word_rules(): array
{
    $wordRulesSource = include __DIR__ . '/word_rules.php'; // NOSONAR: include returns the data array
    $placeholders = [
        '{LETTER}'         => utf8_byte_class('\p{L}'),
        '{UPPER_LETTER}'   => utf8_byte_class('\p{Lu}'),
        '{LETTER_OR_MARK}' => utf8_byte_class('[\p{L}\p{M}]'),
    ];
    foreach ($wordRulesSource['parts'] as $name => $part) {
        $placeholders['{' . $name . '}'] = \strtr($part, $placeholders);
    }
    $wordRules = [];
    foreach ($wordRulesSource['rules'] as $language => $rules) {
        foreach ($rules as $pattern => $replacement) {
            $pattern = \strtr($pattern, $placeholders);
            if (\preg_match('/\{[A-Z_]+\}/', $pattern) === 1 || @\preg_match($pattern, '') === false) {
                throw new \RuntimeException("Invalid word rule for {$language}: {$pattern}");
            }
            $wordRules[$language][$pattern] = $replacement;
        }
    }

    return $wordRules;
}

/**
 * The code points from U+0080 to U+07FF (two UTF-8 bytes) of a Unicode property as a byte-mode alternation, e.g.
 * "(?:\xC2[\xAA\xB5\xBA]|[\xC4-\xCA][\x80-\xBF]|...)": the lead bytes whose continuation bytes all match share one
 * alternative.
 */
function utf8_byte_class(string $property): string
{
    $byLead = [];
    for ($codePoint = 0x80; $codePoint <= 0x7FF; ++$codePoint) {
        $char = \chr(0xC0 | ($codePoint >> 6)) . \chr(0x80 | ($codePoint & 0x3F));
        if (\preg_match('/^' . $property . '$/u', $char) === 1) {
            $byLead[\ord($char[0])][] = \ord($char[1]);
        }
    }

    $full = [];
    $alternatives = [];
    foreach ($byLead as $lead => $continuations) {
        if (\count($continuations) === 64) {
            if ($full === []) {
                // the place of the first full lead byte
                $alternatives[] = null;
            }
            $full[] = $lead;
        } else {
            $alternatives[] = \sprintf('\x%02X', $lead) . '[' . byte_ranges($continuations) . ']';
        }
    }

    $fullAlternative = \count($full) === 1
        ? \sprintf('\x%02X', $full[0]) . '[\x80-\xBF]'
        : '[' . byte_ranges($full) . '][\x80-\xBF]';
    foreach ($alternatives as $index => $alternative) {
        if ($alternative === null) {
            $alternatives[$index] = $fullAlternative;
        }
    }

    return '(?:' . \implode('|', $alternatives) . ')';
}

/**
 * Sorted bytes as the content of a character class: runs of three or more as a range ("\x86-\x91").
 *
 * @param int[] $bytes
 */
function byte_ranges(array $bytes): string
{
    $out = '';
    $count = \count($bytes);
    for ($i = 0; $i < $count; $i = $end + 1) {
        for ($end = $i; $end + 1 < $count && $bytes[$end + 1] === $bytes[$end] + 1; ++$end) {
        }
        if ($end - $i >= 2) {
            $out .= \sprintf('\x%02X-\x%02X', $bytes[$i], $bytes[$end]);
        } else {
            for ($k = $i; $k <= $end; ++$k) {
                $out .= \sprintf('\x%02X', $bytes[$k]);
            }
        }
    }

    return $out;
}
