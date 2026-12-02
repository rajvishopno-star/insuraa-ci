<?php
$footer_emails = [];
if (!empty($setting['email'])) {
  $decoded_emails = json_decode($setting['email'], true);
  if (is_array($decoded_emails)) {
    $footer_emails = array_values(array_filter(array_map('trim', $decoded_emails)));
  } elseif (is_string($setting['email'])) {
    $footer_emails = [trim($setting['email'])];
  }
}

$footer_mobiles = [];
if (!empty($setting['mobile'])) {
  $decoded_mobiles = json_decode($setting['mobile'], true);
  if (is_array($decoded_mobiles)) {
    $footer_mobiles = array_values(array_filter(array_map('trim', $decoded_mobiles)));
  } elseif (is_string($setting['mobile'])) {
    $footer_mobiles = [trim($setting['mobile'])];
  }
}
if (empty($footer_mobiles) && !empty($setting['bookdemonumber'])) {
  $footer_mobiles = [trim($setting['bookdemonumber'])];
}

$primary_email = $footer_emails[0] ?? '';
$primary_mobile = $footer_mobiles[0] ?? '';
$primary_mobile_href = preg_replace('/[^\d+]/', '', $primary_mobile);
$footer_logo_src = !empty($setting['footer_logo']) ? base_url($setting['footer_logo']) : base_url('assets/insuraa2.png');

$is_bookdemo_page = (isset($page) && $page === 'bookdemo')
  || (function_exists('get_instance') && ($ci_bd =& get_instance()) && isset($ci_bd->uri) && $ci_bd->uri->segment(1) === 'book-demo');
$is_partner_page = (isset($page) && $page === 'distribution_partner')
  || (function_exists('get_instance') && ($ci_dp =& get_instance()) && isset($ci_dp->uri) && $ci_dp->uri->segment(1) === 'distribution-partner');
$is_features_page = (isset($page) && $page === 'features')
  || (function_exists('get_instance') && ($ci_ft =& get_instance()) && isset($ci_ft->uri) && $ci_ft->uri->segment(1) === 'features');
$is_about_page = (isset($page) && $page === 'About')
  || (function_exists('get_instance') && ($ci_ab =& get_instance()) && isset($ci_ab->uri) && $ci_ab->uri->segment(1) === 'about-us');
$is_faq_page = (isset($page) && $page === 'FAQ')
  || (function_exists('get_instance') && ($ci_fq =& get_instance()) && isset($ci_fq->uri) && $ci_fq->uri->segment(1) === 'faq');
$ci_pol_seg = (function_exists('get_instance') && ($ci_pol =& get_instance()) && isset($ci_pol->uri))
  ? (string) $ci_pol->uri->segment(1)
  : '';
$is_policy_page = in_array($ci_pol_seg, [
  'privacy-policy',
  'terms-conditions',
  'refund-cancellation-policy',
  'data-security-policy',
], true);
$is_customer_page = (isset($page) && $page === 'Customer')
  || ($ci_pol_seg === 'happy-clients');
$hide_global_faq = $is_bookdemo_page || $is_partner_page || $is_features_page || $is_about_page || $is_faq_page || $is_policy_page || $is_customer_page;
$hide_global_cta = $is_bookdemo_page || $is_partner_page;

$footer_faqs = [];
if (!$hide_global_faq) {
  if (!empty($faqs) && is_array($faqs)) {
    $footer_faqs = $faqs;
  } else {
    $ci_faq =& get_instance();
    if (isset($ci_faq)) {
      $ci_faq->load->model('faq_model');
      $footer_faqs = $ci_faq->faq_model->get_all_ordered();
    }
  }
}
?>

