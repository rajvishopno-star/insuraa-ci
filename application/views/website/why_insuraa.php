<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url = base_url('book-demo');

$icons = [
    'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'layers'   => '<path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="M2 12l10 5 10-5"/><path d="M2 17l10 5 10-5"/>',
    'spark'    => '<path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z"/><path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z"/>',
    'refresh'  => '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5M12 7v5l3 2"/>',
    'link'     => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
    'sliders'  => '<line x1="4" y1="7" x2="20" y2="7"/><circle cx="15" cy="7" r="2.2"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="8" cy="12" r="2.2"/><line x1="4" y1="17" x2="20" y2="17"/><circle cx="14" cy="17" r="2.2"/>',
    'trend'    => '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
    'users'    => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    'chat'     => '<path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"/>',
    'shield'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
    'phone'    => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
    'chart'    => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
    'check'    => '<polyline points="20 6 9 17 4 12"/>',
    'x'        => '<path d="M18 6 6 18M6 6l12 12"/>',
];

$icon = function ($name, $size = 20, $stroke = 1.9) use ($icons) {
    return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $stroke . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($icons[$name] ?? '') . '</svg>';
};
$arrow = $icon('arrow', 16, 2.3);

/* Preserves all 6 original Why Insuraa core pillars */
$pillars = [
    [
        'num'   => '01',
        'icon'  => 'layers',
        'tone'  => 'brand',
        'title' => 'One Platform',
        'desc'  => 'Manage your insurance operations from one centralized system — policies, customers, sub-agents, documents, renewals, and agency reports together.',
        'tag'   => 'Unified CRM & Policy Vault',
        'cta'   => 'Explore Insurance CRM',
        'url'   => 'insurance-crm-software',
    ],
    [
        'num'   => '02',
        'icon'  => 'spark',
        'tone'  => 'mint',
        'title' => 'AI-Powered',
        'desc'  => 'Reduce repetitive policy data entry with AI-powered document extraction. Upload an insurer PDF or image, verify the extracted fields, and save.',
        'tag'   => '11 Fields Auto-Extracted',
        'cta'   => 'See AI Policy Extraction',
        'url'   => 'ai-policy-extraction',
    ],
    [
        'num'   => '03',
        'icon'  => 'refresh',
        'tone'  => 'navy',
        'title' => 'Automated',
        'desc'  => 'Automate renewals and customer communication with organized renewal buckets, premium calendars, and automated WhatsApp reminders.',
        'tag'   => '0–7 / 8–15 / 16+ Day Buckets',
        'cta'   => 'Explore Renewal Tracking',
        'url'   => 'insurance-renewal-management-software',
    ],
    [
        'num'   => '04',
        'icon'  => 'link',
        'tone'  => 'brand',
        'title' => 'Connected',
        'desc'  => 'Web + Agent App + Customer App + WhatsApp. Keep office staff, field agents, and policyholders synchronized in real time.',
        'tag'   => 'Web · Android · iOS · WhatsApp',
        'cta'   => 'View Mobile Apps',
        'url'   => 'insurance-agent',
    ],
    [
        'num'   => '05',
        'icon'  => 'sliders',
        'tone'  => 'mint',
        'title' => 'Customizable',
        'desc'  => 'Adapt the software to your business requirements with tailored approval stages, custom reports, integrations, and branded apps.',
        'tag'   => 'Tailored Workflows & APIs',
        'cta'   => 'See What We Customise',
        'url'   => 'insurance-customization',
    ],
    [
        'num'   => '06',
        'icon'  => 'trend',
        'tone'  => 'navy',
        'title' => 'Continuously Improving',
        'desc'  => 'Insuraa is continuously enhanced with new features, improvements and automation capabilities designed around growing Indian agencies.',
        'tag'   => 'Regular Product Upgrades',
        'cta'   => 'Explore All Features',
        'url'   => 'features',
    ],
];

$showcase_tabs = [
    [
        'id'      => 'ai',
        'label'   => 'AI & Policies',
        'icon'    => 'spark',
        'heading' => 'Capture Life & General policies without manual typing',
        'desc'    => 'Whether your agency issues Health, Motor, Life, Fire, Marine, or Travel plans, Insuraa reads uploaded PDF schedules or policy photos and populates the record for quick verification.',
        'points'  => [
            ['Upload PDF or image', 'Accepts insurer policy PDFs and photographed documents.'],
            ['11 core fields mapped', 'Reads holder, contact, insurer, dates, policy number, and premium.'],
            ['Central document vault', 'Policy PDFs stay linked to the customer portfolio forever.'],
        ],
        'url'     => 'ai-policy-extraction',
        'cta'     => 'Explore AI policy extraction',
    ],
    [
        'id'      => 'renewals',
        'label'   => 'Renewals & WhatsApp',
        'icon'    => 'chat',
        'heading' => 'Never miss a renewal date or premium installment',
        'desc'    => 'Track every upcoming policy expiry in smart renewal buckets alongside a dedicated premium calendar, and keep clients informed automatically over the official WhatsApp API.',
        'points'  => [
            ['Actionable expiry buckets', 'Separated into 0–7 days, 8–15 days, 16+ days, and expired.'],
            ['Premium calendar', 'Track monthly installments, collection status, and overdue dues.'],
            ['WhatsApp automation', 'Configurable renewal, expiry, birthday, and anniversary alerts.'],
        ],
        'url'     => 'insurance-whatsapp-automation',
        'cta'     => 'Explore WhatsApp automation',
    ],
    [
        'id'      => 'customers',
        'label'   => 'Customers & Apps',
        'icon'    => 'users',
        'heading' => 'Give every client a self-service digital portfolio',
        'desc'    => 'Maintain one complete customer record covering all policies, claims, follow-ups, and receipts — while empowering clients to access documents directly from the Customer App.',
        'points'  => [
            ['Complete policy portfolio', 'Every Life and General policy organized under one client profile.'],
            ['Insuraa Agent app', 'Check client details, follow-ups, and renewals on Android and iOS.'],
            ['Insuraa Customer app', 'Clients download policy copies and view renewal dates anytime.'],
        ],
        'url'     => 'insurance-customer-app',
        'cta'     => 'Explore Customer App',
    ],
    [
        'id'      => 'growth',
        'label'   => 'Teams & Growth',
        'icon'    => 'chart',
        'heading' => 'Scale sub-agents, permissions, and commissions cleanly',
        'desc'    => 'Add office staff and sub-agent networks under clear role-based controls, monitor commission splits automatically, and review agency growth from live executive reports.',
        'points'  => [
            ['Role-based permissions', 'Control view, create, edit, and delete access for every user role.'],
            ['Commission tracking', 'Separate reports for agency earnings and per-agent payouts.'],
            ['New vs renewal reports', 'Clear visibility into recurring business and revenue growth.'],
        ],
        'url'     => 'insurance-commission-management-software',
        'cta'     => 'Explore commission reports',
    ],
];

