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

  .ins-ab-jrow {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 13px 14px;
    border-radius: 16px;
    background-color: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: transform 0.22s ease, background-color 0.22s ease, border-color 0.22s ease;
  }

  .ins-ab-jrow:hover {
    transform: translateX(3px);
    background-color: rgba(255, 255, 255, 0.1);
    border-color: rgba(24, 203, 150, 0.4);
  }

  .ins-ab-jrow.is-current {
    background-color: rgba(24, 203, 150, 0.12);
    border-color: rgba(24, 203, 150, 0.45);
  }

  .ins-ab-jdate {
    flex: none;
    min-width: 72px;
    padding: 4px 8px;
    border-radius: 8px;
    background-color: rgba(255, 255, 255, 0.1);
    text-align: center;
    font-size: 11px;
    font-weight: 800;
    color: #ffffff;
  }

  .ins-ab-jrow.is-current .ins-ab-jdate {
    background-color: var(--ab-mint);
    color: #0b1240;
  }

  .ins-ab-jcontent h3 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    line-height: 1.3;
    color: #ffffff;
  }

  .ins-ab-jcontent p {
    margin: 4px 0 0;
    font-size: 12.5px;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.72);
  }

  .ins-ab-jcontent a {
    color: var(--ab-mint);
    font-weight: 600;
    text-decoration: underline;
    text-underline-offset: 2px;
  }

  /* ===== Dedicated Section: Our Mission & Vision (Unique Contrasted Pair Cards) ===== */
  .ins-ab-mv-sec {
    border-top: 1px solid var(--ab-sand-line);
    border-bottom: 1px solid var(--ab-sand-line);
  }

  .ins-ab-mv-grid {
    max-width: 64rem;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    align-items: stretch;
  }

  @media (min-width: 768px) {
    .ins-ab-mv-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px;
    }
  }

  .ins-ab-mv-card {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    border-radius: 26px;
    padding: 28px;
    transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
  }

  @media (min-width: 640px) {
    .ins-ab-mv-card {
      padding: 32px;
    }
  }

  .ins-ab-mv-card--mission {
    background-color: #ffffff;
    border: 1px solid var(--ab-sand-line);
    box-shadow: 0 2px 6px rgba(15, 20, 36, 0.03), 0 18px 40px -24px rgba(15, 20, 36, 0.12);
  }

  .ins-ab-mv-card--mission:hover {
    transform: translateY(-4px);
    border-color: rgba(43, 67, 155, 0.35);
    box-shadow: 0 24px 52px -26px rgba(15, 20, 36, 0.18);
  }

  .ins-ab-mv-card--vision {
    background-color: var(--ab-brand);
    border: 1px solid var(--ab-brand);
    color: #ffffff;
    box-shadow: 0 26px 56px -26px rgba(43, 67, 155, 0.55);
  }

  .ins-ab-mv-card--vision::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background:
      radial-gradient(65% 60% at 95% 5%, rgba(24, 203, 150, 0.26), transparent 62%),
      radial-gradient(50% 60% at 0% 100%, rgba(11, 18, 64, 0.45), transparent 65%);
  }

  .ins-ab-mv-card--vision:hover {
    transform: translateY(-4px);
    box-shadow: 0 32px 64px -26px rgba(43, 67, 155, 0.65);
  }

  .ins-ab-mv-card > * {
    position: relative;
  }

  .ins-ab-mv-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 22px;
  }

  .ins-ab-mv-ico {
    display: grid;
    width: 48px;
    height: 48px;
    place-items: center;
    border-radius: 14px;
    transition: transform 0.22s ease;
  }

  .ins-ab-mv-card--mission .ins-ab-mv-ico {
    background-color: var(--ab-brand-50);
    color: var(--ab-brand);
  }

  .ins-ab-mv-card--vision .ins-ab-mv-ico {
    background-color: rgba(24, 203, 150, 0.2);
    color: var(--ab-mint);
  }

  .ins-ab-mv-card:hover .ins-ab-mv-ico {
    transform: scale(1.06);
  }

  .ins-ab-mv-tag {
    padding: 5px 12px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }

  .ins-ab-mv-card--mission .ins-ab-mv-tag {
    background-color: var(--ab-sand);
    border: 1px solid var(--ab-sand-line);
    color: var(--ab-brand);
  }

  .ins-ab-mv-card--vision .ins-ab-mv-tag {
    background-color: var(--ab-mint);
    color: #0b1240;
  }

  .ins-ab-mv-title {
    margin: 0;
    font-size: 23px;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.025em;
  }

  .ins-ab-mv-card--mission .ins-ab-mv-title {
    color: var(--ab-ink);
  }

  .ins-ab-mv-card--vision .ins-ab-mv-title {
    color: #ffffff;
  }

  .ins-ab-mv-text {
    margin: 12px 0 0;
    font-size: 15px;
    line-height: 1.68;
    flex: 1;
  }

  .ins-ab-mv-card--mission .ins-ab-mv-text {
    color: var(--ab-muted);
  }

  .ins-ab-mv-card--vision .ins-ab-mv-text {
    color: rgba(255, 255, 255, 0.85);
  }

  .ins-ab-mv-pills {
    margin-top: 22px;
    padding-top: 16px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .ins-ab-mv-card--mission .ins-ab-mv-pills {
    border-top: 1px solid #eef0f5;
  }

  .ins-ab-mv-card--vision .ins-ab-mv-pills {
    border-top: 1px solid rgba(255, 255, 255, 0.16);
  }

  .ins-ab-mv-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 700;
  }

  .ins-ab-mv-card--mission .ins-ab-mv-pill {
    background-color: var(--ab-brand-50);
    color: var(--ab-brand);
  }

  .ins-ab-mv-card--vision .ins-ab-mv-pill {
    background-color: rgba(255, 255, 255, 0.12);
    color: #ffffff;
  }