<style>
  .ins-footer-outer {
    padding: 24px 12px 12px;
    background: transparent;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  @media (min-width: 640px) {
    .ins-footer-outer {
      padding: 24px 16px 16px;
    }
  }

  .ins-footer-box {
    max-width: 1400px;
    margin: 0 auto;
    overflow: hidden;
    border-radius: 32px;
    background-color: var(--primary-dark, #162457);
    color: #ffffff;
  }

  .ins-footer-trust-bar {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }

  .ins-footer-trust-inner {
    max-width: 1200px;
    width: 100%;
    margin: 0 auto;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 12px 40px;
    padding: 24px 20px;
  }

  @media (min-width: 640px) {
    .ins-footer-trust-inner {
      padding: 24px 32px;
    }
  }

  .ins-footer-trust-item a {
    color: inherit;
    text-decoration: none;
  }

  .ins-footer-trust-item a:hover,
  .ins-footer-trust-item a:focus-visible {
    text-decoration: underline;
  }

  .ins-footer-trust-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.4;
    color: rgba(255, 255, 255, 0.8);
  }

  .ins-footer-trust-icon {
    width: 32px;
    height: 32px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.1);
    color: #ffffff;
  }

  .ins-footer-main {
    max-width: 1200px;
    width: 100%;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 48px;
    padding: 40px 20px;
  }

  @media (min-width: 640px) {
    .ins-footer-main {
      padding: 40px 32px;
    }
  }

  @media (min-width: 992px) {
    .ins-footer-main {
      grid-template-columns: 1.4fr 1fr 1fr 1fr 1fr;
      gap: 32px;
    }
  }

  .ins-footer-logo-link {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
  }

  .ins-footer-logo-link img {
    height: 34px;
    width: auto;
    max-width: 185px;
    object-fit: contain;
    display: block;
  }

  @media (min-width: 640px) {
    .ins-footer-logo-link img {
      height: 38px;
    }
  }

  .ins-footer-desc {
    margin: 20px 0 0;
    max-width: 320px;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.625;
    color: rgba(255, 255, 255, 0.6);
  }

  .ins-footer-reach {
    margin-top: 24px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: rgba(255, 255, 255, 0.6);
  }

  .ins-footer-contact-link {
    margin-top: 8px;
    display: flex;
    width: fit-content;
    align-items: center;
    gap: 8px;
    font-size: 14.5px;
    font-weight: 600;
    line-height: 1.4;
    color: #ffffff !important;
    text-decoration: none !important;
    transition: color 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-footer-contact-link:hover {
    color: var(--secondary-color, #18cb96) !important;
  }

  .ins-footer-address {
    margin: 12px 0 0;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    max-width: 320px;
    font-size: 12.5px;
    font-weight: 400;
    line-height: 1.625;
    color: rgba(255, 255, 255, 0.5);
  }

  .ins-footer-address svg {
    margin-top: 2px;
    flex: none;
  }

  .ins-footer-cols {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 40px 24px;
  }

  @media (min-width: 640px) {
    .ins-footer-cols {
      grid-template-columns: repeat(4, minmax(0, 1fr));
    }
  }

  @media (min-width: 992px) {
    .ins-footer-cols {
      display: contents;
    }
  }

  .ins-footer-col-title {
    margin: 0 0 16px;
    font-size: 14px;
    font-weight: 700;
    line-height: 1.35;
    color: #ffffff;
  }

  .ins-footer-nav-list {
    display: grid;
    gap: 10px;
    list-style: none;
    margin: 0;
    padding: 0;
  }

  .ins-footer-outer .ins-footer-nav-list li a {
    display: inline-block;
    font-size: 13.5px;
    font-weight: 500;
    line-height: 1.4;
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    text-transform: none;
    transition: color 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-footer-outer .ins-footer-nav-list li a:hover {
    color: #ffffff;
  }

  .ins-footer-watermark-wrap {
    max-width: 1200px;
    width: 100%;
    margin: 0 auto;
    overflow: hidden;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-footer-watermark-wrap {
      padding: 0 32px;
    }
  }

  .ins-footer-watermark {
    display: block;
    transform: translateY(0.16em);
    user-select: none;
    white-space: nowrap;
    text-align: center;
    font-size: clamp(3rem, 13vw, 10rem);
    font-weight: 800;
    line-height: 1;
    letter-spacing: -0.05em;
    color: #ffffff;
    opacity: 0.05;
  }

  .ins-footer-bottom {
    position: relative;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
  }

  .ins-footer-bottom-inner {
    max-width: 1200px;
    width: 100%;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    padding: 24px 20px;
    text-align: center;
  }

  @media (min-width: 640px) {
    .ins-footer-bottom-inner {
      padding: 24px 32px;
    }
  }

  .ins-footer-bottom-links {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 8px 20px;
    font-size: 12.5px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.6);
  }

  .ins-footer-outer .ins-footer-bottom-links a {
    color: rgba(255, 255, 255, 0.6);
    text-decoration: none;
    text-transform: none;
    display: inline-flex;
    align-items: center;
    transition: color 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-footer-outer .ins-footer-bottom-links a:hover {
    color: #ffffff;
  }

  .ins-footer-copyright {
    font-size: 12.5px;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.5);
  }

  .ins-footer-outer .ins-footer-copyright a {
    color: rgba(255, 255, 255, 0.72);
    text-decoration: none;
    transition: color 0.15s ease;
  }

  .ins-footer-outer .ins-footer-copyright a:hover {
    color: var(--secondary-color, #18cb96);
  }

  /* ===== Indisell-Replicated Pre-Footer CTA Section ===== */
  .ins-prefooter-outer {
    padding: 24px 12px;
    background: transparent;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  @media (min-width: 640px) {
    .ins-prefooter-outer {
      padding: 24px 16px;
    }
  }

  .ins-prefooter-card {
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
    .ins-prefooter-card {
      padding: 112px 24px;
    }
  }

  .ins-prefooter-glow {
    pointer-events: none;
    position: absolute;
    inset: 0;
    background:
      radial-gradient(45% 70% at 12% 10%, rgba(255, 255, 255, 0.18), transparent 60%),
      radial-gradient(40% 60% at 90% 100%, rgba(22, 36, 87, 0.55), transparent 60%);
  }

  .ins-prefooter-ring-sm,
  .ins-prefooter-ring-lg {
    pointer-events: none;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    border-radius: 9999px;
  }

  .ins-prefooter-ring-sm {
    bottom: -96px;
    width: 380px;
    height: 380px;
    border: 1px solid rgba(255, 255, 255, 0.15);
  }

  .ins-prefooter-ring-lg {
    bottom: -160px;
    width: 620px;
    height: 620px;
    border: 1px solid rgba(255, 255, 255, 0.1);
  }

  .ins-prefooter-title {
    position: relative;
    margin: 0 auto;
    max-width: 48rem;
    font-size: 30px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #ffffff !important;
  }

  @media (min-width: 640px) {
    .ins-prefooter-title {
      font-size: 52px;
    }
  }

  .ins-prefooter-desc {
    position: relative;
    margin: 16px auto 0;
    max-width: 36rem;
    font-size: 15px;
    font-weight: 400;
    line-height: 1.625;
    color: rgba(255, 255, 255, 0.78);
  }

  @media (min-width: 640px) {
    .ins-prefooter-desc {
      margin-top: 20px;
      font-size: 18px;
    }
  }

  .ins-prefooter-actions {
    position: relative;
    margin-top: 36px;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 12px;
  }

  .ins-prefooter-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 56px;
    padding: 0 28px;
    border: 0;
    border-radius: 9999px;
    background-color: #ffffff;
    color: #0f172a !important;
    font-family: inherit;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    cursor: pointer;
    box-shadow: 0 12px 28px -14px rgba(0, 0, 0, 0.5);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-prefooter-btn-primary:hover {
    transform: translateY(-2px);
    color: #0f172a !important;
    box-shadow: 0 16px 32px -14px rgba(0, 0, 0, 0.55);
  }

  .ins-prefooter-btn-arrow {
    display: grid;
    width: 24px;
    height: 24px;
    flex: none;
    place-items: center;
    border-radius: 9999px;
    background: rgba(15, 23, 42, 0.06);
    transition: transform 0.15s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-prefooter-btn-primary:hover .ins-prefooter-btn-arrow {
    transform: translateX(2px);
  }

  .ins-prefooter-btn-secondary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 56px;
    padding: 0 28px;
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background: transparent;
    color: #ffffff !important;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-prefooter-btn-secondary:hover {
    border-color: #ffffff;
    transform: translateY(-2px);
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.06);
  }

  /* ===== Indisell-Replicated FAQ Section ===== */
  .ins-faq-section {
    padding: 40px 0 32px;
    background: #ffffff;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  @media (min-width: 640px) {
    .ins-faq-section {
      padding: 64px 0 40px;
    }
  }

  .ins-faq-container {
    max-width: 1200px;
    width: 100%;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-faq-container {
      padding: 0 32px;
    }
  }

  .ins-faq-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
  }

  @media (min-width: 992px) {
    .ins-faq-grid {
      grid-template-columns: 380px 1fr;
      gap: 56px;
    }
  }

  @media (min-width: 992px) {
    .ins-faq-left {
      position: sticky;
      top: 96px;
      align-self: flex-start;
    }
  }

  .ins-faq-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.14em;
    color: var(--primary-color, #2b439b);
  }

  .ins-faq-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--secondary-color, #18cb96);
    flex: none;
  }

  .ins-faq-title {
    margin: 16px 0 0;
    font-size: 30px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #0f172a;
  }

  @media (min-width: 640px) {
    .ins-faq-title {
      margin-top: 20px;
      font-size: 44px;
    }
  }

  .ins-faq-title b,
  .ins-faq-title strong {
    font-weight: 800;
    color: #0f172a;
  }

  .ins-faq-desc {
    margin: 16px 0 0;
    font-size: 15px;
    font-weight: 400;
    line-height: 1.625;
    color: #64748b;
  }

  @media (min-width: 640px) {
    .ins-faq-desc {
      font-size: 16px;
    }
  }

  .ins-faq-actions {
    margin-top: 24px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }

  .ins-faq-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 48px;
    padding: 0 24px;
    border-radius: 9999px;
    border: 1px solid rgba(15, 20, 36, 0.15);
    background-color: #ffffff;
    color: #0f172a !important;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-faq-btn-outline:hover {
    border-color: #0f172a;
    transform: translateY(-2px);
    color: #0f172a !important;
  }

  .ins-faq-btn-soft {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    height: 48px;
    padding: 0 24px;
    border-radius: 9999px;
    border: none;
    background-color: var(--primary-light, #eef2fb);
    color: var(--primary-color, #2b439b) !important;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .ins-faq-btn-soft:hover {
    background-color: rgba(43, 67, 155, 0.16);
    color: var(--primary-hover, #21347a) !important;
  }

  .ins-faq-list {
    display: grid;
    gap: 10px;
  }

  details.ins-faq-item {
    border-radius: 22px;
    border: 1px solid #e6e3d9;
    background-color: #f6f5f0;
    overflow: hidden;
    transition: background-color 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease;
  }

  details.ins-faq-item:hover {
    border-color: rgba(43, 67, 155, 0.28);
  }

  details.ins-faq-item[open] {
    border-color: rgba(15, 20, 36, 0.15);
    background-color: #ffffff;
    box-shadow: 0 20px 50px -30px rgba(16, 24, 40, 0.35);
  }

  details.ins-faq-item.ins-faq-extra-hidden {
    display: none;
  }

  summary.ins-faq-summary {
    display: flex;
    cursor: pointer;
    list-style: none;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
  }

  @media (min-width: 640px) {
    summary.ins-faq-summary {
      padding: 20px 24px;
    }
  }

  summary.ins-faq-summary::-webkit-details-marker {
    display: none;
  }

  .ins-faq-num {
    display: grid;
    width: 32px;
    height: 32px;
    flex: none;
    place-items: center;
    border-radius: 9999px;
    background-color: #ffffff;
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    transition: background-color 0.2s ease, color 0.2s ease;
  }

  details.ins-faq-item[open] .ins-faq-num {
    background-color: var(--primary-color, #2b439b);
    color: #ffffff;
  }

  .ins-faq-q {
    flex: 1;
    font-size: 15.5px;
    font-weight: 700;
    line-height: 1.375;
    color: #0f172a;
  }

  @media (min-width: 640px) {
    .ins-faq-q {
      font-size: 17px;
    }
  }

  .ins-faq-toggle {
    display: grid;
    width: 32px;
    height: 32px;
    flex: none;
    place-items: center;
    border-radius: 9999px;
    border: 1px solid rgba(15, 20, 36, 0.1);
    color: #0f172a;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  }

  details.ins-faq-item[open] .ins-faq-toggle {
    transform: rotate(45deg);
  }

  .ins-faq-a {
    margin: 0;
    padding: 0 20px 20px 68px;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.625;
    color: #64748b;
  }

  @media (min-width: 640px) {
    .ins-faq-a {
      padding: 0 24px 24px 72px;
      font-size: 15px;
    }
  }
</style>

<?php if (!$hide_global_faq && !empty($footer_faqs)): ?>
<!-- FAQ Section (Indisell Reference Replicated Immediately Above Growth CTA) -->
<section id="faq" class="ins-faq-section">
  <div class="ins-faq-container">
    <div class="ins-faq-grid">
      <div class="ins-faq-left">
        <span class="ins-faq-eyebrow">
          <span class="ins-faq-dot" aria-hidden="true"></span>
          FAQ
        </span>
        <h2 class="ins-faq-title">
          <?php if (!empty($faq_heading)): /* trusted HTML set in the controller */ ?>
            <?php echo $faq_heading; ?>
          <?php elseif (isset($page) && $page === 'Home'): ?>
            Frequently asked questions <b>about Insuraa.</b>
          <?php elseif (isset($page) && $page === 'Pricing'): ?>
            Frequently asked questions <b>about pricing.</b>
          <?php else: ?>
            The questions every demo <b>starts with.</b>
          <?php endif; ?>
        </h2>
        <p class="ins-faq-desc">
          <?php echo !empty($faq_intro) ? htmlspecialchars($faq_intro, ENT_QUOTES, 'UTF-8') : 'Short answers here. Need full details on policy imports, WhatsApp renewals, permissions, or plans? Our team is happy to walk you through.'; ?>
        </p>
        <div class="ins-faq-actions">
          <?php if (count($footer_faqs) > 5): ?>
            <button type="button" class="ins-faq-btn-outline" id="insFaqToggleAll" aria-expanded="false">
              <span>Browse the full FAQ</span>
            </button>
          <?php endif; ?>
          <a class="ins-faq-btn-soft" href="<?php echo base_url('contact-us'); ?>">
            <span>Ask a human</span>
          </a>
        </div>
      </div>

      <div class="ins-faq-list" id="insFaqList">
        <?php foreach ($footer_faqs as $idx => $faq_row):
          $q_text = $faq_row['question'] ?? '';
          $a_text = $faq_row['answer'] ?? '';
          if (empty($q_text) && empty($a_text)) continue;
          $is_extra = ($idx >= 5);
        ?>
          <details <?php echo ($idx === 0) ? 'open=""' : ''; ?>
            class="ins-faq-item<?php echo $is_extra ? ' ins-faq-extra ins-faq-extra-hidden' : ''; ?>">
            <summary class="ins-faq-summary">
              <span class="ins-faq-num"><?php echo sprintf('%02d', $idx + 1); ?></span>
              <span class="ins-faq-q"><?php echo htmlspecialchars($q_text, ENT_QUOTES, 'UTF-8'); ?></span>
              <span class="ins-faq-toggle" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                  <path d="M12 5v14M5 12h14"></path>
                </svg>
              </span>
            </summary>
            <p class="ins-faq-a"><?php echo nl2br(htmlspecialchars($a_text, ENT_QUOTES, 'UTF-8')); ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<script>
  (function () {
    var btn = document.getElementById('insFaqToggleAll');
    if (btn) {
      btn.addEventListener('click', function () {
        var extras = document.querySelectorAll('#insFaqList .ins-faq-extra');
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        extras.forEach(function (el) {
          if (expanded) {
            el.classList.add('ins-faq-extra-hidden');
          } else {
            el.classList.remove('ins-faq-extra-hidden');
          }
        });
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        var label = btn.querySelector('span');
        if (label) label.textContent = expanded ? 'Browse the full FAQ' : 'Show fewer FAQs';
      });
    }

    /* Smooth expand/collapse transition for Home & Pricing FAQ accordions */
    var faqItems = document.querySelectorAll('#insFaqList details.ins-faq-item');
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!faqItems.length || reduceMotion || typeof Element.prototype.animate !== 'function') return;

    faqItems.forEach(function (el) {
      var summary = el.querySelector('summary.ins-faq-summary');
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
              duration: 260,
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
            duration: 220,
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
  })();
</script>
<?php endif; ?>

<?php if (!$hide_global_cta): ?>
<!-- Pre-Footer CTA Section (Indisell Reference Replicated with Insuraa Branding & Actions) -->
<section class="ins-prefooter-outer">
  <div class="ins-prefooter-card">
    <div aria-hidden="true" class="ins-prefooter-glow"></div>
    <div aria-hidden="true" class="ins-prefooter-ring-sm"></div>
    <div aria-hidden="true" class="ins-prefooter-ring-lg"></div>

    <h2 class="ins-prefooter-title">
      <?php echo !empty($cta_heading) ? htmlspecialchars($cta_heading, ENT_QUOTES, 'UTF-8') : 'Ready to unlock your agency&#x27;s next stage of growth?'; ?>
    </h2>

    <p class="ins-prefooter-desc">
      <?php echo !empty($cta_text) ? htmlspecialchars($cta_text, ENT_QUOTES, 'UTF-8') : 'See Insuraa live — manage policies, AI document extraction, sub-agents, and WhatsApp renewals from one unified platform.'; ?>
    </p>

    <div class="ins-prefooter-actions">
      <?php $is_home_page = (isset($page) && $page === 'Home') || (function_exists('get_instance') && ($ci_hm =& get_instance()) && isset($ci_hm->uri) && trim((string) $ci_hm->uri->uri_string(), '/') === ''); ?>
      <?php if ($is_home_page): ?>
        <button type="button"
                id="insWatchDemoBtn"
                class="ins-prefooter-btn-primary"
                aria-haspopup="dialog"
                aria-controls="insWatchDemoModal">
          <span>Watch Demo</span>
          <span class="ins-prefooter-btn-arrow" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="6 4 20 12 6 20 6 4"></polygon>
            </svg>
          </span>
        </button>
      <?php else: ?>
        <a class="ins-prefooter-btn-primary" href="<?php echo base_url('book-demo'); ?>">
          <span>Book a free demo</span>
          <span class="ins-prefooter-btn-arrow" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 12h14M13 6l6 6-6 6"></path>
            </svg>
          </span>
        </a>
      <?php endif; ?>

      <a class="ins-prefooter-btn-secondary" href="<?php echo base_url('book-demo'); ?>">
        <span>Start Free Trail</span>
      </a>
    </div>
  </div>
</section>
<?php if ($is_home_page): ?>
<style>
  .ins-wd-modal {
    position: fixed;
    inset: 0;
    z-index: 10050;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(11, 18, 64, 0.78);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.22s ease, visibility 0.22s ease;
  }

  .ins-wd-modal.is-open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }

  .ins-wd-dialog {
    width: 100%;
    max-width: 920px;
    border-radius: 22px;
    overflow: hidden;
    background-color: #0f1424;
    border: 1px solid rgba(255, 255, 255, 0.14);
    box-shadow: 0 32px 72px -20px rgba(0, 0, 0, 0.72);
    transform: translateY(12px) scale(0.98);
    transition: transform 0.24s cubic-bezier(0.22, 0.61, 0.36, 1);
  }

  .ins-wd-modal.is-open .ins-wd-dialog {
    transform: translateY(0) scale(1);
  }

  .ins-wd-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 18px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    background-color: rgba(255, 255, 255, 0.03);
  }

  .ins-wd-title {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin: 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 14.5px;
    font-weight: 700;
    color: #ffffff;
  }

  .ins-wd-title::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 9999px;
    background-color: var(--secondary-color, #18cb96);
    flex: none;
  }

  .ins-wd-close {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 9999px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    background-color: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    cursor: pointer;
    transition: background-color 0.18s ease, border-color 0.18s ease, color 0.18s ease;
  }

  .ins-wd-close:hover {
    background-color: #ffffff;
    border-color: #ffffff;
    color: #0f1424;
  }

  .ins-wd-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    background-color: #000000;
  }

  .ins-wd-frame iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: 0;
    display: block;
  }

  @media (max-width: 575px) {
    .ins-wd-modal {
      padding: 12px;
    }

    .ins-wd-dialog {
      border-radius: 16px;
    }

    .ins-wd-bar {
      padding: 11px 14px;
    }
  }
</style>

<div id="insWatchDemoModal"
     class="ins-wd-modal"
     role="dialog"
     aria-modal="true"
     aria-hidden="true"
     aria-labelledby="insWatchDemoTitle">
  <div class="ins-wd-dialog">
    <div class="ins-wd-bar">
      <p id="insWatchDemoTitle" class="ins-wd-title">Insuraa Product Demo</p>
      <button type="button" id="insWatchDemoClose" class="ins-wd-close" aria-label="Close demo video">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
          <path d="M18 6 6 18M6 6l12 12"></path>
        </svg>
      </button>
    </div>
    <div class="ins-wd-frame">
      <iframe id="insWatchDemoIframe"
              src=""
              data-embed-src="https://www.youtube.com/embed/bDW25cQSd3A?autoplay=1&amp;rel=0"
              title="Insuraa Insurance Management Software Demo"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerpolicy="strict-origin-when-cross-origin"
              allowfullscreen></iframe>
    </div>
  </div>
</div>

<script>
  (function () {
    var openBtn  = document.getElementById('insWatchDemoBtn');
    var modal    = document.getElementById('insWatchDemoModal');
    var closeBtn = document.getElementById('insWatchDemoClose');
    var iframe   = document.getElementById('insWatchDemoIframe');
    if (!openBtn || !modal || !closeBtn || !iframe) return;

    var embedSrc = iframe.getAttribute('data-embed-src') || 'https://www.youtube.com/embed/bDW25cQSd3A';
    var prevOverflow = '';

    function openModal() {
      prevOverflow = document.body.style.overflow || '';
      iframe.setAttribute('src', embedSrc);
      modal.classList.add('is-open');
      modal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      closeBtn.focus();
    }

    function closeModal() {
      modal.classList.remove('is-open');
      modal.setAttribute('aria-hidden', 'true');
      iframe.setAttribute('src', '');
      document.body.style.overflow = prevOverflow;
      openBtn.focus();
    }

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) {
        closeModal();
      }
    });
  })();
