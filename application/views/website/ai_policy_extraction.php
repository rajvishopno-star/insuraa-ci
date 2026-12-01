<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url     = base_url('book-demo');
$features_url = base_url('features');
$policies_url = base_url('insurance-policy-management');

$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

/* ---------- Band 2: 5-Step AI Policy Extraction Workflow ---------- */
$workflow_steps = [
    [
        'num'    => '01',
        'accent' => 'brand',
        'title'  => 'Upload Policy',
        'desc'   => 'Upload your insurance policy document in PDF or image format.',
        'icon'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>',
    ],
    [
        'num'    => '02',
        'accent' => 'mint',
        'title'  => 'AI Reads Document',
        'desc'   => 'Our AI scans and understands the document content.',
        'icon'   => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>',
    ],
    [
        'num'    => '03',
        'accent' => 'violet',
        'title'  => 'Extract Policy Information',
        'desc'   => 'Relevant policy data is extracted with high accuracy.',
        'icon'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h4"/>',
    ],
    [
        'num'    => '04',
        'accent' => 'amber',
        'title'  => 'Add to Insuraa',
        'desc'   => 'Information is added to your Insuraa system automatically.',
        'icon'   => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/>',
    ],
    [
        'num'    => '05',
        'accent' => 'brand',
        'title'  => 'Manage & Track Policy',
        'desc'   => 'View, manage and track policies from your dashboard.',
        'icon'   => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
    ],
];

/* ---------- Band 2 Right Matrix: 11 Policy Fields Read ---------- */
$field_groups = [
    [
        'group'  => 'Policyholder & Contact',
        'fields' => ['Policy Holder Name', 'Phone Number', 'Email Address', 'Postal Address', 'Date of Birth'],
    ],
    [
        'group'  => 'Policy & Insurer',
        'fields' => ['Policy Number', 'Policy Type', 'Insurer Name'],
    ],
    [
        'group'  => 'Dates & Premium',
        'fields' => ['Policy Start Date', 'Policy End Date', 'Total Premium Amount'],
    ],
];

/* ---------- Band 3: Benefits (Original 5 Benefits Framed in 2+3 Bento) ---------- */
$benefits_top = [
    [
        'accent' => 'brand',
        'tag'    => 'Zero Manual Typing',
        'title'  => 'Reduce repetitive data entry',
        'desc'   => 'Stop re-typing policy numbers, dates, insurer names, and premium values from PDF schedules—review pre-filled fields instead.',
        'icon'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    ],
    [
        'accent' => 'mint',
        'tag'    => 'Team Productivity',
        'title'  => 'Save team time',
        'desc'   => 'Free your agency staff from tedious back-office entry so they can focus on client servicing, renewals, and new business.',
        'icon'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    ],
];

$benefits_bottom = [
    [
        'accent' => 'violet',
        'title'  => 'Reduce manual work',
        'desc'   => 'Minimize copy-paste mistakes and formatting errors before committing records.',
        'icon'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    ],
    [
        'accent' => 'amber',
        'title'  => 'Faster policy onboarding',
        'desc'   => 'Bring new Life and General policies onto your platform in moments after issuance.',
        'icon'   => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
    ],
    [
        'accent' => 'brand',
        'title'  => 'Centralized policy records',
        'desc'   => 'Link every extracted schedule straight to its customer profile, renewals, and reports.',
        'icon'   => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/>',
    ],
];
?>

