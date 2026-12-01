<?php
$h = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$demo_url         = base_url('book-demo');
$customer_app_url = base_url('insurance-customer-app');
$whatsapp_url     = base_url('insurance-whatsapp-automation');
$pricing_url      = base_url('pricing');

$cust_playstore = !empty($customer_mobile_app['playstore']) ? trim((string) $customer_mobile_app['playstore']) : '';
$cust_appstore  = !empty($customer_mobile_app['appstore']) ? trim((string) $customer_mobile_app['appstore']) : '';

/* Sort dynamic clients safely (preserving existing admin sort_order + newest-first tiebreak) */
if (!empty($clients) && is_array($clients)) {
    usort($clients, function ($a, $b) {
        $sa = (int) ($a['sort_order'] ?? 0);
        $sb = (int) ($b['sort_order'] ?? 0);
        if ($sa === $sb) {
            return (int) ($b['id'] ?? 0) <=> (int) ($a['id'] ?? 0);
        }
        return $sa <=> $sb;
    });
}

/* ---------- Band 2: 4 Core Customer Management Pillars ---------- */
$customer_pillars = [
    [
        'accent' => 'brand',
        'title'  => 'Centralized Customer Database',
        'desc'   => 'Maintain structured profiles for every individual and corporate client—complete with phone, email, address, date of birth, nominees, and interaction notes.',
        'chips'  => ['Searchable Directory', 'Contact & Nominee Info', 'Follow-up Log'],
        'icon'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    ],
    [
        'accent' => 'mint',
        'title'  => 'Customer Policy Management',
        'desc'   => 'View every Life, Health, Motor, Fire, Marine, and Travel policy tied to a customer along with premium amounts, installment modes, insurer details, and history.',
        'chips'  => ['Life & General Lines', 'Premium & Tenure', 'Endorsements'],
        'icon'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
    ],
    [
        'accent' => 'amber',
        'title'  => 'Customer Documents Management',
        'desc'   => 'Keep KYC records, policy PDFs, claim proofs, and payment receipts organized per client in encrypted cloud storage with SSL/TLS and AES-256 security.',
        'chips'  => ['Policy PDFs Vault', 'Aadhaar / PAN KYC', 'AES-256 Encrypted'],
        'icon'   => '<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
    ],
    [
        'accent' => 'violet',
        'title'  => 'Family & Multiple Policy Mapping',
        'desc'   => 'Group family members under one household view so you can track multiple policies together and spot uncovered Health or Motor needs immediately.',
        'chips'  => ['Household View', 'Linked Dependents', 'Coverage Gaps'],
        'icon'   => '<circle cx="12" cy="5" r="2.5"/><circle cx="5" cy="19" r="2.5"/><circle cx="19" cy="19" r="2.5"/><path d="M12 7.5v4M12 11.5l-5.5 5.5M12 11.5l5.5 5.5"/>',
    ],
];

/* ---------- Band 5: Benefits of Customer Management with Insuraa ---------- */
$customer_benefits = [
    [
        'num'   => '01',
        'title' => 'Instant Policy Recall',
        'desc'  => 'Pull up any customer policy PDF, renewal due date, or KYC copy within seconds during service or claim calls.',
    ],
    [
        'num'   => '02',
        'title' => 'Zero Missed Renewals',
        'desc'  => 'Automated 0–7, 8–15, and 16+ day renewal buckets plus WhatsApp notifications prevent policy lapses.',
    ],
    [
        'num'   => '03',
        'title' => 'Higher Client Retention',
        'desc'  => 'Consistent renewal reminders, birthday/anniversary wishes, and a self-service customer app build trust.',
    ],
    [
        'num'   => '04',
        'title' => 'Your Data, Always Exportable',
        'desc'  => 'Role-based permissions guard customer privacy while full data export keeps your client book yours.',
    ],
];

$apple_svg = '<svg width="16" height="16" viewBox="0 0 384 512" fill="currentColor" aria-hidden="true"><path d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 66.8 30.4 125.1c17.5 33.2 43.1 70.3 75.3 69.3 27.6-1 39-17.7 73.1-17.7 33.6 0 43.6 17.7 72.6 17 31.9-.7 55.4-32.9 72.8-66.1 19.8-37.7 27.8-74.2 28.2-76.1-.7-.3-57.8-21.7-57.7-86.3zM250.7 89.2c16.2-20 27.7-47.7 24.3-76.2-24.3 1.2-53.6 16.6-70.5 36.6-14.8 17.2-28.2 45.4-24.5 73.3 27.2 2 54.5-13.7 70.7-33.7z"/></svg>';
$play_svg  = '<svg width="16" height="16" viewBox="0 0 512 512" fill="none" aria-hidden="true"><path d="M325.3 234.3L104.6 13l280.8 161.2-60.1 60.1z" fill="#ea4335"/><path d="M47 38l.1 436.1 218.6-218.6L47 38z" fill="#4285f4"/><path d="M325.3 277.7l60.1 60.1L104.6 499l220.7-221.3z" fill="#34a853"/><path d="M465 256c0 14.2-8 27-20.7 33.3l-58.9 33.8-60.1-67.1 60.1-67.1 58.9 33.8c12.7 6.3 20.7 19.1 20.7 33.3z" fill="#fbbc04"/></svg>';
$arrow_svg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
?>