$compare_rows = [
    ['Adding new policies', 'Typed manually line by line from PDFs', 'Upload policy PDF or image, review AI fields, save'],
    ['Tracking renewals', 'Scattered Excel sheets and manual diaries', 'Automatic 0–7, 8–15, 16+ day & expired lists'],
    ['Client reminders', 'Manual one-by-one calls and texts', 'WhatsApp API reminders for renewals & wishes'],
    ['Sub-agent commissions', 'Month-end spreadsheet reconciliation', 'Live agency and per-agent commission reports'],
    ['Policy copies for clients', 'Searching WhatsApp chats on every call', 'Self-service Customer App + instant document vault'],
];
?>

<style>
  /* ==========================================================================
     Why Insuraa Page — Built directly in Insuraa Home Page visual language
     ========================================================================== */
  .ins-wy {
    --wy-ink: #0f1424;
    --wy-ink-2: #344054;
    --wy-muted: #5b6478;
    --wy-line: #e4e7ec;
    --wy-line-soft: #f2f4f7;
    --wy-sand: #f6f5f0;
    --wy-sand-2: #efede6;
    --wy-sand-line: #e6e3d9;
    --wy-brand: var(--primary-color, #2b439b);
    --wy-brand-hover: var(--primary-hover, #21347a);
    --wy-brand-25: #f6f8fd;
    --wy-brand-50: #eef2fb;
    --wy-brand-100: #dbe2f6;
    --wy-brand-bright: #3f5bd6;
    --wy-mint: var(--secondary-color, #18cb96);
    --wy-mint-50: #e8fbf5;
    --wy-mint-ink: #0b7a5a;
    --wy-navy: #0b1240;
    --wy-shadow: 0 2px 6px rgba(15, 20, 36, 0.03), 0 18px 36px -24px rgba(15, 20, 36, 0.16);
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    color: var(--wy-ink-2);
    background-color: #ffffff;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-wy *,
  .ins-wy *::before,
  .ins-wy *::after {
    box-sizing: border-box;
  }

  .ins-wy a {
    text-decoration: none;
  }

  .ins-wy ul,
  .ins-wy ol {
    margin: 0;
    padding: 0;
    list-style: none;
  }

  .ins-wy-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-wy-container {
      padding: 0 32px;
    }
  }

  .ins-wy-sec {
    padding: 65px 0;
  }

  .ins-wy-sec--sand {
    background-color: var(--wy-sand);
    border-top: 1px solid var(--wy-sand-line);
    border-bottom: 1px solid var(--wy-sand-line);
  }

  /* Shared Home Typography */
  .ins-wy-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 16px;
    color: var(--wy-brand);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    line-height: 1.4;
    text-transform: uppercase;
  }

  .ins-wy-eyebrow::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: var(--wy-mint);
    flex: none;
  }

  .ins-wy-display {
    margin: 0;
    color: var(--wy-ink);
    font-weight: 500;
    letter-spacing: -0.035em;
    line-height: 1.06;
    text-wrap: balance;
  }

  .ins-wy-display b,
  .ins-wy-display strong {
    font-weight: 800;
  }

  .ins-wy-h2 {
    font-size: 30px;
  }

  @media (min-width: 640px) {
    .ins-wy-h2 {
      font-size: 40px;
    }
  }

  @media (min-width: 1024px) {
    .ins-wy-h2 {
      font-size: 46px;
    }
  }

  .ins-wy-head {
    max-width: 760px;
    margin: 0 auto 44px;
    text-align: center;
  }

  .ins-wy-lead {
    margin: 16px auto 0;
    max-width: 640px;
    color: var(--wy-muted);
    font-size: 17px;
    line-height: 1.65;
  }

  @media (min-width: 640px) {
    .ins-wy-lead {
      font-size: 18px;
    }
  }

  /* Shared Home Buttons */
  .ins-wy-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-top: 28px;
  }

  .ins-wy-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 50px;
    padding: 0 24px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 15.5px;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  }

  .ins-wy-btn:active {
    transform: translateY(1px);
  }

  .ins-wy-btn--primary {
    background-color: var(--wy-brand);
    color: #ffffff !important;
    box-shadow: 0 10px 24px -10px rgba(43, 67, 155, 0.58);
  }

  .ins-wy-btn--primary:hover {
    background-color: var(--wy-brand-hover);
    color: #ffffff !important;
  }

  .ins-wy-btn--ghost {
    background-color: #ffffff;
    border-color: var(--wy-line);
    color: var(--wy-ink) !important;
  }

  .ins-wy-btn--ghost:hover {
    border-color: var(--wy-ink);
    color: var(--wy-ink) !important;
  }

  .ins-wy-btn--light {
    background-color: #ffffff;
    color: var(--wy-ink) !important;
  }

  .ins-wy-btn--light:hover {
    background-color: var(--wy-brand-50);
    color: var(--wy-ink) !important;
  }

  .ins-wy-btn--outline-light {
    background-color: transparent;
    border-color: rgba(255, 255, 255, 0.34);
    color: #ffffff !important;
  }

  .ins-wy-btn--outline-light:hover {
    border-color: #ffffff;
    background-color: rgba(255, 255, 255, 0.08);
    color: #ffffff !important;
  }

  .ins-wy-btn-arrow {
    display: inline-grid;
    place-items: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.18);
    transition: transform 0.2s ease;
  }

  .ins-wy-btn:hover .ins-wy-btn-arrow {
    transform: translateX(2px);
  }

  @media (max-width: 479px) {
    .ins-wy-actions .ins-wy-btn {
      width: 100%;
    }
  }

  /* ==========================================================================
     1. Hero Showcase (Home brand-mesh aesthetic)
     ========================================================================== */
  .ins-wy-hero {
    position: relative;
    overflow: hidden;
    padding: 142px 0 65px;
    background:
      radial-gradient(55% 70% at 100% 0%, rgba(43, 67, 155, 0.12), transparent 70%),
      radial-gradient(40% 50% at 0% 100%, rgba(24, 203, 150, 0.10), transparent 70%),
      linear-gradient(180deg, #fbfaf7 0%, #ffffff 100%);
    border-bottom: 1px solid var(--wy-line-soft);
  }

  @media (min-width: 1024px) {
    .ins-wy-hero {
      padding: 162px 0 65px;
    }
  }

  .ins-wy-hero-grid {
    display: grid;
    gap: 40px;
    align-items: center;
  }

  @media (min-width: 1024px) {
    .ins-wy-hero-grid {
      grid-template-columns: 1.05fr 0.95fr;
      gap: 48px;
    }
  }

  .ins-wy-h1 {
    font-size: 38px;
    line-height: 1.04;
  }

  .ins-wy-h1 span {
    color: var(--wy-brand);
    font-weight: 800;
  }

  @media (min-width: 640px) {
    .ins-wy-h1 {
      font-size: 50px;
    }
  }

  @media (min-width: 1200px) {
    .ins-wy-h1 {
      font-size: 56px;
    }
  }

  .ins-wy-hero-copy {
    margin: 20px 0 0;
    color: var(--wy-muted);
    font-size: 17.5px;
    line-height: 1.65;
    max-width: 560px;
  }

  @media (min-width: 640px) {
    .ins-wy-hero-copy {
      font-size: 18.5px;
    }
  }

  .ins-wy-ticks {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 24px;
    margin-top: 24px;
  }

  .ins-wy-ticks li {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--wy-ink-2);
    font-size: 14.5px;
    font-weight: 600;
  }

  .ins-wy-ticks li::before {
    content: "";
    width: 18px;
    height: 18px;
    border-radius: 50%;
    flex: none;
    background: var(--wy-mint-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b7a5a' stroke-width='3.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center / 10px no-repeat;
  }

  /* Framed Product Showcase Stage */
  .ins-wy-hero-stage {
    position: relative;
    padding: 14px;
    border-radius: 26px;
    border: 1px solid var(--wy-sand-line);
    background-color: var(--wy-sand);
    box-shadow: 0 36px 70px -42px rgba(15, 20, 36, 0.32);
  }

  .ins-wy-hero-frame {
    position: relative;
    overflow: hidden;
    border-radius: 18px;
    border: 1px solid var(--wy-line);
    background-color: #ffffff;
  }

  .ins-wy-hero-img {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 4 / 3;
    object-fit: cover;
  }

  .ins-wy-hero-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 14px;
  }

  .ins-wy-hero-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 999px;
    border: 1px solid var(--wy-line);
    background-color: #ffffff;
    color: var(--wy-ink);
    font-size: 12.5px;
    font-weight: 700;
  }

  .ins-wy-hero-chip svg {
    color: var(--wy-brand);
    flex: none;
  }

  /* ==========================================================================
     2. Six Core Pillars (Home Architectural Cards)
     ========================================================================== */
  .ins-wy-pillars {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    grid-auto-rows: 1fr;
    gap: 18px;
  }

  @media (min-width: 640px) {
    .ins-wy-pillars {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 1024px) {
    .ins-wy-pillars {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 22px;
    }
  }

  .ins-wy-pillar {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 28px;
    border-radius: 24px;
    border: 1px solid var(--wy-line);
    background-color: #ffffff;
    box-shadow: 0 2px 6px rgba(15, 20, 36, 0.02), 0 18px 34px -26px rgba(15, 20, 36, 0.16);
    transition: transform 0.24s cubic-bezier(0.22, 0.61, 0.36, 1), border-color 0.24s ease, box-shadow 0.24s ease;
  }

  .ins-wy-pillar::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    border-radius: inherit;
    background: radial-gradient(240px 150px at 100% 0%, rgba(43, 67, 155, 0.07), rgba(24, 203, 150, 0.05) 55%, transparent 100%);
    opacity: 0;
    transition: opacity 0.24s ease;
  }

  .ins-wy-pillar:hover {
    transform: translateY(-4px);
    border-color: rgba(43, 67, 155, 0.3);
    box-shadow: 0 8px 18px rgba(15, 20, 36, 0.04), 0 24px 44px -26px rgba(43, 67, 155, 0.26);
  }

  .ins-wy-pillar:hover::before {
    opacity: 1;
  }

  .ins-wy-pillar-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 22px;
  }

  .ins-wy-ico {
    display: grid;
    place-items: center;
    width: 46px;
    height: 46px;
    border-radius: 14px;
    flex: none;
    transition: transform 0.24s ease;
  }

  .ins-wy-pillar:hover .ins-wy-ico {
    transform: scale(1.04);
  }

  .ins-wy-ico--brand {
    background-color: var(--wy-brand-50);
    color: var(--wy-brand);
    box-shadow: inset 0 0 0 1px rgba(43, 67, 155, 0.14);
  }

  .ins-wy-ico--mint {
    background-color: var(--wy-mint-50);
    color: var(--wy-mint-ink);
    box-shadow: inset 0 0 0 1px rgba(11, 122, 90, 0.14);
  }

  .ins-wy-ico--navy {
    background-color: var(--wy-navy);
    color: #ffffff;
  }

  .ins-wy-num {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    border: 1px solid var(--wy-sand-line);
    background-color: var(--wy-sand);
    color: var(--wy-muted);
    font-size: 11.5px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    letter-spacing: 0.05em;
  }

  .ins-wy-num::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: var(--wy-mint);
    flex: none;
  }

  .ins-wy-pillar-title {
    margin: 0;
    color: var(--wy-ink);
    font-size: 20px;
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -0.02em;
  }

  .ins-wy-pillar-desc {
    margin: 10px 0 18px;
    color: var(--wy-muted);
    font-size: 14.5px;
    line-height: 1.65;
    flex: 1;
  }

  .ins-wy-pillar-tag {
    display: inline-block;
    align-self: flex-start;
    margin-bottom: 16px;
    padding: 5px 11px;
    border-radius: 999px;
    border: 1px solid var(--wy-line);
    background-color: #f9fafb;
    color: var(--wy-ink-2);
    font-size: 12px;
    font-weight: 600;
  }

  .ins-wy-pillar-foot {
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid var(--wy-line-soft);
  }

  .ins-wy-pillar-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--wy-brand) !important;
    font-size: 14px;
    font-weight: 700;
    transition: color 0.18s ease;
  }

  .ins-wy-pillar-link::after {
    content: "";
    position: absolute;
    inset: 0;
    border-radius: inherit;
  }

  .ins-wy-pillar-link svg {
    transition: transform 0.2s ease;
    flex: none;
  }

  .ins-wy-pillar:hover .ins-wy-pillar-link {
    color: var(--wy-brand-hover) !important;
  }

  .ins-wy-pillar:hover .ins-wy-pillar-link svg {
    transform: translateX(3px);
  }

  /* ==========================================================================
     3. Interactive Deep-Dive Tabs (Sand Band — Home Tabbed Showcase Aesthetic)
     ========================================================================== */
  .ins-wy-tabs {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-bottom: 28px;
  }

  .ins-wy-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 44px;
    padding: 0 20px;
    border-radius: 999px;
    border: 1px solid var(--wy-sand-line);
    background-color: #ffffff;
    color: var(--wy-ink-2);
    font-family: inherit;
    font-size: 14.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
  }

  .ins-wy-tab:hover {
    border-color: var(--wy-brand);
    color: var(--wy-brand);
  }

  .ins-wy-tab[aria-selected="true"] {
    border-color: var(--wy-ink);
    background-color: var(--wy-ink);
    color: #ffffff;
  }

  .ins-wy-panel {
    border-radius: 28px;
    border: 1px solid var(--wy-sand-line);
    background-color: #ffffff;
    padding: 18px;
    box-shadow: 0 24px 54px -38px rgba(15, 20, 36, 0.22);
  }

  @media (min-width: 768px) {
    .ins-wy-panel {
      padding: 26px;
    }
  }

  .ins-wy-panel[hidden] {
    display: none;
  }

  .ins-wy-panel-grid {
    display: grid;
    gap: 24px;
    align-items: center;
  }

  @media (min-width: 1024px) {
    .ins-wy-panel-grid {
      grid-template-columns: 1.05fr 0.95fr;
      gap: 32px;
    }
  }

  .ins-wy-panel-title {
    margin: 0;
    color: var(--wy-ink);
    font-size: 26px;
    font-weight: 700;
    line-height: 1.18;
    letter-spacing: -0.025em;
  }

  @media (min-width: 640px) {
    .ins-wy-panel-title {
      font-size: 30px;
    }
  }

  .ins-wy-panel-desc {
    margin: 12px 0 22px;
    color: var(--wy-muted);
    font-size: 15.5px;
    line-height: 1.65;
  }

  .ins-wy-panel-points {
    display: grid;
    gap: 10px;
    margin-bottom: 24px;
  }

  .ins-wy-panel-point {
    padding: 12px 16px;
    border-radius: 16px;
    border: 1px solid var(--wy-line-soft);
    background-color: #fbfbf9;
  }

  .ins-wy-panel-point h4 {
    margin: 0;
    color: var(--wy-ink);
    font-size: 14.5px;
    font-weight: 800;
  }

  .ins-wy-panel-point p {
    margin: 3px 0 0;
    color: var(--wy-muted);
    font-size: 13.5px;
    line-height: 1.5;
  }

  /* Decorative Navy Product Preview inside Tabs */
  .ins-wy-visual {
    position: relative;
    overflow: hidden;
    display: grid;
    place-items: center;
    min-height: 330px;
    padding: 36px 20px;
    border-radius: 22px;
    background:
      radial-gradient(60% 70% at 80% 0%, rgba(70, 95, 255, 0.45), transparent 70%),
      linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px) 0 0 / 36px 36px,
      linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px) 0 0 / 36px 36px,
      var(--wy-navy);
  }

  .ins-wy-vcard {
    width: 100%;
    max-width: 340px;
    padding: 18px;
    border-radius: 18px;
    background-color: #ffffff;
    box-shadow: 0 28px 60px -22px rgba(0, 0, 0, 0.55);
  }

  .ins-wy-vhead {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
    color: var(--wy-ink);
    font-size: 13.5px;
    font-weight: 800;
  }

  .ins-wy-vbadge {
    padding: 3px 9px;
    border-radius: 999px;
    background-color: var(--wy-mint-50);
    color: var(--wy-mint-ink);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  .ins-wy-vrow {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-top: 1px solid var(--wy-line-soft);
    font-size: 12.5px;
    color: var(--wy-muted);
  }

  .ins-wy-vrow b {
    color: var(--wy-ink);
    font-weight: 700;
    text-align: right;
  }

  .ins-wy-vbtn {
    display: block;
    margin-top: 12px;
    padding: 10px;
    border-radius: 11px;
    background-color: var(--wy-brand);
    color: #ffffff;
    font-size: 12.5px;
    font-weight: 700;
    text-align: center;
  }

  .ins-wy-vbtn--mint {
    background-color: #16986d;
  }

  /* ==========================================================================
     4. Navy Ecosystem & Customisation Panel (Home Section 5 Style)
     ========================================================================== */
  .ins-wy-band {
    padding: 65px 12px;
  }

  @media (min-width: 640px) {
    .ins-wy-band {
      padding: 65px 20px;
    }
  }

  .ins-wy-navy-panel {
    position: relative;
    overflow: hidden;
    max-width: 1400px;
    margin: 0 auto;
    padding: 58px 24px;
    border-radius: 32px;
    background: radial-gradient(60% 80% at 50% 120%, rgba(70, 95, 255, 0.48), transparent 70%), var(--wy-navy);
    color: #ffffff;
    text-align: center;
  }

  @media (min-width: 900px) {
    .ins-wy-navy-panel {
      padding: 84px 56px;
    }
  }

  .ins-wy-navy-panel::before,
  .ins-wy-navy-panel::after {
    content: "";
    position: absolute;
    left: 50%;
    top: 30%;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
  }

  .ins-wy-navy-panel::before {
    width: 980px;
    height: 680px;
  }

  .ins-wy-navy-panel::after {
    width: 1220px;
    height: 860px;
  }

  .ins-wy-navy-panel > * {
    position: relative;
  }

  .ins-wy-navy-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 20px;
    padding: 7px 15px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
  }

  .ins-wy-navy-panel .ins-wy-display {
    color: #ffffff;
  }

  .ins-wy-navy-panel .ins-wy-lead {
    color: rgba(255, 255, 255, 0.8);
  }

  .ins-wy-eco-grid {
    max-width: 1080px;
    margin: 36px auto 0;
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
    text-align: left;
  }

  @media (min-width: 640px) {
    .ins-wy-eco-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 1024px) {
    .ins-wy-eco-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  .ins-wy-eco-card {
    padding: 22px;
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    background-color: rgba(255, 255, 255, 0.06);
    transition: background-color 0.22s ease, border-color 0.22s ease, transform 0.22s ease;
  }

  .ins-wy-eco-card:hover {
    transform: translateY(-3px);
    background-color: rgba(255, 255, 255, 0.11);
    border-color: rgba(24, 203, 150, 0.45);
  }

  .ins-wy-eco-ico {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background-color: rgba(24, 203, 150, 0.16);
    color: var(--wy-mint);
    margin-bottom: 14px;
  }

  .ins-wy-eco-card h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    color: #ffffff;
  }

  .ins-wy-eco-card p {
    margin: 7px 0 0;
    font-size: 13.5px;
    line-height: 1.55;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-wy-navy-panel .ins-wy-actions {
    justify-content: center;
    margin-top: 34px;
  }

  /* ==========================================================================
     5. Spreadsheets vs Insuraa Comparison Grid (Sand Surface)
     ========================================================================== */
  .ins-wy-cmp-wrap {
    max-width: 980px;
    margin: 0 auto;
    border-radius: 26px;
    border: 1px solid var(--wy-sand-line);
    background-color: #ffffff;
    overflow: hidden;
    box-shadow: var(--wy-shadow);
  }

  .ins-wy-cmp-head,
  .ins-wy-cmp-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 10px;
    padding: 18px 22px;
  }

  @media (min-width: 768px) {
    .ins-wy-cmp-head,
    .ins-wy-cmp-row {
      grid-template-columns: 185px 1fr 1fr;
      align-items: center;
      gap: 16px;
      padding: 18px 28px;
    }
  }

  .ins-wy-cmp-head {
    background-color: #fbfbf9;
    border-bottom: 1px solid var(--wy-line);
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--wy-muted);
  }

  @media (max-width: 767px) {
    .ins-wy-cmp-head {
      display: none;
    }
  }

  .ins-wy-cmp-row {
    border-top: 1px solid var(--wy-line-soft);
  }

  .ins-wy-cmp-row:first-of-type {
    border-top: 0;
  }

  .ins-wy-cmp-task {
    color: var(--wy-ink);
    font-size: 15px;
    font-weight: 800;
  }

  .ins-wy-cmp-old,
  .ins-wy-cmp-new {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 11px 14px;
    border-radius: 13px;
    font-size: 14px;
    line-height: 1.48;
  }

  .ins-wy-cmp-old {
    background-color: #fef2f2;
    color: #7f1d1d;
  }

  .ins-wy-cmp-new {
    background-color: var(--wy-mint-50);
    color: #064e3b;
    font-weight: 600;
  }

  .ins-wy-cmp-old svg {
    color: #dc2626;
    flex: none;
    margin-top: 2px;
  }

  .ins-wy-cmp-new svg {
    color: var(--wy-mint-ink);
    flex: none;
    margin-top: 2px;
  }

  /* Match spacing smoothly into global FAQ + Pre-Footer CTA */
  .ins-wy ~ .ins-faq-section {
    padding-top: 65px;
    padding-bottom: 65px;
  }

  .ins-wy ~ .ins-prefooter-outer {
    padding-top: 0;
    padding-bottom: 65px;
  }
