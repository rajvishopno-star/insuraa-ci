<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url = base_url('book-demo');
$features_url = base_url('features');
$why_url = base_url('why-insuraa');
$who_url = base_url('who-is-insuraa-for');
$contact_url = base_url('contact-us');

/* Verified email from dynamic $setting for subtle inline contact link */
$emails = [];
if (!empty($setting['email'])) {
    $decoded_emails = json_decode($setting['email'], true);
    if (is_array($decoded_emails)) {
        $emails = array_values(array_filter(array_map('trim', $decoded_emails)));
    } elseif (is_string($setting['email'])) {
        $emails = [trim($setting['email'])];
    }
}
$primary_email = $emails[0] ?? '';

/* ---------- Band 2: 3-Step Story & Milestones Timeline (matches indisell.io/about) ---------- */
$story_steps = [
    [
        'num'   => '1',
        'title' => 'Digitalks foundation',
        'meta'  => 'Jan 2019 – Apr 2023',
        'desc'  => 'Bhavik & Ravi founded Digitalks Techno LLP in Surat, building Dcard.live and delivering 500+ software systems for 1,000+ businesses.',
    ],
    [
        'num'   => '2',
        'title' => 'Advisor research',
        'meta'  => 'PA, BNI & Agency Discovery',
        'desc'  => 'Working alongside insurance agents and advisors revealed the daily reality: scattered Excel sheets, manual PDF entry, and missed renewal follow-ups.',
    ],
    [
        'num'   => '3',
        'title' => 'Insuraa launches',
        'meta'  => 'Jan 2025 · Unified Platform',
        'desc'  => 'Digitalks launched Insuraa — bringing AI policy extraction, WhatsApp reminders, Life & General CRM, and sub-agent management into one workspace.',
    ],
];

/* ---------- Band 3: Mission, Vision & Core Principles (4-Card Sand Grid) ---------- */
$belief_cards = [
    [
        'title' => 'Our mission',
        'desc'  => 'Empower insurance agents and financial advisors with clean software to manage policies, renewals, and client relationships effortlessly.',
        'icon'  => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
    ],
    [
        'title' => 'Our vision',
        'desc'  => 'Build India’s trusted AI-powered insurance & financial CRM ecosystem — fostering transparency, timely service, and long-term agency growth.',
        'icon'  => '<path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"/><path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z"/>',
    ],
    [
        'title' => 'Technology-driven speed',
        'desc'  => 'Upload policy PDFs or images and let AI extract key details in seconds — replacing repetitive typing with quick human review.',
        'icon'  => '<path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"/>',
    ],
    [
        'title' => 'India-first insurance CRM',
        'desc'  => 'Engineered for Life, Health, Motor, Fire, Marine & Travel portfolios, WhatsApp renewal alerts, role access, and full data export.',
        'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
    ],
];

/* ---------- Band 4: Right-Side Highlight Stack ---------- */
$team_pillars = [
    [
        'title' => 'Why choose Insuraa',
        'desc'  => 'Eliminates manual registers and scattered spreadsheets — centralizing policies, KYC documents, claims, and renewals in one cloud workspace.',
        'href'  => $why_url,
        'link'  => 'Explore why Insuraa →',
        'icon'  => '<path d="M20 6 9 17l-5-5"/>',
    ],
    [
        'title' => 'For advisors & brokerages',
        'desc'  => 'Scales cleanly from solo agents organizing their first 100 families to multi-user agencies managing sub-agents and branches.',
        'href'  => $who_url,
        'link'  => 'See who Insuraa is for →',
        'icon'  => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/>',
    ],
    [
        'title' => 'Built in Surat, India',
        'desc'  => 'Backed by Digitalks Techno LLP with web CRM, Android & iOS agent and customer apps, and direct human onboarding.',
        'href'  => 'https://digitalkstechno.com/',
        'link'  => 'Digitalks Techno LLP →',
        'ext'   => true,
        'icon'  => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
    ],
];
?>

