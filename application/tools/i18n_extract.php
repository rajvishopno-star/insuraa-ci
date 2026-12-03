<?php
/**
 * Moves the visible English text of a website view into a language file.
 * Command line only (developer tool, not part of the website):
 *
 *   php application/tools/i18n_extract.php <view.php> <key-prefix> [--write]
 *
 * Without --write it only lists what it would extract. With --write it
 *  1. replaces each text run / attribute / PHP display string in the view with
 *     a language key (t_html() for HTML, t_raw() for PHP strings), and
 *  2. writes application/language/english/<key-prefix>_lang.php with the
 *     original English, stored verbatim (same entities and inline tags), so the
 *     English page renders byte-for-byte as before.
 *
 * What is extracted
 *  - HTML text, including inline markup inside it (<b>, <strong>, <em>, <span>,
 *    <br>, <small>, <i>), up to the next block or link tag or PHP block.
 *  - alt, title, placeholder and aria-label attribute values.
 *  - PHP single/double-quoted strings that look like human text (a capital
 *    letter or a space, letters, no HTML/URL/CSS-class pattern), except array
 *    keys, comparisons and arguments of URL/icon helpers.
 * What is skipped
 *  - <style>, <script>, HTML comments, anything inside an element with
 *    aria-hidden="true" (decorative product mockups stay English, like screenshots),
 *    and text inside elements carrying data-i18n-skip.
 * Always review the --dry output and the rendered page afterwards.
 */
if (PHP_SAPI !== 'cli') {
    exit('CLI only');
}
[$self, $file, $prefix] = array_pad($argv, 3, null);
$write = in_array('--write', $argv, true);
if (!$file || !$prefix || !is_file($file)) {
    fwrite(STDERR, "usage: php i18n_extract.php <view.php> <key-prefix> [--write]\n");
    exit(2);
}

$src = file_get_contents($file);
$crlf = substr_count($src, "\r\n") > 0;
$src = str_replace("\r\n", "\n", $src);
$tokens = token_get_all($src);

$strings = [];      // key => english
$n = 0;
$newKey = function () use (&$n, $prefix) { $n++; return sprintf('%s.%03d', $prefix, $n); };

$inline = ['b', 'strong', 'em', 'i', 'span', 'br', 'small', 'sup', 'sub', 'u', 'mark', 'abbr', 'wbr'];
$void = ['br', 'img', 'input', 'meta', 'link', 'hr', 'source', 'wbr', 'col', 'area', 'base', 'embed', 'param', 'track'];
$attrNames = ['alt', 'title', 'placeholder', 'aria-label'];

// Parser state carried across inline-HTML tokens.
$raw = null;            // 'style' | 'script' while inside one
$stack = [];            // open elements: [name, skip]
$skipDepth = 0;         // >0 inside aria-hidden / data-i18n-skip
$pendingTag = null;     // a tag interrupted by a PHP block: ['name' => , 'closing' => , 'attrs' => ]

