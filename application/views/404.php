<?php
/**
 * Insuraa 404 page.
 * Rendered by Website::render_404(), which sets the HTTP 404 status first.
 * Standalone (no header/footer views) so it stays light and cannot fail on
 * header-only data. Styling follows the homepage design system (home.css tokens).
 */
$nf_logo = !empty($setting['header_logo']) ? base_url($setting['header_logo']) : base_url('assets/insuraa.png');
$nf_links = [
    ['features', 'Features', 'Everything inside Insuraa'],
    ['pricing', 'Pricing', 'Plans from ₹4,999'],
    ['ai-policy-extraction', 'AI policy extraction', 'Upload a policy PDF, get the details'],
    ['insurance-renewal-management-software', 'Renewal management', 'Renewals due in 0–7, 8–15 and 16+ days'],
    ['blog', 'Blog', 'Guides for insurance agents'],
    ['contact-us', 'Contact us', 'Talk to the Insuraa team'],
];
?><!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, follow">
<title><?php echo isset($mtitle) ? htmlspecialchars($mtitle, ENT_QUOTES, 'UTF-8') : 'Page not found | Insuraa'; ?></title>
<link rel="icon" href="<?php echo !empty($setting['favicon']) ? base_url($setting['favicon']) : base_url('assets/favicon.png'); ?>">
<link href="<?php echo base_url(); ?>assets/website/css/manrope-font.css" rel="stylesheet">
<style>
  :root {
    --ink: #0f1424; --ink-2: #344054; --muted: #5b6478; --line: #e4e7ec; --line-soft: #f2f4f7;
    --brand: #2b439b; --brand-hover: #21347a; --brand-50: #eef2fb; --mint: #18cb96; --sand: #f6f5f0;
  }
  *, *::before, *::after { box-sizing: border-box; }
  html, body { margin: 0; }
  body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    font-family: "Manrope", system-ui, -apple-system, "Segoe UI", sans-serif;
    color: var(--ink-2);
    -webkit-font-smoothing: antialiased;
    background:
      radial-gradient(60% 60% at 100% 0%, rgba(43, 67, 155, .10), transparent 70%),
      radial-gradient(40% 50% at 0% 100%, rgba(24, 203, 150, .10), transparent 70%),
      #fbfbf8;
  }
  a { color: inherit; text-decoration: none; }
  a:focus-visible { outline: none; box-shadow: 0 0 0 3px #fff, 0 0 0 5px var(--brand); border-radius: 12px; }
  .nf-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; width: 100%; max-width: 1200px; margin: 0 auto; padding: 20px; }
  .nf-bar img { height: 34px; width: auto; display: block; }
  .nf-main { flex: 1; display: grid; place-items: center; padding: 24px 20px 64px; }
  .nf-card { width: 100%; max-width: 760px; text-align: center; }
  .nf-code {
    display: inline-flex; align-items: center; gap: 10px; margin: 0 0 18px;
    color: var(--brand); font-size: 12.5px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase;
  }
  .nf-code::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--mint); }
  h1 { margin: 0; color: var(--ink); font-size: 40px; font-weight: 500; letter-spacing: -.035em; line-height: 1.06; }
  h1 b { font-weight: 800; }
  @media (min-width: 640px) { h1 { font-size: 54px; } }
  .nf-text { max-width: 560px; margin: 18px auto 0; color: var(--muted); font-size: 17.5px; line-height: 1.65; }
  .nf-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 30px; }
  .nf-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 52px; padding: 0 26px;
    border: 1px solid var(--line); border-radius: 999px; background: #fff; color: var(--ink);
    font-size: 16px; font-weight: 700; transition: background-color .2s, border-color .2s;
  }
  .nf-btn:hover { border-color: var(--ink); }
  .nf-btn--primary { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: 0 10px 24px -10px rgba(43, 67, 155, .6); }
  .nf-btn--primary:hover { background: var(--brand-hover); border-color: var(--brand-hover); }
  .nf-links-title { margin: 48px 0 14px; color: var(--ink); font-size: 15px; font-weight: 800; }
  .nf-links { display: grid; gap: 10px; margin: 0; padding: 0; list-style: none; text-align: left; }
  @media (min-width: 640px) { .nf-links { grid-template-columns: repeat(2, 1fr); } }
  .nf-links a {
    display: block; height: 100%; padding: 14px 18px; border: 1px solid var(--line); border-radius: 16px; background: #fff;
    transition: border-color .2s, box-shadow .2s;
  }
  .nf-links a:hover { border-color: #dbe2f6; box-shadow: 0 12px 32px -12px rgba(16, 24, 40, .14); }
  .nf-links b { display: block; color: var(--ink); font-size: 15.5px; font-weight: 800; }
  .nf-links span { color: var(--muted); font-size: 14px; }
  .nf-foot { padding: 20px; color: var(--muted); font-size: 13.5px; text-align: center; }
  @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
</style>
</head>
<body>
  <header class="nf-bar">
    <a href="<?php echo base_url(); ?>" aria-label="Insuraa home">
      <img src="<?php echo htmlspecialchars($nf_logo, ENT_QUOTES, 'UTF-8'); ?>" alt="Insuraa" width="118" height="34">
    </a>
    <a class="nf-btn" href="<?php echo base_url('contact-us'); ?>">Contact us</a>
  </header>

  <main class="nf-main">
    <div class="nf-card">
      <p class="nf-code">Error 404 · Page not found</p>
      <h1>We couldn't find <b>that page.</b></h1>
      <p class="nf-text">
        The link may be broken, or the page may have moved. Head back to the homepage,
        or pick one of the pages below.
      </p>
      <div class="nf-actions">
        <a class="nf-btn nf-btn--primary" href="<?php echo base_url(); ?>">Go to the homepage</a>
        <a class="nf-btn" href="<?php echo base_url('book-demo'); ?>">Book a free demo</a>
      </div>

      <p class="nf-links-title">Popular pages</p>
      <ul class="nf-links">
        <?php foreach ($nf_links as $nf_link): ?>
          <li>
            <a href="<?php echo base_url($nf_link[0]); ?>">
              <b><?php echo htmlspecialchars($nf_link[1], ENT_QUOTES, 'UTF-8'); ?></b>
              <span><?php echo htmlspecialchars($nf_link[2], ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </main>

  <footer class="nf-foot">
    &copy; <?php echo date('Y'); ?> Digitalks Techno LLP. Insuraa is insurance management software for agents and agencies in India.
  </footer>
</body>
</html>