<style>
  /* ==========================================================================
     Insuraa About Us Page
     Layout, typography and visual rhythm replicated from Indisell (/about)
     adapted into Insuraa branding (--primary-color #2b439b, --secondary-color #18cb96).
     ========================================================================== */
  .ins-ab-main {
    --ab-ink: #0f1424;
    --ab-ink-2: #344054;
    --ab-muted: #5b6478;
    --ab-sand: #f6f5f0;
    --ab-sand-line: #e6e3d9;
    --ab-brand: var(--primary-color, #2b439b);
    --ab-brand-hover: var(--primary-hover, #21347a);
    --ab-brand-50: #eef2fb;
    --ab-mint: var(--secondary-color, #18cb96);
    --ab-ok: #0b7a5a;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    color: var(--ab-ink);
    background-color: #ffffff;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-ab-main *,
  .ins-ab-main *::before,
  .ins-ab-main *::after {
    box-sizing: border-box;
  }

  .ins-ab-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-ab-container {
      padding: 0 32px;
    }
  }

  .ins-ab-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    line-height: 1.3;
    color: var(--ab-brand);
  }

  .ins-ab-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--ab-mint);
    flex: none;
  }

  .ins-ab-display {
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: var(--ab-ink);
    margin: 0;
  }

  .ins-ab-display b {
    font-weight: 800;
  }

  /* ===== Band 1: Brand-mesh Hero ===== */
  .ins-ab-hero-wrap {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, #f6f5f0 0%, #ffffff 100%);
  }

  .ins-ab-grid-lines {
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

  .ins-ab-hero {
    position: relative;
    padding: 132px 0 40px;
  }

  @media (min-width: 640px) {
    .ins-ab-hero {
      padding: 180px 0 56px;
    }
  }

  .ins-ab-hero-inner {
    max-width: 48rem;
    margin: 0 auto;
    text-align: center;
  }

  .ins-ab-h1 {
    margin-top: 20px;
    font-size: 38px;
  }

  @media (min-width: 640px) {
    .ins-ab-h1 {
      font-size: 52px;
    }
  }

  @media (min-width: 1024px) {
    .ins-ab-h1 {
      font-size: 58px;
    }
  }

  .ins-ab-hero-lead {
    margin: 20px auto 0;
    max-width: 42rem;
    font-size: 17px;
    line-height: 1.65;
    color: var(--ab-muted);
    text-wrap: pretty;
  }

  /* ===== Shared Sections ===== */
  .ins-ab-sec {
    padding: 40px 0;
  }

  @media (min-width: 640px) {
    .ins-ab-sec {
      padding: 64px 0;
    }
  }

  .ins-ab-sec--sand {
    background-color: var(--ab-sand);
  }

  .ins-ab-sec-head {
    max-width: 48rem;
    margin: 0 auto 32px;
    text-align: center;
  }

  @media (min-width: 640px) {
    .ins-ab-sec-head {
      margin-bottom: 56px;
    }
  }

  .ins-ab-h2 {
    margin-top: 16px;
    font-size: 30px;
  }

  @media (min-width: 640px) {
    .ins-ab-h2 {
      font-size: 44px;
    }
  }

  @media (min-width: 1024px) {
    .ins-ab-h2 {
      font-size: 48px;
    }
  }

  .ins-ab-sec-lead {
    margin: 16px auto 0;
    max-width: 42rem;
    font-size: 15.5px;
    line-height: 1.65;
    color: var(--ab-muted);
    text-wrap: pretty;
  }

  @media (min-width: 640px) {
    .ins-ab-sec-lead {
      margin-top: 20px;
      font-size: 18px;
    }
  }

  /* ===== Band 2: 3-Step Story Timeline ===== */
  .ins-ab-timeline-wrap {
    position: relative;
    max-width: 56rem;
    margin: 0 auto;
  }

  .ins-ab-timeline-line {
    position: absolute;
    left: 19px;
    top: 24px;
    bottom: 24px;
    width: 2px;
    background: linear-gradient(to bottom, var(--ab-brand), rgba(43, 67, 155, 0.2));
  }

  @media (min-width: 640px) {
    .ins-ab-timeline-line {
      left: 14%;
      right: 14%;
      top: 20px;
      bottom: auto;
      width: auto;
      height: 2px;
      background: linear-gradient(to right, var(--ab-brand), rgba(43, 67, 155, 0.2));
    }
  }

  .ins-ab-timeline-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 36px;
  }

  @media (min-width: 640px) {
    .ins-ab-timeline-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 24px;
    }
  }

  .ins-ab-step {
    position: relative;
    display: flex;
    gap: 20px;
  }

  @media (min-width: 640px) {
    .ins-ab-step {
      display: block;
      text-align: center;
    }
  }

  .ins-ab-step-badge {
    position: relative;
    z-index: 1;
    display: grid;
    width: 40px;
    height: 40px;
    flex: none;
    place-items: center;
    border-radius: 9999px;
    background-color: var(--ab-brand);
    font-size: 16px;
    font-weight: 700;
    color: #ffffff;
    box-shadow: 0 8px 20px -8px rgba(43, 67, 155, 0.8);
    border: 4px solid #ffffff;
  }

  @media (min-width: 640px) {
    .ins-ab-step-badge {
      margin: 0 auto;
    }
  }

  .ins-ab-step-body {
    flex: 1;
  }

  @media (min-width: 640px) {
    .ins-ab-step-body {
      margin-top: 20px;
    }
  }

  .ins-ab-step-meta {
    display: inline-block;
    margin-bottom: 4px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--ab-brand);
  }

  .ins-ab-step-title {
    margin: 0;
    font-size: 17.5px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--ab-ink);
  }

  .ins-ab-step-desc {
    margin: 6px 0 0;
    font-size: 14.5px;
    line-height: 1.625;
    color: var(--ab-muted);
  }

  /* ===== Band 3: 4-Card Principles Grid (bg-sand) ===== */
  .ins-ab-belief-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
  }

  @media (min-width: 640px) {
    .ins-ab-belief-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 1024px) {
    .ins-ab-belief-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  .ins-ab-belief-card {
    height: 100%;
    border-radius: 24px;
    border: 1px solid var(--ab-sand-line);
    background-color: #ffffff;
    padding: 22px;
    transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
  }

  @media (min-width: 640px) {
    .ins-ab-belief-card {
      padding: 28px;
    }
  }

  .ins-ab-belief-card:hover {
    transform: translateY(-3px);
    border-color: rgba(43, 67, 155, 0.28);
    box-shadow: 0 20px 44px -26px rgba(15, 20, 36, 0.16);
  }

  .ins-ab-belief-ico {
    margin-bottom: 16px;
    display: grid;
    width: 44px;
    height: 44px;
    place-items: center;
    border-radius: 12px;
    background-color: var(--ab-brand-50);
    color: var(--ab-brand);
  }

  .ins-ab-belief-title {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--ab-ink);
  }

  .ins-ab-belief-desc {
    margin: 6px 0 0;
    font-size: 14.5px;
    line-height: 1.625;
    color: var(--ab-muted);
  }

  /* ===== Band 4: Team & Platform Pillars Split ===== */
  .ins-ab-split-grid {
    max-width: 56rem;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
    align-items: center;
  }

  @media (min-width: 768px) {
    .ins-ab-split-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 36px;
    }
  }

  .ins-ab-split-title {
    margin-top: 16px;
    font-size: 28px;
  }

  @media (min-width: 640px) {
    .ins-ab-split-title {
      font-size: 36px;
    }
  }

  .ins-ab-split-p {
    margin: 16px 0 0;
    font-size: 15.5px;
    line-height: 1.65;
    color: var(--ab-muted);
  }

  .ins-ab-split-p + .ins-ab-split-p {
    margin-top: 12px;
  }

  .ins-ab-inline-link {
    font-weight: 600;
    color: var(--ab-brand);
    text-decoration: none;
  }

  .ins-ab-inline-link:hover {
    text-decoration: underline;
  }

  .ins-ab-pillars-stack {
    display: grid;
    gap: 12px;
  }

  .ins-ab-pillar-card {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    border-radius: 22px;
    border: 1px solid var(--ab-sand-line);
    background-color: #ffffff;
    padding: 20px;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .ins-ab-pillar-card:hover {
    transform: translateY(-2px);
    border-color: rgba(43, 67, 155, 0.28);
    box-shadow: 0 14px 32px -22px rgba(15, 20, 36, 0.16);
  }

  .ins-ab-pillar-ico {
    display: grid;
    width: 40px;
    height: 40px;
    flex: none;
    place-items: center;
    border-radius: 12px;
    background-color: var(--ab-brand-50);
    color: var(--ab-brand);
  }

  .ins-ab-pillar-title {
    display: block;
    font-size: 15.5px;
    font-weight: 700;
    line-height: 1.3;
    color: var(--ab-ink);
  }

  .ins-ab-pillar-desc {
    display: block;
    margin-top: 4px;
    font-size: 13px;
    line-height: 1.6;
    color: var(--ab-muted);
  }

  .ins-ab-pillar-link {
    display: inline-block;
    margin-top: 6px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--ab-brand);
    text-decoration: none;
  }

  .ins-ab-pillar-link:hover {
    text-decoration: underline;
  }

  /* Centered CTA under Band 4 (matches indisell.io/about) */
  .ins-ab-bottom-cta {
    margin-top: 48px;
    text-align: center;
  }

  .ins-ab-cta-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 48px;
    padding: 0 24px;
    border-radius: 9999px;
    background-color: var(--ab-brand);
    color: #ffffff !important;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    box-shadow: 0 12px 28px -12px rgba(43, 67, 155, 0.72);
    transition: background-color 0.2s ease, transform 0.2s ease;
  }

  .ins-ab-cta-btn:hover {
    background-color: var(--ab-brand-hover);
    transform: translateY(-2px);
    color: #ffffff !important;
  }

  .ins-ab-cta-arrow {
    display: grid;
    width: 24px;
    height: 24px;
    flex: none;
    place-items: center;
    border-radius: 9999px;
    background-color: rgba(255, 255, 255, 0.2);
    transition: transform 0.2s ease;
  }

  .ins-ab-cta-btn:hover .ins-ab-cta-arrow {
    transform: translateX(2px);
  }

  .ins-ab-cta-sub {
    margin: 12px 0 0;
    font-size: 13px;
    color: var(--ab-muted);
  }

  /* ===== Dedicated Section: Our Story (Unique Insuraa Editorial + Dark Navy Journey Card) ===== */
  .ins-ab-story-box {
    max-width: 68rem;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
    align-items: center;
  }

  @media (min-width: 960px) {
    .ins-ab-story-box {
      grid-template-columns: 0.96fr 1.04fr;
      gap: 48px;
    }
  }

  .ins-ab-story-heading {
    margin: 14px 0 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 32px;
    font-weight: 500;
    line-height: 1.08;
    letter-spacing: -0.035em;
    color: var(--ab-ink);
    text-wrap: balance;
  }

  .ins-ab-story-heading b {
    font-weight: 800;
  }

  @media (min-width: 640px) {
    .ins-ab-story-heading {
      font-size: 40px;
    }
  }

  .ins-ab-story-lead {
    margin: 16px 0 0;
    font-size: 16px;
    line-height: 1.65;
    color: var(--ab-ink-2);
  }

  .ins-ab-story-p {
    margin: 12px 0 0;
    font-size: 15px;
    line-height: 1.68;
    color: var(--ab-muted);
  }

  .ins-ab-story-facts {
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #eaecf2;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
  }

  .ins-ab-fact-item strong {
    display: block;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--ab-brand);
  }

  .ins-ab-fact-item span {
    display: block;
    margin-top: 3px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--ab-muted);
  }

  .ins-ab-journey-panel {
    position: relative;
    overflow: hidden;
    border-radius: 26px;
    background-color: #0b1240;
    color: #ffffff;
    padding: 24px;
    box-shadow: 0 28px 58px -26px rgba(11, 18, 64, 0.45);
  }

  @media (min-width: 640px) {
    .ins-ab-journey-panel {
      padding: 28px;
    }
  }

  .ins-ab-journey-glow {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
      radial-gradient(50% 60% at 95% 0%, rgba(24, 203, 150, 0.2), transparent 65%),
      radial-gradient(45% 60% at 0% 100%, rgba(43, 67, 155, 0.42), transparent 65%);
  }

  .ins-ab-journey-top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-bottom: 16px;
    margin-bottom: 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
  }

  .ins-ab-journey-kicker {
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ab-mint);
  }

  .ins-ab-journey-pill {
    padding: 4px 10px;
    border-radius: 9999px;
    background-color: rgba(255, 255, 255, 0.1);
    color: rgba(255, 255, 255, 0.85);
    font-size: 11px;
    font-weight: 700;
  }

  .ins-ab-journey-list {
    position: relative;
    display: grid;
    gap: 10px;
  }