$isText = function ($s) {
    $plain = trim(html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8'));
    return $plain !== '' && preg_match('/\p{L}{2,}/u', $plain);
};

$processHtml = function ($html) use (&$raw, &$stack, &$skipDepth, &$pendingTag, $inline, $void, $attrNames, $isText, $newKey, &$strings) {
    $out = '';
    $len = strlen($html);
    $i = 0;
    // Finish a tag that was interrupted by PHP in the previous token.
    if ($pendingTag !== null) {
        $end = strpos($html, '>', 0);
        if ($end === false) { $pendingTag['attrs'] .= $html; return $html; }
        $rest = substr($html, 0, $end + 1);
        $out .= $rest;
        $i = $end + 1;
        $full = $pendingTag['attrs'] . $rest;
        if (!$pendingTag['closing'] && !in_array($pendingTag['name'], $void, true) && substr($rest, -2) !== '/>') {
            if (in_array($pendingTag['name'], ['style', 'script'], true)) {
                $raw = $pendingTag['name'];
            } else {
                $skip = (bool) preg_match('/aria-hidden="true"|data-i18n-skip/', $full);
                if ($skip) { $skipDepth++; }
                $stack[] = [$pendingTag['name'], $skip];
            }
        }
        $pendingTag = null;
    }
    $run = '';          // current phrasing run (text + inline tags)
    $flush = function () use (&$run, &$out, $isText, $newKey, &$strings, &$skipDepth) {
        if ($run === '') { return; }
        if ($skipDepth === 0 && $isText($run)) {
            preg_match('/^(\s*)(.*?)(\s*)$/s', $run, $m);
            $k = $newKey();
            $strings[$k] = $m[2];
            $out .= $m[1] . "<?php echo t_html('$k'); ?>" . $m[3];
        } else {
            $out .= $run;
        }
        $run = '';
    };
    while ($i < $len) {
        if ($raw !== null) {
            $end = stripos($html, '</' . $raw, $i);
            if ($end === false) { $out .= substr($html, $i); return $out; }
            $out .= substr($html, $i, $end - $i);
            $i = $end;
            $raw = null;
            continue;
        }
        if ($html[$i] !== '<') {
            $next = strpos($html, '<', $i);
            $next = $next === false ? $len : $next;
            $run .= substr($html, $i, $next - $i);
            $i = $next;
            continue;
        }
        if (substr($html, $i, 4) === '<!--') {
            $flush();
            $end = strpos($html, '-->', $i);
            $end = $end === false ? $len : $end + 3;
            $out .= substr($html, $i, $end - $i);
            $i = $end;
            continue;
        }
        $end = strpos($html, '>', $i);
        if ($end === false) {
            // The tag continues after a PHP block: emit as-is and finish it in the next token.
            $flush();
            $partial = substr($html, $i);
            if (preg_match('#^<(/?)([a-zA-Z][a-zA-Z0-9-]*)#', $partial, $pm)) {
                $pendingTag = ['name' => strtolower($pm[2]), 'closing' => $pm[1] === '/', 'attrs' => $partial];
            }
            $out .= $partial;
            return $out;
        }
        $tag = substr($html, $i, $end - $i + 1);
        $i = $end + 1;
        if (!preg_match('#^<(/?)([a-zA-Z][a-zA-Z0-9-]*)#', $tag, $tm)) { $run .= $tag; continue; }
        $closing = $tm[1] === '/';
        $name = strtolower($tm[2]);
        $isInline = in_array($name, $inline, true) && !preg_match('/\b(class="[^"]*\bfa[srb]?\b|aria-hidden="true")/', $tag);
        if ($isInline && $run !== '' && strpos($tag, '<?php') === false) {
            $run .= $tag;
            continue;
        }
        if ($isInline && $run === '' && !$closing) {
            $run .= $tag;
            continue;
        }
        $flush();
        // Attributes
        if (!$closing && $skipDepth === 0) {
            $tag = preg_replace_callback('/\s(' . implode('|', $attrNames) . ')="([^"<]*)"/', function ($am) use ($isText, $newKey, &$strings) {
                if (!$isText($am[2])) { return $am[0]; }
                $k = $newKey();
                $strings[$k] = $am[2];
                return ' ' . $am[1] . "=\"<?php echo t_html('$k'); ?>\"";
            }, $tag);
        }
        $out .= $tag;
        if ($closing) {
            for ($s = count($stack) - 1; $s >= 0; $s--) {
                if ($stack[$s][0] === $name) {
                    while (count($stack) > $s) { $e = array_pop($stack); if ($e[1]) { $skipDepth--; } }
                    break;
                }
            }
        } elseif (in_array($name, ['style', 'script'], true)) {
            $raw = $name;
        } elseif (!in_array($name, $void, true) && substr($tag, -2) !== '/>') {
            $skip = (bool) preg_match('/aria-hidden="true"|data-i18n-skip/', $tag);
            if ($skip) { $skipDepth++; }
            $stack[] = [$name, $skip];
        }
    }
    $flush();
    return $out;
};

$skipCalls = ['base_url', 'lurl', 'site_url', 'icon', 'svg', 'sol_link', 'in_array', 'strpos', 'preg_match', 'preg_replace', 'str_replace', 'sprintf', 'date', 'json_decode', 'filter_var', 'explode', 'implode', 'load', 'view', 'model', 'helper', 'item', 't', 't_raw', 't_html', 'segment', 'htmlspecialchars', 'number_format', 'mb_strimwidth'];
$out = '';
$count = count($tokens);
for ($ti = 0; $ti < $count; $ti++) {
    $tok = $tokens[$ti];
    if (is_array($tok) && $tok[0] === T_INLINE_HTML) {
        $out .= $processHtml($tok[1]);
        continue;
    }
    if (is_array($tok) && $tok[0] === T_CONSTANT_ENCAPSED_STRING) {
        $q = $tok[1][0];
        $val = substr($tok[1], 1, -1);
        $plain = $q === "'" ? str_replace(["\\'", '\\\\'], ["'", '\\'], $val) : stripcslashes($val);
        // neighbours (skip whitespace)
        $p = $ti - 1; while ($p >= 0 && is_array($tokens[$p]) && $tokens[$p][0] === T_WHITESPACE) { $p--; }
        $nx = $ti + 1; while ($nx < $count && is_array($tokens[$nx]) && $tokens[$nx][0] === T_WHITESPACE) { $nx++; }
        $prev = $p >= 0 ? $tokens[$p] : null;
        $next = $nx < $count ? $tokens[$nx] : null;
        $prevText = is_array($prev) ? $prev[1] : (string) $prev;
        $nextText = is_array($next) ? $next[1] : (string) $next;
        $callName = '';
        if ($prevText === '(' || $prevText === ',') {
            $depth = 0;
            for ($b = $p; $b >= 0; $b--) {
                $tb = is_array($tokens[$b]) ? $tokens[$b][1] : $tokens[$b];
                if ($tb === ')') { $depth++; }
                if ($tb === '(') { if ($depth === 0) { $c = $b - 1; while ($c >= 0 && is_array($tokens[$c]) && $tokens[$c][0] === T_WHITESPACE) { $c--; } $callName = $c >= 0 ? ltrim(is_array($tokens[$c]) ? $tokens[$c][1] : $tokens[$c], '$') : ''; break; } $depth--; }
                if ($tb === ';' || $tb === '[' && $depth === 0) { break; }
            }
        }
        $human = preg_match('/\p{L}{2,}/u', $plain)
            && (preg_match('/\p{Lu}/u', $plain) || preg_match('/\s/u', $plain))
            && !preg_match('#[<>]|^https?:|^/|^\#|^[a-z0-9_.:/-]+$|^[a-z0-9 _-]*--|^(is|has|ins|sol|ih|fa)-|^M\d|\.(php|png|jpe?g|webp|svg|css|js)$#', $plain)
            && !preg_match('/^[a-z][a-z0-9_-]*( [a-z][a-z0-9_-]*)*$/', $plain) // css class lists
            && !preg_match('/^@|^[A-Z][a-z]+[A-Z][A-Za-z]*$|^[A-Z0-9_]+$/', $plain) // schema types, CamelCase ids, CONSTANTS
            && $nextText !== '=>'
            && !in_array($prevText, ['==', '===', '!=', '!==', 'case', '<', '>', '.'], true)
            && !in_array($nextText, ['==', '===', '!=', '!==', '.'], true)
            && !in_array(strtolower($callName), $skipCalls, true);
        if ($human) {
            $k = $newKey();
            $strings[$k] = $plain;
            $out .= "t_raw('$k')";
            continue;
        }
    }
    $out .= is_array($tok) ? $tok[1] : $tok;
}

if (!$write) {
    foreach ($strings as $k => $v) {
        echo $k, "\t", preg_replace('/\s+/', ' ', $v), "\n";
    }
    fwrite(STDERR, count($strings) . " strings\n");
    exit(0);
}

$langFile = dirname(__DIR__) . '/language/english/' . $prefix . '_lang.php';
if (file_exists($langFile)) {
    fwrite(STDERR, "refusing to overwrite $langFile\n");
    exit(1);
}
$php = "<?php\ndefined('BASEPATH') OR exit('No direct script access allowed');\n\n/*\n| " . basename($file) . " strings. ENGLISH IS THE SOURCE. Generated by application/tools/i18n_extract.php.\n| Values are the original page text, stored verbatim (HTML entities and inline tags kept).\n*/\n\n";
foreach ($strings as $k => $v) {
    $php .= '$lang[' . var_export($k, true) . '] = ' . var_export($v, true) . ";\n";
}
file_put_contents($langFile, $php);
file_put_contents($file, $crlf ? str_replace("\n", "\r\n", $out) : $out);
echo count($strings) . " strings -> " . $langFile . "\n";
