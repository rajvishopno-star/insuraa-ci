<?php
/**
 * Checks the website language files. Command line only:
 *
 *   php application/tools/i18n_check.php
 *
 * For every application/language/english/*_lang.php file it reports:
 *  - keys missing in gujarati/ or hindi/ (they would show English text),
 *  - extra keys that English does not have,
 *  - {placeholders} that differ from English,
 *  - empty values.
 * It also reports translated values that are identical to English and
 * contain Latin letters, as a hint for leftover English (glossary terms such
 * as Insuraa, WhatsApp or CRM are allowed and may be reported).
 *
 * Exit code 0 = no missing/extra/placeholder/empty problems, 1 = problems.
 */
if (PHP_SAPI !== 'cli') {
    exit('CLI only');
}
define('BASEPATH', true); // language files start with a BASEPATH guard

$root = dirname(__DIR__) . '/language/';
$source = 'english';
$targets = array('gujarati', 'hindi');
$problems = 0;

$load = function ($file) {
    $lang = array();
    include $file;
    return $lang;
};
$placeholders = function ($text) {
    preg_match_all('/\{[a-z0-9_]+\}/i', (string) $text, $m);
    sort($m[0]);
    return $m[0];
};

foreach (glob($root . $source . '/*_lang.php') as $src_file) {
    $name = basename($src_file);
    $src = $load($src_file);
    echo "== {$name} (" . count($src) . " keys)\n";

    foreach ($targets as $target) {
        $file = $root . $target . '/' . $name;
        if (!is_file($file)) {
            echo "  [{$target}] MISSING FILE\n";
            $problems++;
            continue;
        }
        $dst = $load($file);
        $missing = array_diff_key($src, $dst);
        $extra = array_diff_key($dst, $src);
        foreach ($missing as $k => $v) {
            echo "  [{$target}] missing: {$k}\n";
            $problems++;
        }
        foreach ($extra as $k => $v) {
            echo "  [{$target}] extra:   {$k}\n";
            $problems++;
        }
        foreach (array_intersect_key($dst, $src) as $k => $v) {
            if (trim((string) $v) === '') {
                echo "  [{$target}] empty:   {$k}\n";
                $problems++;
            }
            if ($placeholders($v) !== $placeholders($src[$k])) {
                echo "  [{$target}] placeholders differ: {$k}\n";
                $problems++;
            }
            if ($v === $src[$k] && preg_match('/[A-Za-z]{3,}/', (string) $v)) {
                echo "  [{$target}] same as English (check): {$k}\n";
            }
        }
        if (empty($missing) && empty($extra)) {
            echo "  [{$target}] keys match\n";
        }
    }
}

echo $problems === 0 ? "OK\n" : "{$problems} problem(s)\n";
exit($problems === 0 ? 0 : 1);
