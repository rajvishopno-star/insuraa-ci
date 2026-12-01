<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$blogs = isset($blogs) && is_array($blogs) ? array_values($blogs) : [];

$read_mins = function ($blog) {
    $text = trim(strip_tags((string) ($blog['content'] ?? '') . ' ' . ($blog['excerpt'] ?? '')));
    $words = $text !== '' ? str_word_count($text) : 450;
    return max(3, (int) ceil($words / 180));
};

// Collect dynamic categories from database posts
$categories = [];
foreach ($blogs as $b) {
    $cat = trim((string) ($b['category'] ?? ''));
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}

$active_cat = isset($_GET['category']) ? trim((string) $_GET['category']) : 'all';
if ($active_cat !== 'all' && !in_array($active_cat, $categories, true)) {
    $active_cat = 'all';
}

$filtered_blogs = ($active_cat === 'all')
    ? $blogs
    : array_values(array_filter($blogs, function ($b) use ($active_cat) {
        return trim((string) ($b['category'] ?? '')) === $active_cat;
    }));

// Pagination (1 featured + 9 grid cards on page 1, or 9 per page after)
$per_page = 9;
$featured_blog = null;
$grid_source = $filtered_blogs;

if ($active_cat === 'all' && !empty($filtered_blogs)) {
    $featured_blog = $filtered_blogs[0];
    $grid_source = array_slice($filtered_blogs, 1);
}

$total_grid = count($grid_source);
$total_pages = max(1, (int) ceil($total_grid / $per_page));
$current_page = isset($_GET['page']) ? max(1, min($total_pages, (int) $_GET['page'])) : 1;
$offset = ($current_page - 1) * $per_page;
$grid_blogs = array_slice($grid_source, $offset, $per_page);

$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
?>

