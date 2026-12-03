<?php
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
$support_email = $emails[1] ?? $primary_email;
$primary_mobile = $mobiles[0] ?? '';

$wa_source = !empty($setting['whatsapp'])
  ? $setting['whatsapp']
  : (!empty($setting['bookdemonumber']) ? $setting['bookdemonumber'] : $primary_mobile);
$wa_digits = preg_replace('/\D+/', '', (string) $wa_source);
if (strlen($wa_digits) === 10) {
  $wa_digits = '91' . $wa_digits;
}
$wa_url = !empty($wa_digits)
  ? 'https://wa.me/' . $wa_digits . '?text=' . rawurlencode("Hello Insuraa team, I'd like to connect regarding Insurance Management Software.")
  : '';

$office_address = trim((string) ($setting['address'] ?? ''));
$office_maplink = trim((string) ($setting['maplink'] ?? ''));
$office_map_href = '';
if (!empty($office_maplink)) {
  if (stripos($office_maplink, '<iframe') === false && filter_var($office_maplink, FILTER_VALIDATE_URL)) {
    $office_map_href = $office_maplink;
  } elseif (!empty($office_address)) {
    $office_map_href = 'https://maps.google.com/?q=' . rawurlencode($office_address);
  }
} elseif (!empty($office_address)) {
  $office_map_href = 'https://maps.google.com/?q=' . rawurlencode($office_address);
}
?>

