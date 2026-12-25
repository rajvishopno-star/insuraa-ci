<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

/* ---------- Verified WhatsApp & contact destinations from dynamic $setting ---------- */
$mobiles = [];
if (!empty($setting['mobile'])) {
    $decoded_mobiles = json_decode($setting['mobile'], true);
    if (is_array($decoded_mobiles)) {
        $mobiles = array_values(array_filter(array_map('trim', $decoded_mobiles)));
    } elseif (is_string($setting['mobile'])) {
        $mobiles = [trim($setting['mobile'])];
    }
}
if (empty($mobiles) && !empty($setting['bookdemonumber'])) {
    $mobiles = [trim($setting['bookdemonumber'])];
}
$primary_mobile = $mobiles[0] ?? '';

$wa_source = !empty($setting['whatsapp'])
    ? $setting['whatsapp']
    : (!empty($setting['bookdemonumber']) ? $setting['bookdemonumber'] : $primary_mobile);
$wa_digits = preg_replace('/\D+/', '', (string) $wa_source);
if (strlen($wa_digits) === 10) {
    $wa_digits = '91' . $wa_digits;
}
$wa_base = !empty($wa_digits) ? ('https://wa.me/' . $wa_digits) : '';

/* ---------- Centralized Insuraa Pricing Plans Config ---------- */
$pricing_plans = [
    [
        'id'               => 'starter',
        'name'             => 'Starter',
        'tagline'          => 'Simple digital CRM and policy records for new individual advisors.',
        'cap'              => 'Up to 250 customers · Single user',
        'featured'         => false,
        'badge'            => '1 Year Plan',
        'has_tabs'         => false,
        'default_duration' => '1y',
        'durations'        => [
            '1y' => ['label' => '1 Year', 'price' => '₹2,499'],
        ],
        'features'         => [
            ['label' => 'Policy Limit',       'type' => 'badge', 'value' => '250'],
            ['label' => 'AI Credits',         'type' => 'badge', 'value' => '250'],
            ['label' => 'Reports',            'type' => 'check'],
            ['label' => 'Sub-Agents',         'type' => 'cross'],
            ['label' => 'Mobile Application', 'type' => 'cross'],
            ['label' => 'AI Limit Add-on',    'type' => 'text',  'value' => '₹1.5 per additional'],
        ],
    ],
    [
        'id'               => 'basic',
        'name'             => 'Basic',
        'tagline'          => 'Essential CRM & policy storage for individual advisors getting organised.',
        'cap'              => 'Up to 1000 customers · Single user',
        'featured'         => false,
        'badge'            => 'Popular Plan',
        'has_tabs'         => false,
        'default_duration' => '1y',
        'durations'        => [
            '1y' => ['label' => '1 Year', 'price' => '₹4,999'],
        ],
        'features'         => [
            ['label' => 'Policy Limit',       'type' => 'badge', 'value' => '1,000'],
            ['label' => 'AI Credits',         'type' => 'badge', 'value' => '1,000'],
            ['label' => 'Sub-Agents',         'type' => 'badge', 'value' => '10'],
            ['label' => 'Reports',            'type' => 'check'],
            ['label' => 'Mobile Application', 'type' => 'check'],
            ['label' => 'AI Limit Add-on',    'type' => 'text',  'value' => '₹1.5 per additional '],
        ],
    ],
    [
        'id'               => 'business',
        'name'             => 'Standard',
        'tagline'          => 'Wider capacity, leads, and automation built for growing insurance agencies.',
        'cap'              => 'Up to 1 Lakh Customers & Policies',
        'featured'         => false,
        'enterprise'       => false,
        'badge'            => 'Most Popular',
        'has_tabs'         => true,
        'default_duration' => '6m',
        'durations'        => [
            '6m' => ['label' => '6 Months', 'price' => '₹7,999',  'period' => '/ 6 Months'],
            '1y' => ['label' => '1 Year',   'price' => '₹14,999', 'period' => '+ GST / Year'],
        ],
        'features'         => [
            ['label' => 'Policy Limit',          'type' => 'badge', 'value' => 'Up to 1 Lakh'],
            ['label' => 'Customers',             'type' => 'badge', 'value' => 'Up to 1 Lakh'],
            ['label' => 'Agents, Users & Staff', 'type' => 'badge', 'value' => 'Up to 1,000'],
              ['label' => 'AI Limit',              'type' => 'badge', 'value' => '1,000'],
            ['label' => 'Mobile Application',    'type' => 'check'],
            ['label' => 'White-label Website',   'type' => 'check'],
          
            ['label' => 'AI Limit Add-on',       'type' => 'text',  'value' => '₹1.5 per additional '],
        ],
    ],
    [
        'id'               => 'advanced',
        'name'             => 'Premium',
        'tagline'          => 'Custom software, branded mobile app, and APIs built around your workflows.',
        'cap'              => 'Official WhatsApp API · 2,000 AI Limit',
        'featured'         => false,
        'enterprise'       => false,
        'badge'            => 'Enterprise',
        'has_tabs'         => true,
        'default_duration' => '6m',
        'durations'        => [
            '6m' => ['label' => '6 Months', 'price' => '₹13,999', 'period' => '/ 6 Months'],
            '1y' => ['label' => '1 Year',   'price' => '₹24,999', 'period' => '+ GST / Year'],
        ],
        'features'         => [
            ['label' => 'Policy Limit',          'type' => 'badge', 'value' => 'Up to 1 Lakh'],
            ['label' => 'Customers',             'type' => 'badge', 'value' => 'Up to 1 Lakh'],
            ['label' => 'Agents, Users & Staff', 'type' => 'badge', 'value' => 'Up to 1,000'],
               ['label' => 'AI Limit',              'type' => 'badge', 'value' => '2,000'],
            ['label' => 'Mobile Application',    'type' => 'check'],
            ['label' => 'White-label Website',   'type' => 'check'],
              ['label' => 'Official WhatsApp API', 'type' => 'check'],
         
          
            ['label' => 'AI Limit Add-on',       'type' => 'text',  'value' => '₹1.5 per additional '],
        ],
    ],
];

/* ---------- Redesigned 4-card platform value showcase ---------- */
$capability_cards = [
    [
        'title'  => '11 Fields',
        'desc'   => 'Read by AI policy extraction.',
        'meta'   => ['Holder', 'Policy No', 'Dates', 'Premium'],
        'accent' => 'brand',
        'tag'    => 'AI PDF Reader',
        'icon'   => '<path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"/><path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z"/>',
    ],
    [
        'title'  => 'Life & General',
        'desc'   => 'Health, Motor, Fire, Marine & Travel.',
        'meta'   => ['Life', 'Health', 'Motor', 'Commercial'],
        'accent' => 'mint',
        'tag'    => 'All Lines',
        'icon'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
    ],
    [
        'title'  => 'Web + Apps',
        'desc'   => 'Android & iOS agent and customer apps.',
        'meta'   => ['Web CRM', 'Agent App', 'Customer App'],
        'accent' => 'violet',
        'tag'    => 'Cross-Platform',
        'icon'   => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
    ],
    [
        'title'  => 'WhatsApp API',
        'desc'   => 'Automated renewal reminders.',
        'meta'   => ['0–7d Alerts', '30d Queue', 'Direct Follow-up'],
        'accent' => 'amber',
        'tag'    => 'Automation',
        'icon'   => '<path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"/>',
    ],
];

