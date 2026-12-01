<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$contact_url = base_url('contact-us');
$demo_url    = base_url('book-demo');
$pricing_url = base_url('pricing');

/* Dynamic contact details from $setting for Support answers (zero hardcoded fake contacts) */
$support_emails = [];
if (!empty($setting['email'])) {
    $dec = json_decode($setting['email'], true);
    if (is_array($dec)) {
        $support_emails = array_values(array_filter(array_map('trim', $dec)));
    } elseif (is_string($setting['email'])) {
        $support_emails = [trim($setting['email'])];
    }
}
$support_mobiles = [];
if (!empty($setting['mobile'])) {
    $dec = json_decode($setting['mobile'], true);
    if (is_array($dec)) {
        $support_mobiles = array_values(array_filter(array_map('trim', $dec)));
    } elseif (is_string($setting['mobile'])) {
        $support_mobiles = [trim($setting['mobile'])];
    }
}
$primary_email  = $support_emails[0] ?? '';
$primary_mobile = $support_mobiles[0] ?? '';
$contact_detail = trim(implode(' or ', array_filter([$primary_email, $primary_mobile])));

/* ---------- Category definitions matching Indisell /faq + Insuraa topics ---------- */
$categories = [
    'general' => [
        'id'    => 'general',
        'title' => 'General',
        'icon'  => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'items' => [],
    ],
    'features' => [
        'id'    => 'features',
        'title' => 'Features & Functionality',
        'icon'  => '<path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"/>',
        'items' => [],
    ],
    'insurance-types' => [
        'id'    => 'insurance-types',
        'title' => 'Insurance Types',
        'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
        'items' => [],
    ],
    'agents-customers' => [
        'id'    => 'agents-customers',
        'title' => 'Agents & Customers',
        'icon'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/>',
        'items' => [],
    ],
    'pricing' => [
        'id'    => 'pricing',
        'title' => 'Pricing & Subscription',
        'icon'  => '<path d="M6 4h12M6 9h12M9 4c4 0 6 2 6 5s-2 5-6 5H6l8 7"/>',
        'items' => [],
    ],
    'support' => [
        'id'    => 'support',
        'title' => 'Support & Integration',
        'icon'  => '<path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"/>',
        'items' => [],
    ],
];

/* Route DB faqs cleanly into categories without losing admin updates */
$seen_questions = [];
$add_faq_item = function ($cat_key, $q, $a) use (&$categories, &$seen_questions) {
    $q_clean = trim((string) $q);
    $a_clean = trim((string) $a);
    if ($q_clean === '' || $a_clean === '') {
        return;
    }
    $norm = strtolower(preg_replace('/[^a-z0-9]+/i', '', $q_clean));
    if (isset($seen_questions[$norm])) {
        return;
    }
    $seen_questions[$norm] = true;
    if (!isset($categories[$cat_key])) {
        $cat_key = 'general';
    }
    $categories[$cat_key]['items'][] = ['q' => $q_clean, 'a' => $a_clean];
};

