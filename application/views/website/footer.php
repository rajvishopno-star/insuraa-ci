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
// FAQs stored in the database are English only: on Gujarati/Hindi pages show
// the FAQ block only when the page passes its own translated $faqs.
if (!$hide_global_faq && empty($faqs) && function_exists('i18n_lang') && i18n_lang() !== i18n_config('default')) {
  $hide_global_faq = true;
}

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
          <?php echo t('common.faq.eyebrow'); ?>
        </span>
        <h2 class="ins-faq-title">
          <?php if (!empty($faq_heading)): /* trusted HTML set in the controller */ ?>
            <?php echo $faq_heading; ?>
          <?php elseif (isset($page) && $page === 'Home'): ?>
            <?php echo t_html('common.faq.title_home'); ?>
          <?php elseif (isset($page) && $page === 'Pricing'): ?>
            <?php echo t_html('common.faq.title_pricing'); ?>
          <?php else: ?>
            <?php echo t_html('common.faq.title_default'); ?>
          <?php endif; ?>
        </h2>
        <p class="ins-faq-desc">
          <?php echo !empty($faq_intro) ? htmlspecialchars($faq_intro, ENT_QUOTES, 'UTF-8') : t_raw('common.faq.intro_default'); ?>
        </p>
        <div class="ins-faq-actions">
          <?php if (count($footer_faqs) > 5): ?>
            <button type="button" class="ins-faq-btn-outline" id="insFaqToggleAll" aria-expanded="false">
              <span><?php echo t('common.faq.browse'); ?></span>
            </button>
          <?php endif; ?>
          <a class="ins-faq-btn-soft" href="<?php echo lurl('contact-us'); ?>">
            <span><?php echo t('common.faq.ask'); ?></span>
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
        if (label) label.textContent = expanded ? <?php echo json_encode(t_raw('common.faq.browse'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?> : <?php echo json_encode(t_raw('common.faq.fewer'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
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
<?php
// Closing call to action (all pages). Pages may pass $cta_heading / $cta_text.
// No free-trial claim: Insuraa offers a free demo (docs/seo Blueprint 17 #13).
$cta_wa_number = preg_replace('/\D/', '', (string) ($setting['whatsapp'] ?? ''));
if ($cta_wa_number === '') { $cta_wa_number = '918866779008'; }
$cta_wa_href = 'https://wa.me/' . $cta_wa_number . '?text=' . rawurlencode(t_raw('common.wa.prefill'));
?>
<section class="ins-prefooter-outer" aria-labelledby="insPrefooterTitle">
  <div class="ins-prefooter-card">
    <div aria-hidden="true" class="ins-prefooter-glow"></div>

    <h2 class="ins-prefooter-title" id="insPrefooterTitle">
      <?php echo htmlspecialchars(!empty($cta_heading) ? $cta_heading : t_raw('common.cta.title_default'), ENT_QUOTES, 'UTF-8'); ?>
    </h2>

    <p class="ins-prefooter-desc">
      <?php echo htmlspecialchars(!empty($cta_text) ? $cta_text : t_raw('common.cta.text_default'), ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <div class="ins-prefooter-actions">
      <a class="ins-prefooter-btn-primary" href="<?php echo lurl('book-demo'); ?>">
        <span><?php echo t('common.cta.book_demo'); ?></span>
        <span class="ins-prefooter-btn-arrow" aria-hidden="true">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 12h14M13 6l6 6-6 6"></path>
          </svg>
        </span>
      </a>
      <a class="ins-prefooter-btn-secondary" href="<?php echo htmlspecialchars($cta_wa_href, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>
        <span><?php echo t('common.cta.whatsapp'); ?></span>
      </a>
      <?php if (!empty($primary_mobile)): ?>
      <a class="ins-prefooter-btn-secondary" href="tel:<?php echo htmlspecialchars($primary_mobile_href, ENT_QUOTES, 'UTF-8'); ?>">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.9.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
        <span><?php echo t('common.cta.call', ['phone' => $primary_mobile]); ?></span>
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Footer Area (Indisell Layout Replicated with Insuraa Brand & Dynamic Content) -->
<footer class="ins-footer-outer">
  <div class="ins-footer-box">
    <!-- Top Trust Highlight Strip -->
    <div class="ins-footer-trust-bar">
      <div class="ins-footer-trust-inner">
        <span class="ins-footer-trust-item">
          <span class="ins-footer-trust-icon" aria-hidden="true">
            <?php echo ins_icon('team', 15); ?>
          </span>
          <a href="<?php echo lurl('insurance-agency-management-software'); ?>"><?php echo t('common.footer.trust1'); ?></a>
        </span>
        <span class="ins-footer-trust-item">
          <span class="ins-footer-trust-icon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 12 12 4l9 8"></path>
              <path d="M5 10v10h14V10"></path>
            </svg>
          </span>
          <?php echo t('common.footer.trust2'); ?>
        </span>
        <span class="ins-footer-trust-item">
          <span class="ins-footer-trust-icon" aria-hidden="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 11.5a8.5 8.5 0 0 1-12.7 7.4L3 21l2.1-5.3A8.5 8.5 0 1 1 21 11.5z"></path>
            </svg>
          </span>
          <?php echo t('common.footer.trust3'); ?>
        </span>
      </div>
    </div>

    <!-- Main 5-Column Footer Content -->
    <div class="ins-footer-main">
      <div>
        <a class="ins-footer-logo-link" href="<?php echo lurl(''); ?>" aria-label="<?php echo t('common.nav.home_aria'); ?>">
          <img src="<?php echo htmlspecialchars($footer_logo_src, ENT_QUOTES, 'UTF-8'); ?>" alt="Insuraa" width="136" height="34" loading="lazy" decoding="async">
        </a>

        <p class="ins-footer-desc">
          <?php echo t('common.footer.desc'); ?>
        </p>

        <?php if (!empty($primary_email) || !empty($primary_mobile) || !empty($setting['address'])): ?>
          <div class="ins-footer-reach"><?php echo t('common.footer.reach'); ?></div>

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
        <nav aria-label="<?php echo t('common.footer.col_features'); ?>">
          <div class="ins-footer-col-title"><?php echo t('common.footer.col_features'); ?></div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo lurl('ai-policy-extraction'); ?>"><?php echo t('common.footer.l_ai'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-policy-management'); ?>"><?php echo t('common.footer.l_policy'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-whatsapp-automation'); ?>"><?php echo t('common.footer.l_whatsapp'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-reports'); ?>"><?php echo t('common.footer.l_reports'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-dashboard'); ?>"><?php echo t('common.footer.l_dashboard'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-agent'); ?>"><?php echo t('common.footer.l_agent'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-customer-app'); ?>"><?php echo t('common.footer.l_customer'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-customization'); ?>"><?php echo t('common.footer.l_custom'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-software'); ?>"><?php echo t('common.footer.l_software'); ?></a></li>
            <li><a href="<?php echo lurl('features'); ?>"><?php echo t('common.footer.l_all_features'); ?></a></li>
          </ul>
        </nav>

        <nav aria-label="<?php echo t('common.footer.col_solutions'); ?>">
          <div class="ins-footer-col-title"><?php echo t('common.footer.col_solutions'); ?></div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo lurl('insurance-agent-software'); ?>"><?php echo t('common.footer.l_agents'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-agency-management-software'); ?>"><?php echo t('common.footer.l_agencies'); ?></a></li>
            <li><a href="<?php echo lurl('life-insurance-crm-software'); ?>"><?php echo t('common.footer.l_life'); ?></a></li>
            <li><a href="<?php echo lurl('health-insurance-crm-software'); ?>"><?php echo t('common.footer.l_health'); ?></a></li>
            <li><a href="<?php echo lurl('motor-insurance-crm-software'); ?>"><?php echo t('common.footer.l_motor'); ?></a></li>
            <li><a href="<?php echo lurl('general-insurance-agency-software'); ?>"><?php echo t('common.footer.l_general'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-crm-software'); ?>"><?php echo t('common.footer.l_crm'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-renewal-management-software'); ?>"><?php echo t('common.footer.l_renewals'); ?></a></li>
            <li><a href="<?php echo lurl('insurance-commission-management-software'); ?>"><?php echo t('common.footer.l_commission'); ?></a></li>
            <li><a href="<?php echo lurl('solutions'); ?>"><?php echo t('common.footer.l_all_solutions'); ?></a></li>
          </ul>
        </nav>

        <nav aria-label="<?php echo t('common.footer.col_resources'); ?>">
          <div class="ins-footer-col-title"><?php echo t('common.footer.col_resources'); ?></div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo lurl('pricing'); ?>"><?php echo t('common.footer.l_pricing'); ?></a></li>
            <li><a href="<?php echo lurl('happy-clients'); ?>"><?php echo t('common.footer.l_customers'); ?></a></li>
            <li><a href="<?php echo lurl('blog'); ?>"><?php echo t('common.footer.l_blog'); ?></a></li>
            <li><a href="<?php echo lurl('why-insuraa'); ?>"><?php echo t('common.footer.l_why'); ?></a></li>
            <li><a href="<?php echo lurl('referral-program'); ?>"><?php echo t('common.footer.l_referral'); ?></a></li>
          </ul>
        </nav>

        <nav aria-label="<?php echo t('common.footer.col_company'); ?>">
          <div class="ins-footer-col-title"><?php echo t('common.footer.col_company'); ?></div>
          <ul class="ins-footer-nav-list">
            <li><a href="<?php echo lurl('about-us'); ?>"><?php echo t('common.footer.l_about'); ?></a></li>
            <li><a href="<?php echo lurl('contact-us'); ?>"><?php echo t('common.footer.l_contact'); ?></a></li>
            <li><a href="<?php echo lurl('book-demo'); ?>"><?php echo t('common.footer.l_demo'); ?></a></li>
            <li><a href="<?php echo lurl('privacy-policy'); ?>"><?php echo t('common.footer.l_privacy'); ?></a></li>
            <li><a href="<?php echo lurl('terms-conditions'); ?>"><?php echo t('common.footer.l_terms'); ?></a></li>
            <li><a href="<?php echo lurl('refund-cancellation-policy'); ?>"><?php echo t('common.footer.l_refund'); ?></a></li>
            <li><a href="<?php echo lurl('data-security-policy'); ?>"><?php echo t('common.footer.l_security'); ?></a></li>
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
          <a href="<?php echo lurl('privacy-policy'); ?>"><?php echo t('common.footer.b_privacy'); ?></a>
          <a href="<?php echo lurl('terms-conditions'); ?>"><?php echo t('common.footer.b_terms'); ?></a>
          <a href="<?php echo lurl('refund-cancellation-policy'); ?>"><?php echo t('common.footer.b_refunds'); ?></a>

          <?php if (!empty($setting['facebook'])): ?>
            <a href="<?php echo htmlspecialchars($setting['facebook'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo t('common.footer.on_facebook'); ?>" class="ins-footer-social">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.1 10.13 24v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.8-4.69 4.54-4.69 1.31 0 2.69.24 2.69.24v2.97h-1.52c-1.5 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.1 24 18.1 24 12.07z"></path>
              </svg>
            </a>
          <?php endif; ?>

          <?php if (!empty($setting['instagram'])): ?>
            <a href="<?php echo htmlspecialchars($setting['instagram'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo t('common.footer.on_instagram'); ?>" class="ins-footer-social">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zM12 0C8.74 0 8.33.01 7.05.07 2.7.27.27 2.69.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.2 4.36 2.62 6.78 6.98 6.98C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c4.35-.2 6.78-2.62 6.98-6.98.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.2-4.35-2.62-6.78-6.98-6.98C15.67.01 15.26 0 12 0zm0 5.84A6.16 6.16 0 1 0 12 18.16 6.16 6.16 0 0 0 12 5.84zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.85a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88z"></path>
              </svg>
            </a>
          <?php endif; ?>

          <?php if (!empty($setting['youtube'])): ?>
            <a href="<?php echo htmlspecialchars($setting['youtube'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo t('common.footer.on_youtube'); ?>" class="ins-footer-social">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"></path>
              </svg>
            </a>
          <?php endif; ?>

          <span><?php echo t('common.footer.built_for'); ?></span>
        </span>

        <?php $this->load->view('website/_lang_switcher', array('ls_variant' => 'footer')); ?>

        <span class="ins-footer-copyright">
          <?php echo t('common.footer.copyright', ['year' => date('Y')]); ?>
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

<?php
$float_wa_number = preg_replace('/\D/', '', (string) ($setting['whatsapp'] ?? ''));
if ($float_wa_number === '') { $float_wa_number = '918866779008'; }
?>
<div class="floating_btn">
    <a href="<?php echo htmlspecialchars('https://wa.me/' . $float_wa_number . '?text=' . rawurlencode(t_raw('common.wa.prefill')), ENT_QUOTES, 'UTF-8'); ?>"
       target="_blank" rel="noopener" aria-label="<?php echo t('common.wa.float_label'); ?>">
        <div class="contact_icon">
            <i class="fab fa-whatsapp my-float" aria-hidden="true"></i>
        </div>
    </a>
</div>


</body>

</html>