<style>
  .ins-cu-main {
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    color: #0f1424;
    background-color: #ffffff;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  /* ===== Hero Banner (matches Indisell /contact-us brand-mesh hero) ===== */
  .ins-cu-hero-wrap {
    position: relative;
    overflow: hidden;
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, #f6f5f0 0%, #ffffff 100%);
  }

  .ins-cu-hero-sec {
    position: relative;
    padding: 40px 0 32px;
  }

  @media (min-width: 640px) {
    .ins-cu-hero-sec {
      padding: 80px 0 56px;
    }
  }

  .ins-cu-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-cu-container {
      padding: 120px 32px 0px;
    }
  }

  .ins-cu-hero-inner {
    max-width: 48rem;
    margin: 0 auto;
    text-align: center;
  }

  .ins-cu-eyebrow-wrap {
    margin-bottom: 20px;
  }

  .ins-cu-eyebrow {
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

  .ins-cu-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--secondary-color, #18cb96);
    flex: none;
  }

  .ins-cu-hero-title {
    margin: 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 34px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #0f1424;
  }

  .ins-cu-hero-title b,
  .ins-cu-hero-title strong {
    font-weight: 800;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-cu-hero-title {
      font-size: 52px;
    }
  }

  @media (min-width: 1024px) {
    .ins-cu-hero-title {
      font-size: 58px;
    }
  }

  .ins-cu-hero-desc {
    margin: 20px auto 0;
    max-width: 42rem;
    font-size: 16px;
    font-weight: 400;
    line-height: 1.625;
    text-wrap: pretty;
    color: #667085;
  }

  @media (min-width: 640px) {
    .ins-cu-hero-desc {
      margin-top: 24px;
      font-size: 19px;
    }
  }

  /* ===== 4-Card Quick-Contact Strip ===== */
  .ins-cu-cards-outer {
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-cu-cards-outer {
      padding: 0 32px;
    }
  }

  .ins-cu-cards-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
  }

  @media (min-width: 640px) {
    .ins-cu-cards-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (min-width: 992px) {
    .ins-cu-cards-grid {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  .ins-cu-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    border-radius: 24px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    padding: 24px;
    text-decoration: none;
    transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.15s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-cu-card:hover {
    transform: translateY(-4px);
    background-color: #ffffff;
    box-shadow: 0 24px 50px -28px rgba(16, 24, 40, 0.35);
    text-decoration: none;
  }

  .ins-cu-card-icon {
    width: 44px;
    height: 44px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 16px;
    margin-bottom: 20px;
  }

  .ins-cu-card-icon--primary {
    color: var(--primary-color, #2b439b);
    background-color: rgba(43, 67, 155, 0.09);
  }

  .ins-cu-card-icon--secondary {
    color: #0f8f69;
    background-color: rgba(24, 203, 150, 0.12);
  }

  .ins-cu-card-icon--purple {
    color: #7c3aed;
    background-color: rgba(124, 58, 237, 0.08);
  }

  .ins-cu-card-icon--orange {
    color: #ea580c;
    background-color: rgba(234, 88, 12, 0.08);
  }

  .ins-cu-card-title {
    display: block;
    font-size: 16.5px;
    font-weight: 700;
    line-height: 1.35;
    color: #0f1424;
  }

  .ins-cu-card-desc {
    display: block;
    flex: 1 1 auto;
    margin-top: 8px;
    font-size: 13.5px;
    font-weight: 400;
    line-height: 1.625;
    color: #667085;
  }

  .ins-cu-card-cta {
    margin-top: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1.35;
    color: #0f1424;
    word-break: break-all;
    transition: color 0.15s ease;
  }

  .ins-cu-card:hover .ins-cu-card-cta {
    color: var(--primary-color, #2b439b);
  }

  .ins-cu-card-arrow {
    width: 14px;
    height: 14px;
    flex: none;
    transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-cu-card:hover .ins-cu-card-arrow {
    transform: translateX(2px);
  }

  /* ===== Main Form + Sidebar Section ===== */
  .ins-cu-body-sec {
    padding: 40px 0;
  }

  @media (min-width: 640px) {
    .ins-cu-body-sec {
      padding: 0px 0;
    }
  }

  .ins-cu-main-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
  }

  @media (min-width: 992px) {
    .ins-cu-main-grid {
      grid-template-columns: 1.4fr 1fr;
    }
  }

  .ins-cu-form-heading {
    margin: 0 0 24px;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 28px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    color: #0f1424;
  }

  .ins-cu-form-heading b,
  .ins-cu-form-heading strong {
    font-weight: 800;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-cu-form-heading {
      font-size: 36px;
    }
  }

  .ins-cu-form-card {
    display: grid;
    gap: 20px;
    border-radius: 28px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 24px;
    box-shadow: 0 30px 70px -40px rgba(16, 24, 40, 0.35);
  }

  @media (min-width: 640px) {
    .ins-cu-form-card {
      padding: 32px;
    }
  }

  .ins-cu-row-2 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-cu-row-2 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .ins-cu-field {
    min-width: 0;
  }

  .ins-cu-label {
    display: block;
    margin-bottom: 6px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    line-height: 1.3;
    color: #667085;
  }

  .ins-cu-input,
  .ins-cu-select,
  .ins-cu-textarea {
    width: 100%;
    border-radius: 16px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    font-family: inherit;
    font-size: 15px;
    font-weight: 400;
    color: #0f1424;
    outline: none;
    box-shadow: none;
    transition: border-color 0.15s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.15s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-cu-input,
  .ins-cu-select {
    height: 48px;
    padding: 0 16px;
    line-height: normal;
  }

  .ins-cu-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    padding-right: 42px;
    cursor: pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%23667085' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    background-size: 16px 16px;
  }

  .ins-cu-select.is-placeholder {
    color: #667085;
  }

  .ins-cu-select option {
    color: #0f1424;
    background-color: #ffffff;
  }

  .ins-cu-textarea {
    min-height: 108px;
    padding: 12px 16px;
    line-height: 1.55;
    resize: vertical;
  }

  .ins-cu-input::placeholder,
  .ins-cu-textarea::placeholder {
    color: #8a93a6;
    opacity: 1;
  }

  .ins-cu-input:focus,
  .ins-cu-select:focus,
  .ins-cu-textarea:focus {
    border-color: var(--primary-color, #2b439b);
    background-color: #ffffff;
    box-shadow: 0 0 0 4px rgba(43, 67, 155, 0.12);
  }

  .ins-cu-input.is-invalid,
  .ins-cu-select.is-invalid,
  .ins-cu-textarea.is-invalid {
    border-color: #dc2626;
    background-color: #fffafa;
  }

  .ins-cu-submit {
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
    line-height: 1;
    color: #ffffff;
    cursor: pointer;
    box-shadow: 0 12px 28px -12px rgba(43, 67, 155, 0.65);
    transition: background-color 0.15s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.15s cubic-bezier(0.4, 0, 0.2, 1), transform 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-cu-submit:hover:not(:disabled) {
    background-color: var(--primary-hover, #21347a);
  }

  .ins-cu-submit:active:not(:disabled) {
    transform: translateY(1px);
  }

  .ins-cu-submit:disabled {
    cursor: not-allowed;
    opacity: 0.58;
  }

  .ins-cu-spinner {
    width: 16px;
    height: 16px;
    border-radius: 9999px;
    border: 2px solid rgba(255, 255, 255, 0.35);
    border-top-color: #ffffff;
    animation: insCuSpin 0.7s linear infinite;
    display: none;
  }

  .ins-cu-submit.is-loading .ins-cu-spinner {
    display: inline-block;
  }

  @keyframes insCuSpin {
    to {
      transform: rotate(360deg);
    }
  }

  .ins-cu-feedback {
    display: none;
    border-radius: 14px;
    padding: 12px 14px;
    font-size: 13.5px;
    font-weight: 500;
    line-height: 1.45;
  }

  .ins-cu-feedback.is-success {
    display: block;
    background-color: #e8fbf5;
    border: 1px solid rgba(24, 203, 150, 0.45);
    color: #0b6e50;
  }

  .ins-cu-feedback.is-error {
    display: block;
    background-color: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
  }

  .ins-cu-note {
    margin: 0;
    text-align: center;
    font-size: 11.5px;
    line-height: 1.45;
    color: #6b7589;
  }

  /* ===== Right Sidebar (3 Stacked Cards Matching Indisell /contact-us) ===== */
  .ins-cu-aside {
    display: grid;
    align-content: start;
    gap: 16px;
  }

  @media (min-width: 992px) {
    .ins-cu-aside {
      padding-top: 64px;
    }
  }

  .ins-cu-side-card {
    border-radius: 22px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 24px;
  }

  .ins-cu-side-card--sand {
    background-color: #f6f5f0;
  }

  .ins-cu-side-eyebrow {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    line-height: 1.3;
    color: #6b7589;
  }

  .ins-cu-direct-primary {
    margin-top: 12px;
    display: block;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.35;
    color: var(--primary-color, #2b439b);
    text-decoration: none;
    word-break: break-word;
  }

  .ins-cu-direct-primary:hover {
    color: var(--primary-hover, #21347a);
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  .ins-cu-direct-sub-links {
    margin-top: 6px;
    display: flex;
    flex-wrap: wrap;
    gap: 6px 14px;
  }

  .ins-cu-direct-sub-link {
    font-size: 13.5px;
    font-weight: 600;
    color: #344054;
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .ins-cu-direct-sub-link:hover {
    color: var(--primary-color, #2b439b);
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  .ins-cu-direct-note {
    margin: 6px 0 0;
    font-size: 13px;
    line-height: 1.5;
    color: #667085;
  }

  .ins-cu-wa-chip {
    margin-top: 12px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border-radius: 9999px;
    border: 1px solid rgba(24, 203, 150, 0.42);
    background-color: #e8fbf5;
    padding: 7px 14px;
    font-size: 12.5px;
    font-weight: 700;
    color: #0f8f69;
    text-decoration: none;
    transition: background-color 0.15s ease, border-color 0.15s ease;
  }

  .ins-cu-wa-chip:hover {
    background-color: #d6f7ec;
    border-color: var(--secondary-color, #18cb96);
    color: #0b6e50;
  }

  .ins-cu-check-list {
    margin-top: 16px;
    display: grid;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 600;
    line-height: 1.4;
    color: #0f1424;
  }

  .ins-cu-check-item {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .ins-cu-check-badge {
    width: 18px;
    height: 18px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 9999px;
    background-color: rgba(21, 128, 61, 0.15);
    color: #166534;
  }

  .ins-cu-check-badge svg {
    width: 10px;
    height: 10px;
  }

  .ins-cu-office-title {
    margin: 12px 0 0;
    font-size: 14.5px;
    font-weight: 700;
    line-height: 1.4;
    color: #0f1424;
  }

  .ins-cu-office-address {
    margin: 4px 0 0;
    font-size: 13.5px;
    font-style: normal;
    line-height: 1.625;
    color: #667085;
  }

  .ins-cu-office-sub {
    margin: 12px 0 0;
    font-size: 12px;
    line-height: 1.5;
    color: #6b7589;
  }

  .ins-cu-office-map-link {
    margin-top: 10px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--primary-color, #2b439b);
    text-decoration: none;
  }

  .ins-cu-office-map-link:hover {
    color: var(--primary-hover, #21347a);
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  .ins-cu-before-list {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 8px;
    font-size: 13.5px;
    line-height: 1.5;
  }

  .ins-cu-before-link {
    font-weight: 500;
    color: #0f1424;
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .ins-cu-before-link:hover {
    color: var(--primary-color, #2b439b);
  }

  .ins-cu-before-desc {
    color: #667085;
  }
</style>

<main class="ins-cu-main">
  <!-- Band 1: Hero Banner -->
  <div class="ins-cu-hero-wrap">
    <section class="ins-cu-hero-sec">
      <div class="ins-cu-container">
        <div class="ins-cu-hero-inner">
          <div class="ins-cu-eyebrow-wrap">
            <span class="ins-cu-eyebrow">
              <span class="ins-cu-eyebrow-dot" aria-hidden="true"></span>
              <?php echo t('contact.eyebrow'); ?>
            </span>
          </div>

          <h1 class="ins-cu-hero-title">
            <?php echo t_html('contact.title'); ?>
          </h1>

          <p class="ins-cu-hero-desc">
            <?php echo t('contact.desc'); ?>
          </p>
        </div>
      </div>
    </section>
  </div>

  <!-- Band 2: 4-Card Quick-Contact Strip -->
  <div class="ins-cu-cards-outer">
    <div class="ins-cu-cards-grid">
      <!-- Card 1: Sales / Book a Demo -->
      <a class="ins-cu-card" href="<?php echo lurl('book-demo'); ?>">
        <span class="ins-cu-card-icon ins-cu-card-icon--primary" aria-hidden="true">
          <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="M13 2 3 14h7l-1 8 10-12h-7l1-8z"></path>
          </svg>
        </span>
        <span class="ins-cu-card-title"><?php echo t('contact.c1.title'); ?></span>
        <span class="ins-cu-card-desc">
          <?php echo t('contact.c1.desc'); ?>
        </span>
        <span class="ins-cu-card-cta">
          <span><?php echo t('contact.c1.cta'); ?></span>
          <svg class="ins-cu-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6"></path>
          </svg>
        </span>
      </a>

      <!-- Card 2: Support -->
      <a class="ins-cu-card" href="<?php echo !empty($support_email) ? 'mailto:' . htmlspecialchars($support_email, ENT_QUOTES, 'UTF-8') : (!empty($wa_url) ? htmlspecialchars($wa_url, ENT_QUOTES, 'UTF-8') : '#contactMessageSection'); ?>">
        <span class="ins-cu-card-icon ins-cu-card-icon--secondary" aria-hidden="true">
          <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>
          </svg>
        </span>
        <span class="ins-cu-card-title"><?php echo t('contact.c2.title'); ?></span>
        <span class="ins-cu-card-desc">
          <?php echo t('contact.c2.desc'); ?>
        </span>
        <span class="ins-cu-card-cta">
          <span><?php echo !empty($support_email) ? htmlspecialchars($support_email, ENT_QUOTES, 'UTF-8') : t('contact.c2.cta'); ?></span>
          <svg class="ins-cu-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6"></path>
          </svg>
        </span>
      </a>

      <!-- Card 3: Partnerships -->
      <a class="ins-cu-card" href="<?php echo lurl('distribution-partner'); ?>">
        <span class="ins-cu-card-icon ins-cu-card-icon--purple" aria-hidden="true">
          <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"></path>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
          </svg>
        </span>
        <span class="ins-cu-card-title"><?php echo t('contact.c3.title'); ?></span>
        <span class="ins-cu-card-desc">
          <?php echo t('contact.c3.desc'); ?>
        </span>
        <span class="ins-cu-card-cta">
          <span><?php echo t('contact.c3.cta'); ?></span>
          <svg class="ins-cu-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6"></path>
          </svg>
        </span>
      </a>

      <!-- Card 4: Security, privacy & press -->
      <a class="ins-cu-card" href="<?php echo !empty($primary_email) ? 'mailto:' . htmlspecialchars($primary_email, ENT_QUOTES, 'UTF-8') : lurl('data-security-policy'); ?>">
        <span class="ins-cu-card-icon ins-cu-card-icon--orange" aria-hidden="true">
          <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <path d="M9 12l2 2 4-4"></path>
          </svg>
        </span>
        <span class="ins-cu-card-title"><?php echo t('contact.c4.title'); ?></span>
        <span class="ins-cu-card-desc">
          <?php echo t('contact.c4.desc'); ?>
        </span>
        <span class="ins-cu-card-cta">
          <span><?php echo !empty($primary_email) ? htmlspecialchars($primary_email, ENT_QUOTES, 'UTF-8') : t('contact.c4.cta'); ?></span>
          <svg class="ins-cu-card-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6"></path>
          </svg>
        </span>
      </a>
    </div>
  </div>

  <!-- Band 3: Send a message + Right Info Cards -->
  <section id="contactMessageSection" class="ins-cu-body-sec">
    <div class="ins-cu-container">
      <div class="ins-cu-main-grid">
        <!-- Left Column: Form -->
        <div>
          <h2 class="ins-cu-form-heading">
            <?php echo t_html('contact.form.heading'); ?>
          </h2>

          <form id="contactDemoForm" class="ins-cu-form-card" novalidate>
            <div class="ins-cu-row-2">
              <div class="ins-cu-field">
                <label class="ins-cu-label" for="contact_name"><?php echo t('contact.f.name'); ?></label>
                <input
                  id="contact_name"
                  name="name"
                  type="text"
                  class="ins-cu-input"
                  placeholder="Aarav Shah"
                  autocomplete="name"
                  required
                >
              </div>

              <div class="ins-cu-field">
                <label class="ins-cu-label" for="contact_email"><?php echo t('contact.f.email'); ?></label>
                <input
                  id="contact_email"
                  name="email"
                  type="email"
                  class="ins-cu-input"
                  placeholder="you@youragency.com"
                  autocomplete="email"
                  required
                >
              </div>
            </div>

            <div class="ins-cu-row-2">
              <div class="ins-cu-field">
                <label class="ins-cu-label" for="contact_number"><?php echo t('contact.f.mobile'); ?></label>
                <input
                  id="contact_number"
                  name="mobile"
                  type="tel"
                  class="ins-cu-input"
                  placeholder="+91 98765 43210"
                  autocomplete="tel"
                  required
                >
              </div>

              <div class="ins-cu-field">
                <label class="ins-cu-label" for="contact_company"><?php echo t('contact.f.company'); ?></label>
                <input
                  id="contact_company"
                  name="company"
                  type="text"
                  class="ins-cu-input"
                  placeholder="Shah Insurance Advisors"
                  autocomplete="organization"
                  required
                >
              </div>
            </div>

            <div class="ins-cu-row-2">
              <div class="ins-cu-field">
                <label class="ins-cu-label" for="contact_city"><?php echo t('contact.f.city'); ?></label>
                <input
                  id="contact_city"
                  name="city"
                  type="text"
                  class="ins-cu-input"
                  placeholder="Surat"
                  autocomplete="address-level2"
                  required
                >
              </div>

              <div class="ins-cu-field">
                <label class="ins-cu-label" for="contact_reason"><?php echo t('contact.f.reason'); ?></label>
                <select
                  id="contact_reason"
                  name="inquiry_type"
                  class="ins-cu-select is-placeholder"
                  required
                >
                  <option value="" disabled selected><?php echo t('contact.f.reason_ph'); ?></option>
                  <option value="Live Software Demo"><?php echo t('contact.f.r1'); ?></option>
                  <option value="AI Policy Extraction & CRM"><?php echo t('contact.f.r2'); ?></option>
                  <option value="WhatsApp Renewal Automation"><?php echo t('contact.f.r3'); ?></option>
                  <option value="Pricing & Plans"><?php echo t('contact.f.r4'); ?></option>
                  <option value="Business Partnership"><?php echo t('contact.f.r5'); ?></option>
                  <option value="Customer Support"><?php echo t('contact.f.r6'); ?></option>
                  <option value="Other"><?php echo t('contact.f.r7'); ?></option>
                </select>
              </div>
            </div>

            <div class="ins-cu-field">
              <label class="ins-cu-label" for="contact_message"><?php echo t('contact.f.message'); ?></label>
              <textarea
                id="contact_message"
                name="message"
                class="ins-cu-textarea"
                rows="3"
                placeholder="<?php echo t('contact.f.message_ph'); ?>"
                required
              ></textarea>
            </div>

            <input
              type="text"
              tabindex="-1"
              autocomplete="off"
              aria-hidden="true"
              style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0;"
              name="company_url"
              id="contact_hp"
              value=""
            >

            <div id="contactFormFeedback" class="ins-cu-feedback" role="alert" aria-live="polite"></div>

            <button type="submit" id="contactSubmitBtn" class="ins-cu-submit">
              <span class="ins-cu-spinner" aria-hidden="true"></span>
              <span class="ins-cu-submit-label"><?php echo t('contact.f.submit'); ?></span>
            </button>

            <p class="ins-cu-note">
              <?php echo t('contact.f.note'); ?>
            </p>
          </form>
        </div>

        <!-- Right Column: 3 Info Cards -->
        <aside class="ins-cu-aside">
          <!-- Card 1: Direct -->
          <div class="ins-cu-side-card">
            <div class="ins-cu-side-eyebrow"><?php echo t('contact.direct.title'); ?></div>

            <?php if (!empty($primary_email)): ?>
              <a href="mailto:<?php echo htmlspecialchars($primary_email, ENT_QUOTES, 'UTF-8'); ?>" class="ins-cu-direct-primary">
                <?php echo htmlspecialchars($primary_email, ENT_QUOTES, 'UTF-8'); ?>
              </a>
            <?php endif; ?>

            <?php if (!empty($mobiles) || count($emails) > 1): ?>
              <div class="ins-cu-direct-sub-links">
                <!-- <?php if (count($emails) > 1): ?>
                  <?php foreach (array_slice($emails, 1) as $extra_email): ?>
                    <a href="mailto:<?php echo htmlspecialchars($extra_email, ENT_QUOTES, 'UTF-8'); ?>" class="ins-cu-direct-sub-link">
                      <?php echo htmlspecialchars($extra_email, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                  <?php endforeach; ?>
                <?php endif; ?> -->

                <!-- <?php foreach ($mobiles as $mobile):
                  $tel_href = preg_replace('/[^\d+]/', '', $mobile);
                  ?>
                  <a href="tel:<?php echo htmlspecialchars($tel_href, ENT_QUOTES, 'UTF-8'); ?>" class="ins-cu-direct-sub-link">
                    <?php echo htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8'); ?>
                  </a>
                <?php endforeach; ?> -->
              </div>
            <?php endif; ?>

            <p class="ins-cu-direct-note">
              <?php echo t('contact.direct.note'); ?>
            </p>

            <!-- <?php if (!empty($wa_url)): ?>
              <a href="<?php echo htmlspecialchars($wa_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="ins-cu-wa-chip">
                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                <span>Chat on WhatsApp</span>
              </a>
            <?php endif; ?> -->

            <div class="ins-cu-check-list">
              <span class="ins-cu-check-item">
                <span class="ins-cu-check-badge" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"></path>
                  </svg>
                </span>
                <span><?php echo t('contact.direct.check1'); ?></span>
              </span>
              <span class="ins-cu-check-item">
                <span class="ins-cu-check-badge" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"></path>
                  </svg>
                </span>
                <span><?php echo t('contact.direct.check2'); ?></span>
              </span>
              <span class="ins-cu-check-item">
                <span class="ins-cu-check-badge" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"></path>
                  </svg>
                </span>
                <span><?php echo t('contact.direct.check3'); ?></span>
              </span>
            </div>
          </div>

          <!-- Card 2: Registered Office -->
          <?php if (!empty($office_address)): ?>
            <div class="ins-cu-side-card ins-cu-side-card--sand">
              <div class="ins-cu-side-eyebrow"><?php echo t('contact.office.title'); ?></div>
              <p class="ins-cu-office-title">Insuraa · Digitalks Techno LLP</p>
              <address class="ins-cu-office-address">
                <?php echo htmlspecialchars($office_address, ENT_QUOTES, 'UTF-8'); ?>
              </address>
              <!-- <?php if (!empty($office_map_href)): ?>
                <a href="<?php echo htmlspecialchars($office_map_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="ins-cu-office-map-link">
                  <span>View on Google Maps</span>
                  <span aria-hidden="true">&rarr;</span>
                </a>
              <?php endif; ?> -->
              <p class="ins-cu-office-sub">
                <?php echo t('contact.office.note'); ?>
              </p>
            </div>
          <?php endif; ?>

          <!-- Card 3: Before You Write -->
          <div class="ins-cu-side-card">
            <div class="ins-cu-side-eyebrow"><?php echo t('contact.before.title'); ?></div>
            <ul class="ins-cu-before-list">
              <li>
                <a class="ins-cu-before-link" href="#faq"><?php echo t('contact.before.faq'); ?> &rarr;</a>
                <span class="ins-cu-before-desc"><?php echo t('contact.before.faq_desc'); ?></span>
              </li>
              <li>
                <a class="ins-cu-before-link" href="<?php echo lurl('book-demo'); ?>"><?php echo t('contact.before.demo'); ?> &rarr;</a>
                <span class="ins-cu-before-desc"><?php echo t('contact.before.demo_desc'); ?></span>
              </li>
              <li>
                <a class="ins-cu-before-link" href="<?php echo lurl('data-security-policy'); ?>"><?php echo t('contact.before.security'); ?> &rarr;</a>
                <span class="ins-cu-before-desc"><?php echo t('contact.before.security_desc'); ?></span>
              </li>
            </ul>
          </div>
        </aside>
      </div>
    </div>
  </section>
</main>

<script>
  (function () {
    var form = document.getElementById('contactDemoForm');
    if (!form) return;

    var submitBtn = document.getElementById('contactSubmitBtn');
    var submitLabel = submitBtn ? submitBtn.querySelector('.ins-cu-submit-label') : null;
    var feedbackEl = document.getElementById('contactFormFeedback');
    var reasonSelect = document.getElementById('contact_reason');
    var isSubmitting = false;

    function notifyUser(message, type) {
      if (typeof window.showToast === 'function') {
        window.showToast(message, type);
      } else if (typeof window.Toastify === 'function') {
        window.Toastify({
          text: message,
          duration: 3500,
          gravity: 'top',
          position: 'right',
          stopOnFocus: true,
          style: {
            background: type === 'success'
              ? 'linear-gradient(to right, #2b439b, #18cb96)'
              : 'linear-gradient(to right, #dc2626, #f97316)'
          }
        }).showToast();
      }
      if (feedbackEl) {
        feedbackEl.className = 'ins-cu-feedback ' + (type === 'success' ? 'is-success' : 'is-error');
        feedbackEl.textContent = message;
      }
    }

    function clearFeedback() {
      if (feedbackEl) {
        feedbackEl.className = 'ins-cu-feedback';
        feedbackEl.textContent = '';
      }
      form.querySelectorAll('.is-invalid').forEach(function (el) {
        el.classList.remove('is-invalid');
      });
    }

    function setLoading(loading) {
      isSubmitting = loading;
      if (!submitBtn) return;
      submitBtn.disabled = loading;
      if (loading) {
        submitBtn.classList.add('is-loading');
        if (submitLabel) submitLabel.textContent = <?php echo json_encode(t_raw('contact.f.submitting'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      } else {
        submitBtn.classList.remove('is-loading');
        if (submitLabel) submitLabel.textContent = <?php echo json_encode(t_raw('contact.f.submit'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
      }
    }

    if (reasonSelect) {
      reasonSelect.addEventListener('change', function () {
        reasonSelect.classList.toggle('is-placeholder', !reasonSelect.value);
      });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (isSubmitting) return;

      clearFeedback();

      var hp = document.getElementById('contact_hp');
      if (hp && hp.value.trim() !== '') {
        return;
      }

      var nameEl = document.getElementById('contact_name');
      var emailEl = document.getElementById('contact_email');
      var mobileEl = document.getElementById('contact_number');
      var companyEl = document.getElementById('contact_company');
      var cityEl = document.getElementById('contact_city');
      var messageEl = document.getElementById('contact_message');

      var name = nameEl.value.trim();
      var email = emailEl.value.trim();
      var mobile = mobileEl.value.trim();
      var company = companyEl.value.trim();
      var city = cityEl.value.trim();
      var inquiryType = reasonSelect ? reasonSelect.value.trim() : '';
      var rawMessage = messageEl.value.trim();

      var emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      var mobileDigits = mobile.replace(/\D+/g, '');

      if (!name) {
        nameEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('contact.v.name'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        nameEl.focus();
        return;
      }
      if (!email || !emailValid) {
        emailEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('contact.v.email'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        emailEl.focus();
        return;
      }
      if (!mobile || mobileDigits.length < 10) {
        mobileEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('contact.v.mobile'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        mobileEl.focus();
        return;
      }
      if (!company) {
        companyEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('contact.v.company'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        companyEl.focus();
        return;
      }
      if (!city) {
        cityEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('contact.v.city'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        cityEl.focus();
        return;
      }
      if (!inquiryType) {
        reasonSelect.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('contact.v.reason'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        reasonSelect.focus();
        return;
      }
      if (!rawMessage) {
        messageEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('contact.v.message'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        messageEl.focus();
        return;
      }

      var waLines = [
        <?php echo json_encode(t_raw('contact.wa.hello'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        '',
        <?php echo json_encode(t_raw('contact.wa.intro'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        '',
        <?php echo json_encode(t_raw('contact.wa.name'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + name,
        <?php echo json_encode(t_raw('contact.wa.mobile'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + mobile,
        <?php echo json_encode(t_raw('contact.wa.email'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + email,
        <?php echo json_encode(t_raw('contact.wa.company'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + company,
        <?php echo json_encode(t_raw('contact.wa.city'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + city,
        <?php echo json_encode(t_raw('contact.wa.subject'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + inquiryType,
        <?php echo json_encode(t_raw('contact.wa.message'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + rawMessage,
        '',
        <?php echo json_encode(t_raw('contact.wa.close'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
      ];

      var waNumber = '917016268071';
      var waUrl = 'https://wa.me/' + waNumber + '?text=' + encodeURIComponent(waLines.join('\n'));

      var composedMessage = 'Topic: ' + inquiryType + '\nEmail: ' + email + '\n\n' + rawMessage;

      setLoading(true);

      var waWin = window.open(waUrl, '_blank', 'noopener,noreferrer');
      if (!waWin || waWin.closed || typeof waWin.closed === 'undefined') {
        window.location.href = waUrl;
      }

      form.reset();
      if (reasonSelect) reasonSelect.classList.add('is-placeholder');
      notifyUser(<?php echo json_encode(t_raw('contact.v.redirect'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'success');

      var payloadData = {
        name: name,
        email: email,
        mobile: mobile,
        company: company,
        city: city,
        inquiry_type: inquiryType,
        message: composedMessage
      };

      var ajaxFn = (window.jQuery && window.jQuery.ajax) ? window.jQuery.ajax : null;
      if (ajaxFn) {
        ajaxFn({
          url: 'https://crm.insuraa.in/add-demo-lead',
          type: 'POST',
          dataType: 'json',
          data: payloadData,
          complete: function () {
            setLoading(false);
          }
        });
      } else if (typeof window.fetch === 'function') {
        fetch('https://crm.insuraa.in/add-demo-lead', {
          method: 'POST',
          keepalive: true,
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: new URLSearchParams(payloadData).toString()
        })
          .catch(function () {})
          .finally(function () {
            setLoading(false);
          });
      } else {
        setLoading(false);
      }
    });
  })();
</script>