if (!empty($db_faqs) && is_array($db_faqs)) {
    foreach ($db_faqs as $row) {
        $q = trim((string) ($row['question'] ?? ''));
        $a = trim((string) ($row['answer'] ?? ''));
        if ($q === '' || $a === '') {
            continue;
        }
        /* Skip obvious placeholder/test strings (single word or gibberish without spaces) */
        if (strpos($q, ' ') === false || preg_match('/^(test|asdf|qwerty|gdgdfgf|hygjgjg)/i', $q)) {
            continue;
        }
        $q_hay = strtolower($q);
        $hay = strtolower($q . ' ' . $a);

        if (preg_match('/what is insuraa|who can use|why choose|growing insurance agency|ready-made saas/', $q_hay)) {
            $cat = 'general';
        } elseif (preg_match('/life and general|insurance types|health, motor|motor, fire/', $q_hay)) {
            $cat = 'insurance-types';
        } elseif (preg_match('/pricing|plan|cost|subscription|purchase|free demo|before purchasing/', $q_hay)) {
            $cat = 'pricing';
        } elseif (preg_match('/sub-agent|mobile app|agents and sub-agents|control what my agents|agent app|customer app/', $q_hay)) {
            $cat = 'agents-customers';
        } elseif (preg_match('/whatsapp|renewal reminders|integrate|existing business workflow|customiz|customis|support team/', $q_hay)) {
            $cat = 'support';
        } elseif (preg_match('/life and general|health, motor|motor, fire/', $hay)) {
            $cat = 'insurance-types';
        } elseif (preg_match('/whatsapp|integrate|customis|customiz|support team/', $hay)) {
            $cat = 'support';
        } elseif (preg_match('/pricing|plan|cost|subscription|purchase|free demo/', $hay)) {
            $cat = 'pricing';
        } elseif (preg_match('/sub-agent|mobile app|agents and sub-agents|control what my agents/', $hay)) {
            $cat = 'agents-customers';
        } else {
            $cat = 'features';
        }
        $add_faq_item($cat, $q, $a);
    }
}

/* Supplement essential Insuraa FAQs across all 6 requested categories (skipped automatically if duplicate) */
$supplemental_faqs = [
    'general' => [
        [
            'How does Insuraa help insurance agencies?',
            'Insuraa replaces scattered Excel sheets and manual registers with one centralized cloud CRM—bringing together customer profiles, policy documents, AI PDF extraction, renewal alerts, commissions, and reports.',
        ],
    ],
    'features' => [
        [
            'What features are available in Insuraa?',
            'Insuraa includes AI-powered policy PDF extraction, Customer & Policy CRM, Renewal Management buckets, Quotations, Claims & Payment tracking, Agent & Commission management, Reports & Analytics, Document Vault, and WhatsApp automation.',
        ],
        [
            'Can I manage quotations and claims?',
            'Yes. You can prepare multi-insurer quotations, monitor customer follow-ups, record claim intimations and settlement stages, and track premium installments cleanly in one workflow.',
        ],
    ],
    'insurance-types' => [
        [
            'Does Insuraa support Health, Motor, Fire, Marine, and Travel Insurance?',
            'Yes. Alongside Life insurance plans, Insuraa supports General insurance lines including Health, Motor, Fire, Marine, and Travel policies—each stored with policy copies, premiums, and renewal dates.',
        ],
    ],
    'agents-customers' => [
        [
            'Does Insuraa provide an agent app?',
            'Yes. The Insuraa Agent app is available on Android and iOS so agents can access client portfolios, upload policy documents, capture leads, and follow up on upcoming renewals on the move.',
        ],
        [
            'Does Insuraa provide a customer app?',
            'Yes. Insuraa offers a dedicated customer mobile app experience allowing policyholders to view their active policies, access stored policy PDFs, and check renewal schedules conveniently.',
        ],
    ],
    'pricing' => [
        [
            'What pricing plans are available?',
            'Insuraa offers three plans: Basic at ₹4,999 (up to 100 customers), Business at ₹9,999 (up to 1,000 customers with team collaboration and automated follow-ups), and Advanced (custom pricing with branded software/app, API integrations, and a dedicated manager).',
        ],
        [
            'Can I upgrade my subscription?',
            'Yes. You can move from Basic to Business or Advanced anytime as your agency book grows—all existing customer records, documents, and renewal histories stay intact with zero re-entry.',
        ],
        [
            'Is a free demo available?',
            'Yes. You can book a free 20-minute live demo for a personalized walkthrough of AI policy extraction, renewal management, dashboards, and WhatsApp automation.',
        ],
    ],
    'support' => [
        [
            'How can I contact the Insuraa support team?',
            'You can reach our team directly via the Contact Us page' . ($contact_detail !== '' ? ' (' . $contact_detail . ')' : '') . ' or book a live demo anytime for onboarding, migration, or technical assistance.',
        ],
    ],
];

