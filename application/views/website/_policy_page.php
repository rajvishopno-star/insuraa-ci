<?php
/**
 * Shared Home-themed Policy Layout View
 *
 * Expected variables:
 *   $policy_slug     string  Active route slug ('privacy-policy', etc.)
 *   $policy_eyebrow  string  Hero eyebrow label
 *   $policy_title_a  string  Main title prefix
 *   $policy_title_b  string  Bold brand-accent suffix
 *   $policy_subtitle string  Short UI lead description (does not alter policy text)
 *   $policy_badge    string  Summary card badge text
 *   $policy_icon     string  Inner SVG elements (24x24 viewBox)
 *   $policy_facts    array   3 concise UI bullet facts for the hero summary card
 *   $policy_html     string  Raw HTML from $policy[...] DB column or exact fallback HTML
 */
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$raw_html = trim((string) ($policy_html ?? ''));

$last_updated = '';
$plain_intro  = strip_tags(str_replace(['<p', '<br', '<div', '</p>'], ["\n<p", "\n<br", "\n<div", "\n</p>"], $raw_html));
if (preg_match('/Last\s+Updated\s*:\s*([^\r\n]+)/i', $plain_intro, $lu_match)) {
    $cleaned_lu = trim(html_entity_decode($lu_match[1], ENT_QUOTES, 'UTF-8'));
    $last_updated = trim($cleaned_lu, " \t\n\r\0\x0B\xc2\xa0");
}

/* Split verbatim policy HTML on <h2> boundaries to frame sections cleanly without altering copy */
$parts      = preg_split('/(<h2\b[^>]*>.*?<\/h2>)/si', $raw_html, -1, PREG_SPLIT_DELIM_CAPTURE);
$intro_html = '';
$sections   = [];

if (is_array($parts) && count($parts) > 1) {
    $intro_html = trim((string) $parts[0]);
    for ($idx = 1; $idx < count($parts); $idx += 2) {
        $h2_raw       = (string) $parts[$idx];
        $body_raw     = isset($parts[$idx + 1]) ? trim((string) $parts[$idx + 1]) : '';
        $h2_inner     = preg_replace('/^<h2\b[^>]*>|<\/h2>$/si', '', $h2_raw);
        $heading_text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($h2_inner), ENT_QUOTES, 'UTF-8')));
        $clean_label  = trim((string) preg_replace('/^\d+\.\s*/', '', $heading_text));
        $sec_num      = count($sections) + 1;

        $sections[] = [
            'id'       => 'policy-section-' . $sec_num,
            'num'      => str_pad((string) $sec_num, 2, '0', STR_PAD_LEFT),
            'title'    => $heading_text,
            'label'    => $clean_label !== '' ? $clean_label : $heading_text,
            'h2_inner' => $h2_inner,
            'body'     => $body_raw,
        ];
    }
}

$policy_nav_items = [
    [
        'slug'  => 'privacy-policy',
        'title' => 'Privacy Policy',
        'url'   => base_url('privacy-policy'),
    ],
    [
        'slug'  => 'terms-conditions',
        'title' => 'Terms & Conditions',
        'url'   => base_url('terms-conditions'),
    ],
    [
        'slug'  => 'refund-cancellation-policy',
        'title' => 'Refund & Cancellation Policy',
        'url'   => base_url('refund-cancellation-policy'),
    ],
    [
        'slug'  => 'data-security-policy',
        'title' => 'Data Security Policy',
        'url'   => base_url('data-security-policy'),
    ],
];

$arrow_svg = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$section_count_label = count($sections) > 0 ? count($sections) . ' Sections' : 'Overview';
$status_label = $last_updated !== '' ? $last_updated : 'Active';
?>