<style>
  /* ==========================================================================
     Insuraa Blog Page — Exact IndiSell Text-Focused Design (Insuraa Font Kept)
     Strictly preserves global --font-sans (Manrope) and footer/header cadence.
     ========================================================================== */
  .ins-blg {
    --blg-ink: #0f1424;
    --blg-ink-2: #344054;
    --blg-muted: #667085;
    --blg-muted-2: #6b7589;
    --blg-sand: #f6f5f0;
    --blg-sand-line: #e6e3d9;
    --blg-line: #e4e7ec;
    --blg-navy: #0b1240;
    --blg-brand: var(--primary-color, #2b439b);
    --blg-brand-50: #eef2fb;
    --blg-mint: var(--secondary-color, #18cb96);
    background-color: #ffffff;
    color: var(--blg-ink-2);
    font-family: var(--font-sans, inherit);
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-blg *,
  .ins-blg *::before,
  .ins-blg *::after {
    box-sizing: border-box;
  }

  .ins-blg a {
    text-transform: none;
    text-decoration: none;
  }

  .ins-blg-wrap {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-blg-wrap {
      padding: 0 32px;
    }
  }

  /* ===== Hero Intro Band (IndiSell brand-mesh Style) ===== */
  .ins-blg-hero {
    position: relative;
    overflow: hidden;
    padding: 136px 0 48px;
    border-bottom: 1px solid var(--blg-sand-line);
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, var(--blg-sand) 0%, #ffffff 100%);
  }

  @media (min-width: 640px) {
    .ins-blg-hero {
      padding: 158px 0 65px;
    }
  }

  .ins-blg-hero-inner {
    max-width: 768px;
    margin: 0 auto;
    text-align: center;
  }

  .ins-blg-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--blg-brand);
  }

  .ins-blg-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--blg-mint);
    flex: none;
  }

  .ins-blg .ins-blg-title {
    margin: 0;
    font-family: inherit;
    font-size: 34px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: var(--blg-ink);
  }

  @media (min-width: 640px) {
    .ins-blg .ins-blg-title {
      font-size: 52px;
    }
  }

  @media (min-width: 1024px) {
    .ins-blg .ins-blg-title {
      font-size: 58px;
    }
  }

  .ins-blg .ins-blg-title b {
    font-weight: 800;
    color: var(--blg-ink);
  }

  .ins-blg-subtitle {
    max-width: 672px;
    margin: 20px auto 0;
    font-size: 16px;
    line-height: 1.625;
    color: var(--blg-muted);
    text-wrap: pretty;
  }

  @media (min-width: 640px) {
    .ins-blg-subtitle {
      margin-top: 24px;
      font-size: 19px;
    }
  }

  /* Topic Filter Pills */
  .ins-blg-topics {
    margin-top: 32px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
  }

  .ins-blg-topic {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 9999px;
    border: 1px solid var(--blg-sand-line);
    background-color: #ffffff;
    color: var(--blg-ink) !important;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.25;
    text-decoration: none !important;
    cursor: pointer;
    transition: border-color 0.16s ease, background-color 0.16s ease, color 0.16s ease;
  }

  .ins-blg-topic:hover {
    border-color: var(--blg-ink);
  }

  .ins-blg-topic.is-active {
    border-color: var(--blg-ink);
    background-color: var(--blg-ink);
    color: #ffffff !important;
  }

  /* ===== Blog Listing Section ===== */
  .ins-blg-section {
    padding: 48px 0;
  }

  @media (min-width: 640px) {
    .ins-blg-section {
      padding: 65px 0;
    }
  }

  /* Featured Latest Post Card (IndiSell 1fr 320px + Navy Category Plate) */
  .ins-blg .ins-blg-featured {
    display: grid;
    gap: 24px;
    margin-bottom: 16px;
    padding: 24px;
    border-radius: 28px;
    border: 1px solid var(--blg-sand-line);
    background-color: var(--blg-sand);
    text-decoration: none !important;
    transition: transform 0.22s ease, background-color 0.22s ease, box-shadow 0.22s ease;
  }

  @media (min-width: 640px) {
    .ins-blg .ins-blg-featured {
      margin-bottom: 24px;
      padding: 36px;
    }
  }

  @media (min-width: 1024px) {
    .ins-blg .ins-blg-featured {
      grid-template-columns: 1fr 320px;
      align-items: stretch;
      gap: 24px;
    }
  }

  .ins-blg .ins-blg-featured:hover {
    transform: translateY(-2px);
    background-color: #ffffff;
    box-shadow: 0 24px 50px -28px rgba(16, 24, 40, 0.35);
  }

  .ins-blg-featured-body {
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .ins-blg .ins-blg-featured-title {
    margin: 16px 0 0;
    font-family: inherit;
    font-size: 26px;
    font-weight: 500;
    line-height: 1.08;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: var(--blg-ink);
  }

  @media (min-width: 640px) {
    .ins-blg .ins-blg-featured-title {
      font-size: 36px;
    }
  }

  .ins-blg-featured-desc {
    margin: 12px 0 0;
    font-size: 15px;
    line-height: 1.625;
    color: var(--blg-muted);
  }

  @media (min-width: 640px) {
    .ins-blg-featured-desc {
      font-size: 16px;
    }
  }

  .ins-blg-featured-plate {
    display: none;
    align-items: center;
    justify-content: center;
    padding: 32px;
    border-radius: 22px;
    background-color: var(--blg-navy);
  }

  @media (min-width: 1024px) {
    .ins-blg-featured-plate {
      display: flex;
    }
  }

  .ins-blg-featured-plate span {
    text-align: center;
    font-size: 28px;
    font-weight: 500;
    letter-spacing: -0.035em;
    line-height: 1.1;
    color: rgba(255, 255, 255, 0.9);
  }

  /* Meta Pills Row */
  .ins-blg-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.025em;
    text-transform: uppercase;
    color: var(--blg-muted-2);
  }

  .ins-blg-pill-latest {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 9999px;
    background-color: var(--blg-ink);
    color: #ffffff;
  }

  .ins-blg-pill-cat {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 9999px;
    background-color: var(--blg-brand-50);
    color: var(--blg-brand);
  }

  .ins-blg-read {
    margin-top: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--blg-ink);
  }

  .ins-blg-read svg {
    width: 14px;
    height: 14px;
    transition: transform 0.18s ease;
    flex: none;
  }

  .ins-blg-featured .ins-blg-read svg {
    width: 16px;
    height: 16px;
  }

  .ins-blg-featured:hover .ins-blg-read svg,
  .ins-blg-card:hover .ins-blg-read svg {
    transform: translateX(3px);
  }

  /* 3-Column Equal-Height Text-Focused Grid (Exact IndiSell Card Layout) */
  .ins-blg-grid {
    display: grid;
    grid-template-columns: 1fr;
    grid-auto-rows: 1fr;
    align-items: stretch;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-blg-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 1024px) {
    .ins-blg-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  .ins-blg-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 24px;
    border-radius: 24px;
    border: 1px solid var(--blg-sand-line);
    background-color: var(--blg-sand);
    text-decoration: none !important;
    transition: transform 0.22s ease, background-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-blg-card:hover {
    transform: translateY(-4px);
    background-color: #ffffff;
    box-shadow: 0 24px 50px -28px rgba(16, 24, 40, 0.35);
  }

  .ins-blg .ins-blg-card-title {
    margin: 16px 0 0;
    font-family: inherit;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.375;
    letter-spacing: -0.02em;
    color: var(--blg-ink);
  }

  .ins-blg-card-desc {
    margin: 10px 0 0;
    flex: 1;
    font-size: 14px;
    line-height: 1.625;
    color: var(--blg-muted);
  }

  .ins-blg-card .ins-blg-read {
    margin-top: 20px;
    font-size: 14px;
  }

  .ins-blg-count {
    margin: 40px 0 0;
    text-align: center;
    font-size: 13px;
    color: var(--blg-muted);
  }

  .ins-blg-count b {
    font-weight: 700;
    color: var(--blg-ink);
  }

  /* Empty State */
  .ins-blg-empty {
    padding: 48px 24px;
    border-radius: 24px;
    border: 1px solid var(--blg-sand-line);
    background-color: var(--blg-sand);
    text-align: center;
    color: var(--blg-muted);
  }

  /* Pagination */
  .ins-blg-pagination {
    margin-top: 40px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .ins-blg-page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    height: 40px;
    padding: 0 14px;
    border-radius: 9999px;
    border: 1px solid var(--blg-sand-line);
    background-color: #ffffff;
    color: var(--blg-ink) !important;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: border-color 0.16s ease, background-color 0.16s ease, color 0.16s ease;
  }

  .ins-blg-page-btn:hover {
    border-color: var(--blg-ink);
  }

  .ins-blg-page-btn.is-current {
    border-color: var(--blg-ink);
    background-color: var(--blg-ink);
    color: #ffffff !important;
  }

  .ins-blg-page-btn.is-disabled {
    opacity: 0.45;
    pointer-events: none;
  }

  /* Match Home Page 65px cadence into FAQ & Pre-Footer */
  .ins-blg ~ .ins-faq-section {
    padding: 48px 0 !important;
    border-top: 1px solid var(--blg-line);
  }

  @media (min-width: 640px) {
    .ins-blg ~ .ins-faq-section {
      padding: 65px 0 !important;
    }
  }

  .ins-blg ~ .ins-prefooter-outer {
    padding: 0 12px 65px !important;
  }

  @media (min-width: 640px) {
    .ins-blg ~ .ins-prefooter-outer {
      padding: 0 16px 65px !important;
    }
  }

  .ins-blg ~ .ins-footer-outer {
    padding-top: 0 !important;
  }

  @media (prefers-reduced-motion: reduce) {
    .ins-blg *,
    .ins-blg *::before,
    .ins-blg *::after {
      transition: none !important;
      transform: none !important;
    }
  }
</style>

<main class="ins-blg" id="main-content">

  <!-- ===== 1. Blog Header & Dynamic Topic Filter Band ===== -->
  <section class="ins-blg-hero" aria-labelledby="ins-blg-page-title">
    <div class="ins-blg-wrap">
      <div class="ins-blg-hero-inner">
        <div class="ins-blg-eyebrow">
          <span class="ins-blg-eyebrow-dot" aria-hidden="true"></span>
          <span>Blog</span>
        </div>
        <h1 id="ins-blg-page-title" class="ins-blg-title">Latest <b>Blogs.</b></h1>
        <p class="ins-blg-subtitle">
          Insights on insurance, investment and CRM to help you run your business smarter.
        </p>

        <?php if (!empty($categories)): ?>
          <nav class="ins-blg-topics" aria-label="Topics">
            <a class="ins-blg-topic <?php echo $active_cat === 'all' ? 'is-active' : ''; ?>"
               href="<?php echo base_url('blog'); ?>"
               data-blog-filter="all">All</a>
            <?php foreach ($categories as $cat): ?>
              <a class="ins-blg-topic <?php echo $active_cat === $cat ? 'is-active' : ''; ?>"
                 href="<?php echo base_url('blog?category=' . urlencode($cat)); ?>"
                 data-blog-filter="<?php echo $h($cat); ?>"><?php echo $h($cat); ?></a>
            <?php endforeach; ?>
          </nav>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ===== 2. Featured Post + 3-Column Equal-Height Text Cards ===== -->
  <section class="ins-blg-section" aria-label="Blog articles">
    <div class="ins-blg-wrap">

      <?php if (empty($filtered_blogs)): ?>
        <div class="ins-blg-empty">
          <p>No blog articles found for this category yet.</p>
        </div>
      <?php else: ?>

        <?php if ($featured_blog && $current_page === 1): ?>
          <?php $feat_url = base_url('blog/' . $featured_blog['slug']); ?>
          <a class="ins-blg-featured"
             href="<?php echo $feat_url; ?>"
             data-blog-card
             data-category="<?php echo $h($featured_blog['category'] ?? ''); ?>"
             data-featured="1">
            <div class="ins-blg-featured-body">
              <div class="ins-blg-meta">
                <span class="ins-blg-pill-latest">Latest</span>
                <?php if (!empty($featured_blog['category'])): ?>
                  <span class="ins-blg-pill-cat"><?php echo $h($featured_blog['category']); ?></span>
                <?php endif; ?>
                <span><?php echo $h($featured_blog['date'] ?? ''); ?> · <?php echo $read_mins($featured_blog); ?> min read</span>
              </div>
              <h2 class="ins-blg-featured-title"><?php echo $h($featured_blog['title'] ?? ''); ?></h2>
              <?php if (!empty($featured_blog['excerpt'])): ?>
                <p class="ins-blg-featured-desc"><?php echo $h($featured_blog['excerpt']); ?></p>
              <?php endif; ?>
              <span class="ins-blg-read">
                <span>Read</span>
                <?php echo $arrow_svg; ?>
              </span>
            </div>

            <div class="ins-blg-featured-plate" aria-hidden="true">
              <span><?php echo $h(!empty($featured_blog['category']) ? $featured_blog['category'] : 'Blog'); ?></span>
            </div>
          </a>
        <?php endif; ?>

        <?php if (!empty($grid_blogs)): ?>
          <div class="ins-blg-grid" id="insBlogGrid">
            <?php foreach ($grid_blogs as $blog): ?>
              <?php $post_url = base_url('blog/' . $blog['slug']); ?>
              <a class="ins-blg-card"
                 href="<?php echo $post_url; ?>"
                 data-blog-card
                 data-category="<?php echo $h($blog['category'] ?? ''); ?>">
                <div class="ins-blg-meta">
                  <?php if (!empty($blog['category'])): ?>
                    <span class="ins-blg-pill-cat"><?php echo $h($blog['category']); ?></span>
                  <?php endif; ?>
                  <span><?php echo $h($blog['date'] ?? ''); ?> · <?php echo $read_mins($blog); ?> min</span>
                </div>
                <h2 class="ins-blg-card-title"><?php echo $h($blog['title'] ?? ''); ?></h2>
                <?php if (!empty($blog['excerpt'])): ?>
                  <p class="ins-blg-card-desc"><?php echo $h($blog['excerpt']); ?></p>
                <?php endif; ?>
                <span class="ins-blg-read">
                  <span>Read</span>
                  <?php echo $arrow_svg; ?>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if ($total_pages > 1): ?>
          <?php
            $page_base = ($active_cat !== 'all')
                ? base_url('blog?category=' . urlencode($active_cat) . '&page=')
                : base_url('blog?page=');
          ?>
          <nav class="ins-blg-pagination" aria-label="Blog pagination">
            <a class="ins-blg-page-btn <?php echo $current_page <= 1 ? 'is-disabled' : ''; ?>"
               href="<?php echo $page_base . max(1, $current_page - 1); ?>">Previous</a>
            <?php for ($p = 1; $p <= $total_pages; $p++): ?>
              <a class="ins-blg-page-btn <?php echo $p === $current_page ? 'is-current' : ''; ?>"
                 href="<?php echo $page_base . $p; ?>"
                 <?php echo $p === $current_page ? 'aria-current="page"' : ''; ?>><?php echo $p; ?></a>
            <?php endfor; ?>
            <a class="ins-blg-page-btn <?php echo $current_page >= $total_pages ? 'is-disabled' : ''; ?>"
               href="<?php echo $page_base . min($total_pages, $current_page + 1); ?>">Next</a>
          </nav>
        <?php endif; ?>

        <p class="ins-blg-count">
          <b><?php echo count($blogs); ?></b> articles and counting — practical writing on insurance CRM, renewals, and agency operations.
        </p>

      <?php endif; ?>
    </div>
  </section>

</main>

<script>
(function () {
  var pills = document.querySelectorAll('.ins-blg-topic[data-blog-filter]');
  var featured = document.querySelector('.ins-blg-featured[data-featured="1"]');
  var grid = document.getElementById('insBlogGrid');
  if (!pills.length || !grid) return;

  var cards = Array.prototype.slice.call(grid.querySelectorAll('.ins-blg-card[data-category]'));
  var pagination = document.querySelector('.ins-blg-pagination');

  if (pagination) return;

  pills.forEach(function (pill) {
    pill.addEventListener('click', function (e) {
      e.preventDefault();
      var target = pill.getAttribute('data-blog-filter');
      pills.forEach(function (p) {
        p.classList.toggle('is-active', p === pill);
      });

      if (featured) {
        var featCat = featured.getAttribute('data-category');
        featured.style.display = (target === 'all' || featCat === target) ? '' : 'none';
      }

      cards.forEach(function (card) {
        var c = card.getAttribute('data-category');
        card.style.display = (target === 'all' || c === target) ? '' : 'none';
      });
    });
  });
})();
</script>
