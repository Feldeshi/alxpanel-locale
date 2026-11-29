<?php

namespace App\Localisation;

/**
 * Checks a community language pack: a flat JSON object mapping English text
 * to its translation. A pack is untrusted data; this class is the boundary.
 *
 * Dependency-free on purpose (PHP core + mbstring): the bottom of this file
 * runs it as a script in CI and on GitHub, outside Laravel.
 */
final class PackValidator
{
    public const MAX_BYTES = 1048576;

    public const LOCALE_PATTERN = '/^[a-z]{2,3}(_[A-Z][a-z]{3})?(_[A-Z]{2})?$/';

    /**
     * Characters a translation may not carry, by category so a whole class is
     * closed: controls (Cc) except \n; format characters (Cf: bidi controls,
     * zero-width spaces, soft hyphen, U+180E...) except ZWNJ/ZWJ, which real
     * scripts need; line/paragraph separators; private-use and surrogates;
     * every space but U+0020, NBSP and narrow NBSP; and the invisible fillers
     * that Unicode files as letters or symbols (Hangul fillers, braille blank,
     * combining grapheme joiner).
     */
    private const CONTROL = '/(?![\n\x{200C}\x{200D}\x{0020}\x{00A0}\x{202F}])[\p{Cc}\p{Cf}\p{Zl}\p{Zp}\p{Co}\p{Cs}\p{Zs}\x{115F}\x{1160}\x{3164}\x{FFA0}\x{2800}\x{034F}]/u';

    /** The only whitespace CONTROL leaves in a value; URL tokens split on it. */
    private const SPACE = '/[\x{0020}\x{00A0}\x{202F}\n]+/u';

    private const PLACEHOLDER = '/(?<![\p{L}\p{N}:]):[A-Za-z_][A-Za-z0-9_]*/u';

    /**
     * What Laravel's str_replace would replace: a :token anywhere, also glued
     * to a word (x:input). A value may hold only those its English text holds.
     */
    private const LOOSE_PLACEHOLDER = '/:[A-Za-z_][A-Za-z0-9_]*/';

    /**
     * A character reference or its start (&#46; &#x202E; &lt; &amp, R&D's
     * &D): Filament notifications sanitize HTML rather than escape it, so a
     * reference there decodes into text no other check here has seen.
     */
    private const REFERENCE = '/&(?:#[0-9A-Za-z]*|[A-Za-z][A-Za-z0-9]*);?/';

    /** Marks a whitespace-delimited token as URL-ish: a scheme, www. or host.tld/. */
    private const URL = '/:\/\/|www\.|[a-z0-9.-]\.[a-z]{2,}\//i';

    /** A JSON string token followed by optional JSON whitespace, at the given offset. */
    private const STRING_TOKEN = '/\G"(?:[^"\\\\]++|\\\\.)*+"[ \t\n\r]*/';

    /**
     * A key's facts may carry `source`, the English text the key stands for
     * (Laravel's validation.* messages, whose key is not their text). The
     * placeholder, URL, link and length checks then compare against it.
     *
     * @param  array<string, array{plural: bool, source?: string}>  $catalogue  key => facts
     * @return array{
     *   fatal: ?string,
     *   entries: array<string, string>,
     *   rejected: array<string, string>,
     *   unknown: list<string>
     * }
     */
    public static function validate(string $json, array $catalogue): array
    {
        $result = ['fatal' => null, 'entries' => [], 'rejected' => [], 'unknown' => []];

        $fatal = self::decode($json, $decoded);
        if ($fatal !== null) {
            $result['fatal'] = $fatal;

            return $result;
        }

        foreach ($decoded as $key => $value) {
            $key = (string) $key;
            if (! array_key_exists($key, $catalogue)) {
                $result['unknown'][] = $key;

                continue;
            }
            $facts = $catalogue[$key];
            $source = is_array($facts) && is_string($facts['source'] ?? null) ? $facts['source'] : $key;
            $reason = self::checkEntry($source, $value, is_array($facts) && ! empty($facts['plural']));
            if ($reason === null) {
                $result['entries'][$key] = $value;
            } else {
                $result['rejected'][$key] = $reason;
            }
        }

        return $result;
    }

    /** @return list<string> sorted placeholder tokens, e.g. [':count', ':name'] */
    public static function placeholders(string $text): array
    {
        preg_match_all(self::PLACEHOLDER, $text, $m);
        $tokens = array_values(array_unique($m[0]));
        sort($tokens, SORT_STRING);

        return $tokens;
    }

    /** @param-out array<array-key, string> $decoded */
    private static function decode(string $json, mixed &$decoded): ?string
    {
        $decoded = [];
        if (strlen($json) > self::MAX_BYTES) {
            return 'too_large';
        }

        $value = json_decode($json, true, 2, JSON_BIGINT_AS_STRING);
        $error = json_last_error();
        if ($error === JSON_ERROR_DEPTH) {
            return 'not_flat_object';
        }
        if ($error !== JSON_ERROR_NONE) {
            return 'not_json';
        }
        // Associative decoding cannot tell {} from [], so look at the text too.
        if (! is_array($value) || ltrim($json, " \t\n\r")[0] !== '{') {
            return 'not_flat_object';
        }
        foreach ($value as $v) {
            if (! is_string($v)) {
                return 'not_flat_object';
            }
        }
        if (self::countKeys($json) !== count($value)) {
            return 'duplicate_key';
        }

        $decoded = $value;

        return null;
    }

