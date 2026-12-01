<?php
/**
 * Shared IndiSell-Style Legal Policy Layout
 *
 * Clean, minimal centered reading layout matching indisell.io legal pages
 * with Insuraa's font family (Manrope), brand colors, and fixed-navbar spacing.
 * Preserves 100% of original database / fallback policy copy verbatim.
 */
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$page_title = trim((string) $policy_title_a . ' ' . (string) $policy_title_b);
$raw_html   = trim((string) ($policy_html ?? ''));

/* Split verbatim policy HTML on <h2> boundaries into structured numbered sections */
$parts       = preg_split('/(<h2\b[^>]*>.*?<\/h2>)/si', $raw_html, -1, PREG_SPLIT_DELIM_CAPTURE);
$intro_html  = '';
$sections    = [];

if (is_array($parts) && count($parts) > 1) {
    $intro_html = trim((string) $parts[0]);
    for ($idx = 1; $idx < count($parts); $idx += 2) {
        $h2_raw   = (string) $parts[$idx];
        $body_raw = isset($parts[$idx + 1]) ? trim((string) $parts[$idx + 1]) : '';
        $h2_inner = preg_replace('/^<h2\b[^>]*>|<\/h2>$/si', '', $h2_raw);

        $sections[] = [
            'id'       => 'policy-section-' . (count($sections) + 1),
            'h2_inner' => $h2_inner,
            'body'     => $body_raw,
        ];
    }
} else {
    $intro_html = $raw_html;
}

/* Move standalone "Last Updated: ..." paragraph directly below <h1> cleanly without dropping text */
$last_updated_text = '';
if (preg_match('/<p\b[^>]*>\s*(Last\s+Updated\s*:[^<]+)<\/p>/is', $intro_html, $lu_tag)) {
    $last_updated_text = trim(html_entity_decode(strip_tags($lu_tag[1]), ENT_QUOTES, 'UTF-8'), " \t\n\r\0\x0B\xc2\xa0");
    $intro_html        = trim((string) str_replace($lu_tag[0], '', $intro_html));
} elseif (preg_match('/Last\s+Updated\s*:\s*([^\r\n<]+)/i', strip_tags(str_replace(['<p', '<br', '<div', '</p>'], ["\n<p", "\n<br", "\n<div", "\n</p>"], $raw_html)), $lu_match)) {
    $last_updated_text = 'Last Updated: ' . trim(html_entity_decode($lu_match[1], ENT_QUOTES, 'UTF-8'), " \t\n\r\0\x0B\xc2\xa0");
}

$subhead_text = $last_updated_text !== '' ? $last_updated_text : (string) ($policy_subtitle ?? '');
?>