<style>
  /* ==========================================================================
     Insuraa Customer Page (Home Page Theme Tokens & 65px Vertical Cadence)
     ========================================================================== */
  .ins-cm {
    --cm-ink: #0f1424;
    --cm-ink-2: #344054;
    --cm-muted: #5b6478;
    --cm-line: #e4e7ec;
    --cm-line-soft: #f2f4f7;
    --cm-sand: #f6f5f0;
    --cm-sand-line: #e6e3d9;
    --cm-brand: var(--primary-color, #2b439b);
    --cm-brand-hover: var(--primary-hover, #21347a);
    --cm-brand-50: #eef2fb;
    --cm-brand-100: #dbe2f6;
    --cm-brand-bright: #3f5bd6;
    --cm-mint: var(--secondary-color, #18cb96);
    --cm-mint-50: #e8fbf5;
    --cm-mint-ink: #0b7a5a;
    --cm-amber: #b45309;
    --cm-amber-50: #fff7ed;
    --cm-violet: #6d3fd4;
    --cm-violet-50: #f3effe;
    --cm-navy: #0b1240;
    --cm-radius: 24px;
    --cm-shadow: 0 1px 2px rgba(16, 24, 40, 0.04), 0 12px 32px -12px rgba(16, 24, 40, 0.12);
    color: var(--cm-ink-2);
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 16px;
    line-height: 1.6;
    background-color: #ffffff;
    overflow-x: clip;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-cm *,
  .ins-cm *::before,
  .ins-cm *::after {
    box-sizing: border-box;
  }

  .ins-cm-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-cm-container {
      padding: 0 32px;
    }
  }

  .ins-cm-sec {
    padding: 65px 0;
  }

  .ins-cm-sec--sand {
    background-color: var(--cm-sand);
    border-top: 1px solid var(--cm-sand-line);
    border-bottom: 1px solid var(--cm-sand-line);
  }

  /* Match Home Page typography tokens */
  .ins-cm-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 16px;
    color: var(--cm-brand);
    font-size: 12.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    line-height: 1.4;
    text-transform: uppercase;
  }

  .ins-cm-eyebrow::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: var(--cm-mint);
    flex: none;
  }

  .ins-cm-display {
    margin: 0;
    color: var(--cm-ink);
    font-weight: 500;
    letter-spacing: -0.035em;
    line-height: 1.06;
    text-wrap: balance;
  }

  .ins-cm-display b {
    font-weight: 800;
  }

  .ins-cm-h2 {
    font-size: 32px;
  }

  @media (min-width: 640px) {
    .ins-cm-h2 {
      font-size: 42px;
    }
  }

  @media (min-width: 1024px) {
    .ins-cm-h2 {
      font-size: 48px;
    }
  }

  .ins-cm-lead {
    margin: 16px 0 0;
    color: var(--cm-muted);
    font-size: 17px;
    line-height: 1.65;
    max-width: 660px;
  }

  .ins-cm-head {
    max-width: 760px;
    margin: 0 auto 44px;
    text-align: center;
  }

  .ins-cm-head .ins-cm-lead {
    margin-left: auto;
    margin-right: auto;
  }

  /* Home-matched buttons */
  .ins-cm-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-top: 28px;
  }

  .ins-cm-btn {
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
    text-decoration: none !important;
    transition: background-color 0.2s, border-color 0.2s, color 0.2s, transform 0.2s, box-shadow 0.2s;
  }

  .ins-cm-btn--primary {
    background-color: var(--cm-brand);
    color: #ffffff !important;
    box-shadow: 0 10px 24px -10px rgba(43, 67, 155, 0.6);
  }

  .ins-cm-btn--primary:hover {
    background-color: var(--cm-brand-hover);
    color: #ffffff !important;
    transform: translateY(-1px);
  }

  .ins-cm-btn--ghost {
    background-color: #ffffff;
    border-color: var(--cm-line);
    color: var(--cm-ink) !important;
  }

  .ins-cm-btn--ghost:hover {
    border-color: var(--cm-ink);
    color: var(--cm-ink) !important;
    transform: translateY(-1px);
  }

  .ins-cm-btn-arrow {
    display: inline-grid;
    place-items: center;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.2);
    transition: transform 0.2s;
  }

  .ins-cm-btn:hover .ins-cm-btn-arrow {
    transform: translateX(2px);
  }

  .ins-cm-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--cm-brand);
    font-weight: 700;
    font-size: 14.5px;
    text-decoration: none !important;
  }

  .ins-cm-link svg {
    transition: transform 0.2s;
  }

  .ins-cm-link:hover {
    color: var(--cm-brand-hover);
    text-decoration: underline !important;
    text-underline-offset: 4px;
  }

  .ins-cm-link:hover svg {
    transform: translateX(3px);
  }

  /* ===== Band 1: Home-Styled Hero + Customer 360 Mockup Card ===== */
  .ins-cm-hero {
    position: relative;
    padding: 136px 0 65px;
    background:
      radial-gradient(55% 70% at 100% 0%, rgba(43, 67, 155, 0.12), transparent 70%),
      radial-gradient(40% 50% at 0% 100%, rgba(24, 203, 150, 0.10), transparent 70%),
      linear-gradient(180deg, #fbfaf7 0%, #ffffff 100%);
  }

  @media (min-width: 1024px) {
    .ins-cm-hero {
      padding: 162px 0 65px;
    }
  }

  .ins-cm-hero-grid {
    display: grid;
    gap: 36px;
    align-items: center;
  }

  @media (min-width: 1024px) {
    .ins-cm-hero-grid {
      grid-template-columns: 1.04fr 0.96fr;
      gap: 48px;
    }
  }

  .ins-cm-hero-title {
    font-size: 38px;
    line-height: 1.04;
  }

  .ins-cm-hero-title b {
    color: var(--cm-brand);
  }

  @media (min-width: 640px) {
    .ins-cm-hero-title {
      font-size: 50px;
    }
  }

  @media (min-width: 1200px) {
    .ins-cm-hero-title {
      font-size: 56px;
    }
  }

  .ins-cm-ticks {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 24px;
    margin: 24px 0 0;
    padding: 0;
    list-style: none;
  }

  .ins-cm-ticks li {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--cm-ink-2);
    font-size: 14.5px;
    font-weight: 600;
  }

  .ins-cm-ticks li::before {
    content: "";
    width: 18px;
    height: 18px;
    border-radius: 50%;
    flex: none;
    background: var(--cm-mint-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b7a5a' stroke-width='3.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center / 10px no-repeat;
  }

  /* Customer 360 Mock Card (Home `.ih-flow-card` & `.ih-statcard` aesthetic) */
  .ins-cm-stage {
    padding: 14px;
    border-radius: 28px;
    border: 1px solid var(--cm-sand-line);
    background-color: var(--cm-sand);
  }

  .ins-cm-profile-card {
    border-radius: 20px;
    border: 1px solid var(--cm-line);
    background-color: #ffffff;
    padding: 22px;
    box-shadow: 0 24px 52px -30px rgba(15, 20, 36, 0.28);
  }

  .ins-cm-prof-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--cm-line-soft);
  }

  .ins-cm-prof-user {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .ins-cm-avatar {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background-color: var(--cm-brand);
    color: #ffffff;
    font-size: 14px;
    font-weight: 800;
    display: grid;
    place-items: center;
    flex: none;
  }

  .ins-cm-prof-user strong {
    display: block;
    font-size: 15px;
    color: var(--cm-ink);
    line-height: 1.25;
  }

  .ins-cm-prof-user span {
    display: block;
    font-size: 12px;
    color: var(--cm-muted);
  }

  .ins-cm-sample {
    padding: 3px 9px;
    border-radius: 999px;
    background-color: var(--cm-amber-50);
    color: var(--cm-amber);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }

  .ins-cm-kpis {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin-top: 14px;
  }

  .ins-cm-kpis div {
    padding: 10px 12px;
    border-radius: 12px;
    background-color: var(--cm-sand);
  }

  .ins-cm-kpis small {
    display: block;
    font-size: 10.5px;
    font-weight: 700;
    color: var(--cm-muted);
  }

  .ins-cm-kpis strong {
    display: block;
    margin-top: 3px;
    font-size: 16px;
    font-weight: 800;
    color: var(--cm-ink);
  }

  .ins-cm-pol-list {
    margin-top: 14px;
    display: grid;
    gap: 8px;
  }

  .ins-cm-pol-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid var(--cm-line-soft);
    background-color: #fafbfc;
    font-size: 12.5px;
  }

  .ins-cm-pol-row b {
    color: var(--cm-ink);
    font-weight: 700;
  }

  .ins-cm-tag {
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
  }

  .ins-cm-tag--mint {
    background-color: var(--cm-mint-50);
    color: var(--cm-mint-ink);
  }

  .ins-cm-tag--brand {
    background-color: var(--cm-brand-50);
    color: var(--cm-brand);
  }

  .ins-cm-tag--amber {
    background-color: var(--cm-amber-50);
    color: var(--cm-amber);
  }

  .ins-cm-prof-foot {
    margin-top: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    padding: 10px 14px;
    border-radius: 12px;
    background-color: var(--cm-mint-50);
    color: var(--cm-mint-ink);
    font-size: 12.5px;
    font-weight: 700;
  }

  /* ===== Band 2: 2x2 Core Customer Management Pillars ===== */
  .ins-cm-pillars-grid {
    display: grid;
    gap: 18px;
  }

  @media (min-width: 768px) {
    .ins-cm-pillars-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
    }
  }

  .ins-cm-pillar {
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 28px;
    border-radius: var(--cm-radius);
    border: 1px solid var(--cm-line);
    background-color: #ffffff;
    transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
  }

  .ins-cm-pillar:hover {
    transform: translateY(-3px);
    border-color: var(--cm-brand-100);
    box-shadow: var(--cm-shadow);
  }

  .ins-cm-ico {
    display: grid;
    place-items: center;
    width: 46px;
    height: 46px;
    border-radius: 14px;
    flex: none;
  }

  .ins-cm-ico--brand {
    background-color: var(--cm-brand-50);
    color: var(--cm-brand);
  }

  .ins-cm-ico--mint {
    background-color: var(--cm-mint-50);
    color: var(--cm-mint-ink);
  }

  .ins-cm-ico--amber {
    background-color: var(--cm-amber-50);
    color: var(--cm-amber);
  }

  .ins-cm-ico--violet {
    background-color: var(--cm-violet-50);
    color: var(--cm-violet);
  }

  .ins-cm-pillar h3 {
    margin: 18px 0 0;
    font-size: 19px;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: -0.015em;
    color: var(--cm-ink);
  }

  .ins-cm-pillar p {
    margin: 8px 0 0;
    font-size: 14.5px;
    line-height: 1.65;
    color: var(--cm-muted);
    flex: 1;
  }

  .ins-cm-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 18px;
  }

  .ins-cm-chip {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    border: 1px solid var(--cm-line);
    border-radius: 999px;
    background-color: var(--cm-sand);
    color: var(--cm-ink-2);
    font-size: 12.5px;
    font-weight: 600;
  }

  /* ===== Band 3: Renewals Communication & Customer App Split ===== */
  .ins-cm-split-grid {
    display: grid;
    gap: 20px;
    align-items: stretch;
  }

  @media (min-width: 900px) {
    .ins-cm-split-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  .ins-cm-comm-card {
    display: flex;
    flex-direction: column;
    padding: 30px;
    border-radius: 28px;
    border: 1px solid var(--cm-sand-line);
    background-color: #ffffff;
  }

  .ins-cm-comm-card h3,
  .ins-cm-app-card h3 {
    margin: 18px 0 0;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.25;
    letter-spacing: -0.02em;
  }

  .ins-cm-comm-card h3 {
    color: var(--cm-ink);
  }

  .ins-cm-comm-card p {
    margin: 10px 0 0;
    font-size: 15px;
    line-height: 1.65;
    color: var(--cm-muted);
  }

  .ins-cm-buckets {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    margin: 20px 0 18px;
  }

  .ins-cm-bucket {
    padding: 11px 10px;
    border-radius: 12px;
    text-align: center;
    font-size: 12px;
    font-weight: 700;
  }

  .ins-cm-bucket strong {
    display: block;
    font-size: 14px;
    margin-bottom: 2px;
  }

  .ins-cm-comm-list {
    margin: 0 0 22px;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 9px;
    flex: 1;
  }

  .ins-cm-comm-list li {
    position: relative;
    padding-left: 26px;
    font-size: 14px;
    color: var(--cm-ink-2);
  }

  .ins-cm-comm-list li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 3px;
    width: 17px;
    height: 17px;
    border-radius: 50%;
    background: var(--cm-mint-50) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230b7a5a' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 6 9 17l-5-5'/%3E%3C/svg%3E") center / 10px no-repeat;
  }

  .ins-cm-app-card {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: 30px;
    border-radius: 28px;
    background: radial-gradient(65% 70% at 90% 10%, rgba(43, 67, 155, 0.55), transparent 70%), var(--cm-navy);
    color: #ffffff;
  }

  .ins-cm-app-card h3 {
    color: #ffffff;
  }

  .ins-cm-app-card p {
    margin: 10px 0 0;
    font-size: 15px;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.78);
  }

  .ins-cm-app-feats {
    margin: 20px 0 22px;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 10px;
    flex: 1;
  }

  .ins-cm-app-feats li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 12px;
    background-color: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    font-size: 13.5px;
    font-weight: 600;
    color: #ffffff;
  }

  .ins-cm-app-feats span {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: var(--cm-mint);
    flex: none;
  }

  .ins-cm-store-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
  }

  .ins-cm-store-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 44px;
    padding: 0 16px;
    border-radius: 999px;
    background-color: #ffffff;
    color: var(--cm-ink) !important;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none !important;
    transition: transform 0.2s ease, background-color 0.2s ease;
  }

  .ins-cm-store-pill:hover {
    transform: translateY(-2px);
    background-color: var(--cm-mint);
    color: var(--cm-navy) !important;
  }

  /* ===== Band 4: Next-Level Dynamic Clients Showcase (Home Page Design System) ===== */
  .ins-cm-sec--clients {
    position: relative;
    padding: 65px 0;
    background-color: var(--cm-sand);
    border-top: 1px solid var(--cm-sand-line);
    border-bottom: 1px solid var(--cm-sand-line);
  }

  .ins-cm-clients-bar {
    margin: 0 auto 30px;
    padding: 10px 12px;
    border-radius: 20px;
    border: 1px solid var(--cm-line);
    background-color: #ffffff;
    box-shadow: 0 2px 6px rgba(15, 20, 36, 0.02), 0 14px 30px -24px rgba(15, 20, 36, 0.14);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .ins-cm-clients-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
  }

  .ins-cm-clients-tab {
    padding: 8px 15px;
    border-radius: 999px;
    border: 1px solid var(--cm-line);
    background-color: var(--cm-sand);
    color: var(--cm-ink-2);
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
  }

  .ins-cm-clients-tab:hover {
    border-color: var(--cm-brand);
    color: var(--cm-brand);
  }

  .ins-cm-clients-tab.is-active {
    border-color: var(--cm-ink);
    background-color: var(--cm-ink);
    color: #ffffff;
  }

  .ins-cm-clients-toolbar {
    flex: 1 1 280px;
    max-width: 400px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 8px 6px 16px;
    border-radius: 999px;
    border: 1px solid var(--cm-line);
    background-color: var(--cm-sand);
    transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
  }

  .ins-cm-clients-toolbar:focus-within {
    background-color: #ffffff;
    border-color: var(--cm-brand);
    box-shadow: 0 0 0 3px rgba(43, 67, 155, 0.12);
  }

  .ins-cm-clients-toolbar svg {
    color: var(--cm-muted);
    flex: none;
  }

  .ins-cm-clients-search {
    flex: 1;
    min-width: 0;
    border: 0;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 500;
    color: var(--cm-ink);
  }

  .ins-cm-clients-search::placeholder {
    color: var(--cm-muted);
  }

  .ins-cm-clients-count {
    padding: 5px 11px;
    border-radius: 999px;
    background-color: #ffffff;
    border: 1px solid var(--cm-line);
    color: var(--cm-brand);
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
  }

  .ins-cm-clients-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    grid-auto-rows: 1fr;
    align-items: stretch;
    gap: 18px;
  }

  @media (min-width: 640px) {
    .ins-cm-clients-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 1024px) {
    .ins-cm-clients-grid {
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 22px;
    }
  }

  .ins-cm-client-card {
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
    padding: 24px;
    border-radius: 24px;
    border: 1px solid var(--cm-line);
    background-color: #ffffff;
    box-shadow: 0 2px 6px rgba(15, 20, 36, 0.02), 0 18px 36px -26px rgba(15, 20, 36, 0.16);
    transition: transform 0.24s cubic-bezier(0.22, 0.61, 0.36, 1), border-color 0.24s ease, box-shadow 0.24s ease;
  }

  .ins-cm-client-card:hover {
    transform: translateY(-4px);
    border-color: rgba(43, 67, 155, 0.28);
    box-shadow: 0 8px 18px rgba(15, 20, 36, 0.04), 0 24px 44px -26px rgba(43, 67, 155, 0.24);
  }

  .ins-cm-client-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    min-height: 46px;
    padding-bottom: 18px;
    border-bottom: 1px solid #f0f2f6;
  }

  .ins-cm-client-logo-box {
    flex: 1 1 auto;
    min-width: 0;
    height: 44px;
    max-width: 175px;
    display: inline-flex;
    align-items: center;
    justify-content: flex-start;
    text-decoration: none !important;
    transform-origin: left center;
    transition: transform 0.22s ease;
  }

  .ins-cm-client-card:hover .ins-cm-client-logo-box {
    transform: scale(1.02);
  }

  .ins-cm-client-logo-box img {
    display: block;
    max-width: 100%;
    max-height: 44px;
    width: auto;
    height: auto;
    object-fit: contain;
    object-position: left center;
    border-radius: 8px;
    mix-blend-mode: multiply;
  }

  .ins-cm-client-fallback {
    font-size: 16px;
    font-weight: 800;
    color: var(--cm-brand);
    text-align: left;
    line-height: 1.25;
  }

  .ins-cm-client-badge {
    flex: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border-radius: 999px;
    background-color: var(--cm-sand);
    border: 1px solid var(--cm-sand-line);
    color: var(--cm-muted);
    font-size: 11px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    letter-spacing: 0.03em;
    white-space: nowrap;
  }

  .ins-cm-client-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: var(--cm-mint);
    flex: none;
  }

  .ins-cm-client-visit {
    flex: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 11px;
    border-radius: 999px;
    background-color: var(--cm-sand);
    border: 1px solid var(--cm-sand-line);
    color: var(--cm-ink-2) !important;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
    text-decoration: none !important;
    transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
  }

  .ins-cm-client-visit:hover {
    background-color: var(--cm-brand);
    border-color: var(--cm-brand);
    color: #ffffff !important;
  }

  .ins-cm-client-body {
    padding: 18px 0 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .ins-cm-client-title {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: -0.015em;
    color: var(--cm-ink);
  }

  .ins-cm-client-title a {
    color: inherit !important;
    text-decoration: none !important;
    transition: color 0.18s ease;
  }

  .ins-cm-client-title a:hover {
    color: var(--cm-brand) !important;
  }

  .ins-cm-client-desc {
    margin: 8px 0 0;
    font-size: 14px;
    line-height: 1.62;
    color: var(--cm-muted);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .ins-cm-client-foot {
    margin-top: auto;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
  }

  .ins-cm-client-store {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 40px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--cm-line);
    background-color: #f8f9fc;
    color: var(--cm-ink) !important;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    text-decoration: none !important;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
  }

  .ins-cm-client-store.is-live::after {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: var(--cm-mint);
    flex: none;
  }

  .ins-cm-client-store:hover {
    background-color: var(--cm-navy);
    border-color: var(--cm-navy);
    color: #ffffff !important;
    box-shadow: 0 10px 20px -12px rgba(11, 18, 64, 0.55);
  }

  .ins-cm-clients-empty {
    display: none;
    padding: 36px 24px;
    border-radius: 24px;
    border: 1px solid var(--cm-line);
    background-color: #ffffff;
    text-align: center;
    color: var(--cm-muted);
    font-size: 15px;
  }

  /* ===== Band 5: Benefits Panel (Home Brand-Blue Banner Style) ===== */
  .ins-cm-band {
    padding: 65px 12px;
  }

  @media (min-width: 640px) {
    .ins-cm-band {
      padding: 65px 20px;
    }
  }

  .ins-cm-benefits-box {
    position: relative;
    overflow: hidden;
    max-width: 1400px;
    margin: 0 auto;
    padding: 48px 22px;
    border-radius: 32px;
    background:
      radial-gradient(60% 80% at 0% 100%, rgba(11, 18, 64, 0.55), transparent 70%),
      radial-gradient(50% 60% at 100% 0%, rgba(255, 255, 255, 0.16), transparent 70%),
      var(--cm-brand-bright);
    color: #ffffff;
  }

  @media (min-width: 900px) {
    .ins-cm-benefits-box {
      padding: 68px 52px;
    }
  }

  .ins-cm-benefits-head {
    max-width: 44rem;
    margin: 0 auto 38px;
    text-align: center;
  }

  .ins-cm-benefits-head .ins-cm-eyebrow {
    color: rgba(255, 255, 255, 0.86);
  }

  .ins-cm-benefits-head .ins-cm-eyebrow::before {
    background-color: var(--cm-mint);
  }

  .ins-cm-benefits-head .ins-cm-display {
    color: #ffffff;
  }

  .ins-cm-ben-grid {
    max-width: 1120px;
    margin: 0 auto;
    display: grid;
    gap: 14px;
  }

  @media (min-width: 640px) {
    .ins-cm-ben-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 1024px) {
    .ins-cm-ben-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
    }
  }

  .ins-cm-ben-card {
    padding: 22px;
    border-radius: 20px;
    background-color: #ffffff;
    color: var(--cm-ink);
  }

  .ins-cm-ben-num {
    display: inline-block;
    padding: 3px 9px;
    border-radius: 999px;
    background-color: var(--cm-brand-50);
    color: var(--cm-brand);
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 12px;
  }

  .ins-cm-ben-card h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 800;
    color: var(--cm-ink);
  }

  .ins-cm-ben-card p {
    margin: 8px 0 0;
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--cm-muted);
  }

  /* Match Home Page 65px footer cadence cleanly */
  .ins-cm ~ .ins-prefooter-outer {
    padding-top: 0;
    padding-bottom: 65px;
  }

  .ins-cm ~ .ins-footer-outer {
    padding-top: 0;
  }