/* ---------- Comparison table matrix ---------- */
$compare_rows = [
    ['Customer capacity', 'Up to 100', 'Up to 1,000', 'Custom scale'],
    ['Customer management', true, true, true],
    ['Policy management (Life & General)', true, true, true],
    ['Document management & cloud vault', true, true, true],
    ['Public profile & data export', true, true, true],
    ['Renewal management & alerts', 'Core calendar', true, true],
    ['Agent & sub-agent collaboration', false, true, true],
    ['Customer leads & marketing tools', false, true, true],
    ['WhatsApp reminders & follow-ups', false, true, true],
    ['Quotations, payments & claims', 'Standard', true, 'Tailored'],
    ['Reports & analytics', 'Basic', 'Advanced', 'Personalized'],
    ['AI-powered policy extraction', false, 'Included', 'AI Insights + Custom'],
    ['Role & permission management', 'Single admin', 'Multi-user access', 'Granular agency roles'],
    ['Custom branded app & API integration', false, false, true],
    ['Support & onboarding', 'Email support', 'Priority support', 'Dedicated manager'],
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

  .ins-pr-main {
    --pr-ink: #0f1424;
    --pr-ink-2: #344054;
    --pr-muted: #5b6478;
    --pr-muted-2: #667085;
    --pr-line: #e4e7ec;
    --pr-sand: #f6f5f0;
    --pr-sand-line: #e6e3d9;
    --pr-brand: var(--primary-color, #2b439b);
    --pr-brand-hover: var(--primary-hover, #21347a);
    --pr-brand-50: #eef2fb;
    --pr-brand-100: #dbe2f6;
    --pr-mint: var(--secondary-color, #18cb96);
    --pr-mint-50: #e8fbf5;
    --pr-ok: #0b7a5a;
    --pr-violet: #6d3fd4;
    --pr-violet-50: #f3effe;
    --pr-amber: #b45309;
    --pr-amber-50: #fff7ed;
    --pr-navy: #0b1240;
    --pr-ease: cubic-bezier(0.22, 1, 0.36, 1);
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    color: var(--pr-ink);
    background-color: #ffffff;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-pr-main *,
  .ins-pr-main *::before,
  .ins-pr-main *::after {
    box-sizing: border-box;
  }

  .ins-pr-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
  }

  #pricing-plans,
  #pr-capabilities,
  #compare-plans,
  #agency-estimator,
  #faq {
    scroll-margin-top: 96px;
  }

  .ins-pr-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-pr-container {
      padding: 0 32px;
    }
  }

  /* ===== 1. Hero ===== */
  .ins-pr-hero-wrap {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.11), transparent 60%),
      linear-gradient(180deg, #f6f5f0 0%, #ffffff 100%);
  }

  .ins-pr-grid-lines {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background-image:
      linear-gradient(to right, rgba(15, 20, 36, 0.04) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(15, 20, 36, 0.04) 1px, transparent 1px);
    background-size: 64px 64px;
    mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 90%);
    -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 90%);
  }

  .ins-pr-hero {
    position: relative;
    padding: 132px 0 36px;
  }

  @media (min-width: 640px) {
    .ins-pr-hero {
      padding: 176px 0 48px;
    }
  }

  .ins-pr-hero-inner {
    max-width: 48rem;
    margin: 0 auto;
    text-align: center;
  }

  .ins-pr-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    line-height: 1.3;
    color: var(--pr-brand);
  }

  .ins-pr-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--pr-mint);
    flex: none;
  }

  .ins-pr-h1 {
    margin: 18px 0 0;
    font-size: 36px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: var(--pr-ink);
  }

  .ins-pr-h1 b {
    font-weight: 800;
  }

  @media (min-width: 640px) {
    .ins-pr-h1 {
      font-size: 52px;
    }
  }

  @media (min-width: 1024px) {
    .ins-pr-h1 {
      font-size: 58px;
    }
  }

  .ins-pr-hero-lead {
    margin: 18px auto 0;
    max-width: 39rem;
    font-size: 16.5px;
    line-height: 1.65;
    color: var(--pr-muted);
    text-wrap: pretty;
  }

  @media (min-width: 640px) {
    .ins-pr-hero-lead {
      font-size: 17.5px;
    }
  }

  .ins-pr-jump-bar {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 4px;
    margin-top: 28px;
    padding: 5px;
    border-radius: 9999px;
    border: 1px solid var(--pr-sand-line);
    background-color: #ffffff;
    box-shadow: 0 4px 18px -6px rgba(15, 20, 36, 0.09);
  }

  .ins-pr-jump-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 9999px;
    font-size: 13px;
    font-weight: 700;
    color: var(--pr-ink-2);
    text-decoration: none !important;
    transition: background-color 0.22s var(--pr-ease), color 0.22s var(--pr-ease), transform 0.2s var(--pr-ease);
  }

  .ins-pr-jump-pill:hover {
    background-color: var(--pr-sand);
    color: var(--pr-ink);
  }

  .ins-pr-jump-pill.is-active {
    background-color: var(--pr-navy);
    color: #ffffff;
  }

  .ins-pr-jump-pill-badge {
    display: inline-block;
    padding: 2px 7px;
    border-radius: 9999px;
    background-color: var(--pr-mint-50);
    color: var(--pr-ok);
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.02em;
  }

  /* ===== 2. Premium Four-Card SaaS Pricing Section ===== */
  .ins-pr-cards-sec {
    padding: 16px 0 64px;
    background-color: #ffffff;
  }

  @media (min-width: 640px) {
    .ins-pr-cards-sec {
      padding: 22px 0 80px;
    }
  }

  .ins-pr-cards-sec .ins-pr-container {
    max-width: 1340px;
  }

  .ins-pr-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 20px;
    align-items: stretch;
  }

  @media (min-width: 640px) {
    .ins-pr-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
    }
  }

  @media (min-width: 1024px) {
    .ins-pr-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 18px;
    }
  }

  @media (min-width: 1280px) {
    .ins-pr-grid {
      gap: 22px;
    }
  }

  .ins-pr-card {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    background-color: #ffffff;
    box-shadow: 0 1px 3px rgba(15, 20, 36, 0.04), 0 10px 24px -18px rgba(15, 20, 36, 0.12);
    transition: box-shadow 0.22s ease, border-color 0.22s ease;
  }

  .ins-pr-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(15, 20, 36, 0.06), 0 14px 30px -18px rgba(43, 67, 155, 0.16);
  }

  /* Clean Simple Card Header */
  .ins-pr-card-head {
    position: relative;
    padding: 22px 20px 16px;
    background-color: #ffffff;
    border-bottom: 1px solid #edf1f7;
  }

  @media (min-width: 1240px) {
    .ins-pr-card-head {
      padding: 24px 22px 18px;
    }
  }

  .ins-pr-card-head-inner {
    position: relative;
  }

  .ins-pr-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    min-height: 28px;
  }

  .ins-pr-plan-name {
    margin: 0;
    font-size: 19.5px;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.025em;
    color: var(--pr-ink);
  }

  .ins-pr-plan-badge {
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
    padding: 4px 10px;
    border-radius: 9999px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.055em;
    text-transform: uppercase;
    background-color: var(--pr-brand-50);
    color: var(--pr-brand);
    border: 1px solid var(--pr-brand-100);
    white-space: nowrap;
  }

  .ins-pr-plan-tagline {
    margin: 10px 0 0;
    font-size: 13px;
    line-height: 1.5;
    color: var(--pr-muted);
    min-height: 60px;
  }

  .ins-pr-card-body {
    position: relative;
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 18px 20px 22px;
  }

  @media (min-width: 1240px) {
    .ins-pr-card-body {
      padding: 20px 22px 24px;
    }
  }

  /* Duration Selector & Reserved Fixed Row */
  .ins-pr-duration-row {
    height: 40px;
    display: flex;
    align-items: stretch;
  }

  .ins-pr-duration-fixed {
    width: 100%;
    height: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 0 12px;
    border-radius: 9999px;
    background-color: var(--pr-brand-50);
    border: 1px solid #dbe4f8;
    color: var(--pr-brand);
    font-size: 12.5px;
    font-weight: 700;
    white-space: nowrap;
  }

  .ins-pr-duration-tabs {
    width: 100%;
    height: 100%;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 4px;
    padding: 3px;
    border-radius: 9999px;
    background-color: var(--pr-brand-50);
    border: 1px solid #dbe4f8;
  }

  .ins-pr-duration-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    padding: 0 8px;
    border: 0;
    border-radius: 9999px;
    background-color: transparent;
    color: #3a4970;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.22s var(--pr-ease), color 0.22s var(--pr-ease), box-shadow 0.22s var(--pr-ease);
  }

  .ins-pr-duration-tab:hover:not(.is-active) {
    background-color: rgba(43, 67, 155, 0.08);
    color: var(--pr-brand);
  }

  .ins-pr-duration-tab.is-active {
    background-color: var(--pr-brand);
    color: #ffffff;
    box-shadow: 0 4px 12px -3px rgba(43, 67, 155, 0.52);
  }

  .ins-pr-duration-tab:focus-visible {
    outline: 2px solid var(--pr-brand);
    outline-offset: 2px;
  }

  /* Price Focal Block */
  .ins-pr-price-box {
    padding: 18px 0 16px;
    border-bottom: 1px solid #edf1f7;
    min-height: 98px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .ins-pr-price-row {
    display: flex;
    align-items: baseline;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
  }

  .ins-pr-price {
    display: inline-block;
    font-size: clamp(30px, 2.3vw, 37px);
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.04em;
    font-variant-numeric: tabular-nums;
    color: var(--pr-ink);
    transition: opacity 0.18s ease, transform 0.18s ease;
  }

  .ins-pr-price.is-switching {
    opacity: 0.35;
    transform: translateY(-2px);
  }

  .ins-pr-price-period {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--pr-muted-2);
    white-space: nowrap;
  }

  .ins-pr-cap {
    margin: 9px 0 0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.35;
    color: var(--pr-brand);
    white-space: nowrap;
  }

  .ins-pr-cap-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--pr-mint);
    flex: none;
  }

  .ins-pr-list-label {
    margin: 16px 0 11px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--pr-muted-2);
  }

  .ins-pr-feat-list {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 10px;
    flex: 1;
    align-content: start;
  }

  .ins-pr-feat-item {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    font-size: 13.5px;
    line-height: 1.45;
    color: var(--pr-ink-2);
  }

  .ins-pr-feat-icon {
    flex: none;
    width: 18px;
    height: 18px;
    margin-top: 1px;
    border-radius: 9999px;
    display: grid;
    place-items: center;
    background-color: var(--pr-brand-50);
    color: var(--pr-brand);
  }

  .ins-pr-feat-item--spec {
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 26px;
  }

  .ins-pr-feat-label {
    font-weight: 500;
    color: var(--pr-ink-2);
  }

  .ins-pr-feat-val {
    margin-left: auto;
    text-align: right;
    font-weight: 500;
    color: var(--pr-ink-2);
  }

  .ins-pr-feat-qty {
    flex: none;
    margin-left: auto;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 48px;
    height: 24px;
    padding: 0 10px;
    border-radius: 9999px;
    background-color: var(--pr-brand-50);
    border: 1px solid var(--pr-brand-100);
    color: var(--pr-brand);
    font-size: 12px;
    font-weight: 700;
    line-height: 1;
    font-variant-numeric: tabular-nums;
  }

  .ins-pr-feat-status {
    flex: none;
    margin-left: auto;
    width: 24px;
    height: 24px;
    border-radius: 9999px;
    display: grid;
    place-items: center;
  }

  .ins-pr-feat-status.is-check {
    background-color: #dcfce7;
    color: #16a34a;
  }

  .ins-pr-feat-status.is-cross {
    background-color: #fee2e2;
    color: #dc2626;
  }

  /* Simple Uniform Card Body & Price Block */
  .ins-pr-card--fixed-tier .ins-pr-card-body {
    padding-top: 18px;
  }

  .ins-pr-fixed-price-panel {
    position: relative;
    padding: 16px;
    border-radius: 14px;
    background-color: #f8fafc;
    border: 1px solid #e6ecf5;
    min-height: 120px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    margin-bottom: 6px;
  }

  .ins-pr-fixed-price-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
  }

  .ins-pr-fixed-term-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 9999px;
    background-color: #ffffff;
    border: 1px solid #dbe4f8;
    color: var(--pr-brand);
    font-size: 11px;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
  }

  .ins-pr-fixed-price-top .ins-pr-duration-tabs {
    height: 30px;
    padding: 2px;
    background-color: #ffffff;
    border-color: #dbe4f8;
  }

  .ins-pr-fixed-price-top .ins-pr-duration-tab {
    font-size: 11.5px;
    padding: 0 6px;
  }

  .ins-pr-fixed-price-panel .ins-pr-price {
    color: var(--pr-brand);
  }

  .ins-pr-fixed-price-divider {
    height: 1px;
    margin-top: 14px;
    background-color: #edf1f7;
  }

  .ins-pr-card--spec-list .ins-pr-list-label {
    margin: 14px 0 6px;
  }

  .ins-pr-card--spec-list .ins-pr-feat-list {
    gap: 0;
  }

  .ins-pr-card--spec-list .ins-pr-feat-item--spec {
    padding: 11px 6px;
    border-bottom: 1px solid #edf1f7;
    min-height: 46px;
    border-radius: 8px;
    transition: background-color 0.18s ease;
  }

  .ins-pr-card--spec-list .ins-pr-feat-item--spec:hover {
    background-color: rgba(43, 67, 155, 0.03);
  }

  .ins-pr-card--spec-list .ins-pr-feat-item--spec:first-child {
    padding-top: 9px;
    min-height: 44px;
  }

  .ins-pr-card--spec-list .ins-pr-feat-item--spec:last-child {
    border-bottom: 0;
    padding-bottom: 6px;
  }

  .ins-pr-card--spec-list .ins-pr-feat-qty {
    background-color: #eaf0fc;
    border-color: #cfe0fa;
    color: var(--pr-brand);
    white-space: nowrap;
  }

  .ins-pr-price-box .ins-pr-price-row {
    flex-wrap: wrap;
    row-gap: 4px;
  }

  .ins-pr-price-box .ins-pr-price {
    font-size: clamp(27px, 2.15vw, 34px);
  }

  .ins-pr-addon-note {
    margin-top: 14px;
    padding: 10px 12px;
    border-radius: 12px;
    background-color: var(--pr-brand-50);
    border: 1px solid var(--pr-brand-100);
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 12.5px;
    font-weight: 600;
    line-height: 1.4;
    color: var(--pr-brand);
  }

  .ins-pr-addon-note svg {
    flex: none;
    margin-top: 2px;
    color: var(--pr-brand);
  }

  .ins-pr-card-btn {
    margin-top: 22px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 46px;
    width: 100%;
    padding: 0 18px;
    border-radius: 9999px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none !important;
    transition: background-color 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    border: 0;
    background-color: var(--pr-brand);
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(43, 67, 155, 0.20);
  }

  .ins-pr-card-btn-arrow {
    display: grid;
    width: 24px;
    height: 24px;
    flex: none;
    place-items: center;
    border-radius: 9999px;
    background-color: rgba(24, 203, 150, 0.22);
    color: var(--pr-mint);
    transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-pr-card-btn:hover {
    background-color: var(--pr-brand-hover);
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(43, 67, 155, 0.28);
  }

  .ins-pr-card-btn:hover .ins-pr-card-btn-arrow {
    transform: translateX(2px);
  }

  .ins-pr-cards-foot {
    margin: 28px auto 0;
    text-align: center;
    font-size: 13px;
    color: var(--pr-muted-2);
  }

  /* ===== 3. Redesigned 4-Card Platform Capabilities Section ===== */
  .ins-pr-cap-sec {
    padding: 64px 0;
    background-color: var(--pr-sand);
    border-top: 1px solid var(--pr-sand-line);
    border-bottom: 1px solid var(--pr-sand-line);
  }

  @media (min-width: 640px) {
    .ins-pr-cap-sec {
      padding: 76px 0;
    }
  }

  .ins-pr-cap-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-pr-cap-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
    }
  }

  @media (min-width: 1024px) {
    .ins-pr-cap-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-pr-cap-card {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 26px 24px;
    border-radius: 24px;
    border: 1px solid var(--pr-sand-line);
    background-color: #ffffff;
    box-shadow: 0 2px 6px rgba(15, 20, 36, 0.03), 0 12px 28px -20px rgba(15, 20, 36, 0.12);
    transition: transform 0.26s var(--pr-ease), box-shadow 0.26s var(--pr-ease), border-color 0.26s var(--pr-ease);
  }

  .ins-pr-cap-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 22px 44px -22px rgba(15, 20, 36, 0.16);
    border-color: rgba(43, 67, 155, 0.28);
  }

  .ins-pr-cap-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .ins-pr-cap-ico {
    display: grid;
    place-items: center;
    width: 46px;
    height: 46px;
    border-radius: 14px;
    transition: transform 0.26s var(--pr-ease);
  }

  .ins-pr-cap-card:hover .ins-pr-cap-ico {
    transform: scale(1.06);
  }

  .ins-pr-cap-ico.is-brand {
    background-color: var(--pr-brand-50);
    color: var(--pr-brand);
  }

  .ins-pr-cap-ico.is-mint {
    background-color: var(--pr-mint-50);
    color: var(--pr-ok);
  }

  .ins-pr-cap-ico.is-violet {
    background-color: var(--pr-violet-50);
    color: var(--pr-violet);
  }

  .ins-pr-cap-ico.is-amber {
    background-color: var(--pr-amber-50);
    color: var(--pr-amber);
  }

  .ins-pr-cap-tag {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 9999px;
    background-color: var(--pr-sand);
    color: var(--pr-muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.03em;
  }

  .ins-pr-cap-title {
    margin: 22px 0 0;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.025em;
    color: var(--pr-ink);
  }

  .ins-pr-cap-desc {
    margin: 8px 0 0;
    font-size: 14.5px;
    line-height: 1.55;
    color: var(--pr-muted);
  }

  .ins-pr-cap-chips {
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid #f1f3f7;
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
  }

  .ins-pr-cap-chip {
    display: inline-flex;
    align-items: center;
    padding: 4px 9px;
    border-radius: 8px;
    background-color: #f8f9fb;
    border: 1px solid #eaecf2;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--pr-ink-2);
  }

  /* ===== Shared Section Headers ===== */
  .ins-pr-sec {
    padding: 64px 0;
  }

  @media (min-width: 640px) {
    .ins-pr-sec {
      padding: 80px 0;
    }
  }

  .ins-pr-sec--sand {
    background-color: var(--pr-sand);
  }

  .ins-pr-sec-head {
    max-width: 44rem;
    margin: 0 auto 38px;
    text-align: center;
  }

  @media (min-width: 640px) {
    .ins-pr-sec-head {
      margin-bottom: 48px;
    }
  }

  .ins-pr-h2 {
    margin: 14px 0 0;
    font-size: 30px;
    font-weight: 500;
    line-height: 1.08;
    letter-spacing: -0.035em;
    color: var(--pr-ink);
    text-wrap: balance;
  }

  @media (min-width: 640px) {
    .ins-pr-h2 {
      font-size: 40px;
    }
  }

  @media (min-width: 1024px) {
    .ins-pr-h2 {
      font-size: 44px;
    }
  }

  .ins-pr-h2 b {
    font-weight: 800;
  }

  .ins-pr-sec-sub {
    margin: 14px auto 0;
    max-width: 36rem;
    font-size: 15.5px;
    line-height: 1.65;
    color: var(--pr-muted);
  }

  /* ===== 4. Compare Plans Table ===== */
  .ins-pr-swipe-hint {
    display: block;
    margin-bottom: 10px;
    text-align: right;
    font-size: 12px;
    font-weight: 700;
    color: var(--pr-brand);
  }

  @media (min-width: 720px) {
    .ins-pr-swipe-hint {
      display: none;
    }
  }

  .ins-pr-table-card {
    max-width: 1060px;
    margin: 0 auto;
    overflow-x: auto;
    border-radius: 24px;
    border: 1px solid var(--pr-sand-line);
    background-color: #ffffff;
    box-shadow: 0 4px 20px -8px rgba(15, 20, 36, 0.08);
  }

  .ins-pr-table {
    width: 100%;
    min-width: 660px;
    border-collapse: collapse;
    text-align: left;
    font-size: 13.5px;
  }

  .ins-pr-table thead tr {
    border-bottom: 1px solid var(--pr-sand-line);
    background-color: var(--pr-sand);
  }

  .ins-pr-table th {
    padding: 18px 18px;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--pr-muted);
    vertical-align: middle;
  }

  .ins-pr-table th.is-feature-col {
    width: 38%;
  }

  .ins-pr-table th.is-biz-col,
  .ins-pr-table td.is-biz-col {
    background-color: var(--pr-brand-50);
  }

  .ins-pr-table th.is-biz-col {
    color: var(--pr-brand);
  }

  .ins-pr-table-pill {
    display: inline-block;
    margin-left: 6px;
    padding: 2px 7px;
    border-radius: 9999px;
    background-color: var(--pr-brand);
    color: #ffffff;
    font-size: 9.5px;
    font-weight: 800;
    vertical-align: middle;
  }

  .ins-pr-table tbody tr {
    border-bottom: 1px solid var(--pr-line);
    transition: background-color 0.16s ease;
  }

  .ins-pr-table tbody tr:hover {
    background-color: #faf9f6;
  }

  .ins-pr-table tbody tr:hover td.is-biz-col {
    background-color: #e4ebfa;
  }

  .ins-pr-table tbody tr:last-child {
    border-bottom: 0;
  }

  .ins-pr-table td {
    padding: 15px 18px;
    color: var(--pr-ink-2);
    vertical-align: middle;
    line-height: 1.45;
  }

  .ins-pr-table td.is-label {
    font-weight: 700;
    color: var(--pr-ink);
  }

  .ins-pr-table td.is-center,
  .ins-pr-table th.is-center {
    text-align: center;
  }

  .ins-pr-cell-check {
    display: inline-grid;
    place-items: center;
    width: 24px;
    height: 24px;
    border-radius: 9999px;
    background-color: var(--pr-mint-50);
    color: var(--pr-ok);
  }

  .ins-pr-cell-dash {
    color: #98a2b3;
    font-weight: 700;
  }

  .ins-pr-cell-text {
    font-size: 13px;
    font-weight: 700;
    color: var(--pr-ink);
  }

  .ins-pr-table-note {
    margin: 18px auto 0;
    max-width: 44rem;
    text-align: center;
    font-size: 13.5px;
    color: var(--pr-muted-2);
  }

  /* ===== 5. Which Plan Is Right For You? ===== */
  .ins-pr-fit-grid {
    max-width: 1060px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
  }

  @media (min-width: 768px) {
    .ins-pr-fit-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-pr-fit-card {
    border-radius: 24px;
    border: 1px solid var(--pr-sand-line);
    background-color: #ffffff;
    padding: 26px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.25s var(--pr-ease), box-shadow 0.25s var(--pr-ease), border-color 0.25s var(--pr-ease);
  }

  .ins-pr-fit-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 20px 44px -26px rgba(15, 20, 36, 0.16);
  }

  .ins-pr-fit-card.is-highlight {
    border: 2px solid var(--pr-brand);
    box-shadow: 0 22px 46px -26px rgba(43, 67, 155, 0.35);
  }

  .ins-pr-fit-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 9999px;
    background-color: var(--pr-sand);
    color: var(--pr-muted);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 14px;
  }

  .ins-pr-fit-card.is-highlight .ins-pr-fit-pill {
    background-color: var(--pr-brand-50);
    color: var(--pr-brand);
  }

  .ins-pr-fit-title {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: var(--pr-ink);
  }

  .ins-pr-fit-copy {
    margin: 10px 0 0;
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--pr-muted);
  }

  .ins-pr-fit-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 18px;
    font-size: 14px;
    font-weight: 700;
    color: var(--pr-brand) !important;
    text-decoration: none !important;
    transition: gap 0.2s var(--pr-ease);
  }

  .ins-pr-fit-link:hover {
    gap: 10px;
  }

  /* ===== 6. Compact SaaS Agency Workload Estimator ===== */
  .ins-pr-calc-sec {
    padding: 28px 0 32px;
    background-color: #ffffff;
  }

  @media (min-width: 640px) {
    .ins-pr-calc-sec {
      padding: 36px 0 40px;
    }
  }

  .ins-pr-calc-box {
    position: relative;
    max-width: 1060px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 26px;
    background-color: var(--pr-navy);
    color: #ffffff;
    padding: 26px 20px;
    box-shadow: 0 28px 60px -26px rgba(11, 18, 64, 0.45);
  }

  @media (min-width: 640px) {
    .ins-pr-calc-box {
      padding: 32px 34px;
    }
  }

  .ins-pr-calc-glow {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
      radial-gradient(45% 65% at 10% 10%, rgba(43, 67, 155, 0.44), transparent 65%),
      radial-gradient(40% 60% at 94% 94%, rgba(24, 203, 150, 0.16), transparent 65%);
  }

  .ins-pr-calc-header {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }

  @media (min-width: 860px) {
    .ins-pr-calc-header {
      flex-direction: row;
      align-items: flex-end;
      justify-content: space-between;
    }
  }

  .ins-pr-calc-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--pr-mint);
    margin-bottom: 6px;
  }

  .ins-pr-calc-title {
    margin: 0;
    font-size: 24px;
    font-weight: 500;
    line-height: 1.12;
    letter-spacing: -0.03em;
    color: #ffffff;
  }

  .ins-pr-calc-title b {
    font-weight: 800;
  }

  @media (min-width: 640px) {
    .ins-pr-calc-title {
      font-size: 30px;
    }
  }

  .ins-pr-calc-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    line-height: 1.45;
    color: rgba(255, 255, 255, 0.72);
  }

  .ins-pr-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    flex-shrink: 0;
  }

  .ins-pr-preset-btn {
    padding: 6px 12px;
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    background-color: rgba(255, 255, 255, 0.06);
    color: rgba(255, 255, 255, 0.88);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.2s var(--pr-ease), border-color 0.2s var(--pr-ease), color 0.2s var(--pr-ease), transform 0.18s var(--pr-ease);
  }

  .ins-pr-preset-btn:hover {
    background-color: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.35);
    transform: translateY(-1px);
  }

  .ins-pr-preset-btn.is-active {
    background-color: var(--pr-mint);
    border-color: var(--pr-mint);
    color: var(--pr-navy);
  }

  .ins-pr-calc-grid {
    position: relative;
    margin-top: 22px;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 20px;
    align-items: center;
  }

  @media (min-width: 900px) {
    .ins-pr-calc-grid {
      grid-template-columns: 1.12fr 0.88fr;
      gap: 28px;
    }
  }

  .ins-pr-slider-group {
    display: grid;
    gap: 10px;
  }

  .ins-pr-control-card {
    padding: 13px 15px 14px;
    border-radius: 14px;
    background-color: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.11);
    transition: border-color 0.22s var(--pr-ease), background-color 0.22s var(--pr-ease), transform 0.22s var(--pr-ease);
  }

  .ins-pr-control-card:hover {
    background-color: rgba(255, 255, 255, 0.085);
    border-color: rgba(255, 255, 255, 0.22);
  }

  .ins-pr-control-card:focus-within {
    background-color: rgba(255, 255, 255, 0.095);
    border-color: rgba(24, 203, 150, 0.55);
  }

  .ins-pr-control-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
  }

  .ins-pr-control-title-wrap {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
  }

  .ins-pr-control-ico {
    display: grid;
    place-items: center;
    width: 26px;
    height: 26px;
    border-radius: 8px;
    background-color: rgba(24, 203, 150, 0.15);
    color: var(--pr-mint);
    flex: none;
  }

  .ins-pr-control-label {
    font-size: 13px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.94);
    margin: 0;
  }

  .ins-pr-num-wrap {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 9px;
    background-color: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.18);
    flex-shrink: 0;
  }

  .ins-pr-num-input {
    width: 48px !important;
    min-width: 0 !important;
    height: 20px !important;
    min-height: 0 !important;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    background: transparent !important;
    color: #ffffff !important;
    font-family: inherit !important;
    font-size: 13.5px !important;
    font-weight: 800 !important;
    line-height: 20px !important;
    font-variant-numeric: tabular-nums;
    text-align: right;
    outline: none !important;
    -moz-appearance: textfield;
  }

  .ins-pr-num-input::-webkit-outer-spin-button,
  .ins-pr-num-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  .ins-pr-num-unit {
    font-size: 11.5px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.65);
    white-space: nowrap;
  }

  .ins-pr-range {
    -webkit-appearance: none;
    appearance: none;
    display: block;
    width: 100%;
    height: 6px;
    padding: 0 !important;
    margin: 0 !important;
    border: 0 !important;
    border-radius: 9999px;
    background: linear-gradient(to right, var(--pr-mint) 0%, var(--pr-mint) var(--fill, 50%), rgba(255, 255, 255, 0.2) var(--fill, 50%), rgba(255, 255, 255, 0.2) 100%);
    outline: none;
    cursor: pointer;
  }

  .ins-pr-range::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 9999px;
    background: #ffffff;
    border: 3px solid var(--pr-mint);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    cursor: grab;
    transition: transform 0.16s var(--pr-ease), box-shadow 0.16s var(--pr-ease);
  }

  .ins-pr-range::-webkit-slider-thumb:hover,
  .ins-pr-range:active::-webkit-slider-thumb {
    transform: scale(1.14);
    box-shadow: 0 0 0 5px rgba(24, 203, 150, 0.22);
  }

  .ins-pr-range::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 9999px;
    background: #ffffff;
    border: 3px solid var(--pr-mint);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    cursor: grab;
    transition: transform 0.16s var(--pr-ease), box-shadow 0.16s var(--pr-ease);
  }

  .ins-pr-calc-result {
    border-radius: 20px;
    background-color: #ffffff;
    color: var(--pr-ink);
    padding: 22px 24px;
    box-shadow: 0 22px 46px -18px rgba(0, 0, 0, 0.45);
  }

  .ins-pr-res-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .ins-pr-res-eyebrow {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--pr-muted-2);
  }

  .ins-pr-res-year-pill {
    padding: 3px 9px;
    border-radius: 9999px;
    background-color: var(--pr-mint-50);
    color: var(--pr-ok);
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }

  .ins-pr-res-num-row {
    margin-top: 8px;
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }

  .ins-pr-res-main-num {
    display: inline-flex;
    align-items: baseline;
    gap: 6px;
  }

  .ins-pr-res-num {
    font-size: 38px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.04em;
    font-variant-numeric: tabular-nums;
    color: var(--pr-ink);
  }

  .ins-pr-res-unit {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--pr-muted);
  }

  .ins-pr-res-days {
    font-size: 12.5px;
    font-weight: 700;
    color: var(--pr-brand);
    background-color: var(--pr-brand-50);
    padding: 4px 10px;
    border-radius: 8px;
    font-variant-numeric: tabular-nums;
  }

  .ins-pr-res-plan-row {
    margin-top: 16px;
    padding: 11px 14px;
    border-radius: 12px;
    background-color: var(--pr-sand);
    border: 1px solid var(--pr-sand-line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }

  .ins-pr-res-plan-left {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--pr-ink-2);
  }

  .ins-pr-res-plan-left svg {
    color: var(--pr-brand);
    flex: none;
  }

  .ins-pr-res-plan-name {
    font-weight: 800;
    color: var(--pr-brand);
  }

  .ins-pr-res-cap {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--pr-ok);
  }

  .ins-pr-res-cta {
    margin-top: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 46px;
    width: 100%;
    padding: 0 18px;
    border-radius: 12px;
    background-color: var(--pr-brand);
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none !important;
    box-shadow: 0 10px 22px -10px rgba(43, 67, 155, 0.72);
    transition: background-color 0.22s var(--pr-ease), transform 0.22s var(--pr-ease);
  }

  .ins-pr-res-cta:hover {
    background-color: var(--pr-brand-hover);
    color: #ffffff !important;
    transform: translateY(-1px);
  }

  .ins-pr-res-foot {
    margin-top: 11px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    font-size: 12px;
    color: var(--pr-muted-2);
  }

  .ins-pr-res-foot a {
    font-weight: 700;
    color: var(--pr-brand);
    text-decoration: none;
  }

  .ins-pr-res-foot a:hover {
    text-decoration: underline;
  }