</style>

<main id="main-content" class="ins-wy">
  <!-- ===== 1. Hero Section ===== -->
  <section class="ins-wy-hero" aria-labelledby="ins-wy-hero-title">
    <div class="ins-wy-container">
      <div class="ins-wy-hero-grid">
        <div>
          <p class="ins-wy-eyebrow">Why Insuraa</p>
          <h1 id="ins-wy-hero-title" class="ins-wy-display ins-wy-h1">
            Why Insurance Businesses Choose <span>Insuraa</span>
          </h1>
          <p class="ins-wy-hero-copy">
            Built with modern technology and designed for real business needs, Insuraa helps insurance agencies, agents and teams work smarter, faster and grow with confidence.
          </p>
          <div class="ins-wy-actions">
            <a class="ins-wy-btn ins-wy-btn--primary" href="<?php echo $demo_url; ?>">
              <span>Book a free demo</span>
              <span class="ins-wy-btn-arrow"><?php echo $arrow; ?></span>
            </a>
            <a class="ins-wy-btn ins-wy-btn--ghost" href="<?php echo base_url('features'); ?>">Explore features</a>
          </div>
          <ul class="ins-wy-ticks" aria-label="Key advantages">
            <li>AI policy extraction</li>
            <li>WhatsApp renewal reminders</li>
            <li>Web, Agent &amp; Customer apps</li>
          </ul>
        </div>

        <div class="ins-wy-hero-stage">
          <div class="ins-wy-hero-frame">
            <img src="<?php echo base_url('assets/website/imgs/why_insuraa_saas_hero.jpg'); ?>"
                 alt="Insuraa AI policy extraction, insurance CRM dashboard, WhatsApp renewals and multi-app sync"
                 class="ins-wy-hero-img"
                 loading="eager"
                 decoding="async">
          </div>
          <div class="ins-wy-hero-chips" aria-hidden="true">
            <span class="ins-wy-hero-chip"><?php echo $icon('spark', 14); ?> AI PDF Extraction</span>
            <span class="ins-wy-hero-chip"><?php echo $icon('refresh', 14); ?> Renewal Buckets</span>
            <span class="ins-wy-hero-chip"><?php echo $icon('shield', 14); ?> Role Permissions</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Six Core Pillars ===== -->
  <section class="ins-wy-sec" aria-labelledby="ins-wy-pillars-title">
    <div class="ins-wy-container">
      <div class="ins-wy-head">
        <p class="ins-wy-eyebrow">Six core advantages</p>
        <h2 id="ins-wy-pillars-title" class="ins-wy-display ins-wy-h2">
          Built around how <b>insurance teams actually work.</b>
        </h2>
        <p class="ins-wy-lead">
          Replace scattered Excel trackers, manual PDF data entry, and missed follow-ups with one connected system built for Indian insurance intermediaries.
        </p>
      </div>

      <ul class="ins-wy-pillars">
        <?php foreach ($pillars as $p): ?>
          <li class="ins-wy-pillar">
            <div class="ins-wy-pillar-top">
              <span class="ins-wy-ico ins-wy-ico--<?php echo $h($p['tone']); ?>">
                <?php echo $icon($p['icon'], 21); ?>
              </span>
              <span class="ins-wy-num" aria-hidden="true"><?php echo $h($p['num']); ?></span>
            </div>
            <h3 class="ins-wy-pillar-title"><?php echo $h($p['title']); ?></h3>
            <p class="ins-wy-pillar-desc"><?php echo $h($p['desc']); ?></p>
            <span class="ins-wy-pillar-tag"><?php echo $h($p['tag']); ?></span>
            <div class="ins-wy-pillar-foot">
              <a class="ins-wy-pillar-link" href="<?php echo base_url($p['url']); ?>">
                <span><?php echo $h($p['cta']); ?></span>
                <?php echo $arrow; ?>
              </a>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- ===== 3. Interactive Operational Deep-Dive ===== -->
  <section class="ins-wy-sec ins-wy-sec--sand" aria-labelledby="ins-wy-explore-title">
    <div class="ins-wy-container">
      <div class="ins-wy-head">
        <p class="ins-wy-eyebrow">Inside Insuraa</p>
        <h2 id="ins-wy-explore-title" class="ins-wy-display ins-wy-h2">
          Every stage of the <b>policy lifecycle covered.</b>
        </h2>
        <p class="ins-wy-lead">
          Explore how Insuraa streamlines policy entry, customer portfolios, renewals, WhatsApp messaging, and sub-agent management.
        </p>
      </div>

      <div class="ins-wy-tabs" role="tablist" aria-label="Why Insuraa benefits" data-wy-tabs>
        <?php foreach ($showcase_tabs as $i => $tab): ?>
          <button type="button"
                  class="ins-wy-tab"
                  role="tab"
                  id="wy-tab-<?php echo $h($tab['id']); ?>"
                  aria-controls="wy-panel-<?php echo $h($tab['id']); ?>"
                  aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                  tabindex="<?php echo $i === 0 ? '0' : '-1'; ?>">
            <?php echo $icon($tab['icon'], 16); ?>
            <span><?php echo $h($tab['label']); ?></span>
          </button>
        <?php endforeach; ?>
      </div>

      <?php foreach ($showcase_tabs as $i => $tab): ?>
        <div class="ins-wy-panel"
             id="wy-panel-<?php echo $h($tab['id']); ?>"
             role="tabpanel"
             aria-labelledby="wy-tab-<?php echo $h($tab['id']); ?>"
             <?php echo $i === 0 ? '' : 'hidden'; ?>>
          <div class="ins-wy-panel-grid">
            <div>
              <h3 class="ins-wy-panel-title"><?php echo $h($tab['heading']); ?></h3>
              <p class="ins-wy-panel-desc"><?php echo $h($tab['desc']); ?></p>
              <ul class="ins-wy-panel-points">
                <?php foreach ($tab['points'] as $pt): ?>
                  <li class="ins-wy-panel-point">
                    <h4><?php echo $h($pt[0]); ?></h4>
                    <p><?php echo $h($pt[1]); ?></p>
                  </li>
                <?php endforeach; ?>
              </ul>
              <a class="ins-wy-btn ins-wy-btn--primary" href="<?php echo base_url($tab['url']); ?>">
                <span><?php echo $h($tab['cta']); ?></span>
                <span class="ins-wy-btn-arrow"><?php echo $arrow; ?></span>
              </a>
            </div>

            <div class="ins-wy-visual" aria-hidden="true">
              <?php if ($tab['id'] === 'ai'): ?>
                <div class="ins-wy-vcard">
                  <div class="ins-wy-vhead"><span>AI Policy Extraction</span><span class="ins-wy-vbadge">Sample</span></div>
                  <div class="ins-wy-vrow"><span>Policy Holder</span><b>A. Shah</b></div>
                  <div class="ins-wy-vrow"><span>Policy Type</span><b>Health · Family Floater</b></div>
                  <div class="ins-wy-vrow"><span>Policy Number</span><b>HL-204871</b></div>
                  <div class="ins-wy-vrow"><span>Renewal Date</span><b>13 Jan 2027</b></div>
                  <div class="ins-wy-vrow"><span>Premium Amount</span><b>₹18,450</b></div>
                  <span class="ins-wy-vbtn">Review &amp; Save to Customer</span>
                </div>
              <?php elseif ($tab['id'] === 'renewals'): ?>
                <div class="ins-wy-vcard">
                  <div class="ins-wy-vhead"><span>Renewal Automation</span><span class="ins-wy-vbadge">WhatsApp API</span></div>
                  <div class="ins-wy-vrow"><span>Due in 0–7 days</span><b>12 policies</b></div>
                  <div class="ins-wy-vrow"><span>Due in 8–15 days</span><b>19 policies</b></div>
                  <div class="ins-wy-vrow"><span>Due in 16+ days</span><b>26 policies</b></div>
                  <div class="ins-wy-vrow"><span>Installment Alerts</span><b>Enabled</b></div>
                  <span class="ins-wy-vbtn ins-wy-vbtn--mint">Send Renewal Reminder</span>
                </div>
              <?php elseif ($tab['id'] === 'customers'): ?>
                <div class="ins-wy-vcard">
                  <div class="ins-wy-vhead"><span>Client Portfolio · A. Shah</span><span class="ins-wy-vbadge">Synced</span></div>
                  <div class="ins-wy-vrow"><span>Active Policies</span><b>4 (Life &amp; General)</b></div>
                  <div class="ins-wy-vrow"><span>Stored PDFs</span><b>6 documents</b></div>
                  <div class="ins-wy-vrow"><span>Customer Mobile App</span><b>Active Access</b></div>
                  <div class="ins-wy-vrow"><span>Next Follow-Up</span><b>Motor Renewal Call</b></div>
                  <span class="ins-wy-vbtn">Open Complete Portfolio</span>
                </div>
              <?php else: ?>
                <div class="ins-wy-vcard">
                  <div class="ins-wy-vhead"><span>Agency &amp; Sub-Agents</span><span class="ins-wy-vbadge">Role Control</span></div>
                  <div class="ins-wy-vrow"><span>Admin Permissions</span><b>Full Access</b></div>
                  <div class="ins-wy-vrow"><span>Agent App Sync</span><b>Android &amp; iOS</b></div>
                  <div class="ins-wy-vrow"><span>New vs Renewal Mix</span><b>Tracked Live</b></div>
                  <div class="ins-wy-vrow"><span>Commission Report</span><b>By Agency &amp; Agent</b></div>
                  <span class="ins-wy-vbtn">View Commission Summary</span>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ===== 4. Navy Connected Ecosystem Panel ===== -->
  <section class="ins-wy-band" aria-labelledby="ins-wy-eco-title">
    <div class="ins-wy-navy-panel">
      <p class="ins-wy-navy-badge">Connected + Customisable</p>
      <h2 id="ins-wy-eco-title" class="ins-wy-display ins-wy-h2">
        Ready-made speed. <b>Built to fit your agency.</b>
      </h2>
      <p class="ins-wy-lead">
        Start with the ready-to-use Insuraa platform and customise workflows, report formats, permissions, and integrations as your book scales.
      </p>

      <div class="ins-wy-eco-grid">
        <div class="ins-wy-eco-card">
          <div class="ins-wy-eco-ico"><?php echo $icon('chart', 19); ?></div>
          <h3>Web Platform</h3>
          <p>Central dashboard, policy registers, renewal buckets, commission reports, and role-based access.</p>
        </div>
        <div class="ins-wy-eco-card">
          <div class="ins-wy-eco-ico"><?php echo $icon('phone', 19); ?></div>
          <h3>Agent App</h3>
          <p>Field-ready Android and iOS app for client lookups, policy uploads, follow-ups, and commissions.</p>
        </div>
        <div class="ins-wy-eco-card">
          <div class="ins-wy-eco-ico"><?php echo $icon('users', 19); ?></div>
          <h3>Customer App</h3>
          <p>Let policyholders access active policies, documents, receipts, and renewal dates anytime.</p>
        </div>
        <div class="ins-wy-eco-card">
          <div class="ins-wy-eco-ico"><?php echo $icon('sliders', 19); ?></div>
          <h3>Custom Workflows</h3>
          <p>Tailored approvals, custom report exports, API integrations, and branded mobile experiences.</p>
        </div>
      </div>

      <div class="ins-wy-actions">
        <a class="ins-wy-btn ins-wy-btn--light" href="<?php echo $demo_url; ?>">Book a free demo</a>
        <a class="ins-wy-btn ins-wy-btn--outline-light" href="<?php echo base_url('insurance-customization'); ?>">What we customise</a>
      </div>
    </div>
  </section>

  <!-- ===== 5. Spreadsheets vs Insuraa Comparison ===== -->
  <section class="ins-wy-sec ins-wy-sec--sand" aria-labelledby="ins-wy-cmp-title">
    <div class="ins-wy-container">
      <div class="ins-wy-head">
        <p class="ins-wy-eyebrow">The operational shift</p>
        <h2 id="ins-wy-cmp-title" class="ins-wy-display ins-wy-h2">
          Less manual paperwork. <b>More time for clients.</b>
        </h2>
        <p class="ins-wy-lead">
          Your insurers and clients remain yours — what changes is how effortlessly your team captures policies, tracks renewals, and grows.
        </p>
      </div>

      <div class="ins-wy-cmp-wrap" role="table" aria-label="Manual workflows compared with Insuraa">
        <div class="ins-wy-cmp-head" role="row">
          <span role="columnheader">Workflow</span>
          <span role="columnheader">Before Insuraa</span>
          <span role="columnheader">With Insuraa</span>
        </div>
        <?php foreach ($compare_rows as $row): ?>
          <div class="ins-wy-cmp-row" role="row">
            <span class="ins-wy-cmp-task" role="rowheader"><?php echo $h($row[0]); ?></span>
            <span class="ins-wy-cmp-old" role="cell"><?php echo $icon('x', 15, 2.5); ?><span><?php echo $h($row[1]); ?></span></span>
            <span class="ins-wy-cmp-new" role="cell"><?php echo $icon('check', 15, 2.6); ?><span><?php echo $h($row[2]); ?></span></span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<script>
  (function () {
    var tabList = document.querySelector('[data-wy-tabs]');
    if (!tabList) return;
    var tabs = Array.prototype.slice.call(tabList.querySelectorAll('[role="tab"]'));
    var panels = tabs.map(function (t) {
      return document.getElementById(t.getAttribute('aria-controls'));
    });

    function activate(idx, moveFocus) {
      tabs.forEach(function (t, j) {
        var on = idx === j;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
        if (panels[j]) panels[j].hidden = !on;
      });
      if (moveFocus && tabs[idx]) {
        tabs[idx].focus();
      }
    }

    tabs.forEach(function (t, i) {
      t.addEventListener('click', function () {
        activate(i, false);
      });
      t.addEventListener('keydown', function (e) {
        var next = null;
        if (e.key === 'ArrowRight') next = (i + 1) % tabs.length;
        else if (e.key === 'ArrowLeft') next = (i - 1 + tabs.length) % tabs.length;
        else if (e.key === 'Home') next = 0;
        else if (e.key === 'End') next = tabs.length - 1;
        if (next !== null) {
          e.preventDefault();
          activate(next, true);
        }
      });
    });
  })();
</script>