foreach ($supplemental_faqs as $cat_key => $list) {
    foreach ($list as $pair) {
        $add_faq_item($cat_key, $pair[0], $pair[1]);
    }
}

$total_count = 0;
$schema_items = [];
foreach ($categories as $cat) {
    foreach ($cat['items'] as $item) {
        $total_count++;
        $schema_items[] = [
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $item['a'],
            ],
        ];
    }
}

$faq_schema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    '@id'        => base_url('faq') . '#faq',
    'url'        => base_url('faq'),
    'name'       => 'Insuraa FAQ',
    'inLanguage' => 'en-IN',
    'mainEntity' => $schema_items,
];

$breadcrumb_schema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => rtrim(base_url(), '/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'FAQ', 'item' => base_url('faq')],
    ],
];
?>

<style>
  html {
    scroll-behavior: smooth;
  }

  @media (prefers-reduced-motion: reduce) {
    html {
      scroll-behavior: auto;
    }
  }

  /* ==========================================================================
     Insuraa FAQ Page
     Exact layout & visual translation of indisell.io/faq in Insuraa Manrope + colors
     ========================================================================== */
  .ins-fq-main {
    --fq-ink: #0f1424;
    --fq-ink-2: #344054;
    --fq-muted: #667085;
    --fq-muted-2: #6b7589;
    --fq-sand: #f6f5f0;
    --fq-sand-line: #e6e3d9;
    --fq-brand: var(--primary-color, #2b439b);
    --fq-brand-hover: var(--primary-hover, #21347a);
    --fq-brand-50: #eef2fb;
    --fq-mint: var(--secondary-color, #18cb96);
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    color: var(--fq-ink);
    background-color: #ffffff;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-fq-main *,
  .ins-fq-main *::before,
  .ins-fq-main *::after {
    box-sizing: border-box;
  }

  .ins-fq-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-fq-container {
      padding: 0 32px;
    }
  }

  /* ===== Hero (IndiSell brand-mesh) ===== */
  .ins-fq-hero-wrap {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, #f6f5f0 0%, #ffffff 100%);
  }

  .ins-fq-hero {
    position: relative;
    padding: 138px 0 40px;
  }

  @media (min-width: 640px) {
    .ins-fq-hero {
      padding: 176px 0 56px;
    }
  }

  .ins-fq-hero-inner {
    max-width: 48rem;
    margin: 0 auto;
    text-align: center;
  }

  .ins-fq-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    line-height: 1.3;
    color: var(--fq-brand);
  }

  .ins-fq-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--fq-mint);
    flex: none;
  }

  .ins-fq-h1 {
    margin: 20px 0 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 38px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: var(--fq-ink);
  }

  .ins-fq-h1 b {
    font-weight: 800;
  }

  @media (min-width: 640px) {
    .ins-fq-h1 {
      font-size: 52px;
    }
  }

  @media (min-width: 1024px) {
    .ins-fq-h1 {
      font-size: 58px;
    }
  }

  .ins-fq-lead {
    margin: 20px auto 0;
    font-size: 17px;
    line-height: 1.625;
    color: var(--fq-muted);
  }

  .ins-fq-lead a {
    font-weight: 600;
    color: var(--fq-brand);
    text-decoration: none;
  }

  .ins-fq-lead a:hover {
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  /* ===== Search + Categories + Accordions Body ===== */
  .ins-fq-body-sec {
    padding: 24px 0 40px;
  }

  @media (min-width: 640px) {
    .ins-fq-body-sec {
      padding: 40px 0 64px;
    }
  }

  .ins-fq-column {
    max-width: 48rem;
    margin: 0 auto;
  }

  .ins-fq-search-wrap {
    position: relative;
    margin-bottom: 16px;
  }

  .ins-fq-search-ico {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--fq-muted);
    pointer-events: none;
  }

  .ins-fq-search-input {
    width: 100% !important;
    height: auto !important;
    padding: 16px 44px 16px 48px !important;
    margin: 0 !important;
    border-radius: 9999px !important;
    border: 1px solid var(--fq-sand-line) !important;
    background-color: #ffffff !important;
    font-family: inherit !important;
    font-size: 15px !important;
    font-weight: 400;
    line-height: 1.5 !important;
    color: var(--fq-ink) !important;
    box-shadow: 0 18px 40px -28px rgba(16, 24, 40, 0.35) !important;
    outline: none !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .ins-fq-search-input::placeholder {
    color: var(--fq-muted-2);
  }

  .ins-fq-search-input:focus {
    border-color: var(--fq-brand) !important;
    box-shadow: 0 0 0 4px var(--fq-brand-50), 0 18px 40px -28px rgba(16, 24, 40, 0.35) !important;
  }

  .ins-fq-search-clear {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    display: none;
    width: 28px;
    height: 28px;
    border-radius: 9999px;
    border: 0;
    background-color: var(--fq-sand);
    color: var(--fq-ink-2);
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    place-items: center;
  }

  .ins-fq-search-clear.is-visible {
    display: grid;
  }

  .ins-fq-cat-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 40px;
  }

  .ins-fq-cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 9999px;
    border: 1px solid var(--fq-sand-line);
    background-color: #ffffff;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.35;
    color: var(--fq-ink);
    text-decoration: none !important;
    transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
  }

  .ins-fq-cat-pill:hover {
    border-color: var(--fq-ink);
    color: var(--fq-ink);
  }

  .ins-fq-cat-pill.is-active {
    border-color: var(--fq-brand);
    background-color: var(--fq-brand-50);
    color: var(--fq-brand);
  }

  .ins-fq-cat-pill svg {
    color: var(--fq-brand);
    flex: none;
  }

  .ins-fq-group {
    margin-bottom: 40px;
    scroll-margin-top: 96px;
  }

  .ins-fq-group:last-of-type {
    margin-bottom: 0;
  }

  .ins-fq-group.is-hidden {
    display: none;
  }

  .ins-fq-group-title {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 20px;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 24px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    color: var(--fq-ink);
  }

  .ins-fq-group-title svg {
    color: var(--fq-brand);
    flex: none;
  }

  .ins-fq-list {
    display: grid;
    gap: 12px;
  }

  details.ins-fq-item {
    border-radius: 20px;
    border: 1px solid var(--fq-sand-line);
    background-color: var(--fq-sand);
    padding: 0 20px;
    overflow: hidden;
    transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
  }

  @media (min-width: 640px) {
    details.ins-fq-item {
      padding: 0 24px;
    }
  }

  details.ins-fq-item.is-hidden {
    display: none;
  }

  details.ins-fq-item:hover {
    border-color: rgba(43, 67, 155, 0.28);
  }

  details.ins-fq-item[open] {
    background-color: #ffffff;
    border-color: var(--fq-sand-line);
    box-shadow: 0 16px 40px -24px rgba(16, 24, 40, 0.3);
  }

  summary.ins-fq-summary {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 0;
    list-style: none;
    cursor: pointer;
    font-size: 15.5px;
    font-weight: 600;
    line-height: 1.45;
    color: var(--fq-ink);
  }

  summary.ins-fq-summary::-webkit-details-marker {
    display: none;
  }

  .ins-fq-plus {
    margin-left: auto;
    display: grid;
    width: 32px;
    height: 32px;
    flex: none;
    place-items: center;
    border-radius: 9999px;
    background-color: var(--fq-ink);
    color: #ffffff;
    transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.2s ease;
  }

  details.ins-fq-item[open] .ins-fq-plus {
    transform: rotate(45deg);
    background-color: var(--fq-brand);
  }

  .ins-fq-answer {
    margin: 0;
    padding: 0 40px 20px 0;
    font-size: 14.5px;
    line-height: 1.625;
    color: var(--fq-muted);
  }

  .ins-fq-empty {
    display: none;
    text-align: center;
    padding: 40px 24px;
    border-radius: 20px;
    border: 1px dashed var(--fq-sand-line);
    background-color: var(--fq-sand);
  }

  .ins-fq-empty.is-visible {
    display: block;
  }

  .ins-fq-empty h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: var(--fq-ink);
  }

  .ins-fq-empty p {
    margin: 8px 0 18px;
    font-size: 14.5px;
    color: var(--fq-muted);
  }

  .ins-fq-empty-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 44px;
    padding: 0 22px;
    border-radius: 9999px;
    background-color: var(--fq-brand);
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none !important;
  }

  /* Match spacing before footer pre-footer CTA cleanly */
  .ins-fq-main ~ .ins-prefooter-outer {
    padding-top: 24px;
    padding-bottom: 24px;
  }