</script>
<?php endif; ?>
<?php endif; ?>

<!-- Footer Area (Indisell Layout Replicated with Insuraa Brand & Dynamic Content) -->
<footer class="ins-footer-outer">
  <div class="ins-footer-box">
    <!-- Top Trust Highlight Strip -->
    <div class="ins-footer-trust-bar">
      <div class="ins-footer-trust-inner">
        <span class="ins-footer-trust-item">
          <span class="ins-footer-trust-icon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              <path d="M9 12l2 2 4-4"></path>
            </svg>
          </span>
          <a href="<?php echo base_url('data-security-policy'); ?>">Data encrypted with SSL/TLS &amp; AES-256</a>
        </span>
        <span class="ins-footer-trust-item">
          <span class="ins-footer-trust-icon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 12 12 4l9 8"></path>
              <path d="M5 10v10h14V10"></path>
            </svg>
          </span>
          All-in-one Life, Health &amp; General CRM
        </span>
        <span class="ins-footer-trust-item">
          <span class="ins-footer-trust-icon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>
            </svg>
          </span>
          WhatsApp-native renewal reminders
        </span>
      </div>
    </div>

    <!-- Main 5-Column Footer Content -->
    <div class="ins-footer-main">
      <div>
        <a class="ins-footer-logo-link" href="<?php echo base_url(); ?>" aria-label="Insuraa home">
          <img src="<?php echo htmlspecialchars($footer_logo_src, ENT_QUOTES, 'UTF-8'); ?>" alt="Insuraa" width="136" height="34" loading="lazy" decoding="async">
        </a>

        <p class="ins-footer-desc">
          Insuraa is insurance management software for agents, sub-agents and agencies in India. Built by Digitalks Techno LLP, Surat.
        </p>

        <?php if (!empty($primary_email) || !empty($primary_mobile) || !empty($setting['address'])): ?>
          <div class="ins-footer-reach">Reach us at</div>

          <?php if (!empty($primary_email)): ?>
            <a href="mailto:<?php echo htmlspecialchars($primary_email, ENT_QUOTES, 'UTF-8'); ?>" class="ins-footer-contact-link">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                <path d="m22 7-10 6L2 7"></path>
              </svg>
              <?php echo htmlspecialchars($primary_email, ENT_QUOTES, 'UTF-8'); ?>
            </a>
          <?php endif; ?>

          <?php if (!empty($primary_mobile)): ?>
            <a href="tel:<?php echo htmlspecialchars($primary_mobile_href, ENT_QUOTES, 'UTF-8'); ?>" class="ins-footer-contact-link">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
              <?php echo htmlspecialchars($primary_mobile, ENT_QUOTES, 'UTF-8'); ?>
            </a>
          <?php endif; ?>

          <?php if (!empty($setting['address'])): ?>
            <p class="ins-footer-address">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"></path>
                <circle cx="12" cy="10" r="3"></circle>
              </svg>
              <span><?php echo htmlspecialchars($setting['address'], ENT_QUOTES, 'UTF-8'); ?></span>
            </p>
          <?php endif; ?>
        <?php endif; ?>
      </div>

      <div class="ins-footer-cols">
        <nav aria-label="Features">
          <div class="ins-footer-col-title">Features</div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo base_url('ai-policy-extraction'); ?>">AI Policy Extraction</a></li>
            <li><a href="<?php echo base_url('insurance-policy-management'); ?>">Policy Management</a></li>
            <li><a href="<?php echo base_url('insurance-whatsapp-automation'); ?>">WhatsApp Automation</a></li>
            <li><a href="<?php echo base_url('insurance-reports'); ?>">Reports &amp; Analytics</a></li>
            <li><a href="<?php echo base_url('insurance-dashboard'); ?>">Business Dashboard</a></li>
            <li><a href="<?php echo base_url('insurance-agent'); ?>">Agent App</a></li>
            <li><a href="<?php echo base_url('insurance-customer-app'); ?>">Customer App</a></li>
            <li><a href="<?php echo base_url('insurance-customization'); ?>">Customisation</a></li>
            <li><a href="<?php echo base_url('insurance-software'); ?>">Insurance Software</a></li>
            <li><a href="<?php echo base_url('features'); ?>">All Features</a></li>
          </ul>
        </nav>

        <nav aria-label="Solutions">
          <div class="ins-footer-col-title">Solutions</div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo base_url('insurance-agent-software'); ?>">Independent Agents</a></li>
            <li><a href="<?php echo base_url('insurance-agency-management-software'); ?>">Agencies &amp; Sub-Agents</a></li>
            <li><a href="<?php echo base_url('life-insurance-crm-software'); ?>">Life &amp; LIC Agents</a></li>
            <li><a href="<?php echo base_url('health-insurance-crm-software'); ?>">Health Insurance</a></li>
            <li><a href="<?php echo base_url('motor-insurance-crm-software'); ?>">Motor Insurance</a></li>
            <li><a href="<?php echo base_url('general-insurance-agency-software'); ?>">General &amp; Commercial</a></li>
            <li><a href="<?php echo base_url('insurance-crm-software'); ?>">Leads &amp; Customers</a></li>
            <li><a href="<?php echo base_url('insurance-renewal-management-software'); ?>">Renewals &amp; Retention</a></li>
            <li><a href="<?php echo base_url('insurance-commission-management-software'); ?>">Commission Tracking</a></li>
            <li><a href="<?php echo base_url('solutions'); ?>">All Solutions</a></li>
          </ul>
        </nav>

        <nav aria-label="Resources">
          <div class="ins-footer-col-title">Resources</div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo base_url('pricing'); ?>">Pricing</a></li>
            <li><a href="<?php echo base_url('happy-clients'); ?>">Customers</a></li>
            <li><a href="<?php echo base_url('blog'); ?>">Blog</a></li>
            <li><a href="<?php echo base_url('why-insuraa'); ?>">Why Insuraa</a></li>
            <li><a href="<?php echo base_url('referral-program'); ?>">Referral Program</a></li>
          </ul>
        </nav>

        <nav aria-label="Company">
          <div class="ins-footer-col-title">Company</div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo base_url('about-us'); ?>">About Us</a></li>
            <li><a href="<?php echo base_url('contact-us'); ?>">Contact Us</a></li>
            <li><a href="<?php echo base_url('book-demo'); ?>">Book a Demo</a></li>
            <li><a href="<?php echo base_url('privacy-policy'); ?>">Privacy Policy</a></li>
            <li><a href="<?php echo base_url('terms-conditions'); ?>">Terms &amp; Conditions</a></li>
            <li><a href="<?php echo base_url('refund-cancellation-policy'); ?>">Refund &amp; Cancellation</a></li>
            <li><a href="<?php echo base_url('data-security-policy'); ?>">Data Security Policy</a></li>
          </ul>
        </nav>
      </div>
    </div>

    <!-- Subtle Signature Watermark -->
    <div aria-hidden="true" class="ins-footer-watermark-wrap">
      <span class="ins-footer-watermark">insuraa</span>
    </div>

    <!-- Bottom Legal, Social Links & Attribution -->
    <div class="ins-footer-bottom">
      <div class="ins-footer-bottom-inner">
        <span class="ins-footer-bottom-links">
          <a href="<?php echo base_url('privacy-policy'); ?>">Privacy</a>
          <a href="<?php echo base_url('terms-conditions'); ?>">Terms</a>
          <a href="<?php echo base_url('refund-cancellation-policy'); ?>">Refunds</a>

          <?php if (!empty($setting['facebook'])): ?>
            <a href="<?php echo htmlspecialchars($setting['facebook'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Insuraa on Facebook" class="ins-footer-social">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.8-4.69 4.54-4.69 1.31 0 2.69.24 2.69.24v2.97h-1.52c-1.5 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07z"></path>
              </svg>
            </a>
          <?php endif; ?>

          <?php if (!empty($setting['instagram'])): ?>
            <a href="<?php echo htmlspecialchars($setting['instagram'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Insuraa on Instagram" class="ins-footer-social">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zM12 0C8.74 0 8.33.01 7.05.07 2.7.27.27 2.69.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.2 4.36 2.62 6.78 6.98 6.98C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c4.35-.2 6.78-2.62 6.98-6.98.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.2-4.35-2.62-6.78-6.98-6.98C15.67.01 15.26 0 12 0zm0 5.84A6.16 6.16 0 1 0 12 18.16 6.16 6.16 0 0 0 12 5.84zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.85a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88z"></path>
              </svg>
            </a>
          <?php endif; ?>

          <?php if (!empty($setting['youtube'])): ?>
            <a href="<?php echo htmlspecialchars($setting['youtube'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="Insuraa on YouTube" class="ins-footer-social">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"></path>
              </svg>
            </a>
          <?php endif; ?>

          <span>Built for Indian Insurance Agencies</span>
        </span>

        <span class="ins-footer-copyright">
          &copy; <?php echo date('Y'); ?> Digitalks Techno LLP. Insuraa is a product of
          <a href="https://digitalkstechno.com/" target="_blank" rel="noopener noreferrer">Digitalks Techno LLP</a>.
        </span>
      </div>
    </div>
  </div>
