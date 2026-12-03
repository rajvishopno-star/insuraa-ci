<?php
/**
 * Small shared helpers for Solutions pages. Layout and copy stay in each page.
 * Content rules: docs/solutions section 7.1. Every person, agency, policy number
 * and amount shown in a mockup is invented and labelled "Sample data".
 */
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$arrow = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

$sol_crumbs = function ($label) use ($h) {
    return '<nav class="sol-crumbs" aria-label="' . $h(t_raw('common.sol.breadcrumb')) . '"><ol><li><a href="' . lurl('') . '">' . $h(t_raw('common.sol.home')) . '</a></li><li><a href="' . lurl('solutions') . '">' . $h(t_raw('common.sol.solutions')) . '</a></li><li aria-current="page">' . $h($label) . '</li></ol></nav>';
};
$sol_actions = function () use ($arrow) {
    return '<div class="sol-actions"><a class="sol-btn sol-btn--primary" href="' . lurl('book-demo') . '">' . htmlspecialchars(t_raw('common.sol.book_demo'), ENT_QUOTES, 'UTF-8') . ' ' . $arrow . '</a>'
        . '<a class="sol-btn sol-btn--ghost" href="' . lurl('features') . '">' . htmlspecialchars(t_raw('common.sol.explore'), ENT_QUOTES, 'UTF-8') . '</a></div>';
};
$sol_link = function ($slug, $label, $class = '') use ($h, $arrow) {
    // Translated label from common.sol.link.<english_label_slug> when present (common_lang.php); English text otherwise.
    $line = get_instance()->lang->line('common.sol.link.' . trim(preg_replace('/[^a-z0-9]+/', '_', strtolower($label)), '_'), FALSE);
    $label = $line === FALSE ? $label : $line;
    return '<a class="sol-link ' . $class . '" href="' . lurl($slug) . '">' . $h($label) . ' ' . $arrow . '</a>';
};
$sol_related = function ($items, $title = null) use ($h) {
    $title = $title === null ? t_raw('common.sol.related') : $title;
    $out = '<section class="sol-section" aria-labelledby="sol-related"><div class="sol-wrap"><div class="sol-head"><h2 id="sol-related">' . $h($title) . '</h2></div><ul class="sol-related">';
    foreach ($items as $i) {
        $out .= '<li><a href="' . lurl($i[0]) . '"><b>' . $h($i[1]) . '</b><span>' . $h($i[2]) . '</span></a></li>';
    }
    return $out . '</ul></div></section>';
};