<style>
  /* ==========================================================================
     Insuraa AI Policy Extraction Page (Home Page Theme Tokens & 65px Cadence)
     ========================================================================== */
  .ins-ai {
    --ai-ink: #0f1424;
    --ai-ink-2: #344054;
    --ai-muted: #5b6478;
    --ai-line: #e4e7ec;
    --ai-line-soft: #f2f4f7;
    --ai-sand: #f6f5f0;
    --ai-sand-line: #e6e3d9;
    --ai-brand: var(--primary-color, #2b439b);
    --ai-brand-hover: var(--primary-hover, #21347a);
    --ai-brand-50: #eef2fb;
    --ai-brand-100: #dbe2f6;
    --ai-brand-bright: #3f5bd6;
    --ai-mint: var(--secondary-color, #18cb96);
    --ai-mint-50: #e8fbf5;
    --ai-mint-ink: #0b7a5a;
    --ai-violet: #6d3fd4;
    --ai-violet-50: #f3effe;
    --ai-amber: #b45309;
    --ai-amber-50: #fff7ed;
    --ai-navy: #0b1240;
    --ai-radius: 24px;
    --ai-shadow: 0 1px 2px rgba(16, 24, 40, 0.04), 0 14px 36px -14px rgba(16, 24, 40, 0.14);
    color: var(--ai-ink-2);
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 16px;
    line-height: 1.6;
    background-color: #ffffff;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-ai *,
  .ins-ai *::before,
  .ins-ai *::after {
    box-sizing: border-box;
  }

  .ins-ai-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-ai-container {
      padding: 0 32px;
    }
  }

  .ins-ai-sec {
    padding: 65px 0;
  }

  .ins-ai-sec--sand {
    background-color: var(--ai-sand);
    border-top: 1px solid var(--ai-sand-line);
    border-bottom: 1px solid var(--ai-sand-line);
  }

  /* Match Home Page typography tokens */
  .ins-ai-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 16px;
    color: var(--ai-brand);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    line-height: 1.4;
    text-transform: uppercase;
  }

  .ins-ai-eyebrow::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: var(--ai-mint);
    flex: none;
  }

  .ins-ai-display {
    margin: 0;
    color: var(--ai-ink);
    font-weight: 500;
    letter-spacing: -0.035em;
    line-height: 1.06;
    text-wrap: balance;
  }

  .ins-ai-display b {
    font-weight: 800;
  }

  .ins-ai-h2 {
    font-size: 32px;
  }

  @media (min-width: 640px) {
    .ins-ai-h2 {
      font-size: 42px;
    }
  }

  @media (min-width: 1024px) {
    .ins-ai-h2 {
      font-size: 46px;
    }
  }

  .ins-ai-lead {
    margin: 16px 0 0;
    color: var(--ai-muted);
    font-size: 17px;
    line-height: 1.65;
    max-width: 640px;
  }

  .ins-ai-head {
    max-width: 760px;
    margin: 0 auto 44px;
    text-align: center;
  }

  .ins-ai-head .ins-ai-lead {
    margin-left: auto;
    margin-right: auto;
  }

  /* Home-matched buttons */
  .ins-ai-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-top: 28px;
  }

  .ins-ai-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 52px;
    padding: 0 24px;
    border-radius: 999px;
    border: 1px solid transparent;
    font-family: inherit;
    font-size: 15px;
    font-weight: 700;
    line-height: 1;
    cursor: pointer;
    text-decoration: none !important;
    white-space: nowrap;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  }

  .ins-ai-btn--primary {
    background-color: var(--ai-brand);
    color: #ffffff !important;
    box-shadow: 0 10px 24px -10px rgba(43, 67, 155, 0.55);
  }

  .ins-ai-btn--primary:hover {
    background-color: var(--ai-brand-hover);
    transform: translateY(-1px);
  }

  .ins-ai-btn-arrow {
    display: grid;
    place-items: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.2);
    transition: transform 0.2s ease;
  }

  .ins-ai-btn--primary:hover .ins-ai-btn-arrow {
    transform: translateX(2px);
  }

  .ins-ai-btn--ghost {
    background-color: #ffffff;
    border-color: var(--ai-line);
    color: var(--ai-ink) !important;
  }

  .ins-ai-btn--ghost:hover {
    border-color: var(--ai-brand-100);
    background-color: var(--ai-brand-50);
    color: var(--ai-brand) !important;
  }

  .ins-ai-btn--light {
    background-color: #ffffff;
    color: var(--ai-ink) !important;
  }

  .ins-ai-btn--light:hover {
    background-color: var(--ai-mint);
    color: var(--ai-navy) !important;
    transform: translateY(-1px);
  }

  .ins-ai-btn--outline-light {
    background-color: transparent;
    border-color: rgba(255, 255, 255, 0.3);
    color: #ffffff !important;
  }

  .ins-ai-btn--outline-light:hover {
    border-color: #ffffff;
    background-color: rgba(255, 255, 255, 0.1);
  }

  .ins-ai-ticks {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 22px;
    margin: 22px 0 0;
    padding: 0;
    list-style: none;
    color: var(--ai-ink-2);
    font-size: 13.5px;
    font-weight: 600;
  }

  .ins-ai-ticks li {
    position: relative;
    padding-left: 22px;
  }

  .ins-ai-ticks li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 3px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: var(--ai-mint-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b7a5a' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center / 9px no-repeat;
  }

  /* ===== Band 1: Hero + Interactive AI Extraction UI Preview ===== */
  .ins-ai-hero {
    position: relative;
    padding: 136px 0 65px;
    background:
      radial-gradient(55% 70% at 100% 0%, rgba(43, 67, 155, 0.12), transparent 70%),
      radial-gradient(40% 50% at 0% 100%, rgba(24, 203, 150, 0.10), transparent 70%),
      linear-gradient(180deg, #fbfaf7 0%, #ffffff 100%);
  }

  @media (min-width: 1024px) {
    .ins-ai-hero {
      padding: 162px 0 65px;
    }
  }

  .ins-ai-hero-grid {
    display: grid;
    gap: 36px;
    align-items: center;
  }

  @media (min-width: 1024px) {
    .ins-ai-hero-grid {
      grid-template-columns: 0.96fr 1.04fr;
      gap: 44px;
    }
  }

  .ins-ai-hero-title {
    font-size: 38px;
    line-height: 1.04;
  }

  .ins-ai-hero-title b {
    color: var(--ai-brand);
  }

  @media (min-width: 640px) {
    .ins-ai-hero-title {
      font-size: 48px;
    }
  }

  @media (min-width: 1024px) {
    .ins-ai-hero-title {
      font-size: 54px;
    }
  }

  /* AI Extraction Live Workbench Mockup */
  .ins-ai-stage {
    position: relative;
    padding: 14px;
    border-radius: 28px;
    border: 1px solid var(--ai-sand-line);
    background: linear-gradient(180deg, var(--ai-sand) 0%, #f1efe7 100%);
    box-shadow: 0 26px 56px -30px rgba(15, 20, 36, 0.28);
  }

  .ins-ai-win {
    border-radius: 20px;
    border: 1px solid var(--ai-line);
    background-color: #ffffff;
    overflow: hidden;
  }

  .ins-ai-win-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--ai-line-soft);
    background-color: #fafbfc;
  }

  .ins-ai-win-dots {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .ins-ai-win-dots i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #d0d5dd;
    display: block;
  }

  .ins-ai-win-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--ai-ink-2);
  }

  .ins-ai-win-badges {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .ins-ai-sample {
    padding: 3px 8px;
    border-radius: 999px;
    background-color: var(--ai-amber-50);
    color: var(--ai-amber);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }

  .ins-ai-scan-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 999px;
    background-color: var(--ai-mint-50);
    color: var(--ai-mint-ink);
    font-size: 10.5px;
    font-weight: 800;
  }

  .ins-ai-scan-pill::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: var(--ai-mint);
  }

  .ins-ai-win-body {
    display: grid;
    gap: 14px;
    padding: 16px;
  }

  @media (min-width: 600px) {
    .ins-ai-win-body {
      grid-template-columns: 0.9fr 1.1fr;
    }
  }

  /* Left Pane: Policy Document with AI Scan Sweep */
  .ins-ai-doc-pane {
    position: relative;
    overflow: hidden;
    padding: 14px;
    border-radius: 16px;
    border: 1px solid var(--ai-sand-line);
    background-color: var(--ai-sand);
    display: flex;
    flex-direction: column;
  }

  .ins-ai-doc-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
  }

  .ins-ai-doc-file {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 11.5px;
    font-weight: 800;
    color: var(--ai-ink);
  }

  .ins-ai-doc-badge {
    padding: 2px 7px;
    border-radius: 6px;
    background-color: var(--ai-brand);
    color: #ffffff;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.04em;
  }

  .ins-ai-paper {
    position: relative;
    overflow: hidden;
    flex: 1;
    padding: 14px;
    border-radius: 12px;
    border: 1px solid var(--ai-line);
    background-color: #ffffff;
  }

  .ins-ai-scan-beam {
    position: absolute;
    left: 0;
    right: 0;
    height: 34px;
    background: linear-gradient(180deg, rgba(24, 203, 150, 0) 0%, rgba(24, 203, 150, 0.16) 60%, rgba(43, 67, 155, 0.28) 100%);
    border-bottom: 2px solid var(--ai-mint);
    pointer-events: none;
    animation: insAiSweep 3.4s ease-in-out infinite;
  }

  @keyframes insAiSweep {
    0% { top: -10%; opacity: 0.2; }
    20% { opacity: 1; }
    80% { opacity: 1; }
    100% { top: 92%; opacity: 0.2; }
  }

  @media (prefers-reduced-motion: reduce) {
    .ins-ai-scan-beam {
      animation: none;
      top: 42%;
    }
  }

  .ins-ai-paper-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 8px;
    margin-bottom: 10px;
    border-bottom: 1px solid var(--ai-line-soft);
    font-size: 10.5px;
    font-weight: 800;
    color: var(--ai-brand);
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }

  .ins-ai-paper-lines {
    display: grid;
    gap: 8px;
  }

  .ins-ai-paper-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 6px 8px;
    border-radius: 8px;
    background-color: #f8fafc;
    font-size: 11px;
  }

  .ins-ai-paper-line span {
    color: var(--ai-muted);
    font-weight: 600;
  }

  .ins-ai-paper-line b {
    color: var(--ai-ink);
    font-weight: 700;
  }

  .ins-ai-doc-note {
    margin: 10px 0 0;
    font-size: 11px;
    font-weight: 700;
    color: var(--ai-muted);
    text-align: center;
  }

  /* Right Pane: Auto-Extracted Policy Fields */
  .ins-ai-out-pane {
    padding: 14px;
    border-radius: 16px;
    border: 1px solid var(--ai-brand-100);
    background-color: #ffffff;
    display: flex;
    flex-direction: column;
  }

  .ins-ai-out-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
  }

  .ins-ai-out-top strong {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--ai-ink);
  }

  .ins-ai-out-tag {
    padding: 2px 8px;
    border-radius: 999px;
    background-color: var(--ai-brand-50);
    color: var(--ai-brand);
    font-size: 10.5px;
    font-weight: 800;
  }

  .ins-ai-kv-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 7px;
    flex: 1;
  }

  .ins-ai-kv {
    padding: 7px 9px;
    border-radius: 10px;
    border: 1px solid var(--ai-line-soft);
    background-color: #fafbfc;
  }

  .ins-ai-kv--wide {
    grid-column: span 2;
  }

  .ins-ai-kv small {
    display: block;
    font-size: 10px;
    font-weight: 700;
    color: var(--ai-muted);
  }

  .ins-ai-kv b {
    display: block;
    margin-top: 1px;
    font-size: 12px;
    font-weight: 800;
    color: var(--ai-ink);
  }

  .ins-ai-out-foot {
    margin-top: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 11px;
    border-radius: 10px;
    background-color: var(--ai-mint-50);
    color: var(--ai-mint-ink);
    font-size: 11.5px;
    font-weight: 800;
  }

  /* ===== Band 2: Split 5-Step Pipeline + 11-Field Matrix ===== */
  .ins-ai-flow-grid {
    display: grid;
    gap: 28px;
    align-items: start;
  }

  @media (min-width: 960px) {
    .ins-ai-flow-grid {
      grid-template-columns: 1.05fr 0.95fr;
      gap: 36px;
    }
  }

  .ins-ai-timeline {
    position: relative;
    display: grid;
    gap: 12px;
  }

  .ins-ai-timeline::before {
    content: "";
    position: absolute;
    left: 29px;
    top: 32px;
    bottom: 32px;
    width: 2px;
    background: linear-gradient(180deg, var(--ai-brand) 0%, var(--ai-mint) 100%);
    opacity: 0.24;
  }

  .ins-ai-step {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px 20px;
    border-radius: 18px;
    border: 1px solid var(--ai-sand-line);
    background-color: #ffffff;
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-ai-step:hover {
    transform: translateX(4px);
    border-color: var(--ai-brand-100);
    box-shadow: var(--ai-shadow);
  }

  .ins-ai-ico {
    position: relative;
    z-index: 1;
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    flex: none;
    transition: transform 0.22s ease;
  }

  .ins-ai-step:hover .ins-ai-ico {
    transform: scale(1.06);
  }

  .ins-ai-ico--brand { background-color: var(--ai-brand-50); color: var(--ai-brand); }
  .ins-ai-ico--mint { background-color: var(--ai-mint-50); color: var(--ai-mint-ink); }
  .ins-ai-ico--violet { background-color: var(--ai-violet-50); color: var(--ai-violet); }
  .ins-ai-ico--amber { background-color: var(--ai-amber-50); color: var(--ai-amber); }

  .ins-ai-step-body {
    min-width: 0;
    flex: 1;
  }

  .ins-ai-step-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }

  .ins-ai-step-top h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    color: var(--ai-ink);
    line-height: 1.3;
  }

  .ins-ai-step-num {
    padding: 2px 8px;
    border-radius: 999px;
    background-color: var(--ai-sand);
    border: 1px solid var(--ai-sand-line);
    color: var(--ai-brand);
    font-size: 11px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
  }

  .ins-ai-step-body p {
    margin: 4px 0 0;
    font-size: 14px;
    line-height: 1.55;
    color: var(--ai-muted);
  }

  /* Right Navy Field-Extraction Matrix */
  .ins-ai-matrix {
    padding: 26px;
    border-radius: 26px;
    background: radial-gradient(70% 70% at 95% 5%, rgba(43, 67, 155, 0.55), transparent 72%), var(--ai-navy);
    color: #ffffff;
    box-shadow: 0 24px 52px -28px rgba(11, 18, 64, 0.45);
  }

  .ins-ai-matrix-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
  }

  .ins-ai-matrix-head h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    color: #ffffff;
    line-height: 1.25;
  }

  .ins-ai-matrix-count {
    padding: 5px 12px;
    border-radius: 999px;
    background-color: rgba(24, 203, 150, 0.18);
    border: 1px solid rgba(24, 203, 150, 0.35);
    color: var(--ai-mint);
    font-size: 11.5px;
    font-weight: 800;
    white-space: nowrap;
  }

  .ins-ai-matrix-sub {
    margin: 12px 0 0;
    font-size: 14px;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.76);
  }

  .ins-ai-field-groups {
    display: grid;
    gap: 14px;
    margin-top: 18px;
  }

  .ins-ai-field-group {
    padding: 14px 16px;
    border-radius: 16px;
    background-color: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
  }

  .ins-ai-field-group small {
    display: block;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--ai-mint);
    margin-bottom: 9px;
  }

  .ins-ai-field-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
  }

  .ins-ai-field-chips span {
    display: inline-flex;
    align-items: center;
    padding: 5px 11px;
    border-radius: 999px;
    background-color: rgba(255, 255, 255, 0.1);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 600;
  }

  .ins-ai-matrix-foot {
    margin-top: 18px;
    padding-top: 14px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    font-size: 12.5px;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-ai-matrix-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--ai-mint) !important;
    font-weight: 700;
    text-decoration: none !important;
  }

  .ins-ai-matrix-link:hover {
    text-decoration: underline !important;
    text-underline-offset: 4px;
  }

  /* ===== Band 3: Comparison Strip + Asymmetric 2+3 Benefits Bento ===== */
  .ins-ai-compare {
    padding: 28px 24px;
    border-radius: 28px;
    background: radial-gradient(60% 80% at 100% 0%, rgba(24, 203, 150, 0.14), transparent 65%), var(--ai-navy);
    color: #ffffff;
    margin-bottom: 24px;
  }

  @media (min-width: 900px) {
    .ins-ai-compare {
      padding: 36px 40px;
    }
  }

  .ins-ai-compare-grid {
    display: grid;
    gap: 24px;
    align-items: center;
  }

  @media (min-width: 900px) {
    .ins-ai-compare-grid {
      grid-template-columns: 0.95fr 1.05fr;
      gap: 36px;
    }
  }

  .ins-ai-compare h3 {
    margin: 0;
    font-size: 26px;
    font-weight: 500;
    line-height: 1.15;
    letter-spacing: -0.025em;
    color: #ffffff;
  }

  .ins-ai-compare h3 b {
    font-weight: 800;
    color: var(--ai-mint);
  }

  .ins-ai-compare p {
    margin: 12px 0 0;
    font-size: 14.5px;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-ai-bars-panel {
    padding: 18px 20px;
    border-radius: 18px;
    background-color: #ffffff;
    color: var(--ai-ink);
  }

  .ins-ai-bars-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--ai-muted);
    margin-bottom: 14px;
  }

  .ins-ai-bar-rows {
    display: grid;
    gap: 12px;
  }

  .ins-ai-bar-row-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 700;
    margin-bottom: 5px;
  }

  .ins-ai-bar-track {
    height: 8px;
    border-radius: 999px;
    background-color: var(--ai-line-soft);
    overflow: hidden;
  }

  .ins-ai-bar-fill {
    height: 100%;
    border-radius: 999px;
  }

  /* 2+3 Asymmetric Benefits Layout */
  .ins-ai-ben-top {
    display: grid;
    gap: 18px;
    margin-bottom: 18px;
  }

  @media (min-width: 768px) {
    .ins-ai-ben-top {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-ai-ben-bot {
    display: grid;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-ai-ben-bot {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 960px) {
    .ins-ai-ben-bot {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-ai-ben-featured {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 24px;
    border-radius: 22px;
    border: 1px solid var(--ai-sand-line);
    background-color: var(--ai-sand);
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-ai-ben-featured:hover {
    transform: translateY(-3px);
    border-color: var(--ai-brand-100);
    box-shadow: var(--ai-shadow);
  }

  .ins-ai-ben-tag {
    display: inline-block;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--ai-brand);
    margin-bottom: 4px;
  }

  .ins-ai-ben-featured h3,
  .ins-ai-ben-card h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.3;
    color: var(--ai-ink);
  }

  .ins-ai-ben-featured p,
  .ins-ai-ben-card p {
    margin: 7px 0 0;
    font-size: 14px;
    line-height: 1.6;
    color: var(--ai-muted);
  }

  .ins-ai-ben-card {
    padding: 22px;
    border-radius: 20px;
    border: 1px solid var(--ai-line);
    background-color: #ffffff;
    transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
  }

  .ins-ai-ben-card:hover {
    transform: translateY(-3px);
    border-color: var(--ai-brand-100);
    box-shadow: var(--ai-shadow);
  }

  .ins-ai-ben-card .ins-ai-ico {
    margin-bottom: 14px;
  }

  /* ===== Band 4: Redesigned AI Extraction CTA Showcase ===== */
  .ins-ai-band {
    padding: 0 12px 65px;
  }

  @media (min-width: 640px) {
    .ins-ai-band {
      padding: 0 20px 65px;
    }
  }

  .ins-ai-cta-box {
    position: relative;
    overflow: hidden;
    max-width: 1400px;
    margin: 0 auto;
    padding: 40px 24px;
    border-radius: 32px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    background:
      radial-gradient(55% 85% at 88% 12%, rgba(24, 203, 150, 0.22), transparent 65%),
      radial-gradient(50% 70% at 6% 100%, rgba(63, 91, 214, 0.42), transparent 68%),
      linear-gradient(135deg, #091034 0%, #152668 48%, #223b8f 100%);
    color: #ffffff;
    box-shadow: 0 28px 64px -28px rgba(11, 18, 64, 0.65);
  }

  .ins-ai-cta-box::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background-image:
      linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
    background-size: 32px 32px;
    mask-image: radial-gradient(circle at 75% 50%, #000 10%, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 50%, #000 10%, transparent 72%);
  }

  @media (min-width: 900px) {
    .ins-ai-cta-box {
      padding: 54px 56px;
    }
  }

  .ins-ai-cta-grid {
    position: relative;
    z-index: 1;
    max-width: 1140px;
    margin: 0 auto;
    display: grid;
    gap: 36px;
    align-items: center;
  }

  @media (min-width: 960px) {
    .ins-ai-cta-grid {
      grid-template-columns: 0.96fr 1.04fr;
      gap: 44px;
    }
  }

  .ins-ai-cta-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    margin-bottom: 18px;
    border-radius: 999px;
    border: 1px solid rgba(24, 203, 150, 0.32);
    background: rgba(24, 203, 150, 0.12);
    color: #b7f7e2;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }

  .ins-ai-cta-pill-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--ai-mint);
    box-shadow: 0 0 0 4px rgba(24, 203, 150, 0.22);
  }

  .ins-ai-cta-box h2 {
    margin: 0;
    color: #ffffff;
    font-size: 30px;
    font-weight: 600;
    line-height: 1.1;
    letter-spacing: -0.03em;
    text-wrap: balance;
  }

  @media (min-width: 640px) {
    .ins-ai-cta-box h2 {
      font-size: 38px;
    }
  }

  .ins-ai-cta-box h2 span {
    color: var(--ai-mint);
    font-weight: 800;
  }

  .ins-ai-cta-box p.ins-ai-cta-desc {
    margin: 14px 0 0;
    max-width: 470px;
    font-size: 16px;
    line-height: 1.65;
    color: rgba(235, 240, 255, 0.84);
  }

  .ins-ai-cta-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 20px;
  }

  .ins-ai-cta-badges span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: rgba(255, 255, 255, 0.06);
    color: rgba(255, 255, 255, 0.9);
    font-size: 12.5px;
    font-weight: 600;
  }

  .ins-ai-cta-badges svg {
    color: var(--ai-mint);
    flex: none;
  }

  .ins-ai-cta-box .ins-ai-actions {
    margin-top: 26px;
  }

  .ins-ai-cta-btn-arrow {
    display: grid;
    place-items: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: rgba(43, 67, 155, 0.12);
    color: var(--ai-brand);
    transition: transform 0.2s ease;
  }

  .ins-ai-btn--light:hover .ins-ai-cta-btn-arrow {
    transform: translateX(2px);
    background: rgba(11, 18, 64, 0.12);
    color: var(--ai-navy);
  }

  .ins-ai-cta-note {
    margin: 16px 0 0;
    font-size: 13px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.72);
  }

  /* Right Visual: AI Policy Document -> CRM Extraction Workbench */
  .ins-ai-cta-stage {
    position: relative;
    padding: 18px;
    border-radius: 22px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: rgba(9, 16, 52, 0.45);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
  }

  .ins-ai-cta-stage-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    font-size: 11.5px;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-ai-cta-dots {
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }

  .ins-ai-cta-dots i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.25);
  }

  .ins-ai-cta-dots i:first-child { background: #f97066; }
  .ins-ai-cta-dots i:nth-child(2) { background: #fdb022; }
  .ins-ai-cta-dots i:nth-child(3) { background: #18cb96; }

  .ins-ai-cta-sample {
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(24, 203, 150, 0.16);
    color: #9ff6da;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }

  .ins-ai-cta-flow {
    display: grid;
    gap: 12px;
    align-items: stretch;
  }

  @media (min-width: 580px) {
    .ins-ai-cta-flow {
      grid-template-columns: 0.78fr auto 1.22fr;
      align-items: center;
    }
  }

  .ins-ai-cta-doc {
    position: relative;
    overflow: hidden;
    padding: 14px;
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: rgba(255, 255, 255, 0.08);
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .ins-ai-cta-doc-scan {
    position: absolute;
    left: 0;
    right: 0;
    top: 18%;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--ai-mint), transparent);
    box-shadow: 0 0 12px 2px rgba(24, 203, 150, 0.55);
    animation: insAiCtaScan 3.2s ease-in-out infinite;
    pointer-events: none;
  }

  @keyframes insAiCtaScan {
    0%, 100% { top: 18%; opacity: 0.85; }
    50% { top: 82%; opacity: 1; }
  }

  .ins-ai-cta-doc-head {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
  }

  .ins-ai-cta-pdf-ico {
    display: grid;
    place-items: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: rgba(249, 112, 102, 0.18);
    color: #fda29b;
    font-size: 10px;
    font-weight: 800;
    flex: none;
  }

  .ins-ai-cta-doc-head b {
    display: block;
    font-size: 12px;
    line-height: 1.25;
    color: #ffffff;
  }

  .ins-ai-cta-doc-head small {
    display: block;
    font-size: 10.5px;
    color: rgba(255, 255, 255, 0.62);
  }

  .ins-ai-cta-lines {
    display: grid;
    gap: 7px;
    margin-bottom: 12px;
  }

  .ins-ai-cta-lines span {
    display: block;
    height: 6px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
  }

  .ins-ai-cta-lines span.is-lit {
    background: rgba(24, 203, 150, 0.42);
  }

  .ins-ai-cta-doc-foot {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 10.5px;
    font-weight: 700;
    color: var(--ai-mint);
  }

  .ins-ai-cta-bridge {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .ins-ai-cta-bridge-node {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid rgba(24, 203, 150, 0.45);
    background: rgba(24, 203, 150, 0.16);
    color: var(--ai-mint);
    box-shadow: 0 0 20px rgba(24, 203, 150, 0.28);
  }

  @media (max-width: 579px) {
    .ins-ai-cta-bridge-node svg {
      transform: rotate(90deg);
    }
  }

  .ins-ai-cta-record {
    padding: 15px 16px;
    border-radius: 15px;
    background: #ffffff;
    color: var(--ai-ink);
    box-shadow: 0 18px 36px -18px rgba(0, 0, 0, 0.45);
  }

  .ins-ai-cta-rec-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--ai-line);
  }

  .ins-ai-cta-rec-head b {
    font-size: 12.5px;
    font-weight: 800;
    color: var(--ai-ink);
  }

  .ins-ai-cta-rec-badge {
    padding: 2px 8px;
    border-radius: 999px;
    background: var(--ai-mint-50);
    color: var(--ai-mint-ink);
    font-size: 10.5px;
    font-weight: 800;
  }

  .ins-ai-cta-kv {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
  }

  .ins-ai-cta-kv div {
    padding: 7px 9px;
    border-radius: 9px;
    background: #f8faff;
    border: 1px solid var(--ai-line-soft);
  }

  .ins-ai-cta-kv small {
    display: block;
    font-size: 10px;
    font-weight: 700;
    color: var(--ai-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }

  .ins-ai-cta-kv b {
    display: block;
    margin-top: 2px;
    font-size: 12px;
    font-weight: 800;
    color: var(--ai-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .ins-ai-cta-rec-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-top: 10px;
    padding-top: 8px;
    border-top: 1px solid var(--ai-line-soft);
    font-size: 11px;
    font-weight: 700;
    color: var(--ai-brand);
  }

  @media (prefers-reduced-motion: reduce) {
    .ins-ai-cta-doc-scan {
      animation: none;
    }
  }

  /* Match Home Page 65px footer cadence cleanly */
  .ins-ai ~ .ins-faq-section {
    padding-top: 0;
    padding-bottom: 65px;
  }

  .ins-ai ~ .ins-prefooter-outer {
    padding-top: 0;
    padding-bottom: 65px;
  }

  .ins-ai ~ .ins-footer-outer {
    padding-top: 0;
  }
</style>

<main id="main-content" class="ins-ai">
  <!-- ===== 1. Hero: AI Policy Extraction Overview + Interactive Scanner Preview ===== -->
  <section class="ins-ai-hero" aria-labelledby="ins-ai-hero-title">
    <div class="ins-ai-container">
      <div class="ins-ai-hero-grid">
        <div>
          <p class="ins-ai-eyebrow">AI-Powered Policy Extraction</p>
          <h1 id="ins-ai-hero-title" class="ins-ai-display ins-ai-hero-title">
            Stop Entering Policy Data <b>Manually.</b>
          </h1>
          <p class="ins-ai-lead">
            Upload an insurance policy document and let Insuraa's AI-powered policy extraction system read the document and capture relevant policy information.
          </p>

          <div class="ins-ai-actions">
            <a href="<?php echo base_url('book-demo'); ?>" class="ins-ai-btn ins-ai-btn--primary">
              <span>Explore AI Policy Extraction</span>
              <span class="ins-ai-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="#workflow" class="ins-ai-btn ins-ai-btn--ghost">See 5-step workflow</a>
          </div>

          <ul class="ins-ai-ticks" aria-label="AI extraction highlights">
            <li>PDF &amp; image policy upload</li>
            <li>11 key policy fields captured</li>
            <li>Review &amp; save to CRM</li>
          </ul>
        </div>

        <!-- Illustrative AI Document Scanner + Extracted Fields Preview -->
        <div class="ins-ai-stage" aria-hidden="true">
          <div class="ins-ai-win">
            <div class="ins-ai-win-bar">
              <div class="ins-ai-win-dots"><i></i><i></i><i></i></div>
              <span class="ins-ai-win-title">Insuraa AI · Policy Extractor</span>
              <div class="ins-ai-win-badges">
                <span class="ins-ai-scan-pill">AI Scan</span>
                <span class="ins-ai-sample">Sample</span>
              </div>
            </div>

            <div class="ins-ai-win-body">
              <div class="ins-ai-doc-pane">
                <div class="ins-ai-doc-top">
                  <span class="ins-ai-doc-file">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>
                    </svg>
                    Policy_Schedule.pdf
                  </span>
                  <span class="ins-ai-doc-badge">PDF</span>
                </div>

                <div class="ins-ai-paper">
                  <div class="ins-ai-scan-beam"></div>
                  <div class="ins-ai-paper-head">
                    <span>Policy Schedule</span>
                    <span>Detected</span>
                  </div>
                  <div class="ins-ai-paper-lines">
                    <div class="ins-ai-paper-line"><span>Insurer</span><b>Health Shield</b></div>
                    <div class="ins-ai-paper-line"><span>Policy No.</span><b>HL-204871</b></div>
                    <div class="ins-ai-paper-line"><span>Holder</span><b>Aarav Shah</b></div>
                    <div class="ins-ai-paper-line"><span>Validity</span><b>14 Jan 26 – 27</b></div>
                    <div class="ins-ai-paper-line"><span>Premium</span><b>₹18,450</b></div>
                  </div>
                </div>
                <p class="ins-ai-doc-note">Supports PDF or policy photo</p>
              </div>

              <div class="ins-ai-out-pane">
                <div class="ins-ai-out-top">
                  <strong>Captured Policy Record</strong>
                  <span class="ins-ai-out-tag">Auto-filled</span>
                </div>

                <div class="ins-ai-kv-grid">
                  <div class="ins-ai-kv">
                    <small>Policy Holder</small>
                    <b>Aarav Shah</b>
                  </div>
                  <div class="ins-ai-kv">
                    <small>Policy Number</small>
                    <b>HL-204871</b>
                  </div>
                  <div class="ins-ai-kv">
                    <small>Policy Type</small>
                    <b>Health · Family</b>
                  </div>
                  <div class="ins-ai-kv">
                    <small>Total Premium</small>
                    <b>₹18,450</b>
                  </div>
                  <div class="ins-ai-kv ins-ai-kv--wide">
                    <small>Policy Period</small>
                    <b>14 Jan 2026 to 13 Jan 2027</b>
                  </div>
                </div>

                <div class="ins-ai-out-foot">
                  <span>Ready to review &amp; save</span>
                  <span>Linked to CRM ✓</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Workflow + 11 Extracted Fields Split ===== -->
  <section class="ins-ai-sec ins-ai-sec--sand" id="workflow" aria-labelledby="ins-ai-workflow-title">
    <div class="ins-ai-container">
      <div class="ins-ai-head">
        <p class="ins-ai-eyebrow">Workflow</p>
        <h2 id="ins-ai-workflow-title" class="ins-ai-display ins-ai-h2">
          From Document to Digital — In <b>5 Simple Steps.</b>
        </h2>
        <p class="ins-ai-lead">
          Our AI-powered system makes policy extraction fast, accurate and effortless.
        </p>
      </div>

      <div class="ins-ai-flow-grid">
        <div class="ins-ai-timeline">
          <?php foreach ($workflow_steps as $step): ?>
            <article class="ins-ai-step">
              <span class="ins-ai-ico ins-ai-ico--<?php echo $h($step['accent']); ?>" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <?php echo $step['icon']; ?>
                </svg>
              </span>
              <div class="ins-ai-step-body">
                <div class="ins-ai-step-top">
                  <h3><?php echo $h($step['title']); ?></h3>
                  <span class="ins-ai-step-num"><?php echo $h($step['num']); ?></span>
                </div>
                <p><?php echo $h($step['desc']); ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <aside class="ins-ai-matrix" aria-labelledby="ins-ai-matrix-title">
          <div class="ins-ai-matrix-head">
            <h3 id="ins-ai-matrix-title">Captured policy fields</h3>
            <span class="ins-ai-matrix-count">11 Fields Read</span>
          </div>
          <p class="ins-ai-matrix-sub">
            Upload Life, Health, Motor, Fire, Marine, or Travel schedules. Insuraa reads key policy details so you review once and save directly to the customer record.
          </p>

          <div class="ins-ai-field-groups">
            <?php foreach ($field_groups as $fg): ?>
              <div class="ins-ai-field-group">
                <small><?php echo $h($fg['group']); ?></small>
                <div class="ins-ai-field-chips">
                  <?php foreach ($fg['fields'] as $field): ?>
                    <span><?php echo $h($field); ?></span>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

          <div class="ins-ai-matrix-foot">
            <span>Supports PDF &amp; policy image uploads</span>
            <a class="ins-ai-matrix-link" href="<?php echo $policies_url; ?>">
              <span>Policy management</span>
              <?php echo $arrow_svg; ?>
            </a>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- ===== 3. Comparison & Core Benefits (2+3 Bento) ===== -->
  <section class="ins-ai-sec" aria-labelledby="ins-ai-benefits-title">
    <div class="ins-ai-container">
      <div class="ins-ai-head">
        <p class="ins-ai-eyebrow">Benefits</p>
        <h2 id="ins-ai-benefits-title" class="ins-ai-display ins-ai-h2">
          Why Choose <b>AI Policy Extraction?</b>
        </h2>
        <p class="ins-ai-lead">
          Save time, reduce errors and work smarter with Insuraa's intelligent policy extraction.
        </p>
      </div>

      <div class="ins-ai-compare">
        <div class="ins-ai-compare-grid">
          <div>
            <h3>Same policy PDFs. <b>Fraction of the effort.</b></h3>
            <p>
              Replace repetitive line-by-line typing and spreadsheet formatting with automated document parsing, clean verification, and direct CRM linking.
            </p>
          </div>

          <div class="ins-ai-bars-panel" aria-hidden="true">
            <div class="ins-ai-bars-head">
              <span>Policy Entry Workflow</span>
              <span>Illustrative</span>
            </div>
            <div class="ins-ai-bar-rows">
              <div>
                <div class="ins-ai-bar-row-meta"><span>Manual field-by-field typing</span><span style="color:var(--ai-muted);">High manual effort</span></div>
                <div class="ins-ai-bar-track"><div class="ins-ai-bar-fill" style="width:90%;background:#98a2b3;"></div></div>
              </div>
              <div>
                <div class="ins-ai-bar-row-meta"><span>Excel template preparation</span><span style="color:var(--ai-brand);">Formatting required</span></div>
                <div class="ins-ai-bar-track"><div class="ins-ai-bar-fill" style="width:45%;background:var(--ai-brand);"></div></div>
              </div>
              <div>
                <div class="ins-ai-bar-row-meta"><span>Insuraa AI policy extraction</span><span style="color:var(--ai-mint-ink);">Upload, review &amp; save</span></div>
                <div class="ins-ai-bar-track"><div class="ins-ai-bar-fill" style="width:18%;background:var(--ai-mint);"></div></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="ins-ai-ben-top">
        <?php foreach ($benefits_top as $ben): ?>
          <article class="ins-ai-ben-featured">
            <span class="ins-ai-ico ins-ai-ico--<?php echo $h($ben['accent']); ?>" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <?php echo $ben['icon']; ?>
              </svg>
            </span>
            <div>
              <span class="ins-ai-ben-tag"><?php echo $h($ben['tag']); ?></span>
              <h3><?php echo $h($ben['title']); ?></h3>
              <p><?php echo $h($ben['desc']); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="ins-ai-ben-bot">
        <?php foreach ($benefits_bottom as $ben): ?>
          <article class="ins-ai-ben-card">
            <span class="ins-ai-ico ins-ai-ico--<?php echo $h($ben['accent']); ?>" aria-hidden="true">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <?php echo $ben['icon']; ?>
              </svg>
            </span>
            <h3><?php echo $h($ben['title']); ?></h3>
            <p><?php echo $h($ben['desc']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== 4. Redesigned AI Extraction CTA Banner Section ===== -->
  <section class="ins-ai-band" aria-labelledby="ins-ai-cta-title">
    <div class="ins-ai-cta-box">
      <div class="ins-ai-cta-grid">
        <div>
          <div class="ins-ai-cta-pill">
            <span class="ins-ai-cta-pill-dot" aria-hidden="true"></span>
            <span>AI-Ready Insurance Workspace</span>
          </div>
          <h2 id="ins-ai-cta-title">
            Ready to Manage Your Insurance Business <span>Smarter?</span>
          </h2>
          <p class="ins-ai-cta-desc">
            Bring policies, customers, renewals, agents, automation and reporting together with Insuraa.
          </p>
          <div class="ins-ai-cta-badges" aria-label="AI extraction highlights">
            <span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
              PDF &amp; Image Upload
            </span>
            <span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
              Auto-Filled Fields
            </span>
            <span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
              Review &amp; Save in CRM
            </span>
          </div>
          <div class="ins-ai-actions">
            <a href="<?php echo $demo_url; ?>" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="ins-ai-btn ins-ai-btn--light">
              <span>Book Your Free Demo</span>
              <span class="ins-ai-cta-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a href="<?php echo $features_url; ?>" class="ins-ai-btn ins-ai-btn--outline-light">Explore all features</a>
          </div>
          <p class="ins-ai-cta-note">See Insuraa in action. Ask about customization.</p>
        </div>

        <div class="ins-ai-cta-stage" role="img" aria-label="Illustrative AI policy extraction preview: uploading a policy PDF automatically extracts policyholder, policy number, renewal date, and premium into Insuraa.">
          <div class="ins-ai-cta-stage-top" aria-hidden="true">
            <div class="ins-ai-cta-dots"><i></i><i></i><i></i></div>
            <span>AI Policy-to-CRM Pipeline</span>
            <span class="ins-ai-cta-sample">Sample UI</span>
          </div>
          <div class="ins-ai-cta-flow" aria-hidden="true">
            <div class="ins-ai-cta-doc">
              <div class="ins-ai-cta-doc-scan"></div>
              <div>
                <div class="ins-ai-cta-doc-head">
                  <span class="ins-ai-cta-pdf-ico">PDF</span>
                  <div>
                    <b>Policy_Schedule.pdf</b>
                    <small>Uploaded document</small>
                  </div>
                </div>
                <div class="ins-ai-cta-lines">
                  <span style="width:92%;" class="is-lit"></span>
                  <span style="width:74%;"></span>
                  <span style="width:86%;" class="is-lit"></span>
                  <span style="width:62%;"></span>
                  <span style="width:80%;" class="is-lit"></span>
                </div>
              </div>
              <div class="ins-ai-cta-doc-foot">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <span>Scanning fields…</span>
              </div>
            </div>

            <div class="ins-ai-cta-bridge">
              <div class="ins-ai-cta-bridge-node">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </div>
            </div>

            <div class="ins-ai-cta-record">
              <div class="ins-ai-cta-rec-head">
                <b>Extracted Policy Record</b>
                <span class="ins-ai-cta-rec-badge">Ready to check</span>
              </div>
              <div class="ins-ai-cta-kv">
                <div><small>Policyholder</small><b>Asha Demo</b></div>
                <div><small>Policy No.</small><b>DEMO-1042</b></div>
                <div><small>End Date</small><b>12 Mar 2027</b></div>
                <div><small>Total Premium</small><b>₹18,450</b></div>
              </div>
              <div class="ins-ai-cta-rec-foot">
                <span>Linked to Health Policy List</span>
                <span>Verify &amp; Save ✓</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