<style>
  /* ==========================================================================
     Insuraa Legal Policy Pages (IndiSell Minimal Legal Reference Architecture)
     ========================================================================== */
  .ins-pol-page {
    --pol-ink: #0f1424;
    --pol-ink-2: #344054;
    --pol-muted: #5b6478;
    --pol-muted-2: #98a2b3;
    --pol-line: #eaecf0;
    --pol-brand: var(--primary-color, #2b439b);
    --pol-brand-hover: var(--primary-hover, #21347a);
    --pol-mint: var(--secondary-color, #18cb96);
    background-color: #ffffff;
    color: var(--pol-ink-2);
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 15px;
    line-height: 1.65;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-pol-page *,
  .ins-pol-page *::before,
  .ins-pol-page *::after {
    box-sizing: border-box;
  }

  /* Clear fixed .ins-header-wrap and match IndiSell section cadence */
  .ins-pol-wrap {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 136px 20px 65px;
  }

  @media (min-width: 640px) {
    .ins-pol-wrap {
      padding: 158px 32px 65px;
    }
  }

  /* Centered Page Header (matches IndiSell max-w-3xl text-center mb-8 sm:mb-14) */
  .ins-pol-head {
    max-width: 768px;
    margin: 0 auto 32px;
    text-align: center;
  }

  @media (min-width: 640px) {
    .ins-pol-head {
      margin-bottom: 56px;
    }
  }

  .ins-pol-eyebrow-wrap {
    margin-bottom: 16px;
  }

  .ins-pol-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.14em;
    line-height: 1.4;
    text-transform: uppercase;
    color: var(--pol-brand);
  }

  .ins-pol-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--pol-mint);
    flex: none;
  }

  .ins-pol-title {
    margin: 0;
    color: var(--pol-ink);
    font-weight: 800;
    font-size: 30px;
    line-height: 1.08;
    letter-spacing: -0.03em;
    text-wrap: balance;
  }

  @media (min-width: 640px) {
    .ins-pol-title {
      font-size: 44px;
    }
  }

  @media (min-width: 1024px) {
    .ins-pol-title {
      font-size: 48px;
    }
  }

  .ins-pol-updated {
    max-width: 672px;
    margin: 16px auto 0;
    font-size: 15.5px;
    line-height: 1.625;
    color: var(--pol-muted);
    text-wrap: pretty;
  }

  @media (min-width: 640px) {
    .ins-pol-updated {
      margin-top: 20px;
      font-size: 18px;
    }
  }

  /* Centered Reading Column (matches IndiSell mx-auto max-w-2xl = 672px) */
  .ins-pol-body {
    max-width: 672px;
    margin: 0 auto;
  }

  .ins-pol-sec {
    scroll-margin-top: 108px;
    margin-top: 36px;
    padding-top: 28px;
    border-top: 1px solid var(--pol-line);
  }

  .ins-pol-sec-title {
    margin: 0 !important;
    font-family: inherit !important;
    font-size: 18px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    letter-spacing: -0.015em;
    color: var(--pol-ink) !important;
  }

  .ins-pol-prose {
    margin-top: 10px;
    display: grid;
    gap: 12px;
    font-size: 15px !important;
    line-height: 1.65 !important;
    color: var(--pol-ink-2) !important;
  }

  .ins-pol-intro {
    display: grid;
    gap: 12px;
    font-size: 15px !important;
    line-height: 1.65 !important;
    color: var(--pol-ink-2) !important;
  }

  /* Normalize database editor inline fonts/colors/margins cleanly without altering copy */
  .ins-pol-prose p,
  .ins-pol-prose li,
  .ins-pol-prose div,
  .ins-pol-intro p,
  .ins-pol-intro li,
  .ins-pol-intro div {
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif) !important;
    color: var(--pol-ink-2) !important;
    font-size: 15px !important;
    line-height: 1.65 !important;
  }

  .ins-pol-prose p,
  .ins-pol-intro p {
    margin: 0 !important;
  }

  .ins-pol-prose h2,
  .ins-pol-intro h2 {
    margin: 24px 0 0 !important;
    font-family: inherit !important;
    font-size: 18px !important;
    font-weight: 700 !important;
    line-height: 1.35 !important;
    color: var(--pol-ink) !important;
  }

  .ins-pol-prose h3,
  .ins-pol-prose h4,
  .ins-pol-intro h3,
  .ins-pol-intro h4 {
    margin: 4px 0 0 !important;
    font-family: inherit !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 1.45 !important;
    color: var(--pol-ink) !important;
  }

  .ins-pol-prose b,
  .ins-pol-prose strong,
  .ins-pol-prose span[style*="bolder"],
  .ins-pol-prose span[style*="bold"],
  .ins-pol-intro b,
  .ins-pol-intro strong,
  .ins-pol-intro span[style*="bolder"],
  .ins-pol-intro span[style*="bold"] {
    color: var(--pol-ink) !important;
    font-weight: 700 !important;
  }

  .ins-pol-prose ul,
  .ins-pol-intro ul {
    margin: 0 0 0 20px !important;
    padding: 0 !important;
    list-style: disc !important;
    display: grid;
    gap: 6px;
  }

  .ins-pol-prose ol,
  .ins-pol-intro ol {
    margin: 0 0 0 20px !important;
    padding: 0 !important;
    list-style: decimal !important;
    display: grid;
    gap: 6px;
  }

  .ins-pol-prose li,
  .ins-pol-intro li {
    margin: 0 !important;
    padding-left: 2px;
  }

  .ins-pol-prose li::marker,
  .ins-pol-intro li::marker {
    color: var(--pol-muted-2);
  }

  .ins-pol-prose a,
  .ins-pol-intro a {
    color: var(--pol-brand) !important;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.16s ease, text-decoration-color 0.16s ease;
  }

  .ins-pol-prose a:hover,
  .ins-pol-intro a:hover {
    color: var(--pol-brand-hover) !important;
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  .ins-pol-prose table,
  .ins-pol-intro table {
    width: 100%;
    border-collapse: collapse;
    margin: 6px 0;
    border-top: 1px solid var(--pol-line);
    border-bottom: 1px solid var(--pol-line);
  }

  .ins-pol-prose th,
  .ins-pol-prose td,
  .ins-pol-intro th,
  .ins-pol-intro td {
    padding: 9px 12px;
    border-bottom: 1px solid var(--pol-line);
    text-align: left;
    font-size: 14px !important;
  }

  .ins-pol-prose th,
  .ins-pol-intro th {
    color: var(--pol-ink) !important;
    font-weight: 700;
  }

  /* Seamless transition to shared Pre-Footer CTA & Dark Footer */
  .ins-pol-page ~ .ins-prefooter-outer {
    padding-top: 0;
    padding-bottom: 65px;
  }

  .ins-pol-page ~ .ins-footer-outer {
    padding-top: 0;
  }
</style>

<main id="main-content" class="ins-pol-page">
  <section aria-labelledby="ins-pol-page-title">
    <div class="ins-pol-wrap">
      <div class="ins-pol-head">
        <div class="ins-pol-eyebrow-wrap">
          <span class="ins-pol-eyebrow">
            <span class="ins-pol-eyebrow-dot" aria-hidden="true"></span>
            <?php echo $h(!empty($policy_eyebrow) ? $policy_eyebrow : 'Legal'); ?>
          </span>
        </div>
        <h1 id="ins-pol-page-title" class="ins-pol-title"><?php echo $h($page_title); ?></h1>
        <?php if ($subhead_text !== ''): ?>
          <p class="ins-pol-updated"><?php echo $h($subhead_text); ?></p>
        <?php endif; ?>
      </div>

      <div class="ins-pol-body">
        <?php if ($intro_html !== ''): ?>
          <div class="ins-pol-intro">
            <?php echo $intro_html; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($sections)): ?>
          <?php foreach ($sections as $sec): ?>
            <section id="<?php echo $h($sec['id']); ?>" class="ins-pol-sec">
              <h2 class="ins-pol-sec-title"><?php echo $sec['h2_inner']; ?></h2>
              <?php if ($sec['body'] !== ''): ?>
                <div class="ins-pol-prose">
                  <?php echo $sec['body']; ?>
                </div>
              <?php endif; ?>
            </section>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>