</footer>
<!-- Footer Area -->



<!-- <script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery-3.5.0.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/website/js/plugin/popper.min.js"></script>
<!-- <script src="<?php echo base_url(); ?>assets/website/js/plugin/bootstrap.min.js"></script> -->
<script src="<?php echo base_url(); ?>assets/website/js/plugin/TweenMax.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/ScrollMagic.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/animation.gsap.js"></script>
<?php /* debug.addIndicators.min.js removed: ScrollMagic's development-only debug overlay (docs/seo 16.3). */ ?>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/squareCountDownClock.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/wow.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.nice-select.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.fancybox.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/swiper-bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.counterup.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery.paroller.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/plugin/isotope.pkgd.min.js"></script>
<script src="<?php echo base_url(); ?>assets/website/js/script.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
  $(".company-item").hide();
  $(".company-item").slice(0, 6).show();
</script>
<script>
  $(document).ready(function () {

    $("#bookingForm").validate({
      rules: {
        full_name: {
          required: true,
          minlength: 3
        },
        email: {
          required: true,
          email: true
        },
        phone: {
          required: true,
          digits: true,
          minlength: 10,
          maxlength: 15
        }
      },
      messages: {
        full_name: {
          required: "Please enter your name",
          minlength: "Name must be at least 3 characters"
        },
        email: {
          required: "Please enter your email",
          email: "Please enter a valid email"
        },
        phone: {
          required: "Please enter your phone number",
          digits: "Only numbers are allowed",
          minlength: "Phone number must be at least 10 digits",
          maxlength: "Phone number can be maximum 15 digits"
        }
      },
      errorClass: 'text-danger',
      submitHandler: function (form) {

        // Disable submit button to prevent double click
        $(form).find('button[type="submit"]').prop('disabled', true);

        // AJAX submission
        $.ajax({
          url: '<?php echo base_url("website/submit"); ?>',
          type: 'POST',
          data: $(form).serialize(),
          dataType: 'json',
          success: function (res) {
            if (res.status == 'success') {
              // Show Toastr
              toastr.success('Booking submitted successfully!');

              // Hide step2 and show success container
              $("#step2").hide();
              $("#bookingSuccess").fadeIn();

              // Reset form
              form.reset();

              // Close modal after 3 seconds
              setTimeout(function () {
                $("#bookingModal").modal('hide');
                //    $("#bookingSuccess").hide();
                location.reload(); // reset calendar & steps
              }, 1000);
            } else {
              toastr.error(res.message || 'Something went wrong!');
              $(form).find('button[type="submit"]').prop('disabled', false);
            }
          },
          error: function (err) {
            toastr.error('Something went wrong!');
            $(form).find('button[type="submit"]').prop('disabled', false);
          }
        });

      }
    });

  });