</style>

<main id="main-content" class="ins-cm">
  <!-- ===== 1. Hero: Customer Management Overview ===== -->
  <section class="ins-cm-hero" aria-labelledby="ins-cm-hero-title">
    <div class="ins-cm-container">
      <div class="ins-cm-hero-grid">
        <div>
          <p class="ins-cm-eyebrow">Customer Management</p>
          <h1 id="ins-cm-hero-title" class="ins-cm-display ins-cm-hero-title">
            Every customer, family &amp; policy <b>in one place.</b>
          </h1>
          <p class="ins-cm-lead">
            Manage client records, linked family portfolios, policy schedules, KYC documents, and WhatsApp renewal reminders from one structured Insuraa workspace.
          </p>
          <div class="ins-cm-actions">
            <a class="ins-cm-btn ins-cm-btn--primary" href="<?php echo $demo_url; ?>">
              <span>Book a free demo</span>
              <span class="ins-cm-btn-arrow" aria-hidden="true"><?php echo $arrow_svg; ?></span>
            </a>
            <a class="ins-cm-btn ins-cm-btn--ghost" href="<?php echo $customer_app_url; ?>">Explore Customer App</a>
          </div>
          <ul class="ins-cm-ticks" aria-label="Customer capabilities">
            <li>Centralized customer database</li>
            <li>Encrypted policy &amp; KYC vault</li>
            <li>WhatsApp renewal alerts</li>
          </ul>
        </div>

        <div class="ins-cm-stage" aria-hidden="true">
          <div class="ins-cm-profile-card">
            <div class="ins-cm-prof-top">
              <div class="ins-cm-prof-user">
                <span class="ins-cm-avatar">AS</span>
                <div>
                  <strong>Aarav &amp; Priya Shah</strong>
                  <span>Family Portfolio · Surat</span>
                </div>
              </div>
              <span class="ins-cm-sample">Sample</span>
            </div>

            <div class="ins-cm-kpis">
              <div><small>Policies</small><strong>4 Active</strong></div>
              <div><small>Documents</small><strong>6 PDFs</strong></div>
              <div><small>Next Due</small><strong>05 Days</strong></div>
            </div>

            <div class="ins-cm-pol-list">
              <div class="ins-cm-pol-row">
                <b>Health · Family Floater</b>
                <span class="ins-cm-tag ins-cm-tag--amber">Due 0–7d</span>
              </div>
              <div class="ins-cm-pol-row">
                <b>Motor · Comprehensive Car</b>
                <span class="ins-cm-tag ins-cm-tag--mint">Active · PDF Saved</span>
              </div>
              <div class="ins-cm-pol-row">
                <b>Life · Term Protection</b>
                <span class="ins-cm-tag ins-cm-tag--brand">KYC Verified</span>
              </div>
            </div>

            <div class="ins-cm-prof-foot">
              <span>WhatsApp renewal alert scheduled</span>
              <span>Synced to Customer App</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== 2. Core Customer Capabilities (2x2 Grid) ===== -->
  <section class="ins-cm-sec" aria-labelledby="ins-cm-pillars-title">
    <div class="ins-cm-container">
      <div class="ins-cm-head">
        <p class="ins-cm-eyebrow">Customer CRM</p>
        <h2 id="ins-cm-pillars-title" class="ins-cm-display ins-cm-h2">
          Built around how agencies <b>serve clients.</b>
        </h2>
        <p class="ins-cm-lead">
          Replace scattered folders and spreadsheets with structured customer profiles across every policy line.
        </p>
      </div>

      <div class="ins-cm-pillars-grid">
        <?php foreach ($customer_pillars as $pillar): ?>
          <article class="ins-cm-pillar">
            <span class="ins-cm-ico ins-cm-ico--<?php echo $h($pillar['accent']); ?>" aria-hidden="true">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <?php echo $pillar['icon']; ?>
              </svg>
            </span>
            <h3><?php echo $h($pillar['title']); ?></h3>
            <p><?php echo $h($pillar['desc']); ?></p>
            <div class="ins-cm-chips">
              <?php foreach ($pillar['chips'] as $chip): ?>
                <span class="ins-cm-chip"><?php echo $h($chip); ?></span>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== 3. Renewals, Communication & Customer App Split ===== -->
  <section class="ins-cm-sec ins-cm-sec--sand" aria-labelledby="ins-cm-engage-title">
    <div class="ins-cm-container">
      <div class="ins-cm-head">
        <p class="ins-cm-eyebrow">Communication &amp; Mobile Access</p>
        <h2 id="ins-cm-engage-title" class="ins-cm-display ins-cm-h2">
          Timely reminders. <b>Client self-service.</b>
        </h2>
        <p class="ins-cm-lead">
          Reach policyholders automatically on WhatsApp and give every family mobile access to their documents.
        </p>
      </div>

      <div class="ins-cm-split-grid">
        <article class="ins-cm-comm-card">
          <span class="ins-cm-ico ins-cm-ico--mint" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"/>
            </svg>
          </span>
          <h3>Renewal Notifications &amp; Easy Communication</h3>
          <p>
            Stay ahead of upcoming due dates with automatic priority buckets and WhatsApp API messaging that keeps every customer informed.
          </p>

          <div class="ins-cm-buckets" aria-hidden="true">
            <div class="ins-cm-bucket" style="background:#fef2f2;color:#c0262d;"><strong>0–7 Days</strong>Urgent</div>
            <div class="ins-cm-bucket" style="background:#fff7ed;color:#b45309;"><strong>8–15 Days</strong>Upcoming</div>
            <div class="ins-cm-bucket" style="background:#eef2fb;color:#2b439b;"><strong>16+ Days</strong>Planned</div>
          </div>

          <ul class="ins-cm-comm-list">
            <li>Automated WhatsApp renewal alerts before policy expiry</li>
            <li>Warm birthday &amp; anniversary wishes for stronger client loyalty</li>
            <li>Clear payment follow-up status linked directly to each policy</li>
          </ul>

          <div>
            <a class="ins-cm-link" href="<?php echo $whatsapp_url; ?>">
              <span>Explore WhatsApp automation</span>
              <?php echo $arrow_svg; ?>
            </a>
          </div>
        </article>

        <article class="ins-cm-app-card">
          <span class="ins-cm-ico" style="background:rgba(24,203,150,0.2);color:#18cb96;" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
              <rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>
            </svg>
          </span>
          <h3>Customer Mobile App Experience</h3>
          <p>
            Give policyholders a modern mobile companion for anytime access to their active policies and stored PDFs without waiting on manual forwards.
          </p>

          <ul class="ins-cm-app-feats">
            <li><span></span>24/7 access to Life, Health &amp; Motor policy PDFs</li>
            <li><span></span>Clear renewal dates &amp; installment schedules on mobile</li>
            <li><span></span>Available for Android and iOS customer experiences</li>
          </ul>

          <div class="ins-cm-store-row">
            <?php if ($cust_playstore !== ''): ?>
              <a class="ins-cm-store-pill" href="<?php echo $h($cust_playstore); ?>" target="_blank" rel="noopener noreferrer">
                <?php echo $play_svg; ?>
                <span>Google Play</span>
              </a>
            <?php endif; ?>
            <?php if ($cust_appstore !== ''): ?>
              <a class="ins-cm-store-pill" href="<?php echo $h($cust_appstore); ?>" target="_blank" rel="noopener noreferrer">
                <?php echo $apple_svg; ?>
                <span>App Store</span>
              </a>
            <?php endif; ?>
            <a class="ins-cm-link" style="color:#18cb96;" href="<?php echo $customer_app_url; ?>">
              <span>See Customer App features</span>
              <?php echo $arrow_svg; ?>
            </a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- ===== 4. Dynamic Clients Grid Showcase (Preserves home_slider_model records) ===== -->
  <section class="ins-cm-sec ins-cm-sec--clients" aria-labelledby="ins-cm-clients-title">
    <div class="ins-cm-container">
      <div class="ins-cm-head">
        <p class="ins-cm-eyebrow">Our Clients</p>
        <h2 id="ins-cm-clients-title" class="ins-cm-display ins-cm-h2">
          Customer-facing teams <b>using Insuraa.</b>
        </h2>
        <p class="ins-cm-lead">
          Businesses and insurance agencies that rely on Insuraa’s web CRM and mobile apps every day.
        </p>
      </div>

      <?php if (!empty($clients) && is_array($clients)): ?>
        <?php
          $derive_client_title = function ($title, $desc, $link, $index) {
              $title = trim((string) $title);
              if ($title !== '') {
                  return $title;
              }
              $plain = trim(preg_replace("/\r\n|\r/", "\n", strip_tags((string) $desc)));
              $lines = array_values(array_filter(array_map('trim', explode("\n", $plain)), 'strlen'));
              if (count($lines) >= 2 && mb_strlen($lines[0], 'UTF-8') <= 55 && strpos($lines[0], '.') === false) {
                  $line1 = preg_replace('/\s*(?:\x{2014}|--|-)?\s*insuraa$/iu', '', $lines[0]);
                  $generic_sectors = ['financial services', 'insurance & investment', 'general insurance', 'life & health insurance'];
                  if ($line1 !== '' && !in_array(strtolower($line1), $generic_sectors, true) && strcasecmp($line1, 'insuraa') !== 0) {
                      return trim($line1);
                  }
              }
              if (!empty($lines)) {
                  $first = $lines[0];
                  if (preg_match('/^([^\x{2014}-]+?)\s*(?:\x{2014}|--|-)\s+/u', $first, $dm)) {
                      $cand = trim($dm[1]);
                      if ($cand !== '' && strcasecmp($cand, 'insuraa') !== 0 && mb_strlen($cand, 'UTF-8') <= 60) {
                          return ucwords(strtolower($cand)) === $cand || strtoupper($cand) === $cand ? $cand : ucwords($cand);
                      }
                      if (strcasecmp($cand, 'insuraa') === 0 && stripos((string) $link, 'test.insuraa.in') !== false) {
                          return 'Insuraa';
                      }
                  }
              }
              $host = $link !== '' ? (string) parse_url($link, PHP_URL_HOST) : '';
              $host = preg_replace('/^(?:www|software|insurance|crm)\./i', '', $host);
              $slug = preg_replace('/(?:\.insuraa\.in|\.(?:co\.)?(?:in|com|org|net))$/i', '', $host);
              $slug = preg_replace('/\..*$/', '', (string) $slug);
              if ($slug === 'test' || $slug === '') {
                  return 'Insuraa';
              }
              $spaced = preg_replace(
                  '/(finserve|insurance|investment|wealth|solutions|consultancy|associates|advisory|advisor|enterprises|guardian[sz]?|guard|insure|fintech|motors|asset|rise|bima|kart|bazzar|grow|secure|star|blue|line|global|policy|rider|funds|up|mass|sharda|dhimahi|future|namo|ethicus|rohit|vedu|ankur|sahayak|shree|vmp|sts|amit|nd|life|jd)/i',
                  ' $1 ',
                  str_replace(['-', '_'], ' ', $slug)
              );
              $spaced = trim(preg_replace('/\s+/', ' ', (string) $spaced));
              $spaced = ucwords(strtolower($spaced));
              $spaced = preg_replace_callback('/\b(Vmp|Sts|Imf|Nd|Jd|Ama|Vma2z|Llp|Rto)\b/i', fn($m) => strtoupper($m[1]), $spaced);
              return $spaced !== '' ? $spaced : 'Insuraa Partner ' . ($index + 1);
          };
        ?>
        <?php if (count($clients) > 6): ?>
          <div class="ins-cm-clients-bar">
            <div class="ins-cm-clients-tabs" role="tablist" aria-label="Filter client showcase">
              <button type="button" class="ins-cm-clients-tab is-active" data-client-filter="all">All Partners</button>
              <button type="button" class="ins-cm-clients-tab" data-client-filter="apps">Live Mobile Apps</button>
              <button type="button" class="ins-cm-clients-tab" data-client-filter="web">With Website</button>
            </div>
            <div class="ins-cm-clients-toolbar">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="search" id="insClientsSearch" class="ins-cm-clients-search" placeholder="Search agency or partner…" aria-label="Search clients">
              <span class="ins-cm-clients-count" id="insClientsCount"><?php echo count($clients); ?> teams</span>
            </div>
          </div>
        <?php endif; ?>

        <div class="ins-cm-clients-grid" id="insClientsGrid">
          <?php foreach ($clients as $i => $client):
            $raw_title = trim((string) ($client['title'] ?? ''));
            $raw_desc  = trim((string) ($client['description'] ?? ''));
            $clean_desc = trim((string) preg_replace('/\s+/', ' ', strip_tags($raw_desc)));
            $link      = trim((string) ($client['link'] ?? ''));
            $appstore  = trim((string) ($client['appstore'] ?? ''));
            $playstore = trim((string) ($client['playstore'] ?? ''));
            $display_title = $derive_client_title($raw_title, $raw_desc, $link, $i);
            $badge_num     = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
            $link_attrs    = $link !== '' ? 'target="_blank" rel="noopener noreferrer"' : '';
            $has_apps      = ($playstore !== '' || $appstore !== '') ? '1' : '0';
            $has_web       = $link !== '' ? '1' : '0';
          ?>
            <article class="ins-cm-client-card"
                     data-client-name="<?php echo $h(strtolower($display_title . ' ' . $clean_desc)); ?>"
                     data-has-apps="<?php echo $has_apps; ?>"
                     data-has-web="<?php echo $has_web; ?>">
              <div class="ins-cm-client-header">
                <a href="<?php echo $link !== '' ? $h($link) : 'javascript:void(0);'; ?>"
                   class="ins-cm-client-logo-box <?php echo $link === '' ? 'hc-no-link' : ''; ?>"
                   data-name="Website"
                   title="<?php echo $h($display_title); ?>"
                   <?php echo $link_attrs; ?>>
                  <?php if (!empty($client['logo'])): ?>
                    <img src="<?php echo base_url($client['logo']); ?>" alt="<?php echo $h($display_title); ?>" loading="lazy" decoding="async">
                  <?php else: ?>
                    <span class="ins-cm-client-fallback"><?php echo $h($display_title); ?></span>
                  <?php endif; ?>
                </a>

                <?php if ($link !== ''): ?>
                  <a href="<?php echo $h($link); ?>" class="ins-cm-client-visit" target="_blank" rel="noopener noreferrer">
                    <span>Visit Site</span>
                    <span aria-hidden="true">↗</span>
                  </a>
                <?php else: ?>
                  <span class="ins-cm-client-badge" aria-label="Partner #<?php echo $badge_num; ?>">#<?php echo $badge_num; ?></span>
                <?php endif; ?>
              </div>

              <div class="ins-cm-client-body">
                <h3 class="ins-cm-client-title">
                  <a href="<?php echo $link !== '' ? $h($link) : 'javascript:void(0);'; ?>"
                     class="<?php echo $link === '' ? 'hc-no-link' : ''; ?>"
                     data-name="Website"
                     <?php echo $link_attrs; ?>><?php echo $h($display_title); ?></a>
                </h3>
                <?php if ($clean_desc !== ''): ?>
                  <p class="ins-cm-client-desc" title="<?php echo $h($clean_desc); ?>"><?php echo $h($clean_desc); ?></p>
                <?php endif; ?>
              </div>

              <div class="ins-cm-client-foot">
                <a href="<?php echo $playstore !== '' ? $h($playstore) : 'javascript:void(0);'; ?>"
                   class="ins-cm-client-store <?php echo $playstore !== '' ? 'is-live' : 'hc-no-link'; ?>"
                   data-name="Google Play"
                   <?php echo $playstore !== '' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                  <?php echo $play_svg; ?>
                  <span>Google Play</span>
                </a>
                <a href="<?php echo $appstore !== '' ? $h($appstore) : 'javascript:void(0);'; ?>"
                   class="ins-cm-client-store <?php echo $appstore !== '' ? 'is-live' : 'hc-no-link'; ?>"
                   data-name="App Store"
                   <?php echo $appstore !== '' ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                  <?php echo $apple_svg; ?>
                  <span>App Store</span>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="ins-cm-clients-empty" id="insClientsEmpty">No matching client teams found.</div>
      <?php else: ?>
        <p class="text-center" style="color:var(--cm-muted);">No client showcase entries found.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- ===== 5. Benefits of Customer Management with Insuraa ===== -->
  <section class="ins-cm-band" aria-labelledby="ins-cm-benefits-title">
    <div class="ins-cm-benefits-box">
      <div class="ins-cm-benefits-head">
        <p class="ins-cm-eyebrow">Key Benefits</p>
        <h2 id="ins-cm-benefits-title" class="ins-cm-display ins-cm-h2">
          Why manage customers <b>with Insuraa.</b>
        </h2>
      </div>

      <div class="ins-cm-ben-grid">
        <?php foreach ($customer_benefits as $ben): ?>
          <article class="ins-cm-ben-card">
            <span class="ins-cm-ben-num"><?php echo $h($ben['num']); ?></span>
            <h3><?php echo $h($ben['title']); ?></h3>
            <p><?php echo $h($ben['desc']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.hc-no-link');
    if (!btn) return;
    e.preventDefault();
    var name = btn.getAttribute('data-name') || 'Link';

    if (window.Swal) {
      Swal.fire({
        icon: 'info',
        title: 'Coming Soon',
        text: name + ' is coming soon. Stay tuned!',
        confirmButtonText: 'OK',
        confirmButtonColor: '#2b439b'
      });
    } else {
      alert(name + ' is coming soon. Stay tuned!');
    }
  });

  (function () {
    var input = document.getElementById('insClientsSearch');
    var grid = document.getElementById('insClientsGrid');
    var countEl = document.getElementById('insClientsCount');
    var emptyEl = document.getElementById('insClientsEmpty');
    var tabs = document.querySelectorAll('.ins-cm-clients-tab[data-client-filter]');
    if (!grid) return;

    var cards = Array.prototype.slice.call(grid.querySelectorAll('.ins-cm-client-card'));
    var activeFilter = 'all';

    function applyFilter() {
      var q = input ? (input.value || '').trim().toLowerCase() : '';
      var shown = 0;
      cards.forEach(function (card) {
        var hay = card.getAttribute('data-client-name') || '';
        var matchSearch = q === '' || hay.indexOf(q) !== -1;
        var matchTab = activeFilter === 'all'
          || (activeFilter === 'apps' && card.getAttribute('data-has-apps') === '1')
          || (activeFilter === 'web' && card.getAttribute('data-has-web') === '1');
        var visible = matchSearch && matchTab;
        card.style.display = visible ? '' : 'none';
        if (visible) shown++;
      });
      if (countEl) countEl.textContent = shown + (shown === 1 ? ' team' : ' teams');
      if (emptyEl) emptyEl.style.display = shown === 0 ? 'block' : 'none';
    }

    if (input) input.addEventListener('input', applyFilter);
    tabs.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeFilter = btn.getAttribute('data-client-filter') || 'all';
        tabs.forEach(function (t) { t.classList.toggle('is-active', t === btn); });
        applyFilter();
      });
    });
  })();
</script>