    /**
     * Counts the top-level key tokens by walking the raw text. json_decode
     * keeps only the last of duplicate keys (also "a" vs "a"), so more
     * tokens than decoded keys means a duplicate. Runs only on a document
     * already known to be a valid flat object of strings, so every token is a
     * string and a key-like text inside a value is skipped as part of it.
     */
    private static function countKeys(string $json): int
    {
        $keys = 0;
        $pos = strspn($json, " \t\n\r") + 1; // past '{'
        $pos += strspn($json, " \t\n\r", $pos);
        while (($json[$pos] ?? '') === '"') {
            if (preg_match(self::STRING_TOKEN, $json, $m, 0, $pos) !== 1) {
                return -1; // fail safe: the caller reports duplicate_key
            }
            $keys++;
            $pos += strlen($m[0]) + 1; // past ':'
            $pos += strspn($json, " \t\n\r", $pos);
            if (preg_match(self::STRING_TOKEN, $json, $m, 0, $pos) !== 1) {
                return -1;
            }
            $pos += strlen($m[0]);
            if (($json[$pos] ?? '') !== ',') {
                break;
            }
            $pos++; // past ','
            $pos += strspn($json, " \t\n\r", $pos);
        }

        return $keys;
    }

    /** $key is the English text: the catalogue key, or its source when it has one. */
    private static function checkEntry(string $key, string $value, bool $plural): ?string
    {
        if (str_contains($value, '<') || str_contains($value, '>')) {
            return 'markup';
        }
        // Each reference in the value must be one the English text has
        // verbatim ("R&D" keeps its &D); "Backups & restore" has none.
        if (! self::tokensWithin(self::REFERENCE, $value, $key)) {
            return 'markup';
        }
        if (preg_match(self::CONTROL, $value) !== 0) { // false (PCRE error) rejects too
            return 'control_character';
        }
        if (self::placeholders($key) !== self::placeholders($value)
            || ! self::tokensWithin(self::LOOSE_PLACEHOLDER, $value, $key)) {
            return 'placeholders';
        }
        // Every whole URL token in the value must be one of the key's own
        // tokens: a substring match would let evil.example.org/x through a
        // key holding example.org/x.
        $allowed = self::urls($key);
        $found = self::urls($value);
        if ($allowed === null || $found === null) {
            return 'url'; // PCRE failed: reject, never accept
        }
        foreach ($found as $url) {
            if (! in_array($url, $allowed, true)) {
                return 'url';
            }
        }
        if (str_contains($value, '](') && ! str_contains($key, '](')) {
            return 'link';
        }
        if ($plural) {
            foreach (explode('|', $value) as $segment) {
                $text = preg_replace('/^\s*(?:\{\d+\}|\[(?:\d+|\*),(?:\d+|\*)\])/', '', $segment);
                if (trim($text) === '') {
                    return 'plural';
                }
            }
        }
        if (mb_strlen($value) > 4 * mb_strlen($key) + 200) {
            return 'too_long';
        }

        return null;
    }

    /** True when every match of $pattern in $value is also a match in $english; false on a PCRE error. */
    private static function tokensWithin(string $pattern, string $value, string $english): bool
    {
        if (preg_match_all($pattern, $value, $found) === false) {
            return false;
        }
        if ($found[0] === []) {
            return true;
        }
        if (preg_match_all($pattern, $english, $allowed) === false) {
            return false;
        }

        return array_diff($found[0], $allowed[0]) === [];
    }

    /**
     * The URL-ish tokens of a text. A token is always a whole
     * whitespace-delimited word, so nothing glued in front of a host
     * (злоexample.org/x, фwww.example.org) can drop out of it. Sentence
     * punctuation around it ("(", and trailing ".", ",", ")") is stripped, so
     * moving a URL within the sentence is not a change. Splitting first keeps
     * this linear on a long value with no whitespace. Null on a PCRE error.
     *
     * @return ?list<string>
     */
    private static function urls(string $text): ?array
    {
        $words = preg_split(self::SPACE, $text, -1, PREG_SPLIT_NO_EMPTY);
        if ($words === false) {
            return null;
        }
        $urls = [];
        foreach ($words as $word) {
            $hit = preg_match(self::URL, $word);
            if ($hit === false) {
                return null;
            }
            if ($hit === 1) {
                $urls[] = rtrim(ltrim($word, '('), '.,)');
            }
        }

        return $urls;
    }
}

// php PackValidator.php <catalogue.json> <pack.json>...
// One line per problem, "<file>: <key>: <reason>"; exit 1 on any problem.
if (PHP_SAPI === 'cli' && isset($argv[0]) && realpath($argv[0]) === __FILE__) {
    (static function (array $args): never {
        if (count($args) < 2) {
            fwrite(STDERR, "usage: php PackValidator.php <catalogue.json> <pack.json>...\n");
            exit(2);
        }
        $catalogue = json_decode((string) @file_get_contents($args[0]), true);
        if (! is_array($catalogue)) {
            fwrite(STDERR, "{$args[0]}: cannot read the catalogue\n");
            exit(2);
        }
        // Keys are untrusted: print them JSON-quoted, non-ASCII escaped, so a
        // key cannot forge a line or reorder the terminal with bidi controls.
        $quote = static fn (string $key): string => json_encode($key, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        $failed = false;
        foreach (array_slice($args, 1) as $file) {
            $json = @file_get_contents($file);
            if ($json === false) {
                echo "$file: -: unreadable\n";
                $failed = true;

                continue;
            }
            $r = PackValidator::validate($json, $catalogue);
            if ($r['fatal'] !== null) {
                echo "$file: -: {$r['fatal']}\n";
                $failed = true;

                continue;
            }
            foreach ($r['rejected'] as $key => $reason) {
                echo "$file: {$quote((string) $key)}: $reason\n";
                $failed = true;
            }
            foreach ($r['unknown'] as $key) {
                echo "$file: {$quote($key)}: unknown\n";
                $failed = true;
            }
        }
        exit($failed ? 1 : 0);
    })(array_slice($argv, 1));
}