</style>

<script type="application/ld+json"><?php echo json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<script type="application/ld+json"><?php echo json_encode($breadcrumb_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>

<main id="main-content" class="ins-fq-main">
  <!-- ===== 1. Hero Section ===== -->
  <div class="ins-fq-hero-wrap">
    <section class="ins-fq-hero" aria-labelledby="ins-fq-hero-title">
      <div class="ins-fq-container">
        <div class="ins-fq-hero-inner">
          <span class="ins-fq-eyebrow">
            <span class="ins-fq-eyebrow-dot" aria-hidden="true"></span>
            <?php echo (int) $total_count; ?> questions answered
          </span>
          <h1 id="ins-fq-hero-title" class="ins-fq-h1">
            Ask us anything. We probably already did.
          </h1>
          <p class="ins-fq-lead">
            Customers, policies, AI extraction, WhatsApp renewals, mobile apps, and pricing — in plain language. Can’t find yours? <a href="<?php echo $contact_url; ?>">Ask us directly</a> — a human answers.
          </p>
        </div>
      </div>
    </section>
  </div>

  <!-- ===== 2. Search, Category Navigation & Grouped Accordions ===== -->
  <section class="ins-fq-body-sec" aria-label="Frequently asked questions">
    <div class="ins-fq-container">
      <div class="ins-fq-column">
        <div class="ins-fq-search-wrap">
          <svg class="ins-fq-search-ico" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-3.5-3.5"></path>
          </svg>
          <input id="insFqSearch"
                 type="search"
                 class="ins-fq-search-input"
                 placeholder="Search — e.g. AI extraction, WhatsApp, renewals, pricing…"
                 aria-label="Search questions">
          <button id="insFqSearchClear" type="button" class="ins-fq-search-clear" aria-label="Clear search">×</button>
        </div>

        <nav class="ins-fq-cat-nav" aria-label="FAQ sections">
          <?php foreach ($categories as $cat):
            if (empty($cat['items'])) continue;
          ?>
            <a href="#cat-<?php echo $h($cat['id']); ?>" class="ins-fq-cat-pill">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <?php echo $cat['icon']; ?>
              </svg>
              <span><?php echo $h($cat['title']); ?></span>
            </a>
          <?php endforeach; ?>
        </nav>

        <?php foreach ($categories as $cat):
          if (empty($cat['items'])) continue;
        ?>
          <section id="cat-<?php echo $h($cat['id']); ?>" class="ins-fq-group">
            <h2 class="ins-fq-group-title">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <?php echo $cat['icon']; ?>
              </svg>
              <span><?php echo $h($cat['title']); ?></span>
            </h2>

            <div class="ins-fq-list">
              <?php foreach ($cat['items'] as $idx => $item):
                $search_blob = strtolower($cat['title'] . ' ' . $item['q'] . ' ' . $item['a']);
              ?>
                <details class="ins-fq-item"
                         data-search="<?php echo $h($search_blob); ?>"
                         <?php echo ($cat['id'] === 'general' && $idx === 0) ? 'open=""' : ''; ?>>
                  <summary class="ins-fq-summary">
                    <span><?php echo $h($item['q']); ?></span>
                    <span class="ins-fq-plus" aria-hidden="true">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <path d="M12 5v14M5 12h14"></path>
                      </svg>
                    </span>
                  </summary>
                  <p class="ins-fq-answer"><?php echo nl2br($h($item['a'])); ?></p>
                </details>
              <?php endforeach; ?>
            </div>
          </section>
        <?php endforeach; ?>

        <div id="insFqEmpty" class="ins-fq-empty" role="status">
          <h3>No matching questions found</h3>
          <p>Try another keyword like renewals, PDF extraction, agent app, or pricing—or ask our team directly.</p>
          <a href="<?php echo $contact_url; ?>" class="ins-fq-empty-btn">Contact support →</a>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
  (function () {
    /* Smooth FAQ accordion open/close */
    var items = document.querySelectorAll('details.ins-fq-item');
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!reduceMotion && typeof Element.prototype.animate === 'function') {
      items.forEach(function (el) {
        var summary = el.querySelector('summary.ins-fq-summary');
        if (!summary) return;
        var anim = null;
        var isClosing = false;
        var isExpanding = false;

        summary.addEventListener('click', function (e) {
          e.preventDefault();
          el.style.overflow = 'hidden';

          if (isClosing || !el.open) {
            el.style.height = el.offsetHeight + 'px';
            el.open = true;
            window.requestAnimationFrame(function () {
              isExpanding = true;
              var startH = el.offsetHeight + 'px';
              el.style.height = 'auto';
              var endH = el.offsetHeight + 'px';
              el.style.height = startH;
              if (anim) anim.cancel();
              anim = el.animate({ height: [startH, endH] }, {
                duration: 240,
                easing: 'cubic-bezier(0.22, 1, 0.36, 1)'
              });
              anim.onfinish = function () {
                el.style.height = el.style.overflow = '';
                anim = null;
                isExpanding = false;
                isClosing = false;
              };
            });
          } else if (isExpanding || el.open) {
            isClosing = true;
            var startH = el.offsetHeight + 'px';
            var endH = summary.offsetHeight + 'px';
            if (anim) anim.cancel();
            anim = el.animate({ height: [startH, endH] }, {
              duration: 200,
              easing: 'cubic-bezier(0.22, 1, 0.36, 1)'
            });
            anim.onfinish = function () {
              el.open = false;
              el.style.height = el.style.overflow = '';
              anim = null;
              isClosing = false;
              isExpanding = false;
            };
          }
        });
      });
    }

    /* Live search filtering across categories */
    var searchInput = document.getElementById('insFqSearch');
    var clearBtn    = document.getElementById('insFqSearchClear');
    var groups      = document.querySelectorAll('.ins-fq-group');
    var emptyState  = document.getElementById('insFqEmpty');
    var catPills    = document.querySelectorAll('.ins-fq-cat-pill');

    function filterFaqs() {
      var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
      if (clearBtn) {
        clearBtn.classList.toggle('is-visible', q.length > 0);
      }

      var totalVisible = 0;
      groups.forEach(function (group) {
        var groupVisible = 0;
        group.querySelectorAll('details.ins-fq-item').forEach(function (item) {
          var hay = item.getAttribute('data-search') || '';
          var match = (q === '' || hay.indexOf(q) !== -1);
          item.classList.toggle('is-hidden', !match);
          if (match) groupVisible++;
        });
        group.classList.toggle('is-hidden', groupVisible === 0);
        totalVisible += groupVisible;
      });

      if (emptyState) {
        emptyState.classList.toggle('is-visible', totalVisible === 0);
      }
    }

    if (searchInput) {
      searchInput.addEventListener('input', filterFaqs);
    }

    if (clearBtn && searchInput) {
      clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterFaqs();
        searchInput.focus();
      });
    }

    /* Highlight clicked category pill & reset search if user clicks a hidden category */
    catPills.forEach(function (pill) {
      pill.addEventListener('click', function () {
        catPills.forEach(function (p) { p.classList.remove('is-active'); });
        pill.classList.add('is-active');
        if (searchInput && searchInput.value.trim() !== '') {
          searchInput.value = '';
          filterFaqs();
        }
      });
    });
  })();
</script>