</style>

<main id="main-content" class="ins-pr-main">
  <!-- ===== 1. Hero Section ===== -->
  <div class="ins-pr-hero-wrap">
    <div class="ins-pr-grid-lines" aria-hidden="true"></div>
    <section class="ins-pr-hero">
      <div class="ins-pr-container">
        <div class="ins-pr-hero-inner">
          <span class="ins-pr-eyebrow">
            <span class="ins-pr-eyebrow-dot" aria-hidden="true"></span>
            Pricing · Transparent Plans
          </span>
          <h1 class="ins-pr-h1">
            Simple, honest pricing for <b>your insurance agency</b>
          </h1>
          <p class="ins-pr-hero-lead">
            Pick the plan that matches your customer book, see every module included upfront, and scale from solo advisor to multi-branch agency without hidden setup fees.
          </p>

          <nav class="ins-pr-jump-bar" aria-label="Pricing sections">
            <a class="ins-pr-jump-pill is-active" href="#pricing-plans">Plans</a>
            <a class="ins-pr-jump-pill" href="#pr-capabilities">Capabilities</a>
            <a class="ins-pr-jump-pill" href="#compare-plans">Compare table</a>
            <a class="ins-pr-jump-pill" href="#agency-estimator">
              Workload calculator
              <span class="ins-pr-jump-pill-badge">Interactive</span>
            </a>
            <a class="ins-pr-jump-pill" href="#faq">FAQ</a>
          </nav>
        </div>
      </div>
    </section>
  </div>

  <!-- ===== 2. Four Upgraded Pricing Cards ===== -->
  <section id="pricing-plans" class="ins-pr-cards-sec" aria-labelledby="ins-pr-plans-label">
    <span id="ins-pr-plans-label" class="ins-pr-sr-only">Insuraa pricing plans</span>
    <div class="ins-pr-container">
      <?php $demo_base_url = function_exists('lurl') ? lurl('book-demo') : base_url('book-demo'); ?>
      <div class="ins-pr-grid">
        <?php foreach ($pricing_plans as $plan):
          $default_key = $plan['default_duration'];
          $default_opt = $plan['durations'][$default_key];
          $cta_url = $demo_base_url . '?plan=' . rawurlencode($plan['id']) . '&duration=' . rawurlencode($default_key);
        ?>
          <?php
          $has_spec_list = !empty($plan['features']) && is_array(reset($plan['features']));
          $card_cls = 'ins-pr-card ins-pr-card--fixed-tier';
          if ($has_spec_list) {
              $card_cls .= ' ins-pr-card--spec-list';
          }
          $price_period_text = $default_opt['period'] ?? ('/ ' . $default_opt['label']);
          ?>
          <article class="<?php echo $card_cls; ?>"
                   data-pr-card="<?php echo $h($plan['id']); ?>"
                   data-pr-base-url="<?php echo $h($demo_base_url); ?>"
                   data-pr-durations="<?php echo $h(json_encode($plan['durations'], JSON_UNESCAPED_UNICODE)); ?>">
            <header class="ins-pr-card-head">
              <div class="ins-pr-card-head-inner">
                <div class="ins-pr-card-top">
                  <h2 class="ins-pr-plan-name"><?php echo $h($plan['name']); ?></h2>
                  <?php if (!empty($plan['badge'])): ?>
                    <span class="ins-pr-plan-badge"><?php echo $h($plan['badge']); ?></span>
                  <?php endif; ?>
                </div>
                <p class="ins-pr-plan-tagline"><?php echo $h($plan['tagline']); ?></p>
              </div>
            </header>

            <div class="ins-pr-card-body">
              <div class="ins-pr-fixed-price-panel">
                <div class="ins-pr-fixed-price-top">
                  <?php if (!empty($plan['has_tabs'])): ?>
                    <div class="ins-pr-duration-tabs" role="tablist" aria-label="<?php echo $h($plan['name']); ?> plan duration">
                      <?php foreach ($plan['durations'] as $dur_key => $dur_info):
                        $is_active = ($dur_key === $default_key);
                      ?>
                        <button type="button"
                                class="ins-pr-duration-tab<?php echo $is_active ? ' is-active' : ''; ?>"
                                role="tab"
                                aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
                                data-pr-duration="<?php echo $h($dur_key); ?>">
                          <?php echo $h($dur_info['label']); ?>
                        </button>
                      <?php endforeach; ?>
                    </div>
                  <?php else: ?>
                    <span class="ins-pr-fixed-term-pill">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                      </svg>
                      <span><?php echo ($plan['id'] === 'starter') ? 'Fixed 1 Year' : ($h($default_opt['label']) . ' Plan'); ?></span>
                    </span>
                  <?php endif; ?>
                </div>
                <div class="ins-pr-price-row">
                  <span class="ins-pr-price" data-pr-price><?php echo $h($default_opt['price']); ?></span>
                  <span class="ins-pr-price-period" data-pr-period><?php echo $h($price_period_text); ?></span>
                </div>
                <p class="ins-pr-cap">
                  <span class="ins-pr-cap-dot" aria-hidden="true"></span>
                  <span><?php echo $h($plan['cap']); ?></span>
                </p>
              </div>
              <div class="ins-pr-fixed-price-divider" aria-hidden="true"></div>

              <p class="ins-pr-list-label">What's included</p>
              <ul class="ins-pr-feat-list">
                <?php foreach ($plan['features'] as $feat_item): ?>
                  <?php if (is_array($feat_item)): ?>
                    <li class="ins-pr-feat-item ins-pr-feat-item--spec">
                      <span class="ins-pr-feat-label"><?php echo $h($feat_item['label']); ?></span>
                      <?php if (($feat_item['type'] ?? '') === 'badge'): ?>
                        <span class="ins-pr-feat-qty"><?php echo $h($feat_item['value']); ?></span>
                      <?php elseif (($feat_item['type'] ?? '') === 'text'): ?>
                        <span class="ins-pr-feat-val"><?php echo $h($feat_item['value']); ?></span>
                      <?php elseif (($feat_item['type'] ?? '') === 'check'): ?>
                        <span class="ins-pr-feat-status is-check" role="img" aria-label="Included">
                          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                          </svg>
                        </span>
                      <?php else: ?>
                        <span class="ins-pr-feat-status is-cross" role="img" aria-label="Not included">
                          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                          </svg>
                        </span>
                      <?php endif; ?>
                    </li>
                  <?php else: ?>
                    <li class="ins-pr-feat-item">
                      <span class="ins-pr-feat-icon" aria-hidden="true">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                          <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                      </span>
                      <span><?php echo $h($feat_item); ?></span>
                    </li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>

              <?php if (!empty($plan['addon_note'])): ?>
                <div class="ins-pr-addon-note">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                  </svg>
                  <span><?php echo $h($plan['addon_note']); ?></span>
                </div>
              <?php endif; ?>

              <a class="ins-pr-card-btn" href="<?php echo $h($cta_url); ?>" data-pr-cta>
                <span><?php echo function_exists('t') ? t('common.cta.book_demo') : 'Book Free Demo'; ?></span>
                <span class="ins-pr-card-btn-arrow" aria-hidden="true">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                  </svg>
                </span>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <p class="ins-pr-cards-foot">
        Clear customer capacity per plan · Data export &amp; secure cloud storage included · Talk to our team for agency onboarding
      </p>
    </div>
  </section>

  <!-- ===== 3. Redesigned 4-Card Platform Capabilities Section ===== -->
  <section id="pr-capabilities" class="ins-pr-cap-sec" aria-labelledby="ins-pr-cap-title">
    <div class="ins-pr-container">
      <div class="ins-pr-sec-head">
        <span class="ins-pr-eyebrow">
          <span class="ins-pr-eyebrow-dot" aria-hidden="true"></span>
          Platform capabilities
        </span>
        <h2 id="ins-pr-cap-title" class="ins-pr-h2">Built for every corner of <b>your insurance book</b></h2>
        <p class="ins-pr-sec-sub">From AI policy reading to multi-line CRM, mobile apps, and WhatsApp renewal reminders.</p>
      </div>

      <div class="ins-pr-cap-grid">
        <?php foreach ($capability_cards as $cap): ?>
          <article class="ins-pr-cap-card">
            <div>
              <div class="ins-pr-cap-top">
                <span class="ins-pr-cap-ico is-<?php echo $h($cap['accent']); ?>" aria-hidden="true">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <?php echo $cap['icon']; ?>
                  </svg>
                </span>
                <span class="ins-pr-cap-tag"><?php echo $h($cap['tag']); ?></span>
              </div>

              <h3 class="ins-pr-cap-title"><?php echo $h($cap['title']); ?></h3>
              <p class="ins-pr-cap-desc"><?php echo $h($cap['desc']); ?></p>
            </div>

            <div class="ins-pr-cap-chips" aria-hidden="true">
              <?php foreach ($cap['meta'] as $chip): ?>
                <span class="ins-pr-cap-chip"><?php echo $h($chip); ?></span>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== 4. Compare Plans Side by Side ===== -->
  <section id="compare-plans" class="ins-pr-sec" aria-labelledby="ins-pr-compare-title">
    <div class="ins-pr-container">
      <div class="ins-pr-sec-head">
        <span class="ins-pr-eyebrow">
          <span class="ins-pr-eyebrow-dot" aria-hidden="true"></span>
          Side by side
        </span>
        <h2 id="ins-pr-compare-title" class="ins-pr-h2">Compare plans <b>side by side</b></h2>
        <p class="ins-pr-sec-sub">Every core module across Basic, Business, and Advanced in one clean comparison table.</p>
      </div>

      <span class="ins-pr-swipe-hint" aria-hidden="true">Swipe horizontally to compare plans →</span>
      <div class="ins-pr-table-card">
        <table class="ins-pr-table">
          <thead>
            <tr>
              <th class="is-feature-col">Capability</th>
              <th class="is-center">Basic (₹4,999)</th>
              <th class="is-center is-biz-col">
                Business (₹14,999)
                <span class="ins-pr-table-pill">Popular</span>
              </th>
              <th class="is-center">Advanced (₹24,999)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($compare_rows as $row): ?>
              <tr>
                <td class="is-label"><?php echo $h($row[0]); ?></td>
                <?php for ($col = 1; $col <= 3; $col++):
                  $val = $row[$col];
                  $biz_cls = ($col === 2) ? ' is-biz-col' : '';
                ?>
                  <td class="is-center<?php echo $biz_cls; ?>">
                    <?php if ($val === true): ?>
                      <span class="ins-pr-cell-check" aria-label="Included">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                          <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                      </span>
                    <?php elseif ($val === false): ?>
                      <span class="ins-pr-cell-dash" aria-label="Not included">—</span>
                    <?php else: ?>
                      <span class="ins-pr-cell-text"><?php echo $h($val); ?></span>
                    <?php endif; ?>
                  </td>
                <?php endfor; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <p class="ins-pr-table-note">
        Need multi-branch setup, custom workflows, or WhatsApp Business API integration walkthrough? Book a free demo and we will map it live.
      </p>
    </div>
  </section>

  <!-- ===== 5. Which Plan Is Right For You? ===== -->
  <section class="ins-pr-sec ins-pr-sec--sand" aria-labelledby="ins-pr-fit-title">
    <div class="ins-pr-container">
      <div class="ins-pr-sec-head">
        <span class="ins-pr-eyebrow">
          <span class="ins-pr-eyebrow-dot" aria-hidden="true"></span>
          Plan guidance
        </span>
        <h2 id="ins-pr-fit-title" class="ins-pr-h2">Which plan is <b>right for you?</b></h2>
      </div>

      <div class="ins-pr-fit-grid">
        <div class="ins-pr-fit-card">
          <div>
            <span class="ins-pr-fit-pill">Basic · ₹4,999</span>
            <h3 class="ins-pr-fit-title">Pick Basic if…</h3>
            <p class="ins-pr-fit-copy">
              You are an independent advisor organising up to 100 customers and need secure policy document storage, a clean dashboard, and full data export.
            </p>
          </div>
          <a class="ins-pr-fit-link" href="<?php echo base_url('contact-us?plan=1'); ?>">Start with Basic →</a>
        </div>

        <div class="ins-pr-fit-card is-highlight">
          <div>
            <span class="ins-pr-fit-pill">Business · Recommended</span>
            <h3 class="ins-pr-fit-title">Pick Business if…</h3>
            <p class="ins-pr-fit-copy">
              You run a growing agency managing up to 1,000 customers, lead follow-ups, sub-agents, automated WhatsApp reminders, and advanced analytics.
            </p>
          </div>
          <a class="ins-pr-fit-link" href="<?php echo base_url('contact-us?plan=2'); ?>">Choose Business →</a>
        </div>

        <div class="ins-pr-fit-card">
          <div>
            <span class="ins-pr-fit-pill">Advanced · ₹24,999</span>
            <h3 class="ins-pr-fit-title">Pick Advanced if…</h3>
            <p class="ins-pr-fit-copy">
              You manage a multi-team book needing your own branded software &amp; app, granular roles, custom API integrations, and a dedicated manager.
            </p>
          </div>
          <a class="ins-pr-fit-link" href="<?php echo base_url('contact-us?plan=3'); ?>">Discuss custom setup →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 6. Compact Interactive Agency Workload Calculator ===== -->
  <section id="agency-estimator" class="ins-pr-calc-sec" aria-labelledby="ins-pr-calc-heading">
    <div class="ins-pr-container">
      <div class="ins-pr-calc-box">
        <div class="ins-pr-calc-glow" aria-hidden="true"></div>

        <div class="ins-pr-calc-header">
          <div>
            <span class="ins-pr-calc-eyebrow">Workload Estimator</span>
            <h2 id="ins-pr-calc-heading" class="ins-pr-calc-title">Calculate your <b>saved time</b></h2>
            <p class="ins-pr-calc-sub">Match your monthly policy volume to see hours saved and your best plan fit.</p>
          </div>

          <div class="ins-pr-presets" role="group" aria-label="Agency size presets">
            <button type="button" class="ins-pr-preset-btn" data-customers="80" data-policies="30" data-mins="5">Solo · 80</button>
            <button type="button" class="ins-pr-preset-btn is-active" data-customers="450" data-policies="120" data-mins="6">Agency · 450</button>
            <button type="button" class="ins-pr-preset-btn" data-customers="1400" data-policies="320" data-mins="7">Multi-Team · 1,400</button>
          </div>
        </div>

        <div class="ins-pr-calc-grid">
          <div class="ins-pr-slider-group">
            <div class="ins-pr-control-card">
              <div class="ins-pr-control-top">
                <div class="ins-pr-control-title-wrap">
                  <span class="ins-pr-control-ico" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    </svg>
                  </span>
                  <label class="ins-pr-control-label" for="insPrCustomersNum">Total active customers</label>
                </div>
                <div class="ins-pr-num-wrap">
                  <input id="insPrCustomersNum" class="ins-pr-num-input" type="number" min="50" max="2500" step="10" value="450" aria-label="Total active customers">
                  <span class="ins-pr-num-unit">customers</span>
                </div>
              </div>
              <input id="insPrCustomersRange" class="ins-pr-range" type="range" min="50" max="2500" step="10" value="450" aria-label="Total active customers slider">
            </div>

            <div class="ins-pr-control-card">
              <div class="ins-pr-control-top">
                <div class="ins-pr-control-title-wrap">
                  <span class="ins-pr-control-ico" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>
                    </svg>
                  </span>
                  <label class="ins-pr-control-label" for="insPrPoliciesNum">Policies issued / renewed / mo</label>
                </div>
                <div class="ins-pr-num-wrap">
                  <input id="insPrPoliciesNum" class="ins-pr-num-input" type="number" min="10" max="500" step="5" value="120" aria-label="Policies issued or renewed per month">
                  <span class="ins-pr-num-unit">/ mo</span>
                </div>
              </div>
              <input id="insPrPoliciesRange" class="ins-pr-range" type="range" min="10" max="500" step="5" value="120" aria-label="Policies issued or renewed per month slider">
            </div>

            <div class="ins-pr-control-card">
              <div class="ins-pr-control-top">
                <div class="ins-pr-control-title-wrap">
                  <span class="ins-pr-control-ico" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                  </span>
                  <label class="ins-pr-control-label" for="insPrMinsNum">Manual entry &amp; follow-up / policy</label>
                </div>
                <div class="ins-pr-num-wrap">
                  <input id="insPrMinsNum" class="ins-pr-num-input" type="number" min="2" max="15" step="1" value="6" aria-label="Manual data entry and follow-up minutes per policy">
                  <span class="ins-pr-num-unit">mins</span>
                </div>
              </div>
              <input id="insPrMinsRange" class="ins-pr-range" type="range" min="2" max="15" step="1" value="6" aria-label="Manual minutes per policy slider">
            </div>
          </div>

          <div class="ins-pr-calc-result">
            <div class="ins-pr-res-top">
              <span class="ins-pr-res-eyebrow">Estimated time saved</span>
              <span class="ins-pr-res-year-pill" id="insPrEstYear">144 hrs / year</span>
            </div>

            <div class="ins-pr-res-num-row">
              <div class="ins-pr-res-main-num">
                <span class="ins-pr-res-num" id="insPrEstHours">12 hrs</span>
                <span class="ins-pr-res-unit">/ month</span>
              </div>
              <span class="ins-pr-res-days" id="insPrEstDays">~1.5 workdays</span>
            </div>

            <div class="ins-pr-res-plan-row">
              <span class="ins-pr-res-plan-left">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>
                </svg>
                <span>Fit: <strong class="ins-pr-res-plan-name" id="insPrEstPlan">Business (₹14,999)</strong></span>
              </span>
              <span class="ins-pr-res-cap" id="insPrEstCap">Up to 1,000 customers</span>
            </div>

            <?php
            $estimator_wa_base = 'https://wa.me/917016268071';
            $estimator_wa_default_msg = 'Hello Insuraa team, I estimated ~12 hrs/month saved for 450 customers (120 policies/month) and would like a quote for the Business (₹14,999) plan.';
            ?>
            <a id="insPrCalcWaBtn"
               class="ins-pr-res-cta"
               href="<?php echo $h($estimator_wa_base . '?text=' . rawurlencode($estimator_wa_default_msg)); ?>"
               target="_blank"
               rel="noopener noreferrer">
              <span>Get plan quote on WhatsApp</span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
              </svg>
            </a>
            <div class="ins-pr-res-foot">
              <span>Estimate based on your inputs</span>
              <a id="insPrCalcPlanLink" href="<?php echo base_url('contact-us?plan=2'); ?>">Proceed with Business →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
  (function () {
    /* Jump bar active state */
    var jumpLinks = document.querySelectorAll('.ins-pr-jump-pill');
    jumpLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        jumpLinks.forEach(function (l) { l.classList.remove('is-active'); });
        link.classList.add('is-active');
      });
    });

    /* Independent duration switchers on Business & Advanced pricing cards */
    document.querySelectorAll('[data-pr-card]').forEach(function (card) {
      var tabs = card.querySelectorAll('[data-pr-duration]');
      if (!tabs.length) return;

      var durationsRaw = card.getAttribute('data-pr-durations') || '{}';
      var durations = {};
      try {
        durations = JSON.parse(durationsRaw);
      } catch (e) {
        return;
      }

      var planId     = card.getAttribute('data-pr-card') || '';
      var baseUrl    = card.getAttribute('data-pr-base-url') || '';
      var priceEl    = card.querySelector('[data-pr-price]');
      var periodEl   = card.querySelector('[data-pr-period]');
      var ctaEl      = card.querySelector('[data-pr-cta]');
      var priceTimer = null;

      tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var key = tab.getAttribute('data-pr-duration');
          var opt = durations[key];
          if (!opt) return;

          tabs.forEach(function (t) {
            var active = (t === tab);
            t.classList.toggle('is-active', active);
            t.setAttribute('aria-selected', active ? 'true' : 'false');
          });

          if (priceEl) {
            if (priceTimer) window.clearTimeout(priceTimer);
            priceEl.classList.add('is-switching');
            priceTimer = window.setTimeout(function () {
              priceEl.textContent = opt.price;
              priceEl.classList.remove('is-switching');
              priceTimer = null;
            }, 90);
          }
          if (periodEl) periodEl.textContent = opt.period ? opt.period : ('/ ' + opt.label);
          if (ctaEl && baseUrl) {
            ctaEl.href = baseUrl + '?plan=' + encodeURIComponent(planId) + '&duration=' + encodeURIComponent(key);
          }
        });
      });
    });

    /* Smooth synchronized Workload Estimator */
    var custRange = document.getElementById('insPrCustomersRange');
    var custNum   = document.getElementById('insPrCustomersNum');
    var polRange  = document.getElementById('insPrPoliciesRange');
    var polNum    = document.getElementById('insPrPoliciesNum');
    var minsRange = document.getElementById('insPrMinsRange');
    var minsNum   = document.getElementById('insPrMinsNum');

    if (!custRange || !polRange || !minsRange) return;

    var estHoursEl  = document.getElementById('insPrEstHours');
    var estYearEl   = document.getElementById('insPrEstYear');
    var estDaysEl   = document.getElementById('insPrEstDays');
    var estPlanEl   = document.getElementById('insPrEstPlan');
    var estCapEl    = document.getElementById('insPrEstCap');
    var waBtn       = document.getElementById('insPrCalcWaBtn');
    var planLink    = document.getElementById('insPrCalcPlanLink');
    var presetBtns  = document.querySelectorAll('.ins-pr-preset-btn');

    var waBase      = 'https://wa.me/917016268071';
    var contactBase = <?php echo json_encode(base_url('contact-us')); ?>;
    var shownHours  = 12;
    var animFrame   = null;

    function clamp(val, min, max) {
      return Math.min(max, Math.max(min, val));
    }

    function setTrackFill(rangeEl) {
      var min = parseFloat(rangeEl.min) || 0;
      var max = parseFloat(rangeEl.max) || 100;
      var val = parseFloat(rangeEl.value) || min;
      var pct = ((val - min) / (max - min)) * 100;
      rangeEl.style.setProperty('--fill', Math.max(0, Math.min(100, pct)).toFixed(2) + '%');
    }

    function renderNumbers(targetHours, animate) {
      if (animFrame) {
        window.cancelAnimationFrame(animFrame);
        animFrame = null;
      }

      if (!animate || Math.abs(targetHours - shownHours) < 1) {
        shownHours = targetHours;
        estHoursEl.textContent = shownHours.toLocaleString('en-IN') + ' hrs';
        return;
      }

      var start = shownHours;
      var startTime = null;
      var duration = 240;

      function step(ts) {
        if (!startTime) startTime = ts;
        var p = Math.min(1, (ts - startTime) / duration);
        var eased = 1 - Math.pow(1 - p, 3);
        var cur = Math.round(start + (targetHours - start) * eased);
        estHoursEl.textContent = cur.toLocaleString('en-IN') + ' hrs';
        if (p < 1) {
          animFrame = window.requestAnimationFrame(step);
        } else {
          shownHours = targetHours;
          animFrame = null;
        }
      }
      animFrame = window.requestAnimationFrame(step);
    }

    function updateCalculator(animateHours) {
      var customers = clamp(parseInt(custRange.value, 10) || 450, 50, 2500);
      var policies  = clamp(parseInt(polRange.value, 10) || 120, 10, 500);
      var mins      = clamp(parseInt(minsRange.value, 10) || 6, 2, 15);

      setTrackFill(custRange);
      setTrackFill(polRange);
      setTrackFill(minsRange);

      var monthlyHours = Math.max(1, Math.round((policies * mins) / 60));
      var yearlyHours  = monthlyHours * 12;
      var workdays     = (monthlyHours / 8).toFixed(1).replace(/\.0$/, '');

      renderNumbers(monthlyHours, !!animateHours);
      estYearEl.textContent = yearlyHours.toLocaleString('en-IN') + ' hrs / year';
      estDaysEl.textContent = '~' + workdays + ' workdays';

      var planName  = 'Business';
      var planLabel = 'Business (₹14,999)';
      var capLabel  = 'Up to 1,000 customers';
      var planId    = 2;

      if (customers <= 100) {
        planName  = 'Basic';
        planLabel = 'Basic (₹4,999)';
        capLabel  = 'Up to 100 customers';
        planId    = 1;
      } else if (customers > 1000) {
        planName  = 'Advanced';
        planLabel = 'Advanced (₹24,999)';
        capLabel  = 'Custom agency scale';
        planId    = 3;
      }

      estPlanEl.textContent = planLabel;
      estCapEl.textContent  = capLabel;

      if (waBtn && waBase) {
        var msg = 'Hello Insuraa team, I estimated ~' + monthlyHours + ' hrs/month saved for ' +
          customers.toLocaleString('en-IN') + ' customers (' + policies + ' policies/month) and would like a quote for the ' + planLabel + ' plan.';
        waBtn.href = waBase + '?text=' + encodeURIComponent(msg);
      }

      if (planLink) {
        planLink.href = contactBase + '?plan=' + planId;
        planLink.textContent = (planId === 3 ? 'Discuss Advanced setup →' : 'Proceed with ' + planName + ' →');
      }

      presetBtns.forEach(function (btn) {
        var match = parseInt(btn.getAttribute('data-customers'), 10) === customers &&
                    parseInt(btn.getAttribute('data-policies'), 10) === policies;
        btn.classList.toggle('is-active', match);
      });
    }

    function bindPair(rangeEl, numEl, min, max) {
      rangeEl.addEventListener('input', function () {
        numEl.value = rangeEl.value;
        updateCalculator(false);
      });

      numEl.addEventListener('input', function () {
        var raw = parseInt(numEl.value, 10);
        if (!isNaN(raw)) {
          rangeEl.value = clamp(raw, min, max);
          updateCalculator(false);
        }
      });

      numEl.addEventListener('blur', function () {
        var raw = parseInt(numEl.value, 10);
        var clamped = clamp(isNaN(raw) ? min : raw, min, max);
        numEl.value = clamped;
        rangeEl.value = clamped;
        updateCalculator(true);
      });
    }

    bindPair(custRange, custNum, 50, 2500);
    bindPair(polRange, polNum, 10, 500);
    bindPair(minsRange, minsNum, 2, 15);

    presetBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var c = btn.getAttribute('data-customers');
        var p = btn.getAttribute('data-policies');
        var m = btn.getAttribute('data-mins');
        custRange.value = custNum.value = c;
        polRange.value  = polNum.value  = p;
        minsRange.value = minsNum.value = m;
        updateCalculator(true);
      });
    });

    updateCalculator(false);
  })();
</script>
