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

/* ---------- Verified Insuraa plans (mirrors index.php & legacy pricing.php) ---------- */
$pricing_plans = [
    [
        'id'       => 'basic',
        'name'     => 'Basic',
        'tagline'  => 'Essential CRM & policy storage for individual advisors getting organised.',
        'price'    => '₹4,999',
        'cap'      => 'Up to 100 customers · Single user',
        'featured' => false,
        'badge'    => 'Starter',
        'cta'      => 'Choose Basic',
        'url'      => base_url('contact-us?plan=1'),
        'features' => [
            '100 Customers Add',
            'Manage Customers & Policies',
            'Customer Documents Storage',
            'Public Agent Profile',
            'Basic Dashboard & Analytics',
            'Data Export & Secure Cloud',
            'Regular Platform Updates',
            'Email Support',
        ],
    ],
    [
        'id'       => 'business',
        'name'     => 'Business',
        'tagline'  => 'Wider capacity, leads, and automation built for growing insurance agencies.',
        'price'    => '₹9,999',
        'cap'      => 'Up to 1,000 customers · Team workflow',
        'featured' => true,
        'badge'    => 'Most popular',
        'cta'      => 'Choose Business',
        'url'      => base_url('contact-us?plan=2'),
        'features' => [
            'Everything in Basic',
            'Up to 1,000 Customers Add',
            'Customer Leads & Follow-ups',
            'Promote by Insuraa',
            'Team Collaboration & CRM Sync',
            'Advanced Analytics & Reports',
            'Marketing Tools & Reminders',
            'Priority Support',
        ],
    ],
    [
        'id'       => 'advanced',
        'name'     => 'Advanced',
        'tagline'  => 'Custom software, branded mobile app, and APIs built around your workflows.',
        'price'    => 'Custom',
        'cap'      => 'Tailored customer scale · Multi-user',
        'featured' => false,
        'badge'    => 'Enterprise',
        'cta'      => 'Talk to us about Advanced',
        'url'      => base_url('contact-us?plan=3'),
        'features' => [
            'Everything in Business',
            'Customized Software & Branded App',
            'AI-Powered Insights & Extraction',
            'Multi-User Access & Roles',
            'Custom API Integrations',
            'Personalized Reports & Branding',
            'Advanced Security Controls',
            'Dedicated Account Manager',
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

  /* ===== 2. Upgraded SaaS Pricing Cards ===== */
  .ins-pr-cards-sec {
    padding: 16px 0 64px;
    background-color: #ffffff;
  }

  @media (min-width: 640px) {
    .ins-pr-cards-sec {
      padding: 22px 0 80px;
    }
  }

  .ins-pr-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 20px;
    align-items: stretch;
  }

  @media (min-width: 900px) {
    .ins-pr-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
    }
  }

  .ins-pr-card {
    position: relative;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    padding: 30px;
    border-radius: 28px;
    border: 1px solid var(--pr-sand-line);
    background-color: #ffffff;
    box-shadow: 0 2px 6px rgba(15, 20, 36, 0.03), 0 18px 40px -24px rgba(15, 20, 36, 0.12);
    transition: transform 0.28s var(--pr-ease), box-shadow 0.28s var(--pr-ease), border-color 0.28s var(--pr-ease);
  }

  @media (min-width: 640px) {
    .ins-pr-card {
      padding: 34px;
    }
  }

  .ins-pr-card:hover {
    transform: translateY(-4px);
    border-color: rgba(43, 67, 155, 0.28);
    box-shadow: 0 26px 56px -26px rgba(15, 20, 36, 0.18);
  }

  .ins-pr-card.is-featured {
    background-color: var(--pr-navy);
    border: 1px solid rgba(24, 203, 150, 0.35);
    color: #ffffff;
    box-shadow: 0 32px 70px -26px rgba(11, 18, 64, 0.56);
  }

  .ins-pr-card.is-featured::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
      radial-gradient(70% 50% at 95% 0%, rgba(24, 203, 150, 0.18), transparent 65%),
      radial-gradient(60% 45% at 0% 100%, rgba(43, 67, 155, 0.28), transparent 65%);
  }

  @media (min-width: 900px) {
    .ins-pr-card.is-featured {
      transform: translateY(-8px);
    }

    .ins-pr-card.is-featured:hover {
      transform: translateY(-12px);
      border-color: rgba(24, 203, 150, 0.65);
    }
  }

  .ins-pr-card > * {
    position: relative;
  }

  .ins-pr-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .ins-pr-plan-name {
    margin: 0;
    font-size: 21px;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.025em;
    color: var(--pr-ink);
  }

  .ins-pr-card.is-featured .ins-pr-plan-name {
    color: #ffffff;
  }

  .ins-pr-plan-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    background-color: var(--pr-sand);
    color: var(--pr-muted);
    border: 1px solid var(--pr-sand-line);
  }

  .ins-pr-card.is-featured .ins-pr-plan-badge {
    background-color: var(--pr-mint);
    color: var(--pr-navy);
    border-color: transparent;
  }

  .ins-pr-plan-tagline {
    margin: 10px 0 0;
    font-size: 14.5px;
    line-height: 1.55;
    color: var(--pr-muted);
    min-height: 45px;
  }

  .ins-pr-card.is-featured .ins-pr-plan-tagline {
    color: rgba(255, 255, 255, 0.74);
  }

  .ins-pr-price-box {
    margin-top: 22px;
    padding: 18px 18px;
    border-radius: 18px;
    background-color: var(--pr-sand);
    border: 1px solid var(--pr-sand-line);
  }

  .ins-pr-card.is-featured .ins-pr-price-box {
    background-color: rgba(255, 255, 255, 0.06);
    border-color: rgba(255, 255, 255, 0.12);
  }

  .ins-pr-price {
    display: block;
    font-size: 46px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.04em;
    font-variant-numeric: tabular-nums;
    color: var(--pr-ink);
  }

  .ins-pr-card.is-featured .ins-pr-price {
    color: #ffffff;
  }

  .ins-pr-cap {
    margin: 9px 0 0;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 700;
    color: var(--pr-ok);
  }

  .ins-pr-card.is-featured .ins-pr-cap {
    color: var(--pr-mint);
  }

  .ins-pr-list-label {
    margin: 22px 0 12px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--pr-muted-2);
  }

  .ins-pr-card.is-featured .ins-pr-list-label {
    color: rgba(255, 255, 255, 0.55);
  }

  .ins-pr-feat-list {
    margin: 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 11px;
    flex: 1;
  }

  .ins-pr-feat-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 14px;
    line-height: 1.45;
    color: var(--pr-ink-2);
  }

  .ins-pr-card.is-featured .ins-pr-feat-item {
    color: rgba(255, 255, 255, 0.9);
  }

  .ins-pr-feat-icon {
    flex: none;
    width: 19px;
    height: 19px;
    margin-top: 1px;
    border-radius: 9999px;
    display: grid;
    place-items: center;
    background-color: var(--pr-mint-50);
    color: var(--pr-ok);
  }

  .ins-pr-card.is-featured .ins-pr-feat-icon {
    background-color: rgba(24, 203, 150, 0.2);
    color: var(--pr-mint);
  }

  .ins-pr-card-btn {
    margin-top: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 50px;
    width: 100%;
    padding: 0 22px;
    border-radius: 14px;
    font-size: 14.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.24s var(--pr-ease);
    border: 1px solid var(--pr-brand);
    background-color: #ffffff;
    color: var(--pr-brand) !important;
  }

  .ins-pr-card-btn svg {
    transition: transform 0.22s var(--pr-ease);
  }

  .ins-pr-card-btn:hover {
    background-color: var(--pr-brand);
    color: #ffffff !important;
    box-shadow: 0 12px 24px -12px rgba(43, 67, 155, 0.65);
  }

  .ins-pr-card-btn:hover svg {
    transform: translateX(3px);
  }

  .ins-pr-card.is-featured .ins-pr-card-btn {
    border-color: #ffffff;
    background-color: #ffffff;
    color: var(--pr-navy) !important;
    box-shadow: 0 14px 28px -12px rgba(0, 0, 0, 0.4);
  }

  .ins-pr-card.is-featured .ins-pr-card-btn:hover {
    background-color: var(--pr-mint);
    border-color: var(--pr-mint);
    color: var(--pr-navy) !important;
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

  <!-- ===== 2. Three Upgraded Pricing Cards ===== -->
  <section id="pricing-plans" class="ins-pr-cards-sec" aria-labelledby="ins-pr-plans-label">
    <span id="ins-pr-plans-label" class="ins-pr-sr-only">Insuraa pricing plans</span>
    <div class="ins-pr-container">
      <div class="ins-pr-grid">
        <?php foreach ($pricing_plans as $plan): ?>
          <article class="ins-pr-card<?php echo !empty($plan['featured']) ? ' is-featured' : ''; ?>">
            <div class="ins-pr-card-top">
              <h2 class="ins-pr-plan-name"><?php echo $h($plan['name']); ?></h2>
              <?php if (!empty($plan['badge'])): ?>
                <span class="ins-pr-plan-badge"><?php echo $h($plan['badge']); ?></span>
              <?php endif; ?>
            </div>

            <p class="ins-pr-plan-tagline"><?php echo $h($plan['tagline']); ?></p>

            <div class="ins-pr-price-box">
              <span class="ins-pr-price"><?php echo $h($plan['price']); ?></span>
              <p class="ins-pr-cap"><?php echo $h($plan['cap']); ?></p>
            </div>

            <p class="ins-pr-list-label">What's included</p>
            <ul class="ins-pr-feat-list">
              <?php foreach ($plan['features'] as $feat_text): ?>
                <li class="ins-pr-feat-item">
                  <span class="ins-pr-feat-icon" aria-hidden="true">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                  </span>
                  <span><?php echo $h($feat_text); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>

            <a class="ins-pr-card-btn" href="<?php echo $plan['url']; ?>">
              <span><?php echo $h($plan['cta']); ?></span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14M13 6l6 6-6 6"></path>
              </svg>
            </a>
          </article>
        <?php endforeach; ?>
      </div>

      <p class="ins-pr-cards-foot">
        Clear customer capacity per plan · Data export &amp; secure cloud storage included from Basic · Talk to our team for custom agency onboarding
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
                Business (₹9,999)
                <span class="ins-pr-table-pill">Popular</span>
              </th>
              <th class="is-center">Advanced (Custom)</th>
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
            <span class="ins-pr-fit-pill">Advanced · Custom</span>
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
                <span>Fit: <strong class="ins-pr-res-plan-name" id="insPrEstPlan">Business (₹9,999)</strong></span>
              </span>
              <span class="ins-pr-res-cap" id="insPrEstCap">Up to 1,000 customers</span>
            </div>

            <?php if (!empty($wa_base)): ?>
              <a id="insPrCalcWaBtn"
                 class="ins-pr-res-cta"
                 href="<?php echo $h($wa_base . '?text=' . rawurlencode('Hi Insuraa team, I estimated ~12 hrs/month saved for 450 customers and want details on the Business plan.')); ?>"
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
            <?php else: ?>
              <a id="insPrCalcDemoBtn" class="ins-pr-res-cta" href="<?php echo base_url('book-demo'); ?>">
                <span>Book a free demo</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 12h14M13 6l6 6-6 6"></path>
                </svg>
              </a>
              <div class="ins-pr-res-foot">
                <span>Estimate based on your inputs</span>
                <a id="insPrCalcPlanLink" href="<?php echo base_url('contact-us?plan=2'); ?>">Request quote →</a>
              </div>
            <?php endif; ?>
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

    var waBase      = <?php echo json_encode($wa_base); ?>;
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
      var planLabel = 'Business (₹9,999)';
      var capLabel  = 'Up to 1,000 customers';
      var planId    = 2;

      if (customers <= 100) {
        planName  = 'Basic';
        planLabel = 'Basic (₹4,999)';
        capLabel  = 'Up to 100 customers';
        planId    = 1;
      } else if (customers > 1000) {
        planName  = 'Advanced';
        planLabel = 'Advanced (Custom)';
        capLabel  = 'Custom agency scale';
        planId    = 3;
      }

      estPlanEl.textContent = planLabel;
      estCapEl.textContent  = capLabel;

      if (waBtn && waBase) {
        var msg = 'Hi Insuraa team, I estimated ~' + monthlyHours + ' hrs/month saved for ' +
          customers.toLocaleString('en-IN') + ' customers (' + policies + ' policies/month) and would like details on ' + planLabel + '.';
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