<style>
  /* ==========================================================================
     Insuraa Legal & Policy Pages (Home Page Theme Tokens & 65px Cadence)
     ========================================================================== */
  .ins-pol {
    --pol-ink: #0f1424;
    --pol-ink-2: #344054;
    --pol-muted: #5b6478;
    --pol-line: #e4e7ec;
    --pol-line-soft: #f2f4f7;
    --pol-sand: #f6f5f0;
    --pol-sand-line: #e6e3d9;
    --pol-brand: var(--primary-color, #2b439b);
    --pol-brand-hover: var(--primary-hover, #21347a);
    --pol-brand-50: #eef2fb;
    --pol-brand-100: #dbe2f6;
    --pol-mint: var(--secondary-color, #18cb96);
    --pol-mint-50: #e8fbf5;
    --pol-mint-ink: #0b7a5a;
    --pol-navy: #0b1240;
    --pol-radius: 24px;
    --pol-shadow: 0 1px 2px rgba(16, 24, 40, 0.04), 0 14px 36px -14px rgba(16, 24, 40, 0.12);
    color: var(--pol-ink-2);
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 16px;
    line-height: 1.65;
    background-color: #ffffff;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-pol *,
  .ins-pol *::before,
  .ins-pol *::after {
    box-sizing: border-box;
  }

  .ins-pol-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-pol-container {
      padding: 0 32px;
    }
  }

  /* ===== Hero Banner ===== */
  .ins-pol-hero {
    position: relative;
    padding: 136px 0 56px;
    background:
      radial-gradient(48% 58% at 100% 0%, rgba(43, 67, 155, 0.09), transparent 72%),
      radial-gradient(42% 52% at 0% 100%, rgba(24, 203, 150, 0.08), transparent 72%),
      linear-gradient(180deg, var(--pol-sand) 0%, #ffffff 100%);
    border-bottom: 1px solid var(--pol-sand-line);
  }

  @media (min-width: 1024px) {
    .ins-pol-hero {
      padding: 156px 0 65px;
    }
  }

  .ins-pol-hero-grid {
    display: grid;
    gap: 28px;
    align-items: center;
  }

  @media (min-width: 960px) {
    .ins-pol-hero-grid {
      grid-template-columns: minmax(0, 1.25fr) minmax(0, 0.75fr);
      gap: 44px;
    }
  }

  .ins-pol-crumb {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 5px 12px;
    border-radius: 999px;
    background-color: #ffffff;
    border: 1px solid var(--pol-sand-line);
    font-size: 12px;
    font-weight: 600;
    color: var(--pol-muted);
    margin-bottom: 18px;
  }

  .ins-pol-crumb a {
    color: var(--pol-ink-2) !important;
    text-decoration: none !important;
  }

  .ins-pol-crumb a:hover {
    color: var(--pol-brand) !important;
  }

  .ins-pol-crumb span[aria-hidden="true"] {
    color: var(--pol-muted);
    opacity: 0.6;
  }

  .ins-pol-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 12px;
    color: var(--pol-brand);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }

  .ins-pol-eyebrow::before {
    content: "";
    width: 18px;
    height: 1.5px;
    background-color: var(--pol-brand);
  }

  .ins-pol-title {
    margin: 0;
    color: var(--pol-ink);
    font-weight: 800;
    font-size: clamp(32px, 4.3vw, 48px);
    line-height: 1.08;
    letter-spacing: -0.03em;
  }

  .ins-pol-title b {
    font-weight: 800;
    color: var(--pol-brand);
  }

  .ins-pol-subtitle {
    margin: 16px 0 0;
    max-width: 56ch;
    color: var(--pol-muted);
    font-size: 16.5px;
    line-height: 1.65;
  }

  .ins-pol-actions {
    margin-top: 24px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: center;
  }

  .ins-pol-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    height: 46px;
    padding: 0 20px;
    border-radius: 999px;
    border: 1px solid transparent;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none !important;
    transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease, color 0.2s ease;
  }

  .ins-pol-btn--primary {
    background-color: var(--pol-brand);
    color: #ffffff !important;
  }

  .ins-pol-btn--primary:hover {
    background-color: var(--pol-brand-hover);
    transform: translateY(-1px);
  }

  .ins-pol-btn--ghost {
    background-color: #ffffff;
    border-color: var(--pol-line);
    color: var(--pol-ink) !important;
  }

  .ins-pol-btn--ghost:hover {
    border-color: var(--pol-brand-100);
    background-color: var(--pol-brand-50);
    color: var(--pol-brand) !important;
  }

  /* Hero Overview Card (Home Style Framed Tile) */
  .ins-pol-hero-card {
    position: relative;
    padding: 22px;
    border-radius: 24px;
    border: 1px solid var(--pol-sand-line);
    background-color: #ffffff;
    box-shadow: var(--pol-shadow);
  }

  .ins-pol-hc-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--pol-line-soft);
  }

  .ins-pol-hc-id {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
  }

  .ins-pol-hc-ico {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background-color: var(--pol-brand-50);
    color: var(--pol-brand);
    display: grid;
    place-items: center;
    flex: none;
  }

  .ins-pol-hc-id strong {
    display: block;
    font-size: 14.5px;
    font-weight: 800;
    color: var(--pol-ink);
    line-height: 1.25;
  }

  .ins-pol-hc-id span {
    display: block;
    font-size: 12px;
    color: var(--pol-muted);
  }

  .ins-pol-pill-mint {
    padding: 4px 10px;
    border-radius: 999px;
    background-color: var(--pol-mint-50);
    color: var(--pol-mint-ink);
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
  }

  .ins-pol-hc-meta {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-top: 14px;
  }

  .ins-pol-hc-stat {
    padding: 10px 12px;
    border-radius: 12px;
    background-color: var(--pol-sand);
    border: 1px solid var(--pol-sand-line);
  }

  .ins-pol-hc-stat small {
    display: block;
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--pol-muted);
  }

  .ins-pol-hc-stat strong {
    display: block;
    margin-top: 2px;
    font-size: 13.5px;
    font-weight: 800;
    color: var(--pol-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .ins-pol-hc-facts {
    margin: 14px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 7px;
  }

  .ins-pol-hc-facts li {
    position: relative;
    padding-left: 22px;
    font-size: 13px;
    font-weight: 600;
    color: var(--pol-ink-2);
  }

  .ins-pol-hc-facts li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 3px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: var(--pol-mint-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b7a5a' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center / 9px no-repeat;
  }

  /* ===== Main Policy Reading Workspace ===== */
  .ins-pol-workspace {
    padding: 65px 0;
    background-color: #ffffff;
  }

  .ins-pol-layout {
    display: grid;
    gap: 28px;
    align-items: start;
  }

  @media (min-width: 960px) {
    .ins-pol-layout {
      grid-template-columns: 300px minmax(0, 1fr);
      gap: 36px;
    }
  }

  /* Left Sticky Navigation Column */
  .ins-pol-aside {
    display: grid;
    gap: 16px;
  }

  @media (min-width: 960px) {
    .ins-pol-aside {
      position: sticky;
      top: 96px;
    }
  }

  .ins-pol-toc-card {
    padding: 20px;
    border-radius: 20px;
    background-color: var(--pol-sand);
    border: 1px solid var(--pol-sand-line);
  }

  .ins-pol-aside-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
  }

  .ins-pol-aside-title {
    margin: 0;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--pol-brand);
  }

  .ins-pol-progress-pct {
    font-size: 11.5px;
    font-weight: 800;
    color: var(--pol-muted);
  }

  .ins-pol-progress-track {
    height: 4px;
    border-radius: 999px;
    background-color: rgba(43, 67, 155, 0.12);
    overflow: hidden;
    margin-bottom: 14px;
  }

  .ins-pol-progress-fill {
    height: 100%;
    width: 0%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--pol-brand), var(--pol-mint));
    transition: width 0.16s ease-out;
  }

  .ins-pol-toc-list {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 4px;
  }

  .ins-pol-toc-link {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 8px 10px;
    border-radius: 10px;
    color: var(--pol-ink-2) !important;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.38;
    text-decoration: none !important;
    border: 1px solid transparent;
    transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
  }

  .ins-pol-toc-link:hover {
    background-color: #ffffff;
    border-color: var(--pol-sand-line);
    color: var(--pol-brand) !important;
  }

  .ins-pol-toc-link.is-active {
    background-color: #ffffff;
    border-color: var(--pol-brand-100);
    color: var(--pol-brand) !important;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(43, 67, 155, 0.07);
  }

  .ins-pol-toc-num {
    flex: none;
    font-size: 11px;
    font-weight: 800;
    color: var(--pol-brand);
    background-color: var(--pol-brand-50);
    padding: 2px 6px;
    border-radius: 6px;
    margin-top: 1px;
  }

  .ins-pol-toc-link.is-active .ins-pol-toc-num {
    background-color: var(--pol-brand);
    color: #ffffff;
  }

  .ins-pol-links-card {
    padding: 18px 20px;
    border-radius: 20px;
    border: 1px solid var(--pol-line);
    background-color: #ffffff;
  }

  .ins-pol-rel-list {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 6px;
  }

  .ins-pol-rel-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 600;
    color: var(--pol-ink-2) !important;
    text-decoration: none !important;
    background-color: #fafbfc;
    border: 1px solid var(--pol-line-soft);
    transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
  }

  .ins-pol-rel-link:hover {
    background-color: var(--pol-brand-50);
    border-color: var(--pol-brand-100);
    color: var(--pol-brand) !important;
  }

  .ins-pol-rel-link.is-current {
    background-color: var(--pol-brand-50);
    border-color: var(--pol-brand-100);
    color: var(--pol-brand) !important;
    font-weight: 700;
  }

  .ins-pol-help-card {
    padding: 20px;
    border-radius: 20px;
    background:
      radial-gradient(65% 70% at 95% 0%, rgba(43, 67, 155, 0.55), transparent 72%),
      var(--pol-navy);
    color: #ffffff;
  }

  .ins-pol-help-card strong {
    display: block;
    font-size: 15.5px;
    font-weight: 800;
    color: #ffffff;
  }

  .ins-pol-help-card p {
    margin: 6px 0 14px;
    font-size: 13px;
    line-height: 1.55;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-pol-help-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    width: 100%;
    height: 38px;
    border-radius: 999px;
    background-color: var(--pol-mint);
    color: var(--pol-navy) !important;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none !important;
    transition: transform 0.18s ease, opacity 0.18s ease;
  }

  .ins-pol-help-btn:hover {
    transform: translateY(-1px);
    opacity: 0.94;
  }

  /* Main Policy Document Column */
  .ins-pol-doc {
    min-width: 0;
    display: grid;
    gap: 18px;
  }

  .ins-pol-intro-card {
    padding: 22px 24px;
    border-radius: 20px;
    background-color: var(--pol-sand);
    border: 1px solid var(--pol-sand-line);
  }

  .ins-pol-sec-card {
    scroll-margin-top: 96px;
    padding: 24px;
    border-radius: 20px;
    border: 1px solid var(--pol-line);
    background-color: #ffffff;
    box-shadow: 0 2px 8px rgba(15, 20, 36, 0.02);
    transition: border-color 0.22s ease, box-shadow 0.22s ease;
  }

  @media (min-width: 640px) {
    .ins-pol-intro-card {
      padding: 24px 28px;
    }

    .ins-pol-sec-card {
      padding: 26px 30px;
    }
  }

  .ins-pol-sec-card:hover,
  .ins-pol-sec-card:target {
    border-color: var(--pol-brand-100);
    box-shadow: 0 14px 32px -22px rgba(43, 67, 155, 0.25);
  }

  .ins-pol-sec-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 14px;
    margin-bottom: 16px;
    border-bottom: 1px solid var(--pol-line-soft);
  }

  .ins-pol-sec-title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
  }

  .ins-pol-sec-num {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background-color: var(--pol-brand-50);
    color: var(--pol-brand);
    font-size: 13px;
    font-weight: 800;
    display: grid;
    place-items: center;
    flex: none;
  }

  .ins-pol-sec-title {
    margin: 0 !important;
    font-family: inherit !important;
    font-size: 19px !important;
    font-weight: 800 !important;
    line-height: 1.3 !important;
    letter-spacing: -0.015em;
    color: var(--pol-ink) !important;
  }

  .ins-pol-anchor-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid var(--pol-line-soft);
    background-color: #fafbfc;
    color: var(--pol-muted);
    font-size: 13px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: none;
    cursor: pointer;
    transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
  }

  .ins-pol-anchor-btn:hover {
    background-color: var(--pol-brand-50);
    border-color: var(--pol-brand-100);
    color: var(--pol-brand);
  }

  .ins-pol-anchor-btn.is-copied {
    background-color: var(--pol-mint-50);
    border-color: var(--pol-mint);
    color: var(--pol-mint-ink);
    width: auto;
    padding: 0 10px;
    font-size: 11px;
  }

  /* Normalized Prose Typography (overrides DB editor inline fonts/margins cleanly) */
  .ins-pol-prose,
  .ins-pol-prose p,
  .ins-pol-prose li,
  .ins-pol-prose div {
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif) !important;
    color: var(--pol-ink-2) !important;
    font-size: 15.5px !important;
    line-height: 1.72 !important;
  }

  .ins-pol-prose p,
  .ins-pol-prose ul,
  .ins-pol-prose ol,
  .ins-pol-prose h3,
  .ins-pol-prose h4 {
    margin-left: 0 !important;
    margin-right: 0 !important;
  }

  .ins-pol-prose p {
    margin-top: 0 !important;
    margin-bottom: 12px !important;
  }

  .ins-pol-prose p:last-child,
  .ins-pol-prose ul:last-child,
  .ins-pol-prose ol:last-child {
    margin-bottom: 0 !important;
  }

  .ins-pol-prose strong,
  .ins-pol-prose b,
  .ins-pol-prose span[style*="bolder"],
  .ins-pol-prose span[style*="bold"] {
    color: var(--pol-ink) !important;
    font-weight: 700 !important;
  }

  .ins-pol-prose ul,
  .ins-pol-prose ol {
    margin-top: 8px !important;
    margin-bottom: 14px !important;
    padding-left: 0 !important;
    list-style: none !important;
    display: grid;
    gap: 8px;
  }

  .ins-pol-prose ul li,
  .ins-pol-prose ol li {
    position: relative;
    padding: 9px 14px 9px 36px !important;
    border-radius: 12px;
    background-color: #f9fafb;
    border: 1px solid var(--pol-line-soft);
    margin: 0 !important;
  }

  .ins-pol-prose ul li::before {
    content: "";
    position: absolute;
    left: 14px;
    top: 17px;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--pol-brand), var(--pol-mint));
  }

  .ins-pol-prose ol {
    counter-reset: pol-ol;
  }

  .ins-pol-prose ol li {
    counter-increment: pol-ol;
  }

  .ins-pol-prose ol li::before {
    content: counter(pol-ol);
    position: absolute;
    left: 11px;
    top: 11px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background-color: var(--pol-brand-50);
    color: var(--pol-brand);
    font-size: 11px;
    font-weight: 800;
    display: grid;
    place-items: center;
  }

  .ins-pol-prose a {
    color: var(--pol-brand) !important;
    font-weight: 700;
    text-decoration: underline;
    text-underline-offset: 3px;
    text-decoration-color: rgba(43, 67, 155, 0.35);
    transition: color 0.16s ease, text-decoration-color 0.16s ease;
  }

  .ins-pol-prose a:hover {
    color: var(--pol-brand-hover) !important;
    text-decoration-color: var(--pol-brand);
  }

  .ins-pol-prose h2 {
    margin: 0 0 12px !important;
    font-family: inherit !important;
    font-size: 20px !important;
    font-weight: 800 !important;
    color: var(--pol-ink) !important;
  }

  .ins-pol-prose h3,
  .ins-pol-prose h4 {
    margin: 18px 0 8px !important;
    font-family: inherit !important;
    font-size: 16.5px !important;
    font-weight: 800 !important;
    color: var(--pol-ink) !important;
  }

  .ins-pol-prose table {
    width: 100%;
    border-collapse: collapse;
    margin: 14px 0;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--pol-line);
  }

  .ins-pol-prose th,
  .ins-pol-prose td {
    padding: 10px 14px;
    border-bottom: 1px solid var(--pol-line-soft);
    text-align: left;
    font-size: 14px !important;
  }

  .ins-pol-prose th {
    background-color: var(--pol-sand);
    color: var(--pol-ink) !important;
    font-weight: 700;
  }

  /* Match Home Page 65px footer cadence cleanly */
  .ins-pol ~ .ins-prefooter-outer {
    padding-top: 0;
    padding-bottom: 65px;
  }

  .ins-pol ~ .ins-footer-outer {
    padding-top: 0;
  }

  @media print {
    .ins-pol-aside,
    .ins-pol-actions,
    .ins-pol-anchor-btn,
    header,
    footer,
    .ins-faq-section,
    .ins-prefooter-outer {
      display: none !important;
    }

    .ins-pol-hero {
      padding: 24px 0 !important;
      background: #ffffff !important;
    }

    .ins-pol-workspace {
      padding: 20px 0 !important;
    }

    .ins-pol-sec-card,
    .ins-pol-intro-card,
    .ins-pol-hero-card {
      box-shadow: none !important;
      break-inside: avoid;
    }
  }
