<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$blog = isset($blog) && is_array($blog) ? $blog : [];
$related_blogs = isset($related_blogs) && is_array($related_blogs) ? $related_blogs : [];

$raw_content = (string) ($blog['content'] ?? '');

// Clean CKEditor whitespace artifacts and auto-assign heading anchors for TOC
$clean_html = $raw_content;
// Collapse spacer paragraphs (<p>&nbsp;</p>, <p><br></p>)
$clean_html = preg_replace('~<p\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</p>~i', '', $clean_html);
// Clean stray <br> and &nbsp; inside headings first (never split headings into <p>)
$clean_html = preg_replace_callback('~<(h[1-4])\b([^>]*)>(.*?)</\1>~is', function ($hm) {
    $inner = preg_replace('~(?:<br\s*/?>|&nbsp;|\s)+~i', ' ', $hm[3]);
    return '<' . $hm[1] . $hm[2] . '>' . trim($inner) . '</' . $hm[1] . '>';
}, $clean_html);
// Split double <br> line breaks ONLY inside <p> blocks
$clean_html = preg_replace_callback('~<p\b([^>]*)>(.*?)</p>~is', function ($pm) {
    $inner = preg_replace('~(?:<br\s*/?>\s*){2,}~i', '</p><p>', $pm[2]);
    return '<p' . $pm[1] . '>' . $inner . '</p>';
}, $clean_html);
// Clean stray leading/trailing <br> and &nbsp; inside paragraphs and list items
$clean_html = preg_replace('~<(p|li)\b([^>]*)>(?:\s|&nbsp;|<br\s*/?>)+~i', '<$1$2>', $clean_html);
$clean_html = preg_replace('~(?:\s|&nbsp;|<br\s*/?>)+</(p|li)>~i', '</$1>', $clean_html);
// Strip empty paragraphs created after splitting
$clean_html = preg_replace('~<p\b[^>]*>(?:\s|&nbsp;|<br\s*/?>)*</p>~i', '', $clean_html);

$toc_items = [];
$used_ids = [];
$processed_content = preg_replace_callback(
    '~<h2\b([^>]*)>(.*?)</h2>~is',
    function ($m) use (&$toc_items, &$used_ids) {
        $attrs = $m[1];
        $inner = trim(preg_replace('~\s+~', ' ', str_replace('&nbsp;', ' ', $m[2])));
        $plain = trim(html_entity_decode(strip_tags($inner), ENT_QUOTES, 'UTF-8'));
        if ($plain === '') {
            return '';
        }
        if (preg_match('~\bid=["\']([^"\']+)["\']~i', $attrs, $im)) {
            $id = $im[1];
        } else {
            $slug = strtolower(trim(preg_replace('~[^a-z0-9]+~i', '-', $plain), '-'));
            if ($slug === '') {
                $slug = 'section';
            }
            $base = $slug;
            $n = 2;
            while (isset($used_ids[$slug])) {
                $slug = $base . '-' . $n++;
            }
            $id = $slug;
            $attrs .= ' id="' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '"';
        }
        $used_ids[$id] = true;
        $toc_items[] = ['id' => $id, 'title' => $plain];
        return '<h2' . $attrs . '>' . $inner . '</h2>';
    },
    $clean_html
);

$word_count = str_word_count(trim(strip_tags($raw_content)));
$read_mins = max(3, (int) ceil(($word_count ?: 540) / 180));

$author_name = trim((string) ($blog['author'] ?? 'Insuraa Team'));
$author_initial = strtoupper(substr($author_name !== '' ? $author_name : 'I', 0, 1));
$category_name = trim((string) ($blog['category'] ?? 'Blog'));
$article_url = base_url('blog/' . ($blog['slug'] ?? ''));
$article_title_enc = urlencode((string) ($blog['title'] ?? ''));
$article_url_enc = urlencode($article_url);
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
?>

