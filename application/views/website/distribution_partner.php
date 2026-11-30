<?php
$dp_emails = [];
if (!empty($setting['email'])) {
  $decoded_emails = json_decode($setting['email'], true);
  if (is_array($decoded_emails)) {
    $dp_emails = array_values(array_filter(array_map('trim', $decoded_emails)));
  } elseif (is_string($setting['email'])) {
    $dp_emails = [trim($setting['email'])];
  }
}
$dp_primary_email = $dp_emails[0] ?? '';

$dp_wa_digits = '917016268071';
if (!empty($setting['mobile'])) {
  $decoded_m = json_decode($setting['mobile'], true);
  if (is_array($decoded_m)) {
    foreach ($decoded_m as $m_item) {
      $d = preg_replace('/\D+/', '', (string) $m_item);
      if (substr($d, -10) === '7016268071') {
        $dp_wa_digits = (strlen($d) === 10) ? ('91' . $d) : $d;
        break;
      }
    }
  }
}
?>

<style>
  .ins-dp-main {
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    color: #0f1424;
    background-color: #ffffff;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-dp-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-dp-container {
      padding: 0 32px;
    }
  }

  /* ===== Hero Banner (matches Indisell /partners brand-mesh) ===== */
  .ins-dp-hero-wrap {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, #f6f5f0 0%, #ffffff 100%);
  }

  .ins-dp-hero-sec {
    position: relative;
    padding: 56px 0 40px;
  }

  @media (min-width: 640px) {
    .ins-dp-hero-sec {
      padding: 190px 0 56px;
    }
  }

  .ins-dp-hero-inner {
    max-width: 48rem;
    margin: 0 auto;
    text-align: center;
  }

  .ins-dp-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    line-height: 1.3;
    color: var(--primary-color, #2b439b);
  }

  .ins-dp-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--secondary-color, #18cb96);
    flex: none;
  }

  .ins-dp-hero-title {
    margin: 20px 0 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 38px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #0f1424;
  }

  .ins-dp-hero-title b,
  .ins-dp-hero-title strong {
    font-weight: 800;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-dp-hero-title {
      font-size: 52px;
    }
  }

  @media (min-width: 1024px) {
    .ins-dp-hero-title {
      font-size: 58px;
    }
  }

  .ins-dp-hero-desc {
    margin: 20px auto 0;
    font-size: 17px;
    font-weight: 400;
    line-height: 1.625;
    text-wrap: pretty;
    color: #667085;
  }

  .ins-dp-hero-desc strong {
    font-weight: 700;
    color: #344054;
  }

  .ins-dp-hero-actions {
    margin-top: 32px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
  }

  .ins-dp-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 48px;
    border-radius: 9999px;
    background-color: var(--primary-color, #2b439b);
    padding: 0 24px;
    font-size: 15px;
    font-weight: 600;
    color: #ffffff;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 12px 28px -12px rgba(43, 67, 155, 0.7);
    transition: background-color 0.2s cubic-bezier(0.4, 0, 0.2, 1), transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-dp-btn-primary:hover {
    background-color: var(--primary-hover, #21347a);
    transform: translateY(-2px);
    color: #ffffff;
    text-decoration: none;
  }

  .ins-dp-btn-arrow-circle {
    width: 24px;
    height: 24px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 9999px;
    background-color: rgba(255, 255, 255, 0.2);
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-dp-btn-primary:hover .ins-dp-btn-arrow-circle {
    transform: translateX(2px);
  }

  .ins-dp-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 48px;
    border-radius: 9999px;
    border: 1px solid rgba(15, 20, 36, 0.15);
    background-color: #ffffff;
    padding: 0 24px;
    font-size: 15px;
    font-weight: 600;
    color: #0f1424;
    text-decoration: none;
    white-space: nowrap;
    transition: border-color 0.2s cubic-bezier(0.4, 0, 0.2, 1), transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-dp-btn-outline:hover {
    border-color: #0f1424;
    transform: translateY(-2px);
    color: #0f1424;
    text-decoration: none;
  }

  .ins-dp-hero-meta {
    margin: 16px 0 0;
    font-size: 13px;
    color: #6b7589;
  }

  .ins-dp-hero-sublink {
    margin: 8px 0 0;
    font-size: 13px;
    color: #667085;
  }

  .ins-dp-hero-sublink a {
    font-weight: 600;
    color: var(--primary-color, #2b439b);
    text-decoration: none;
  }

  .ins-dp-hero-sublink a:hover {
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  /* ===== Shared Section Header ===== */
  .ins-dp-sec {
    padding: 40px 0;
    background-color: #ffffff;
  }

  .ins-dp-sec--sand {
    background-color: #f6f5f0;
  }

  @media (min-width: 640px) {
    .ins-dp-sec {
      padding: 64px 0;
    }
  }

  .ins-dp-sec-header {
    max-width: 48rem;
    margin: 0 auto 32px;
    text-align: center;
  }

  @media (min-width: 640px) {
    .ins-dp-sec-header {
      margin-bottom: 56px;
    }
  }

  .ins-dp-sec-eyebrow-wrap {
    margin-bottom: 16px;
  }

  .ins-dp-sec-title {
    margin: 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 30px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #0f1424;
  }

  .ins-dp-sec-title b,
  .ins-dp-sec-title strong {
    font-weight: 800;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-dp-sec-title {
      font-size: 44px;
    }
  }

  @media (min-width: 1024px) {
    .ins-dp-sec-title {
      font-size: 48px;
    }
  }

  .ins-dp-sec-desc {
    margin: 16px auto 0;
    max-width: 42rem;
    font-size: 15.5px;
    font-weight: 400;
    line-height: 1.625;
    text-wrap: pretty;
    color: #667085;
  }

  @media (min-width: 640px) {
    .ins-dp-sec-desc {
      margin-top: 20px;
      font-size: 18px;
    }
  }

  /* ===== Band 2: Three Ways In (3 Track Cards) ===== */
  .ins-dp-grid-3 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
  }

  @media (min-width: 992px) {
    .ins-dp-grid-3 {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  .ins-dp-track-card {
    position: relative;
    display: flex;
    flex-direction: column;
    height: 100%;
    overflow: hidden;
    border-radius: 24px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 20px;
    transition: box-shadow 0.2s ease, transform 0.2s ease;
  }

  @media (min-width: 640px) {
    .ins-dp-track-card {
      padding: 28px;
    }
  }

  .ins-dp-track-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 24px 50px -28px rgba(16, 24, 40, 0.22);
  }

  .ins-dp-track-bar {
    position: absolute;
    inset-inline: 0;
    top: 0;
    height: 4px;
  }

  .ins-dp-track-icon {
    width: 44px;
    height: 44px;
    margin-bottom: 16px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    flex: none;
  }

  .ins-dp-card-h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.35;
    color: #0f1424;
  }

  .ins-dp-card-p {
    margin: 8px 0 0;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.625;
    color: #667085;
  }

  .ins-dp-track-list {
    margin: 16px 0 0;
    padding: 16px 0 0;
    border-top: 1px solid #f2f4f7;
    list-style: none;
    display: grid;
    gap: 10px;
    flex: 1 1 auto;
  }

  .ins-dp-track-list li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.45;
    color: #344054;
  }

  .ins-dp-track-list svg {
    margin-top: 2px;
    flex: none;
  }

  .ins-dp-track-cta-wrap {
    margin-top: 20px;
    padding-top: 4px;
  }

  .ins-dp-track-cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    transition: opacity 0.15s ease;
  }

  .ins-dp-track-cta:hover {
    opacity: 0.85;
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  /* ===== Band 3: 4 Transparency / Platform Value Cards on Sand ===== */
  .ins-dp-grid-4 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
  }

  @media (min-width: 640px) {
    .ins-dp-grid-4 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 992px) {
    .ins-dp-grid-4 {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  .ins-dp-info-card {
    height: 100%;
    border-radius: 24px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 20px;
  }

  @media (min-width: 640px) {
    .ins-dp-info-card {
      padding: 28px;
    }
  }

  .ins-dp-info-icon {
    width: 44px;
    height: 44px;
    margin-bottom: 16px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background-color: #eef2fb;
    color: var(--primary-color, #2b439b);
  }

  .ins-dp-info-h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    line-height: 1.35;
    color: #0f1424;
  }

  .ins-dp-info-p {
    margin: 6px 0 0;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.625;
    color: #667085;
  }

  .ins-dp-sand-footnote {
    margin: 28px auto 0;
    max-width: 42rem;
    text-align: center;
    font-size: 12.5px;
    line-height: 1.625;
    color: #6b7589;
  }

  /* ===== Band 4: 3 Why-It-Works Cards ===== */
  .ins-dp-grid-3-sm {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
  }

  @media (min-width: 640px) {
    .ins-dp-grid-3-sm {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  /* ===== Band 5: Getting Started 4-Step Timeline ===== */
  .ins-dp-timeline-wrap {
    position: relative;
    max-width: 64rem;
    margin: 0 auto;
  }

  .ins-dp-timeline-line {
    position: absolute;
    left: 19px;
    top: 24px;
    bottom: 24px;
    width: 2px;
    background: linear-gradient(to bottom, var(--primary-color, #2b439b), rgba(43, 67, 155, 0.2));
  }

  @media (min-width: 640px) {
    .ins-dp-timeline-line {
      left: 9%;
      right: 9%;
      top: 26px;
      bottom: auto;
      height: 2px;
      width: auto;
      background: linear-gradient(to right, var(--primary-color, #2b439b), rgba(43, 67, 155, 0.2));
    }
  }

  .ins-dp-timeline-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 40px;
  }

  @media (min-width: 640px) {
    .ins-dp-timeline-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 24px;
    }
  }

  .ins-dp-step-item {
    position: relative;
    display: flex;
    gap: 20px;
  }

  @media (min-width: 640px) {
    .ins-dp-step-item {
      display: block;
      text-align: center;
    }
  }

  .ins-dp-step-badge {
    position: relative;
    z-index: 2;
    width: 40px;
    height: 40px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 9999px;
    background-color: var(--primary-color, #2b439b);
    color: #ffffff;
    font-size: 16px;
    font-weight: 700;
    box-shadow: 0 8px 20px -8px rgba(43, 67, 155, 0.78), 0 0 0 4px #f6f5f0;
  }

  @media (min-width: 640px) {
    .ins-dp-step-badge {
      margin: 0 auto;
    }

    .ins-dp-step-body {
      margin-top: 20px;
    }
  }

  .ins-dp-step-title {
    margin: 0;
    font-size: 17.5px;
    font-weight: 700;
    line-height: 1.35;
    color: #0f1424;
  }

  .ins-dp-step-desc {
    margin: 6px 0 0;
    font-size: 14.5px;
    line-height: 1.625;
    color: #667085;
  }

  /* ===== Band 6: Partner Application Form Section (#dp-apply) ===== */
  .ins-dp-apply-grid {
    max-width: 58rem;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
    align-items: start;
  }

  @media (min-width: 768px) {
    .ins-dp-apply-grid {
      grid-template-columns: 1.35fr 1fr;
    }
  }

  .ins-dp-form-card {
    display: grid;
    gap: 18px;
    border-radius: 28px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 24px;
    box-shadow: 0 30px 70px -40px rgba(16, 24, 40, 0.35);
  }

  @media (min-width: 640px) {
    .ins-dp-form-card {
      padding: 32px;
    }
  }

  .ins-dp-row-2 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-dp-row-2 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .ins-dp-label {
    display: block;
    margin-bottom: 6px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    line-height: 1.3;
    color: #667085;
  }

  .ins-dp-input,
  .ins-dp-select {
    height: 48px;
    width: 100%;
    border-radius: 16px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    padding: 0 16px;
    font-family: inherit;
    font-size: 15px;
    font-weight: 400;
    color: #0f1424;
    outline: none;
    transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
  }

  .ins-dp-select {
    appearance: none;
    -webkit-appearance: none;
    padding-right: 42px;
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23667085' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    background-size: 16px 16px;
  }

  .ins-dp-input::placeholder {
    color: #8a93a6;
    opacity: 1;
  }

  .ins-dp-input:focus,
  .ins-dp-select:focus {
    border-color: var(--primary-color, #2b439b);
    background-color: #ffffff;
    box-shadow: 0 0 0 4px rgba(43, 67, 155, 0.12);
  }

  .ins-dp-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 52px;
    width: 100%;
    border: 0;
    border-radius: 9999px;
    background-color: var(--primary-color, #2b439b);
    padding: 0 24px;
    font-family: inherit;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff;
    cursor: pointer;
    box-shadow: 0 12px 28px -12px rgba(43, 67, 155, 0.65);
    transition: background-color 0.15s ease, opacity 0.15s ease, transform 0.15s ease;
  }

  .ins-dp-submit:hover:not(:disabled) {
    background-color: var(--primary-hover, #21347a);
  }

  .ins-dp-submit:disabled {
    cursor: not-allowed;
    opacity: 0.6;
  }

  .ins-dp-form-note {
    margin: 0;
    text-align: center;
    font-size: 11.5px;
    color: #6b7589;
  }

  .ins-dp-aside-card {
    border-radius: 22px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    padding: 22px;
  }

  .ins-dp-aside-card + .ins-dp-aside-card {
    margin-top: 16px;
    background-color: #ffffff;
  }

  .ins-dp-aside-eyebrow {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #6b7589;
  }

  .ins-dp-aside-list {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 10px;
    font-size: 14px;
    line-height: 1.5;
    color: #344054;
  }

  .ins-dp-aside-list li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
  }

  .ins-dp-aside-list b {
    font-weight: 700;
    color: var(--primary-color, #2b439b);
    flex: none;
  }

  /* ===== Band 7: Partner FAQ Accordion (matches Indisell /partners Questions) ===== */
  .ins-dp-faq-list {
    max-width: 48rem;
    margin: 0 auto;
    display: grid;
    gap: 12px;
  }

  .ins-dp-faq-item {
    border-radius: 20px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    padding: 0 24px;
    transition: background-color 0.15s ease, box-shadow 0.15s ease;
  }

  .ins-dp-faq-item[open] {
    background-color: #ffffff;
    box-shadow: 0 16px 40px -24px rgba(16, 24, 40, 0.3);
  }

  .ins-dp-faq-summary {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 0;
    list-style: none;
    cursor: pointer;
    font-size: 16.5px;
    font-weight: 700;
    line-height: 1.4;
    color: #0f1424;
  }

  .ins-dp-faq-summary::-webkit-details-marker {
    display: none;
  }

  .ins-dp-faq-toggle {
    margin-left: auto;
    width: 32px;
    height: 32px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 9999px;
    background-color: #0f1424;
    color: #ffffff;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.2s ease;
  }

  .ins-dp-faq-item[open] .ins-dp-faq-toggle {
    transform: rotate(45deg);
    background-color: var(--primary-color, #2b439b);
  }

  .ins-dp-faq-a {
    margin: 0;
    padding: 0 48px 24px 0;
    font-size: 15px;
    font-weight: 400;
    line-height: 1.625;
    color: #667085;
  }

  /* ===== Band 8: Bottom Partner Banner CTA (matches Indisell /partners blue card) ===== */
  .ins-dp-cta-outer {
    padding: 24px 12px;
  }

  @media (min-width: 640px) {
    .ins-dp-cta-outer {
      padding: 24px 16px;
    }
  }

  .ins-dp-cta-card {
    position: relative;
    max-width: 1400px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 32px;
    background-color: var(--primary-color, #2b439b);
    padding: 56px 24px;
    text-align: center;
    color: #ffffff;
  }

  @media (min-width: 640px) {
    .ins-dp-cta-card {
      padding: 112px 24px;
    }
  }

  .ins-dp-cta-glow {
    pointer-events: none;
    position: absolute;
    inset: 0;
    background:
      radial-gradient(45% 70% at 12% 10%, rgba(255, 255, 255, 0.18), transparent 60%),
      radial-gradient(40% 60% at 90% 100%, rgba(22, 36, 87, 0.55), transparent 60%);
  }

  .ins-dp-cta-ring-sm,
  .ins-dp-cta-ring-lg {
    pointer-events: none;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 9999px;
  }

  .ins-dp-cta-ring-sm {
    bottom: -96px;
    width: 380px;
    height: 380px;
    border: 1px solid rgba(255, 255, 255, 0.15);
  }

  .ins-dp-cta-ring-lg {
    bottom: -160px;
    width: 620px;
    height: 620px;
    border: 1px solid rgba(255, 255, 255, 0.1);
  }

  .ins-dp-cta-title {
    position: relative;
    margin: 0 auto;
    max-width: 48rem;
    font-size: 30px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    color: #ffffff !important;
  }

  @media (min-width: 640px) {
    .ins-dp-cta-title {
      font-size: 52px;
    }
  }

  .ins-dp-cta-desc {
    position: relative;
    margin: 16px auto 0;
    max-width: 36rem;
    font-size: 15px;
    line-height: 1.625;
    color: rgba(255, 255, 255, 0.78);
  }

  @media (min-width: 640px) {
    .ins-dp-cta-desc {
      margin-top: 20px;
      font-size: 18px;
    }
  }

  .ins-dp-cta-actions {
    position: relative;
    margin-top: 36px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
  }

  .ins-dp-cta-btn-white {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 56px;
    border-radius: 9999px;
    background-color: #ffffff;
    padding: 0 28px;
    font-size: 16px;
    font-weight: 600;
    color: #0f1424;
    text-decoration: none;
    white-space: nowrap;
    box-shadow: 0 12px 28px -14px rgba(0, 0, 0, 0.5);
    transition: transform 0.2s ease, background-color 0.2s ease;
  }

  .ins-dp-cta-btn-white:hover {
    transform: translateY(-2px);
    background-color: #f8fafc;
    color: #0f1424;
    text-decoration: none;
  }

  .ins-dp-cta-btn-ghost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 56px;
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background-color: transparent;
    padding: 0 28px;
    font-size: 16px;
    font-weight: 600;
    color: #ffffff;
    text-decoration: none;
    white-space: nowrap;
    transition: border-color 0.2s ease, transform 0.2s ease;
  }

  .ins-dp-cta-btn-ghost:hover {
    border-color: #ffffff;
    transform: translateY(-2px);
    color: #ffffff;
    text-decoration: none;
  }
</style>

<main class="ins-dp-main">
  <!-- Band 1: Hero Banner -->
  <div class="ins-dp-hero-wrap">
    <section class="ins-dp-hero-sec">
      <div class="ins-dp-container">
        <div class="ins-dp-hero-inner">
          <span class="ins-dp-eyebrow">
            <span class="ins-dp-eyebrow-dot" aria-hidden="true"></span>
            Partner programme
          </span>

          <h1 class="ins-dp-hero-title">
            The platform every Indian insurance agency needs. <b>Refer them, grow together.</b>
          </h1>

          <p class="ins-dp-hero-desc">
            Introduce insurance agents, advisors, brokers and agencies to <strong>Insuraa CRM</strong> and <strong>AI Policy Extraction + WhatsApp Renewals</strong> — and build a recurring revenue stream on every agency you onboard.
          </p>

          <div class="ins-dp-hero-actions">
            <a href="#dp-apply" class="ins-dp-btn-primary">
              <span>Apply to the programme</span>
              <span class="ins-dp-btn-arrow-circle" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12h14M13 6l6 6-6 6"></path>
                </svg>
              </span>
            </a>
            <a href="<?php echo base_url('book-demo'); ?>" class="ins-dp-btn-outline">
              <span>Talk to us first</span>
            </a>
          </div>

          <p class="ins-dp-hero-meta">Low infrastructure · product &amp; sales support · recurring revenue opportunity</p>
          <p class="ins-dp-hero-sublink">
            Want to review the software first? <a href="<?php echo base_url('features'); ?>">Explore Insuraa features</a>
          </p>
        </div>
      </div>
    </section>
  </div>

  <!-- Band 2: Three Ways In (Pick your lane.) -->
  <section class="ins-dp-sec">
    <div class="ins-dp-container">
      <div class="ins-dp-sec-header">
        <div class="ins-dp-sec-eyebrow-wrap">
          <span class="ins-dp-eyebrow">
            <span class="ins-dp-eyebrow-dot" aria-hidden="true"></span>
            Three ways in
          </span>
        </div>
        <h2 class="ins-dp-sec-title">Pick your lane.</h2>
        <p class="ins-dp-sec-desc">
          Whether you work directly with agents, run an insurance consulting network, or advise agencies on technology — partner with Insuraa on terms built for long-term growth.
        </p>
      </div>

      <div class="ins-dp-grid-3">
        <!-- Card 1: Insurance Professionals & Advisors -->
        <div class="ins-dp-track-card">
          <span class="ins-dp-track-bar" style="background: var(--primary-color, #2b439b);" aria-hidden="true"></span>
          <span class="ins-dp-track-icon" style="color: var(--primary-color, #2b439b); background: rgba(43, 67, 155, 0.08);" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"></path>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            </svg>
          </span>
          <h3 class="ins-dp-card-h3">Agents &amp; agency partners</h3>
          <p class="ins-dp-card-p">
            Insurance advisors, development officers, and agency leaders who already know agents and IMFs needing digital policy and renewal tracking.
          </p>
          <ul class="ins-dp-track-list">
            <li>
              <svg style="color: var(--primary-color, #2b439b);" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Recurring revenue share on every agency onboarded
            </li>
            <li>
              <svg style="color: var(--primary-color, #2b439b);" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Dedicated distributor panel to track leads &amp; demos
            </li>
            <li>
              <svg style="color: var(--primary-color, #2b439b);" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Live product walkthroughs handled by our team
            </li>
            <li>
              <svg style="color: var(--primary-color, #2b439b);" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Complete onboarding &amp; data import assistance
            </li>
          </ul>
          <div class="ins-dp-track-cta-wrap">
            <a href="#dp-apply" data-dp-track="Agents & Agency Partner" class="ins-dp-track-cta" style="color: var(--primary-color, #2b439b);">
              <span>Apply as an agency partner</span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
            </a>
          </div>
        </div>

        <!-- Card 2: Financial Advisors & Referrers -->
        <div class="ins-dp-track-card">
          <span class="ins-dp-track-bar" style="background: var(--secondary-color, #18cb96);" aria-hidden="true"></span>
          <span class="ins-dp-track-icon" style="color: #0f8f69; background: rgba(24, 203, 150, 0.12);" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path>
              <path d="M12 22V7"></path>
              <path d="M12 7H7.5a2.5 2.5 0 1 1 0-5C11 2 12 7 12 7z"></path>
              <path d="M12 7h4.5a2.5 2.5 0 1 0 0-5C13 2 12 7 12 7z"></path>
              <path d="M2 7h20v5H2z"></path>
            </svg>
          </span>
          <h3 class="ins-dp-card-h3">Consultants &amp; referral partners</h3>
          <p class="ins-dp-card-p">
            Financial advisors, CA firms, trainers and business consultants connected with insurance professionals across cities in India.
          </p>
          <ul class="ins-dp-track-list">
            <li>
              <svg style="color: #0f8f69;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Earn ongoing payouts as long as clients renew
            </li>
            <li>
              <svg style="color: #0f8f69;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Zero coding, hosting or infrastructure required
            </li>
            <li>
              <svg style="color: #0f8f69;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Ready brochures, demo decks &amp; sales resources
            </li>
            <li>
              <svg style="color: #0f8f69;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Fast demo turnaround with transparent lead status
            </li>
          </ul>
          <div class="ins-dp-track-cta-wrap">
            <a href="#dp-apply" data-dp-track="Consultant & Referral Partner" class="ins-dp-track-cta" style="color: #0f8f69;">
              <span>Apply as a referral partner</span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
            </a>
          </div>
        </div>

        <!-- Card 3: Corporate, Brokers & Strategic Partners -->
        <div class="ins-dp-track-card">
          <span class="ins-dp-track-bar" style="background: #7c3aed;" aria-hidden="true"></span>
          <span class="ins-dp-track-icon" style="color: #7c3aed; background: rgba(124, 58, 237, 0.08);" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"></path>
              <path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"></path>
            </svg>
          </span>
          <h3 class="ins-dp-card-h3">Brokers &amp; strategic partners</h3>
          <p class="ins-dp-card-p">
            Insurance broking houses, IT/software vendors and regional distributors seeking city partnerships and scalable CRM rollouts.
          </p>
          <ul class="ins-dp-track-list">
            <li>
              <svg style="color: #7c3aed;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Unified Life, Health, Motor &amp; Investment workflows
            </li>
            <li>
              <svg style="color: #7c3aed;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Sub-agent commission tracking &amp; role permissions
            </li>
            <li>
              <svg style="color: #7c3aed;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Territory / city partner alignment opportunities
            </li>
            <li>
              <svg style="color: #7c3aed;" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
              Priority partner training &amp; technical support
            </li>
          </ul>
          <div class="ins-dp-track-cta-wrap">
            <a href="#dp-apply" data-dp-track="Broker & Strategic Partner" class="ins-dp-track-cta" style="color: #7c3aed;">
              <span>Start a strategic partnership</span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Band 3: How the Partnership Works (4 Cards on Sand) -->
  <section class="ins-dp-sec ins-dp-sec--sand">
    <div class="ins-dp-container">
      <div class="ins-dp-sec-header">
        <div class="ins-dp-sec-eyebrow-wrap">
          <span class="ins-dp-eyebrow">
            <span class="ins-dp-eyebrow-dot" aria-hidden="true"></span>
            How the partnership works
          </span>
        </div>
        <h2 class="ins-dp-sec-title">You build relationships. We power the platform.</h2>
        <p class="ins-dp-sec-desc">
          Focus on introducing insurance agencies and advisors in your network while Insuraa delivers live demos, onboarding, cloud hosting and ongoing technical support.
        </p>
      </div>

      <div class="ins-dp-grid-4">
        <div class="ins-dp-info-card">
          <span class="ins-dp-info-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
              <path d="M14 2v6h6"></path>
              <path d="M9 15h6"></path>
            </svg>
          </span>
          <h3 class="ins-dp-info-h3">Dedicated partner panel</h3>
          <p class="ins-dp-info-p">
            Manage introduced leads, demo schedules and closed agency subscriptions transparently from a single distributor view.
          </p>
        </div>

        <div class="ins-dp-info-card">
          <span class="ins-dp-info-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2v20"></path>
              <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
          </span>
          <h3 class="ins-dp-info-h3">Recurring revenue model</h3>
          <p class="ins-dp-info-p">
            Build long-term income from recurring agency renewals rather than one-off referrals that disappear next quarter.
          </p>
        </div>

        <div class="ins-dp-info-card">
          <span class="ins-dp-info-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 3v18h18"></path>
              <path d="M7 14l3-3 3 3 4-5"></path>
            </svg>
          </span>
          <h3 class="ins-dp-info-h3">Co-selling &amp; live demos</h3>
          <p class="ins-dp-info-p">
            Submit an agency lead and our product specialists run a tailored 20-minute walkthrough showing their exact workflows.
          </p>
        </div>

        <div class="ins-dp-info-card">
          <span class="ins-dp-info-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <path d="M9 12l2 2 4-4"></path>
            </svg>
          </span>
          <h3 class="ins-dp-info-h3">Marketing &amp; city support</h3>
          <p class="ins-dp-info-p">
            Get pitch decks, training sessions, and territory clarity so you can grow your distribution business confidently.
          </p>
        </div>
      </div>

      <p class="ins-dp-sand-footnote">
        Commercial commission terms and city/territory arrangements are confirmed clearly in writing during partner onboarding.
      </p>
    </div>
  </section>

  <!-- Band 4: Why It Works (3 Cards on White) -->
  <section class="ins-dp-sec">
    <div class="ins-dp-container">
      <div class="ins-dp-sec-header">
        <div class="ins-dp-sec-eyebrow-wrap">
          <span class="ins-dp-eyebrow">
            <span class="ins-dp-eyebrow-dot" aria-hidden="true"></span>
            Why it works
          </span>
        </div>
        <h2 class="ins-dp-sec-title">Give agencies a platform they rely on daily.</h2>
        <p class="ins-dp-sec-desc">
          Partnerships thrive when agencies see immediate value — automated policy PDF entry, zero missed renewals on WhatsApp, and clear sub-agent commission reports.
        </p>
      </div>

      <div class="ins-dp-grid-3-sm">
        <div class="ins-dp-info-card">
          <span class="ins-dp-info-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"></path>
            </svg>
          </span>
          <h3 class="ins-dp-info-h3">Fast agency onboarding</h3>
          <p class="ins-dp-info-p">
            AI policy PDF extraction imports policies in seconds with guided CSV onboarding — no painful months-long setup.
          </p>
        </div>

        <div class="ins-dp-info-card">
          <span class="ins-dp-info-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"></path>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            </svg>
          </span>
          <h3 class="ins-dp-info-h3">Built for every team size</h3>
          <p class="ins-dp-info-p">
            Serves solo advisors, multi-branch agencies, IMFs and brokers with mobile apps and role-based team permissions.
          </p>
        </div>

        <div class="ins-dp-info-card">
          <span class="ins-dp-info-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <path d="M9 12l2 2 4-4"></path>
            </svg>
          </span>
          <h3 class="ins-dp-info-h3">High retention product</h3>
          <p class="ins-dp-info-p">
            Once an agency automates WhatsApp renewal reminders and commission tracking inside Insuraa, they stay year after year.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Band 5: Getting Started 4-Step Timeline (on Sand) -->
  <section id="dp-how" class="ins-dp-sec ins-dp-sec--sand">
    <div class="ins-dp-container">
      <div class="ins-dp-sec-header">
        <div class="ins-dp-sec-eyebrow-wrap">
          <span class="ins-dp-eyebrow">
            <span class="ins-dp-eyebrow-dot" aria-hidden="true"></span>
            Getting started
          </span>
        </div>
        <h2 class="ins-dp-sec-title">From application to recurring growth.</h2>
      </div>

      <div class="ins-dp-timeline-wrap">
        <div class="ins-dp-timeline-line" aria-hidden="true"></div>
        <div class="ins-dp-timeline-grid">
          <div class="ins-dp-step-item">
            <span class="ins-dp-step-badge">1</span>
            <div class="ins-dp-step-body">
              <h3 class="ins-dp-step-title">Apply</h3>
              <p class="ins-dp-step-desc">
                Submit the partner application form below. Our partner team reviews every request within one working day.
              </p>
            </div>
          </div>

          <div class="ins-dp-step-item">
            <span class="ins-dp-step-badge">2</span>
            <div class="ins-dp-step-body">
              <h3 class="ins-dp-step-title">Onboard</h3>
              <p class="ins-dp-step-desc">
                Complete your product briefing, agree on commercial terms, and receive partner resources &amp; demo support access.
              </p>
            </div>
          </div>

          <div class="ins-dp-step-item">
            <span class="ins-dp-step-badge">3</span>
            <div class="ins-dp-step-body">
              <h3 class="ins-dp-step-title">Introduce</h3>
              <p class="ins-dp-step-desc">
                Connect agents, brokers or financial advisors in your city — our specialists conduct live walkthroughs with your leads.
              </p>
            </div>
          </div>

          <div class="ins-dp-step-item">
            <span class="ins-dp-step-badge" aria-label="Step 4 Complete">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 6 9 17l-5-5"></path>
              </svg>
            </span>
            <div class="ins-dp-step-body">
              <h3 class="ins-dp-step-title">Grow</h3>
              <p class="ins-dp-step-desc">
                As agencies go live and renew on Insuraa CRM, your recurring partner revenue scales steadily across your market.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Band 7: Partner Questions Accordion -->
  <section class="ins-dp-sec">
    <div class="ins-dp-container">
      <div class="ins-dp-sec-header">
        <div class="ins-dp-sec-eyebrow-wrap">
          <span class="ins-dp-eyebrow">
            <span class="ins-dp-eyebrow-dot" aria-hidden="true"></span>
            Questions
          </span>
        </div>
        <h2 class="ins-dp-sec-title">The things partners actually ask.</h2>
        <?php if (!empty($dp_primary_email)): ?>
          <p class="ins-dp-sec-desc">
            Anything else — write to <a href="mailto:<?php echo htmlspecialchars($dp_primary_email, ENT_QUOTES, 'UTF-8'); ?>" style="font-weight: 600; color: var(--primary-color, #2b439b); text-decoration: none;"><?php echo htmlspecialchars($dp_primary_email, ENT_QUOTES, 'UTF-8'); ?></a>, and our team replies.
          </p>
        <?php endif; ?>
      </div>

      <div class="ins-dp-faq-list">
        <details class="ins-dp-faq-item">
          <summary class="ins-dp-faq-summary">
            <span>What is the Insuraa Distribution Partner Program?</span>
            <span class="ins-dp-faq-toggle" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
            </span>
          </summary>
          <p class="ins-dp-faq-a">
            It is a partner program that enables individuals and businesses with insurance industry networks to introduce Insuraa's AI-powered insurance management software to insurance professionals and build a recurring software distribution business.
          </p>
        </details>

        <details class="ins-dp-faq-item">
          <summary class="ins-dp-faq-summary">
            <span>Who can become an Insuraa Distribution Partner?</span>
            <span class="ins-dp-faq-toggle" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
            </span>
          </summary>
          <p class="ins-dp-faq-a">
            Insurance professionals, agency owners, brokers, financial advisors, business consultants, software/IT professionals and entrepreneurs with relevant insurance networks can apply.
          </p>
        </details>

        <details class="ins-dp-faq-item">
          <summary class="ins-dp-faq-summary">
            <span>Do I need to develop software or have technical knowledge?</span>
            <span class="ins-dp-faq-toggle" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
            </span>
          </summary>
          <p class="ins-dp-faq-a">
            No. Insuraa provides the complete cloud platform, product demos, onboarding and technical support. Product training is provided so partners can focus on relationships and growing their network.
          </p>
        </details>

        <details class="ins-dp-faq-item">
          <summary class="ins-dp-faq-summary">
            <span>What tools and marketing support do partners get?</span>
            <span class="ins-dp-faq-toggle" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
            </span>
          </summary>
          <p class="ins-dp-faq-a">
            Partners can receive access to distributor tools for managing leads, demos and closed deals along with ready marketing collateral and sales decks to present Insuraa effectively.
          </p>
        </details>

        <details class="ins-dp-faq-item">
          <summary class="ins-dp-faq-summary">
            <span>How does the revenue model and city exclusivity work?</span>
            <span class="ins-dp-faq-toggle" aria-hidden="true">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
            </span>
          </summary>
          <p class="ins-dp-faq-a">
            Partners earn under the agreed recurring commission/revenue-sharing structure. Exact commercial terms and city or territory exclusivity are confirmed during partner onboarding.
          </p>
        </details>
      </div>
    </div>
  </section>

  <!-- Band 8: Bottom Partner CTA Card -->
  <section class="ins-dp-cta-outer">
    <div class="ins-dp-cta-card">
      <div aria-hidden="true" class="ins-dp-cta-glow"></div>
      <div aria-hidden="true" class="ins-dp-cta-ring-sm"></div>
      <div aria-hidden="true" class="ins-dp-cta-ring-lg"></div>

      <h2 class="ins-dp-cta-title">Send us your first insurance agency.</h2>
      <p class="ins-dp-cta-desc">
        Applications are reviewed personally, usually within a business day. Connect with our team and launch your city partnership.
      </p>

      <div class="ins-dp-cta-actions">
        <a href="#dp-apply" class="ins-dp-cta-btn-white">
          <span>Apply to the programme</span>
          <span class="ins-dp-btn-arrow-circle" style="background: rgba(15, 20, 36, 0.08);" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
          </span>
        </a>
        <a href="<?php echo base_url('features'); ?>" class="ins-dp-cta-btn-ghost">
          <span>See what you&#x27;d be introducing</span>
        </a>
      </div>
    </div>
  </section>
</main>

<script>
  (function () {
    function dpNotify(message, type) {
      if (typeof window.showToast === 'function') {
        window.showToast(message, type === 'error' ? 'error' : 'success');
      } else if (typeof window.Toastify === 'function') {
        window.Toastify({
          text: message,
          duration: 3000,
          gravity: 'top',
          position: 'right',
          stopOnFocus: true,
          style: {
            background: type === 'error'
              ? 'linear-gradient(to right, #ff5f6d, #ffc371)'
              : 'linear-gradient(to right, #2b439b, #18cb96)'
          }
        }).showToast();
      }
    }

    document.querySelectorAll('[data-dp-track]').forEach(function (link) {
      link.addEventListener('click', function () {
        var trackSelect = document.getElementById('dp_track');
        var val = link.getAttribute('data-dp-track');
        if (trackSelect && val) {
          trackSelect.value = val;
        }
      });
    });

    var form = document.getElementById('dpPartnerForm');
    if (!form) return;

    var submitBtn = document.getElementById('dpSubmitBtn');
    var isSubmitting = false;

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (isSubmitting) return;

      var name = document.getElementById('dp_name').value.trim();
      var mobile = document.getElementById('dp_mobile').value.trim();
      var city = document.getElementById('dp_city').value.trim();
      var company = document.getElementById('dp_company').value.trim();
      var trackEl = document.getElementById('dp_track');
      var track = trackEl ? trackEl.value.trim() : '';

      var mobileDigits = mobile.replace(/\D+/g, '');
      if (!name || !mobile || !city) {
        dpNotify('Please enter your name, mobile number and city.', 'error');
        return;
      }
      if (mobileDigits.length < 10) {
        dpNotify('Please enter a valid 10-digit mobile number.', 'error');
        return;
      }

      isSubmitting = true;
      if (submitBtn) submitBtn.disabled = true;

      var waText = 'Hello Insuraa, I want to become a Distribution Partner.\n'
        + 'Name: ' + name + '\n'
        + 'Mobile: ' + mobile + '\n'
        + 'City: ' + city
        + (company ? '\nCompany: ' + company : '')
        + (track ? '\nTrack: ' + track : '');
      var waUrl = 'https://wa.me/<?php echo htmlspecialchars($dp_wa_digits, ENT_QUOTES, "UTF-8"); ?>?text=' + encodeURIComponent(waText);

      function goWhatsApp() {
        setTimeout(function () {
          window.location.href = waUrl;
        }, 1200);
      }

      var leadMessage = 'Distribution Partner Program application.' + (track ? ' Track: ' + track : '');

      if (window.jQuery && window.jQuery.ajax) {
        window.jQuery.ajax({
          url: 'https://crm.insuraa.in/add-demo-lead',
          type: 'POST',
          dataType: 'json',
          data: {
            name: name,
            mobile: mobile,
            company: company,
            city: city,
            message: leadMessage
          },
          success: function (response) {
            if (response && response.status) {
              form.reset();
              dpNotify(response.message || 'Partner application submitted!', 'success');
            } else {
              dpNotify((response && response.message) || 'Application received.', 'error');
            }
            goWhatsApp();
          },
          error: function () {
            dpNotify('Redirecting to WhatsApp...', 'success');
            goWhatsApp();
          },
          complete: function () {
            isSubmitting = false;
            if (submitBtn) submitBtn.disabled = false;
          }
        });
      } else {
        fetch('https://crm.insuraa.in/add-demo-lead', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: new URLSearchParams({
            name: name,
            mobile: mobile,
            company: company,
            city: city,
            message: leadMessage
          }).toString()
        })
          .then(function (res) { return res.json(); })
          .then(function (response) {
            if (response && response.status) {
              form.reset();
              dpNotify(response.message || 'Partner application submitted!', 'success');
            } else {
              dpNotify((response && response.message) || 'Application received.', 'error');
            }
            goWhatsApp();
          })
          .catch(function () {
            dpNotify('Redirecting to WhatsApp...', 'success');
            goWhatsApp();
          })
          .finally(function () {
            isSubmitting = false;
            if (submitBtn) submitBtn.disabled = false;
          });
      }
    });
  })();
</script>
