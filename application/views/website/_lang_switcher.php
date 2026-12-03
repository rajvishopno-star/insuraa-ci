<?php
/**
 * Language switcher (English · ગુજરાતી · हिंदी). Plan: docs/INSURAA_HOMEPAGE_REDESIGN_PLAN.md 4.2.
 *
 * Usage: $this->load->view('website/_lang_switcher', ['ls_variant' => 'desktop'|'mobile'|'footer']);
 *
 * Renders nothing unless a language is 'live', or this is a page of a
 * 'preview' language (config/i18n.php). Every option is a real link with
 * hreflang and lang attributes, labelled in its own script, without flags.
 * If the current page is not translated into an option's language, that
 * option links to the English page and says so.
 */
if (!function_exists('i18n_switcher')) {
    return;
}
$ls_items = i18n_switcher();
if (empty($ls_items)) {
    return;
}
$ls_variant = isset($ls_variant) ? $ls_variant : 'desktop';
$ls_current = null;
foreach ($ls_items as $ls_item) {
    if ($ls_item['current']) {
        $ls_current = $ls_item;
    }
}
$ls_e = function ($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
};
$ls_link = function ($item, $class) use ($ls_e) {
    $note = (!$item['translated'] && !$item['current']) ? ' <span class="ins-lang-note">(' . t('common.lang.english_only') . ')</span>' : '';
    return '<a class="' . $class . ($item['current'] ? ' is-current' : '') . '" href="' . $ls_e($item['url']) . '"'
        . ' hreflang="' . $ls_e($item['hreflang']) . '" lang="' . $ls_e($item['html_lang']) . '"'
        . ($item['current'] ? ' aria-current="true"' : '') . '>' . $ls_e($item['label']) . $note . '</a>';
};
?>
<?php if (!defined('INS_LANG_SWITCHER_CSS')): define('INS_LANG_SWITCHER_CSS', true); ?>
<style>
  .ins-lang { position: relative; font-family: var(--font-sans, "Manrope", sans-serif); }
  .ins-lang > summary { list-style: none; display: inline-flex; align-items: center; gap: 6px; min-height: 44px; padding: 0 10px; border-radius: 9999px; cursor: pointer; font-size: 14px; font-weight: 600; color: inherit; }
  .ins-lang > summary::-webkit-details-marker { display: none; }
  .ins-lang > summary:focus-visible, .ins-lang-link:focus-visible { outline: 2px solid var(--primary-color, #2b439b); outline-offset: 2px; }
  .ins-lang-menu { position: absolute; right: 0; top: calc(100% + 6px); z-index: 1100; min-width: 168px; margin: 0; padding: 6px; list-style: none; background: #fff; border: 1px solid rgba(15, 20, 36, .1); border-radius: 14px; box-shadow: 0 18px 40px -18px rgba(15, 20, 36, .35); }
  .ins-lang-link { display: flex; align-items: center; min-height: 44px; padding: 0 12px; border-radius: 10px; color: #0f1424; text-decoration: none; font-size: 15px; }
  .ins-lang-link:hover { background: #f2f4fb; }
  .ins-lang-link.is-current { font-weight: 700; color: var(--primary-color, #2b439b); }
  .ins-lang-row { display: flex; flex-wrap: wrap; gap: 6px; margin: 0; padding: 0; list-style: none; }
  .ins-lang-row .ins-lang-link { padding: 0 14px; border: 1px solid rgba(15, 20, 36, .12); }
  .ins-lang-row .ins-lang-link.is-current { border-color: var(--primary-color, #2b439b); }
  .ins-lang-footer .ins-lang-link { color: inherit; border-color: currentColor; opacity: .9; }
  .ins-lang-note { margin-left: 4px; font-size: 12px; font-weight: 500; opacity: .7; }
</style>
<?php endif; ?>

<?php if ($ls_variant === 'desktop'): ?>
  <details class="ins-lang">
    <summary aria-label="<?php echo t('common.lang.switcher_label'); ?>">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
      <span lang="<?php echo $ls_e($ls_current ? $ls_current['html_lang'] : 'en-IN'); ?>"><?php echo $ls_e($ls_current ? $ls_current['label'] : 'English'); ?></span>
    </summary>
    <ul class="ins-lang-menu">
      <?php foreach ($ls_items as $ls_item): ?>
        <li><?php echo $ls_link($ls_item, 'ins-lang-link'); ?></li>
      <?php endforeach; ?>
    </ul>
  </details>
<?php else: ?>
  <nav class="ins-lang-<?php echo $ls_variant === 'footer' ? 'footer' : 'mobile'; ?>" aria-label="<?php echo t('common.lang.switcher_label'); ?>">
    <ul class="ins-lang-row">
      <?php foreach ($ls_items as $ls_item): ?>
        <li><?php echo $ls_link($ls_item, 'ins-lang-link'); ?></li>
      <?php endforeach; ?>
    </ul>
  </nav>
<?php endif; ?>