<style>
  /* ==========================================================================
     Insuraa Blog Detail Page — IndiSell Article Architecture (Insuraa Font Kept)
     Strictly preserves global --font-sans (Manrope) and site chrome.
     ========================================================================== */
  .ins-bd {
    --bd-ink: #0f1424;
    --bd-ink-2: #344054;
    --bd-muted: #667085;
    --bd-muted-2: #6b7589;
    --bd-sand: #f6f5f0;
    --bd-sand-line: #e6e3d9;
    --bd-line: #e4e7ec;
    --bd-navy: #0b1240;
    --bd-brand: var(--primary-color, #2b439b);
    --bd-brand-hover: var(--primary-hover, #21347a);
    --bd-brand-50: #eef2fb;
    --bd-mint: var(--secondary-color, #18cb96);
    background-color: #ffffff;
    color: var(--bd-ink-2);
    font-family: var(--font-sans, inherit);
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-bd *,
  .ins-bd *::before,
  .ins-bd *::after {
    box-sizing: border-box;
  }

  .ins-bd a {
    text-transform: none;
  }

  .ins-bd-wrap {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-bd-wrap {
      padding: 0 32px;
    }
  }

  /* ===== 1. Hero Header Band (IndiSell brand-mesh) ===== */
  .ins-bd-hero {
    position: relative;
    overflow: hidden;
    padding: 132px 0 48px;
    border-bottom: 1px solid var(--bd-sand-line);
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, var(--bd-sand) 0%, #ffffff 100%);
  }

  @media (min-width: 640px) {
    .ins-bd-hero {
      padding: 156px 0 65px;
    }
  }

  .ins-bd-hero-inner {
    max-width: 768px;
    margin: 0 auto;
  }

  .ins-bd-crumbs {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--bd-muted);
  }

  .ins-bd-crumb-home {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 9999px;
    border: 1px solid var(--bd-sand-line);
    background-color: #ffffff;
    color: var(--bd-ink-2) !important;
    text-decoration: none !important;
    transition: border-color 0.16s ease, color 0.16s ease;
  }

  .ins-bd-crumb-home:hover {
    border-color: var(--bd-ink);
    color: var(--bd-ink) !important;
  }

  .ins-bd-crumb-cat {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 9999px;
    background-color: var(--bd-brand-50);
    color: var(--bd-brand) !important;
    text-decoration: none !important;
    transition: background-color 0.16s ease;
  }

  .ins-bd-crumb-cat:hover {
    background-color: #dde5fa;
  }

  .ins-bd .ins-bd-title {
    margin: 0;
    font-family: inherit;
    font-size: 32px;
    font-weight: 500;
    line-height: 1.06;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: var(--bd-ink);
  }

  @media (min-width: 640px) {
    .ins-bd .ins-bd-title {
      font-size: 46px;
    }
  }

  .ins-bd-excerpt {
    margin: 16px 0 0;
    font-size: 16px;
    line-height: 1.625;
    color: var(--bd-muted);
  }

  @media (min-width: 640px) {
    .ins-bd-excerpt {
      font-size: 17.5px;
    }
  }

  .ins-bd-byline {
    margin: 20px 0 0;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 12px;
    font-size: 13px;
    font-weight: 600;
    color: var(--bd-muted);
  }

  .ins-bd-author-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--bd-ink-2);
  }

  .ins-bd-avatar {
    display: grid;
    place-items: center;
    width: 24px;
    height: 24px;
    border-radius: 9999px;
    background-color: var(--bd-brand);
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    flex: none;
  }

  /* ===== 2. Article Body + Sticky Sidebar Section ===== */
  .ins-bd-main-sec {
    padding: 48px 0;
  }

  @media (min-width: 640px) {
    .ins-bd-main-sec {
      padding: 65px 0;
    }
  }

  .ins-bd-layout {
    max-width: 1024px;
    margin: 0 auto;
    display: grid;
    gap: 40px;
  }

  @media (min-width: 1024px) {
    .ins-bd-layout {
      grid-template-columns: minmax(0, 1fr) 260px;
    }
  }

  .ins-bd-article {
    width: 100%;
    max-width: 768px;
    margin: 0 auto;
    min-width: 0;
  }

  /* Mobile Collapsible TOC */
  .ins-bd-toc-mobile {
    margin-bottom: 24px;
    border-radius: 20px;
    border: 1px solid var(--bd-sand-line);
    background-color: var(--bd-sand);
    padding: 12px 20px;
  }

  @media (min-width: 1024px) {
    .ins-bd-toc-mobile {
      display: none;
    }
  }

  .ins-bd-toc-mobile summary {
    cursor: pointer;
    list-style: none;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: var(--bd-muted-2);
  }

  .ins-bd-toc-mobile summary::-webkit-details-marker {
    display: none;
  }

  .ins-bd-toc-mobile ol {
    margin: 12px 0 0;
    padding: 0 0 8px;
    list-style: none;
    display: grid;
    gap: 8px;
  }

  .ins-bd-toc-mobile a {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--bd-ink) !important;
    text-decoration: none !important;
  }

  .ins-bd-toc-mobile a:hover {
    color: var(--bd-brand) !important;
  }

  .ins-bd-toc-num {
    margin-right: 8px;
    color: var(--bd-muted-2);
  }

  /* Dynamic Article Prose Styling (Exact IndiSell Hierarchy) */
  .ins-bd-prose {
    font-size: 16px;
    line-height: 1.75;
    color: var(--bd-ink-2);
    overflow-wrap: break-word;
  }

  .ins-bd-prose > :first-child {
    margin-top: 0 !important;
  }

  .ins-bd .ins-bd-prose p {
    margin: 16px 0 0;
    font-family: inherit;
    font-size: 16px;
    line-height: 1.75;
    color: var(--bd-ink-2);
  }

  .ins-bd .ins-bd-prose h2 {
    margin: 40px 0 0;
    scroll-margin-top: 108px;
    font-family: inherit;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.32;
    letter-spacing: -0.02em;
    color: var(--bd-ink);
  }

  .ins-bd .ins-bd-prose h2 strong,
  .ins-bd .ins-bd-prose h2 b {
    font-weight: 700;
    color: inherit;
  }

  .ins-bd .ins-bd-prose h3 {
    margin: 28px 0 0;
    scroll-margin-top: 108px;
    font-family: inherit;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.38;
    letter-spacing: -0.015em;
    color: var(--bd-ink);
  }

  .ins-bd .ins-bd-prose h3 strong,
  .ins-bd .ins-bd-prose h3 b {
    font-weight: 700;
    color: inherit;
  }

  .ins-bd .ins-bd-prose h4 {
    margin: 22px 0 0;
    font-family: inherit;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--bd-ink);
  }

  .ins-bd .ins-bd-prose ul {
    margin: 16px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 10px;
  }

  .ins-bd .ins-bd-prose ul li {
    position: relative;
    padding-left: 20px;
    font-size: 16px;
    line-height: 1.7;
    color: var(--bd-ink-2);
  }

  .ins-bd .ins-bd-prose ul li::before {
    content: "";
    position: absolute;
    left: 2px;
    top: 10px;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: var(--bd-brand);
  }

  .ins-bd .ins-bd-prose ol {
    margin: 16px 0 0;
    padding-left: 22px;
    display: grid;
    gap: 10px;
    font-size: 16px;
    line-height: 1.7;
    color: var(--bd-ink-2);
  }

  .ins-bd .ins-bd-prose strong,
  .ins-bd .ins-bd-prose b {
    color: var(--bd-ink);
    font-weight: 700;
  }

  .ins-bd .ins-bd-prose a {
    color: var(--bd-brand);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  .ins-bd .ins-bd-prose a:hover {
    color: var(--bd-brand-hover);
  }

  .ins-bd .ins-bd-prose blockquote {
    margin: 24px 0;
    padding: 18px 22px;
    border-radius: 16px;
    border: 1px solid var(--bd-sand-line);
    border-left: 4px solid var(--bd-brand);
    background-color: var(--bd-sand);
    color: var(--bd-ink);
    font-size: 15.5px;
    line-height: 1.65;
  }

  .ins-bd .ins-bd-prose hr {
    margin: 32px 0;
    border: 0;
    border-top: 1px solid var(--bd-sand-line);
  }

  .ins-bd .ins-bd-prose img {
    max-width: 100%;
    height: auto;
    border-radius: 16px;
    margin: 24px 0;
    display: block;
  }

  .ins-bd .ins-bd-prose table {
    width: 100%;
    margin: 24px 0;
    border-collapse: collapse;
    font-size: 15px;
  }

  .ins-bd .ins-bd-prose th,
  .ins-bd .ins-bd-prose td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--bd-sand-line);
    text-align: left;
  }

  /* Article Bottom Meta: Share + Back to Blog */
  .ins-bd-footer-bar {
    margin-top: 36px;
    padding-top: 24px;
    border-top: 1px solid var(--bd-sand-line);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .ins-bd-share {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .ins-bd-share-label {
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--bd-muted-2);
    margin-right: 4px;
  }

  .ins-bd-share a {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 9999px;
    border: 1px solid var(--bd-sand-line);
    background-color: #ffffff;
    color: var(--bd-ink-2) !important;
    font-size: 13px;
    text-decoration: none !important;
    transition: border-color 0.16s ease, background-color 0.16s ease, color 0.16s ease;
  }

  .ins-bd-share a:hover {
    border-color: var(--bd-ink);
    background-color: var(--bd-ink);
    color: #ffffff !important;
  }

  .ins-bd-back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--bd-ink) !important;
    text-decoration: none !important;
  }

  .ins-bd-back-link:hover {
    color: var(--bd-brand) !important;
  }

  /* Inline Navy CTA Box inside Article (Matches IndiSell bg-navy card) */
  .ins-bd-inline-cta {
    margin-top: 36px;
    padding: 28px 24px;
    border-radius: 24px;
    background-color: var(--bd-navy);
    color: #ffffff;
  }

  @media (min-width: 640px) {
    .ins-bd-inline-cta {
      padding: 32px 36px;
    }
  }

  .ins-bd-inline-eyebrow {
    display: block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.65);
  }

  .ins-bd .ins-bd-inline-title {
    margin: 12px 0 0;
    font-family: inherit;
    font-size: 24px;
    font-weight: 500;
    line-height: 1.15;
    letter-spacing: -0.03em;
    color: #ffffff;
  }

  @media (min-width: 640px) {
    .ins-bd .ins-bd-inline-title {
      font-size: 30px;
    }
  }

  .ins-bd-inline-actions {
    margin-top: 24px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }

  .ins-bd-btn-light {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 48px;
    padding: 0 24px;
    border-radius: 9999px;
    background-color: #ffffff;
    color: var(--bd-ink) !important;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    box-shadow: 0 12px 28px -14px rgba(0, 0, 0, 0.5);
    transition: transform 0.18s ease, background-color 0.18s ease;
  }

  .ins-bd-btn-light:hover {
    transform: translateY(-2px);
    background-color: var(--bd-mint);
    color: var(--bd-navy) !important;
  }

  .ins-bd-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 48px;
    padding: 0 24px;
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background-color: transparent;
    color: #ffffff !important;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    transition: transform 0.18s ease, border-color 0.18s ease;
  }

  .ins-bd-btn-outline:hover {
    border-color: #ffffff;
    transform: translateY(-2px);
  }

  /* Desktop Sticky Sidebar (Exact IndiSell 260px Sidebar Widgets) */
  .ins-bd-aside {
    display: none;
  }

  @media (min-width: 1024px) {
    .ins-bd-aside {
      display: block;
    }
  }

  .ins-bd-aside-sticky {
    position: sticky;
    top: 112px;
    display: grid;
    gap: 16px;
  }

  .ins-bd-widget {
    border-radius: 20px;
    border: 1px solid var(--bd-sand-line);
    background-color: #ffffff;
    padding: 20px;
  }

  .ins-bd-widget--sand {
    background-color: var(--bd-sand);
  }

  .ins-bd-widget-label {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--bd-muted-2);
  }

  .ins-bd-toc-list {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 8px;
  }

  .ins-bd-toc-list a {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    line-height: 1.38;
    color: var(--bd-ink-2) !important;
    text-decoration: none !important;
    transition: color 0.15s ease;
  }

  .ins-bd-toc-list a:hover {
    color: var(--bd-brand) !important;
  }

  .ins-bd-prod-links {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 600;
  }

  .ins-bd-prod-links a {
    color: var(--bd-ink) !important;
    text-decoration: none !important;
    transition: color 0.15s ease;
  }

  .ins-bd-prod-links a:hover {
    color: var(--bd-brand) !important;
  }

  /* ===== 3. Keep Reading / Related Posts (Uniform 65px Section) ===== */
  .ins-bd-keep-sec {
    padding: 48px 0;
    background-color: var(--bd-sand);
    border-top: 1px solid var(--bd-sand-line);
    border-bottom: 1px solid var(--bd-sand-line);
  }

  @media (min-width: 640px) {
    .ins-bd-keep-sec {
      padding: 65px 0;
    }
  }

  .ins-bd-keep {
    max-width: 1024px;
    margin: 0 auto;
  }

  .ins-bd-keep-head {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
  }

  .ins-bd-keep-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--bd-muted-2);
  }

  .ins-bd-keep-more {
    font-size: 13px;
    font-weight: 700;
    color: var(--bd-ink) !important;
    text-decoration: none !important;
  }

  .ins-bd-keep-more:hover {
    color: var(--bd-brand) !important;
  }

  .ins-bd-keep-grid {
    display: grid;
    grid-template-columns: 1fr;
    grid-auto-rows: 1fr;
    align-items: stretch;
    gap: 12px;
  }

  @media (min-width: 640px) {
    .ins-bd-keep-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  .ins-bd-keep-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 20px;
    border-radius: 20px;
    border: 1px solid var(--bd-sand-line);
    background-color: #ffffff;
    text-decoration: none !important;
    transition: transform 0.2s ease, border-color 0.2s ease;
  }

  .ins-bd-keep-card:hover {
    transform: translateY(-2px);
    border-color: var(--bd-ink);
  }

  .ins-bd-keep-cat {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--bd-brand);
  }

  .ins-bd-keep-title {
    margin-top: 8px;
    flex: 1;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.38;
    color: var(--bd-ink);
  }

  .ins-bd-keep-read {
    margin-top: 12px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    color: var(--bd-ink);
  }

  .ins-bd-keep-read svg {
    width: 14px;
    height: 14px;
    transition: transform 0.18s ease;
  }

  .ins-bd-keep-card:hover .ins-bd-keep-read svg {
    transform: translateX(3px);
  }

  /* Match Home Page 65px cadence into FAQ & Pre-Footer */
  .ins-bd ~ .ins-faq-section {
    padding: 48px 0 !important;
  }

  @media (min-width: 640px) {
    .ins-bd ~ .ins-faq-section {
      padding: 65px 0 !important;
    }
  }

  .ins-bd ~ .ins-prefooter-outer {
    padding: 0 12px 65px !important;
  }

  @media (min-width: 640px) {
    .ins-bd ~ .ins-prefooter-outer {
      padding: 0 16px 65px !important;
    }
  }

  .ins-bd ~ .ins-footer-outer {
    padding-top: 0 !important;
  }

  @media (prefers-reduced-motion: reduce) {
    .ins-bd *,
    .ins-bd *::before,
    .ins-bd *::after {
      transition: none !important;
      transform: none !important;
    }
  }