.why-who-readmore-btn {
  background: var(--primary-color, #2b439b);
  color: #ffffff;
  padding: 13px 40px;
  font-size: 15px;
  font-weight: 700;
  border-radius: 50px;
  border: none;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
  box-shadow: 0 6px 20px rgba(19, 206, 150, 0.25);
  transition: all 0.3s ease;
}

.why-who-readmore-btn:hover {
  background: #0eb583;
  transform: translateY(-2px);
  box-shadow: 0 10px 28px rgba(19, 206, 150, 0.38);
  color: #ffffff;
}

.why-who-readmore-btn i {
  font-size: 13px;
  transition: transform 0.3s ease;
}

@media (max-width: 991px) {
  .why-who-section {
    padding: 60px 0 50px;
  }
  .why-who-title {
    font-size: 26px;
  }
  .why-who-card {
    padding: 28px 20px;
  }
}
</style>

<section class="process-banner-area pt-100 pb-100">
<div class="container">
  <div class="row">
    <div class="col-lg-8 offset-lg-2">
      <h1 class="banner-title text-center wow fadeInUp mt-100" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">About Us</h1>
    </div>
  </div>
</div>
</section>

<!-- Counter Area -->
<section class="counter-area section-padding">
<div class="container">
  <div class="row">
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="text-red font-semi-bold">Launched in January</span>
        <h2 class="counter">2025</h2>
        <span class="text-black">Remote from day one</span>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="font-poppins font-semi-bold text-red">Our product powers</span>
        <div class="counter-number">
          <h2 class="counter">15</h2>
          <span>+</span>
        </div>
        <span class="text-black">Customer-facing teams</span>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="font-poppins font-semi-bold text-red">We serve customers in</span>
        <div class="counter-number">
          <h2 class="counter">300</h2>
          <span>+</span>
        </div>
        <span class="text-black">Happy agents</span>
      </div>
    </div>
    <div class="col-sm-6 col-lg-3 mt-8 mt-lg-0">
      <div class="counter-item">
        <span class="font-poppins font-semi-bold text-red">Daily User</span>
        <div class="counter-number">
          <h2 class="counter">1000</h2>
          <span>+</span>
        </div>
        <span class="text-black">Visited our site</span>
      </div>
    </div>
  </div>
</div>
</section>
<!-- Counter Area -->

<!-- Why Insuraa & Who Is Insuraa For Section -->
<section class="why-who-section section-padding">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="why-who-sec-header text-center">
          <span class="why-who-tag">Discover Insuraa</span>
          <h2 class="why-who-title">Empowering Insurance & Financial Leaders</h2>
          <p class="why-who-desc">Built to simplify operations, automate renewals, and accelerate business growth across India.</p>
        </div>
      </div>
    </div>

    <div class="row g-4 align-items-stretch">
      <!-- Card 1: WHY INSURAA -->
      <div class="col-lg-6 mb-4 mb-lg-0">
        <div class="why-who-card">
          <div class="why-who-card-top">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="card-pill green">WHY CHOOSE US</span>
              <div class="card-icon-wrap green">
                <i class="fas fa-shield-alt"></i>
              </div>
            </div>
            <h3 class="card-title">WHY INSURAA</h3>
            <p class="card-subtitle">Smarter insurance management engineered for high-growth advisors and agencies.</p>
            <p class="card-lead-text">
              Insuraa is India’s next-generation, cloud-based platform built to eliminate manual paperwork, scattered Excel sheets, and missed renewal commissions. It centralizes your entire insurance & investment business into one unified, intelligent workspace.
            </p>
          </div>

       

          <div class="why-who-card-footer mt-auto pt-3">
            <a href="<?php echo base_url('why-insuraa'); ?>" class="card-inline-readmore">
              <span class="inline-text">Read More</span> <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Card 2: WHO IS INSURAA FOR? -->
      <div class="col-lg-6">
        <div class="why-who-card">
          <div class="why-who-card-top">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="card-pill blue">TARGET AUDIENCE</span>
              <div class="card-icon-wrap blue">
                <i class="fas fa-users"></i>
              </div>
            </div>
            <h3 class="card-title">WHO IS INSURAA FOR?</h3>
            <p class="card-subtitle">Tailored for insurance and financial professionals of every scale.</p>
            <p class="card-lead-text">
              Whether you are an independent advisor managing a growing book of clients or an established insurance brokerage with a nationwide sub-agent network, Insuraa is engineered to adapt, scale, and accelerate your business efficiency.
            </p>
          </div>


          <div class="why-who-card-footer mt-auto pt-3">
            <a href="<?php echo base_url('solutions'); ?>" class="card-inline-readmore">
              <span class="inline-text">Read More</span> <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Read More Button Below -->
    
  </div>
</section>

<!-- Our Story Area -->
<section id="our-story" class="our-story-area section-padding">
<div class="container">
  <div class="row">
    <div class="col-12">
      <h2 class="mt-n4">Our Story</h2>
    </div>
    <div class="col-lg-6">
      <div class="our-story">
        <p>
          Insuraa was born from the vision of Bhavik & Ravi, founders of Digitalks Techno LLP, who recognized the need for an all-in-one solution to manage Insurance, Investment and CRM operations. Their journey began with a simple idea: to build an innovative insurance software that simplifies and automates financial management.
        </p>
        <p>
          Before bringing Insuraa to life, extensive market research was conducted to understand the challenges faced by insurance agents and financial professionals. Through deep analysis, they identified the gaps in existing solutions and set out to develop a platform that addresses these needs effectively.
        </p>
        <p>
          Engaging with industry leaders, including members of PA & BNI, Bhavik & Ravi gathered insights and feedback that helped shape Insuraa into a comprehensive and user-friendly platform. Today, Insuraa stands as a trusted software empowering agents and businesses across India to streamline their operations and maximize efficiency.
        </p>

      </div>
    </div>
    <div class="col-lg-6">
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Started Digitalks Techno LLP</h5>
                <span>Jan 2019</span>
            </div>
            <p>Bhavik & Ravi founded <a href="https://digitalkstechno.com/" target="_blank">Digitalks Techno LLP</a> with a vision to provide cutting-edge software solutions, laying the foundation for innovation in the tech industry.</p>
        </div>
        
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Launched Dcard</h5>
                <span>Jun 2020</span>
            </div>
            <p>Digitalks introduced <a href="https://dcard.live/" target="_blank">Dcard.live</a>, a digital business card solution aimed at revolutionizing the way professionals share their contact information and network efficiently.</p>
        </div>
        
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Achieved 500+ <br>Software</h5>
                <span>Apr 2023</span>
            </div>
            <p>Successfully developed and delivered over 500+ software and apps, serving 1000+ satisfied clients across various industries.</p>
        </div>
        
        <div class="story-timeline">
            <div class="story-info-meta">
                <h5>Launched Insuraa</h5>
                <span>Jan 2025</span>
            </div>
            <p>With deep market research and industry insights, Digitalks introduced Insuraa, an advanced platform for Insurance, Investment and CRM management.</p>
        </div>

    </div>
  </div>
</div>
</section>
<!-- Our Story Area -->

<!-- Service Area -->
<section class="service-area section-padding">
<div class="container">
  <div class="row">
    <div class="col-12">
      <div class="section-title-center">
        <h2 class="mt-n3 mt-md-n4">Our Mission & Vision</h2>
      </div>
    </div>
    
    <div class="col-sm-6 col-lg-6">
      <div class="service-item">
        <img class="service-icon" src="<?php echo base_url('assets/website/imgs/');?>Insuraa design-08.png" alt="Insuraa Mission Icon" />
        <h4 class="service-title">Our Mission</h4>
        <p class="font-small">
          Our mission is to empower insurance agents and financial professionals with cutting-edge technology, 
          enabling them to manage policies, investments, and client relationships effortlessly. We strive to 
          simplify operations, enhance efficiency, and drive growth for businesses across India.
        </p>
      </div>
    </div>
    
    <div class="col-sm-6 col-lg-6">
      <div class="service-item">
        <img class="service-icon" src="<?php echo base_url('assets/website/imgs/');?>Insuraa design-09.png" alt="Insuraa Vision Icon" />
        <h4 class="service-title">Our Vision</h4>
        <p class="font-small">
          Our vision is to become India's leading insurance and financial management software, revolutionizing the 
          way professionals handle their businesses. We aim to build a seamless, AI-powered ecosystem that fosters 
          trust, transparency, and long-term success for our users.
        </p>
      </div>
    </div>

    
  </div>
</div>
</section>
<!-- Service Area -->


<!-- Client Area -->
<section class="client-area client-area-two">
<div class="container">
  <div class="client-wrapper">
    <div class="row">
      <div class="col-12">
        <div class="section-title-center">
          <h2 class="font-bold mt-n3 mt-md-n4">Our Clients</h2>
        </div>
        <div class="client-text">
          <h4 class="mt-n3"><span>50+ Businesses</span> Rely on Insuraa to manage their <span>insurance operations</span> seamlessly</h4>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/11.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/2.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/3.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/4.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/5.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/6.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/7.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/8.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/9.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/10.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/19.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/12.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/13.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/14.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/15.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/16.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/17.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/18.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/19.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/25.png');?>" alt="Brand Image" />
        </div>
      </div>
      
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/20.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/21.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/22.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/23.png');?>" alt="Brand Image" />
        </div>
      </div>
      <div class="w-50 w-md-20">
        <div class="client-image">
          <img src="<?php echo base_url('assets/website/imgs/24.png');?>" alt="Brand Image" />
        </div>
      </div>

      <div class="ins-ab-bottom-cta">
        <a class="ins-ab-cta-btn" href="<?php echo $demo_url; ?>">
          <span>Talk to us</span>
          <span class="ins-ab-cta-arrow" aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14M13 6l6 6-6 6"></path>
            </svg>
          </span>
        </a>
        <p class="ins-ab-cta-sub">
          Or see <a class="ins-ab-inline-link" href="<?php echo $features_url; ?>">what we’ve built</a> first.
        </p>
      </div>
    </div>
  </section>
</main>