</style>

<main id="main-content" class="ins-ab-main">
  <!-- ===== 1. Hero Section ===== -->
  <div class="ins-ab-hero-wrap">
    <div class="ins-ab-grid-lines" aria-hidden="true"></div>
    <section class="ins-ab-hero" aria-labelledby="ins-ab-hero-title">
      <div class="ins-ab-container">
        <div class="ins-ab-hero-inner">
          <span class="ins-ab-eyebrow">
            <span class="ins-ab-eyebrow-dot" aria-hidden="true"></span>
            About Insuraa
          </span>
          <h1 id="ins-ab-hero-title" class="ins-ab-display ins-ab-h1">
            Simplifying insurance management for <b>Indian agents.</b>
          </h1>
          <p class="ins-ab-hero-lead">
            Born from the vision of Bhavik &amp; Ravi at Digitalks Techno LLP, Insuraa gives insurance advisors and agencies one unified software platform for policies, customers, renewals, and team growth.
          </p>
        </div>
      </div>
    </section>
  </div>

  <!-- ===== 2. How We Got Here (3-Step Horizontal Track) ===== -->
  <section id="our-journey" class="ins-ab-sec" aria-labelledby="ins-ab-journey-title">
    <div class="ins-ab-container">
      <div class="ins-ab-sec-head">
        <span class="ins-ab-eyebrow">
          <span class="ins-ab-eyebrow-dot" aria-hidden="true"></span>
          How we got here
        </span>
        <h2 id="ins-ab-journey-title" class="ins-ab-display ins-ab-h2">
          Field insight first. <b>Software second.</b>
        </h2>
      </div>

      <div class="ins-ab-timeline-wrap">
        <div class="ins-ab-timeline-line" aria-hidden="true"></div>
        <div class="ins-ab-timeline-grid">
          <?php foreach ($story_steps as $step): ?>
            <div class="ins-ab-step">
              <span class="ins-ab-step-badge"><?php echo $h($step['num']); ?></span>
              <div class="ins-ab-step-body">
                <span class="ins-ab-step-meta"><?php echo $h($step['meta']); ?></span>
                <h3 class="ins-ab-step-title"><?php echo $h($step['title']); ?></h3>
                <p class="ins-ab-step-desc"><?php echo $h($step['desc']); ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 3. Mission, Vision & Principles (4-Card Sand Grid) ===== -->
  <section class="ins-ab-sec ins-ab-sec--sand" aria-labelledby="ins-ab-belief-title">
    <div class="ins-ab-container">
      <div class="ins-ab-sec-head">
        <span class="ins-ab-eyebrow">
          <span class="ins-ab-eyebrow-dot" aria-hidden="true"></span>
          Mission &amp; Vision
        </span>
        <h2 id="ins-ab-belief-title" class="ins-ab-display ins-ab-h2">
          Built to empower <b>advisors &amp; agencies.</b>
        </h2>
        <p class="ins-ab-sec-lead">
          Four commitments that guide how we design technology for India’s insurance and financial professionals.
        </p>
      </div>

      <div class="ins-ab-belief-grid">
        <?php foreach ($belief_cards as $card): ?>
          <article class="ins-ab-belief-card">
            <span class="ins-ab-belief-ico" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <?php echo $card['icon']; ?>
              </svg>
            </span>
            <h3 class="ins-ab-belief-title"><?php echo $h($card['title']); ?></h3>
            <p class="ins-ab-belief-desc"><?php echo $h($card['desc']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== 4. Dedicated Section: Our Story (Unique Insuraa Split & Journey Card) ===== -->
  <section id="our-story" class="ins-ab-sec" aria-labelledby="ins-ab-our-story-heading">
    <div class="ins-ab-container">
      <div class="ins-ab-story-box">
        <div>
          <span class="ins-ab-eyebrow">
            <span class="ins-ab-eyebrow-dot" aria-hidden="true"></span>
            Our Story
          </span>
          <h2 id="ins-ab-our-story-heading" class="ins-ab-story-heading">
            Built from advisor insight <b>to simplify insurance.</b>
          </h2>
          <p class="ins-ab-story-lead">
            Insuraa began with Bhavik &amp; Ravi, founders of Digitalks Techno LLP in Surat, to solve a daily operational gap: managing Insurance, Investment, and CRM records without scattered Excel sheets.
          </p>
          <p class="ins-ab-story-p">
            Shaped through field research alongside advisors and industry networks such as PA &amp; BNI, Insuraa streamlines PDF policy extraction, renewal tracking, and client service into one modern workspace.
          </p>

          <div class="ins-ab-story-facts">
            <div class="ins-ab-fact-item">
              <strong>Jan 2019</strong>
              <span>Digitalks Techno LLP founded</span>
            </div>
            <div class="ins-ab-fact-item">
              <strong>Jan 2025</strong>
              <span>Insuraa platform launched</span>
            </div>
          </div>
        </div>

        <div class="ins-ab-journey-panel">
          <div class="ins-ab-journey-glow" aria-hidden="true"></div>
          <div class="ins-ab-journey-top">
            <span class="ins-ab-journey-kicker">Product Milestones</span>
            <span class="ins-ab-journey-pill">Surat, India</span>
          </div>

          <div class="ins-ab-journey-list">
            <div class="ins-ab-jrow">
              <span class="ins-ab-jdate">Jan 2019</span>
              <div class="ins-ab-jcontent">
                <h3>Started Digitalks Techno LLP</h3>
                <p>Founded <a href="https://digitalkstechno.com/" target="_blank" rel="noopener noreferrer">Digitalks Techno LLP</a> to engineer dependable business software.</p>
              </div>
            </div>

            <div class="ins-ab-jrow">
              <span class="ins-ab-jdate">Jun 2020</span>
              <div class="ins-ab-jcontent">
                <h3>Launched Dcard</h3>
                <p>Introduced <a href="https://dcard.live/" target="_blank" rel="noopener noreferrer">Dcard.live</a> for digital business card sharing and networking.</p>
              </div>
            </div>

            <div class="ins-ab-jrow">
              <span class="ins-ab-jdate">Apr 2023</span>
              <div class="ins-ab-jcontent">
                <h3>500+ Software Delivered</h3>
                <p>Delivered 500+ custom software systems and apps across 1,000+ businesses.</p>
              </div>
            </div>

            <div class="ins-ab-jrow is-current">
              <span class="ins-ab-jdate">Jan 2025</span>
              <div class="ins-ab-jcontent">
                <h3>Launched Insuraa</h3>
                <p>Unified AI policy extraction, WhatsApp reminders, and agency CRM in one platform.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 5. Dedicated Section: Our Mission & Vision (Unique Contrasted Insuraa Pair) ===== -->
  <section id="our-mission-vision" class="ins-ab-sec ins-ab-sec--sand ins-ab-mv-sec" aria-labelledby="ins-ab-mv-heading">
    <div class="ins-ab-container">
      <div class="ins-ab-sec-head">
        <span class="ins-ab-eyebrow">
          <span class="ins-ab-eyebrow-dot" aria-hidden="true"></span>
          Purpose &amp; Direction
        </span>
        <h2 id="ins-ab-mv-heading" class="ins-ab-display ins-ab-h2">
          Our Mission <b>&amp; Vision</b>
        </h2>
        <p class="ins-ab-sec-lead">
          Smart insurance software engineered to give advisors speed, clarity, and room to scale.
        </p>
      </div>

      <div class="ins-ab-mv-grid">
        <article class="ins-ab-mv-card ins-ab-mv-card--mission">
          <div class="ins-ab-mv-top">
            <span class="ins-ab-mv-ico" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>
              </svg>
            </span>
            <span class="ins-ab-mv-tag">01 · Mission</span>
          </div>
          <h3 class="ins-ab-mv-title">Our Mission</h3>
          <p class="ins-ab-mv-text">
            To simplify insurance operations with innovative technology, automation, and smart tools that empower insurance professionals to work efficiently and serve their customers better.
          </p>
          <div class="ins-ab-mv-pills" aria-hidden="true">
            <span class="ins-ab-mv-pill">AI Policy Reading</span>
            <span class="ins-ab-mv-pill">Automated Renewals</span>
            <span class="ins-ab-mv-pill">Zero Typing</span>
          </div>
        </article>

        <article class="ins-ab-mv-card ins-ab-mv-card--vision">
          <div class="ins-ab-mv-top">
            <span class="ins-ab-mv-ico" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"/><path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z"/>
              </svg>
            </span>
            <span class="ins-ab-mv-tag">02 · Vision</span>
          </div>
          <h3 class="ins-ab-mv-title">Our Vision</h3>
          <p class="ins-ab-mv-text">
            To build a smarter, connected insurance ecosystem where managing policies, customers, and business growth becomes seamless for every insurance professional across India.
          </p>
          <div class="ins-ab-mv-pills" aria-hidden="true">
            <span class="ins-ab-mv-pill">Connected Ecosystem</span>
            <span class="ins-ab-mv-pill">Web &amp; Mobile Apps</span>
            <span class="ins-ab-mv-pill">Agency Scale</span>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ===== 6. Team, Why Insuraa & Empowering Agencies Split ===== -->
  <section class="ins-ab-sec" style="padding-bottom: 36px;" aria-labelledby="ins-ab-team-title">
    <div class="ins-ab-container">
      <div class="ins-ab-split-grid">
        <div>
          <span class="ins-ab-eyebrow">
            <span class="ins-ab-eyebrow-dot" aria-hidden="true"></span>
            The team
          </span>
          <h2 id="ins-ab-team-title" class="ins-ab-display ins-ab-split-title">
            Operator focus. <b>Built with advisors.</b>
          </h2>
          <p class="ins-ab-split-p">
            Before building Insuraa, Digitalks Techno LLP conducted extensive field research with insurance agents and business networks including PA &amp; BNI — identifying where Excel sheets and legacy tools fall short.
          </p>
          <p class="ins-ab-split-p">
            Today, our Surat-based engineering and support team works directly with agencies across India to simplify policy imports, automate WhatsApp renewals, and keep client service effortless.
            <?php if (!empty($primary_email)): ?>
              <a class="ins-ab-inline-link" href="mailto:<?php echo $h($primary_email); ?>">Write to us.</a>
            <?php else: ?>
              <a class="ins-ab-inline-link" href="<?php echo $contact_url; ?>">Write to us.</a>
            <?php endif; ?>
          </p>
        </div>

        <div class="ins-ab-pillars-stack">
          <?php foreach ($team_pillars as $pillar): ?>
            <div class="ins-ab-pillar-card">
              <span class="ins-ab-pillar-ico" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <?php echo $pillar['icon']; ?>
                </svg>
              </span>
              <div>
                <span class="ins-ab-pillar-title"><?php echo $h($pillar['title']); ?></span>
                <span class="ins-ab-pillar-desc"><?php echo $h($pillar['desc']); ?></span>
                <a class="ins-ab-pillar-link"
                   href="<?php echo $pillar['href']; ?>"
                   <?php echo !empty($pillar['ext']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo $h($pillar['link']); ?></a>
              </div>
            </div>
          <?php endforeach; ?>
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