</style>

<main class="ins-bd" id="main-content">

  <!-- ===== 1. Article Hero Header Band (IndiSell brand-mesh) ===== -->
  <section class="ins-bd-hero" aria-labelledby="ins-bd-article-title">
    <div class="ins-bd-wrap">
      <div class="ins-bd-hero-inner">
        <nav class="ins-bd-crumbs" aria-label="Breadcrumb">
          <a class="ins-bd-crumb-home" href="<?php echo base_url('blog'); ?>">Blog</a>
          <span aria-hidden="true">/</span>
          <?php if ($category_name !== ''): ?>
            <a class="ins-bd-crumb-cat" href="<?php echo base_url('blog?category=' . urlencode($category_name)); ?>">
              <?php echo $h($category_name); ?>
            </a>
          <?php endif; ?>
        </nav>

        <h1 id="ins-bd-article-title" class="ins-bd-title"><?php echo $h($blog['title'] ?? ''); ?></h1>

        <?php if (!empty($blog['excerpt'])): ?>
          <p class="ins-bd-excerpt"><?php echo $h($blog['excerpt']); ?></p>
        <?php endif; ?>

        <p class="ins-bd-byline">
          <span class="ins-bd-author-badge">
            <span class="ins-bd-avatar" aria-hidden="true"><?php echo $h($author_initial); ?></span>
            <span><?php echo $h($author_name); ?></span>
          </span>
          <span aria-hidden="true">·</span>
          <?php if (!empty($blog['date'])): ?>
            <time><?php echo $h($blog['date']); ?></time>
            <span aria-hidden="true">·</span>
          <?php endif; ?>
          <span><?php echo $read_mins; ?> min read</span>
        </p>
      </div>
    </div>
  </section>

  <!-- ===== 2. Two-Column Article + Sticky Sidebar ===== -->
  <section class="ins-bd-main-sec">
    <div class="ins-bd-wrap">
      <div class="ins-bd-layout">

        <!-- Main Article Column -->
        <article class="ins-bd-article">
          <?php if (!empty($toc_items)): ?>
            <details class="ins-bd-toc-mobile">
              <summary>In this article</summary>
              <ol>
                <?php foreach ($toc_items as $idx => $item): ?>
                  <li>
                    <a href="#<?php echo $h($item['id']); ?>">
                      <span class="ins-bd-toc-num"><?php echo $idx + 1; ?>.</span><?php echo $h($item['title']); ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ol>
            </details>
          <?php endif; ?>

          <div class="ins-bd-prose">
            <?php echo $processed_content; ?>
          </div>

          <div class="ins-bd-footer-bar">
            <div class="ins-bd-share" aria-label="Share this article">
              <span class="ins-bd-share-label">Share</span>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $article_url_enc; ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn">
                <i class="fab fa-linkedin-in" aria-hidden="true"></i>
              </a>
              <a href="https://api.whatsapp.com/send?text=<?php echo $article_title_enc . '%20' . $article_url_enc; ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp">
                <i class="fab fa-whatsapp" aria-hidden="true"></i>
              </a>
              <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $article_url_enc; ?>" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook">
                <i class="fab fa-facebook-f" aria-hidden="true"></i>
              </a>
            </div>
            <a class="ins-bd-back-link" href="<?php echo base_url('blog'); ?>">
              ← Back to all articles
            </a>
          </div>

          <div class="ins-bd-inline-cta">
            <span class="ins-bd-inline-eyebrow">Built for insurance agents &amp; agencies</span>
            <p class="ins-bd-inline-title">See policies, renewals and CRM working together in a live walkthrough.</p>
            <div class="ins-bd-inline-actions">
              <a class="ins-bd-btn-light" href="<?php echo base_url('book-demo'); ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal">
                <span>Book a free demo</span>
              </a>
              <a class="ins-bd-btn-outline" href="<?php echo base_url('features'); ?>">
                <span>Explore features</span>
              </a>
            </div>
          </div>
        </article>

        <!-- Sticky Desktop Sidebar -->
        <aside class="ins-bd-aside" aria-label="Article navigation">
          <div class="ins-bd-aside-sticky">
            <?php if (!empty($toc_items)): ?>
              <div class="ins-bd-widget">
                <div class="ins-bd-widget-label">In this article</div>
                <ol class="ins-bd-toc-list">
                  <?php foreach ($toc_items as $item): ?>
                    <li><a href="#<?php echo $h($item['id']); ?>"><?php echo $h($item['title']); ?></a></li>
                  <?php endforeach; ?>
                </ol>
              </div>
            <?php endif; ?>

            <div class="ins-bd-widget ins-bd-widget--sand">
              <div class="ins-bd-widget-label">Explore in Insuraa</div>
              <ul class="ins-bd-prod-links">
                <li><a href="<?php echo base_url('insurance-renewal-management-software'); ?>">Renewal management →</a></li>
                <li><a href="<?php echo base_url('insurance-crm-software'); ?>">Insurance CRM →</a></li>
                <li><a href="<?php echo base_url('ai-policy-extraction'); ?>">AI policy extraction →</a></li>
                <li><a href="<?php echo base_url('insurance-whatsapp-automation'); ?>">WhatsApp automation →</a></li>
              </ul>
            </div>
          </div>
        </aside>

      </div>
    </div>
  </section>

  <!-- ===== 3. Keep Reading Section (Equal-Height 3-Card Row) ===== -->
  <?php if (!empty($related_blogs)): ?>
    <section class="ins-bd-keep-sec" aria-label="Keep reading">
      <div class="ins-bd-wrap">
        <div class="ins-bd-keep">
          <div class="ins-bd-keep-head">
            <div class="ins-bd-keep-label">Keep reading</div>
            <a class="ins-bd-keep-more" href="<?php echo base_url('blog?category=' . urlencode($category_name)); ?>">
              More on <?php echo $h($category_name); ?> →
            </a>
          </div>
          <div class="ins-bd-keep-grid">
            <?php foreach (array_slice($related_blogs, 0, 3) as $post): ?>
              <a class="ins-bd-keep-card" href="<?php echo base_url('blog/' . ($post['slug'] ?? '')); ?>">
                <span class="ins-bd-keep-cat"><?php echo $h($post['category'] ?? 'Blog'); ?></span>
                <span class="ins-bd-keep-title"><?php echo $h($post['title'] ?? ''); ?></span>
                <span class="ins-bd-keep-read">
                  <span>Read</span>
                  <?php echo $arrow_svg; ?>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

</main>