</script>

<style>
  .floating_btn {
    position: fixed;
    bottom: 0px;
    right: 5px;
    width: 100px;
    height: 100px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 1000;
  }

  .contact_icon {
    background-color: var(--secondary-hover, #12a87c);
    color: #fff;
    width: 60px;
    height: 60px;
    font-size: 30px;
    border-radius: 50px;
    text-align: center;
    box-shadow: 2px 2px 3px #999;
    display: flex;
    align-items: center;
    justify-content: center;
    transform: translatey(0px);
    animation: pulse 1.5s infinite;
    box-shadow: 0 0 0 0 var(--secondary-color, #18cb96);
    -webkit-animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    -moz-animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    -ms-animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    animation: pulsing 1.25s infinite cubic-bezier(0.66, 0, 0, 1);
    font-weight: normal;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", sans-serif);
    text-decoration: none !important;
    transition: all 300ms ease-in-out;
  }
</style>
<!--<div class="floating_btn">
  <a target="_blank"
    href="https://api.whatsapp.com/send?phone=918866779008&text=Hello%2C%20I%20have%20visited%20your%20website%20and%20am%20interested%20in%20a%20demo%20of%20Insuraa%20%F0%9F%98%80.%20Please%20share%20the%20details.%20Thank%20you%21">
    <div class="contact_icon">
      <i class="fab fa-whatsapp my-float"></i>
    </div>
  </a>
</div>-->

<div class="floating_btn">
    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal">
        <div class="contact_icon">
            <i class="fab fa-whatsapp my-float"></i>
        </div>
    </a>
</div>


</body>

</html>