</style>

<main id="main-content" class="ins-pol">
  <!-- ===== 1. Home-Themed Legal Page Hero ===== -->
  <section class="ins-pol-hero" aria-labelledby="ins-pol-page-title">
    <div class="ins-pol-container">
      <div class="ins-pol-hero-grid">
        <div>
          <nav class="ins-pol-crumb" aria-label="Breadcrumb">
            <a href="<?php echo base_url(); ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span>Legal &amp; Trust</span>
            <span aria-hidden="true">/</span>
            <span style="color:var(--pol-brand);"><?php echo $h(trim($policy_title_a . ' ' . $policy_title_b)); ?></span>
          </nav>

          <p class="ins-pol-eyebrow"><?php echo $h($policy_eyebrow); ?></p>
          <h1 id="ins-pol-page-title" class="ins-pol-title">
            <?php echo $h($policy_title_a); ?> <b><?php echo $h($policy_title_b); ?></b>
          </h1>
          <p class="ins-pol-subtitle"><?php echo $h($policy_subtitle); ?></p>

          <div class="ins-pol-actions">
            <a class="ins-pol-btn ins-pol-btn--primary" href="<?php echo base_url('contact-us'); ?>">
              <span>Contact Support</span>
              <?php echo $arrow_svg; ?>
            </a>
            <button type="button" class="ins-pol-btn ins-pol-btn--ghost" onclick="window.print()">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>
              </svg>
              <span>Print Policy</span>
            </button>
          </div>
        </div>

        <aside class="ins-pol-hero-card" aria-label="Policy summary">
          <div class="ins-pol-hc-top">
            <div class="ins-pol-hc-id">
              <span class="ins-pol-hc-ico" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <?php echo $policy_icon; ?>
                </svg>
              </span>
              <div>
                <strong><?php echo $h(trim($policy_title_a . ' ' . $policy_title_b)); ?></strong>
                <span>Insuraa · Digitalks Techno LLP</span>
              </div>
            </div>
            <span class="ins-pol-pill-mint"><?php echo $h($policy_badge); ?></span>
          </div>

          <div class="ins-pol-hc-meta">
            <div class="ins-pol-hc-stat">
              <small>Updated</small>
              <strong><?php echo $h($status_label); ?></strong>
            </div>
            <div class="ins-pol-hc-stat">
              <small>Structure</small>
              <strong><?php echo $h($section_count_label); ?></strong>
            </div>
          </div>

          <?php if (!empty($policy_facts) && is_array($policy_facts)): ?>
            <ul class="ins-pol-hc-facts">
              <?php foreach ($policy_facts as $fact): ?>
                <li><?php echo $h($fact); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </aside>
      </div>
    </div>
  </section>

  <!-- ===== 2. Policy Document Workspace ===== -->
  <section class="ins-pol-workspace" aria-label="<?php echo $h(trim($policy_title_a . ' ' . $policy_title_b)); ?> document">
    <div class="ins-pol-container">
      <div class="ins-pol-layout">
        <!-- Sticky Navigation Sidebar -->
        <aside class="ins-pol-aside" aria-label="Policy navigation">
          <?php if (!empty($sections)): ?>
            <div class="ins-pol-toc-card">
              <div class="ins-pol-aside-head">
                <h2 class="ins-pol-aside-title">On this page</h2>
                <span class="ins-pol-progress-pct" id="insPolProgressPct">0%</span>
              </div>
              <div class="ins-pol-progress-track" aria-hidden="true">
                <div class="ins-pol-progress-fill" id="insPolProgressFill"></div>
              </div>
              <ul class="ins-pol-toc-list">
                <?php foreach ($sections as $idx => $sec): ?>
                  <li>
                    <a href="#<?php echo $h($sec['id']); ?>" class="ins-pol-toc-link <?php echo $idx === 0 ? 'is-active' : ''; ?>" data-target="<?php echo $h($sec['id']); ?>">
                      <span class="ins-pol-toc-num"><?php echo $h($sec['num']); ?></span>
                      <span><?php echo $h($sec['label']); ?></span>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <div class="ins-pol-links-card">
            <h2 class="ins-pol-aside-title">Legal Center</h2>
            <ul class="ins-pol-rel-list">
              <?php foreach ($policy_nav_items as $nav):
                $is_current = ($policy_slug === $nav['slug']);
              ?>
                <li>
                  <a href="<?php echo $nav['url']; ?>" class="ins-pol-rel-link <?php echo $is_current ? 'is-current' : ''; ?>" <?php echo $is_current ? 'aria-current="page"' : ''; ?>>
                    <span><?php echo $h($nav['title']); ?></span>
                    <?php echo $arrow_svg; ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="ins-pol-help-card">
            <strong>Questions about this policy?</strong>
            <p>Our team responds quickly to privacy, billing, security, and compliance requests.</p>
            <a href="mailto:support@insuraa.in" class="ins-pol-help-btn">
              <span>Email support@insuraa.in</span>
            </a>
          </div>
        </aside>

        <!-- Full Policy Document Body (Content Unchanged) -->
        <div class="ins-pol-doc" id="insPolDocument">
          <?php if (!empty($sections)): ?>
            <?php if ($intro_html !== ''): ?>
              <div class="ins-pol-intro-card ins-pol-prose">
                <?php echo $intro_html; ?>
              </div>
            <?php endif; ?>

            <?php foreach ($sections as $sec): ?>
              <article id="<?php echo $h($sec['id']); ?>" class="ins-pol-sec-card">
                <div class="ins-pol-sec-head">
                  <div class="ins-pol-sec-title-wrap">
                    <span class="ins-pol-sec-num" aria-hidden="true"><?php echo $h($sec['num']); ?></span>
                    <h2 class="ins-pol-sec-title"><?php echo $sec['h2_inner']; ?></h2>
                  </div>
                  <button type="button" class="ins-pol-anchor-btn" data-copy-anchor="#<?php echo $h($sec['id']); ?>" aria-label="<?php echo $h('Copy link to ' . $sec['title']); ?>" title="Copy section link">#</button>
                </div>
                <?php if ($sec['body'] !== ''): ?>
                  <div class="ins-pol-prose">
                    <?php echo $sec['body']; ?>
                  </div>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          <?php else: ?>
            <article class="ins-pol-sec-card ins-pol-prose">
              <?php echo $raw_html; ?>
            </article>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
  (function () {
    var doc = document.getElementById('insPolDocument');
    var fill = document.getElementById('insPolProgressFill');
    var pctEl = document.getElementById('insPolProgressPct');
    var tocLinks = Array.prototype.slice.call(document.querySelectorAll('.ins-pol-toc-link'));
    var secCards = Array.prototype.slice.call(document.querySelectorAll('.ins-pol-sec-card[id]'));

    function updateProgressAndActive() {
      if (doc && fill && pctEl) {
        var rect = doc.getBoundingClientRect();
        var viewportH = window.innerHeight || document.documentElement.clientHeight;
        var total = Math.max(1, doc.offsetHeight - viewportH * 0.45);
        var scrolled = Math.min(Math.max(0, -rect.top + viewportH * 0.2), total);
        var pct = Math.round((scrolled / total) * 100);
        fill.style.width = pct + '%';
        pctEl.textContent = pct + '%';
      }

      if (secCards.length && tocLinks.length) {
        var currentId = secCards[0].id;
        for (var i = 0; i < secCards.length; i++) {
          if (secCards[i].getBoundingClientRect().top <= 160) {
            currentId = secCards[i].id;
          }
        }
        tocLinks.forEach(function (link) {
          link.classList.toggle('is-active', link.getAttribute('data-target') === currentId);
        });
      }
    }

    window.addEventListener('scroll', updateProgressAndActive, { passive: true });
    window.addEventListener('resize', updateProgressAndActive, { passive: true });
    updateProgressAndActive();

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-copy-anchor]');
      if (!btn) return;
      var hash = btn.getAttribute('data-copy-anchor');
      var targetUrl = window.location.origin + window.location.pathname + hash;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(targetUrl).catch(function () {});
      }
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', hash);
      }
      var originalText = '#';
      btn.classList.add('is-copied');
      btn.textContent = 'Copied';
      setTimeout(function () {
        btn.classList.remove('is-copied');
        btn.textContent = originalText;
      }, 1500);
    });
  })();
</script>
