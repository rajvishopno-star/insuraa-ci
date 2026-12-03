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
$primary_mobile = $mobiles[0] ?? '';

$wa_source = !empty($setting['whatsapp'])
  ? $setting['whatsapp']
  : (!empty($setting['bookdemonumber']) ? $setting['bookdemonumber'] : $primary_mobile);
$wa_digits = preg_replace('/\D+/', '', (string) $wa_source);
if (strlen($wa_digits) === 10) {
  $wa_digits = '91' . $wa_digits;
}
$wa_url = !empty($wa_digits)
  ? 'https://wa.me/' . $wa_digits . '?text=' . rawurlencode("Hello Insuraa team, I would like to book a free demo of Insuraa Insurance Management Software.")
  : '';
?>

<style>
  .ins-bd-main {
    position: relative;
    overflow: hidden;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    letter-spacing: -0.011em;
    color: #0f1424;
    background:
      radial-gradient(55% 70% at 88% 0%, rgba(43, 67, 155, 0.14), transparent 62%),
      radial-gradient(40% 50% at 8% 100%, rgba(24, 203, 150, 0.10), transparent 60%),
      linear-gradient(180deg, #f6f5f0 0%, #ffffff 100%);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .ins-bd-grid-lines {
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: transparent;
  }

  .ins-bd-section {
    position: relative;
    padding: 56px 0 40px;
  }

  @media (min-width: 640px) {
    .ins-bd-section {
      padding: 80px 0 56px;
    }
  }

  .ins-bd-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  @media (min-width: 640px) {
    .ins-bd-container {
      padding: 120px 32px 0px;
    }
  }
 
  .ins-bd-hero {
    max-width: 48rem;
    margin: 0 auto 32px;
    text-align: center;
  }

  @media (min-width: 640px) {
    .ins-bd-hero {
      margin-bottom: 56px;
    }
  }

  .ins-bd-eyebrow-wrap {
    margin-bottom: 16px;
  }

  .ins-bd-eyebrow {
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

  .ins-bd-eyebrow-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background-color: var(--secondary-color, #18cb96);
    flex: none;
  }

  .ins-bd-title {
    margin: 0;
    font-family: var(--font-sans, "Manrope", "Manrope Fallback", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif);
    font-size: 30px;
    font-weight: 500;
    line-height: 1.04;
    letter-spacing: -0.035em;
    text-wrap: balance;
    color: #0f1424;
  }

  .ins-bd-title b,
  .ins-bd-title strong {
    font-weight: 800;
    color: #0f1424;
  }

  @media (min-width: 640px) {
    .ins-bd-title {
      font-size: 44px;
    }
  }

  @media (min-width: 1024px) {
    .ins-bd-title {
      font-size: 48px;
    }
  }

  .ins-bd-subtitle {
    margin: 16px auto 0;
    max-width: 42rem;
    font-size: 15.5px;
    font-weight: 400;
    line-height: 1.625;
    text-wrap: pretty;
    color: #667085;
  }

  @media (min-width: 640px) {
    .ins-bd-subtitle {
      margin-top: 20px;
      font-size: 18px;
    }
  }

  /* Exact Indisell /contact 2-column centered layout (max-w-4xl, md:grid-cols-[1.4fr_1fr]) */
  .ins-bd-layout {
    max-width: 56rem;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 32px;
  }

  @media (min-width: 768px) {
    .ins-bd-layout {
      grid-template-columns: 1.4fr 1fr;
    }
  }

  .ins-bd-form-card {
    display: grid;
    gap: 20px;
    border-radius: 28px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 24px;
    box-shadow: 0 30px 70px -40px rgba(16, 24, 40, 0.35);
  }

  @media (min-width: 640px) {
    .ins-bd-form-card {
      padding: 32px;
    }
  }

  .ins-bd-row-2 {
    display: grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }

  @media (min-width: 640px) {
    .ins-bd-row-2 {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  .ins-bd-field {
    min-width: 0;
  }

  .ins-bd-label {
    display: block;
    margin-bottom: 6px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    line-height: 1.3;
    color: #667085;
  }

  .ins-bd-input,
  .ins-bd-select,
  .ins-bd-textarea {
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

  .ins-bd-input,
  .ins-bd-select {
    height: 48px;
    padding: 0 16px;
    line-height: normal;
  }

  .ins-bd-select {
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

  .ins-bd-select.is-placeholder {
    color: #667085;
  }

  .ins-bd-select option {
    color: #0f1424;
    background-color: #ffffff;
  }

  .ins-bd-textarea {
    min-height: 104px;
    padding: 12px 16px;
    line-height: 1.55;
    resize: vertical;
  }

  .ins-bd-input::placeholder,
  .ins-bd-textarea::placeholder {
    color: #8a93a6;
    opacity: 1;
  }

  .ins-bd-input:focus,
  .ins-bd-select:focus,
  .ins-bd-textarea:focus {
    border-color: var(--primary-color, #2b439b);
    background-color: #ffffff;
    box-shadow: 0 0 0 4px rgba(43, 67, 155, 0.12);
  }

  .ins-bd-input.is-invalid,
  .ins-bd-select.is-invalid,
  .ins-bd-textarea.is-invalid {
    border-color: #dc2626;
    background-color: #fffafa;
  }

  .ins-bd-submit {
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

  .ins-bd-submit:hover:not(:disabled) {
    background-color: var(--primary-hover, #21347a);
  }

  .ins-bd-submit:active:not(:disabled) {
    transform: translateY(1px);
  }

  .ins-bd-submit:disabled {
    cursor: not-allowed;
    opacity: 0.58;
  }

  .ins-bd-spinner {
    width: 16px;
    height: 16px;
    border-radius: 9999px;
    border: 2px solid rgba(255, 255, 255, 0.35);
    border-top-color: #ffffff;
    animation: insBdSpin 0.7s linear infinite;
    display: none;
  }

  .ins-bd-submit.is-loading .ins-bd-spinner {
    display: inline-block;
  }

  @keyframes insBdSpin {
    to {
      transform: rotate(360deg);
    }
  }

  .ins-bd-feedback {
    display: none;
    border-radius: 14px;
    padding: 12px 14px;
    font-size: 13.5px;
    font-weight: 500;
    line-height: 1.45;
  }

  .ins-bd-feedback.is-success {
    display: block;
    background-color: #e8fbf5;
    border: 1px solid rgba(24, 203, 150, 0.45);
    color: #0b6e50;
  }

  .ins-bd-feedback.is-error {
    display: block;
    background-color: #fef2f2;
    border: 1px solid #fecaca;
    color: #b91c1c;
  }

  .ins-bd-note {
    margin: 0;
    text-align: center;
    font-size: 11.5px;
    line-height: 1.45;
    color: #6b7589;
  }

  /* ===== Right Sidebar (Exact Indisell /contact 2 stacked cards) ===== */
  .ins-bd-aside {
    display: grid;
    align-content: start;
    gap: 16px;
  }

  .ins-bd-side-card {
    border-radius: 22px;
    border: 1px solid #e6e3d9;
    background-color: #ffffff;
    padding: 20px;
  }

  .ins-bd-side-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    line-height: 1.3;
    color: #6b7589;
  }

  .ins-bd-steps {
    margin: 12px 0 0;
    padding: 0;
    list-style: none;
    display: grid;
    gap: 12px;
    font-size: 14.5px;
    font-weight: 400;
    line-height: 1.5;
    color: #344054;
  }

  .ins-bd-steps li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .ins-bd-steps b {
    font-weight: 700;
    color: var(--primary-color, #2b439b);
    flex: none;
  }

  .ins-bd-direct-links {
    margin-top: 8px;
    display: grid;
    gap: 6px;
  }

  .ins-bd-direct-link {
    display: inline-block;
    font-size: 14.5px;
    font-weight: 600;
    line-height: 1.45;
    color: var(--primary-color, #2b439b);
    text-decoration: none;
    word-break: break-word;
  }

  .ins-bd-direct-link:hover {
    color: var(--primary-hover, #21347a);
    text-decoration: underline;
    text-underline-offset: 3px;
  }

  .ins-bd-direct-note {
    margin: 6px 0 0;
    font-size: 12.5px;
    line-height: 1.5;
    color: #667085;
  }

  .ins-bd-wa-btn {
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

  .ins-bd-wa-btn:hover {
    background-color: #d6f7ec;
    border-color: var(--secondary-color, #18cb96);
    color: #0b6e50;
  }

  .email-num{
    font-size: 15px;
    gap: 10px;
    font-weight: 500;
    line-height: normal;
  }
</style>

<main class="ins-bd-main">
  <div class="ins-bd-grid-lines" aria-hidden="true"></div>

  <section class="ins-bd-section">
    <div class="ins-bd-container">
      <!-- Hero Section -->
      <div class="ins-bd-hero">
        <div class="ins-bd-eyebrow-wrap">
          <span class="ins-bd-eyebrow">
            <span class="ins-bd-eyebrow-dot" aria-hidden="true"></span>
            <?php echo t('bookdemo.eyebrow'); ?>
          </span>
        </div>

        <h1 class="ins-bd-title">
          <?php echo t_html('bookdemo.title'); ?>
        </h1>

        <p class="ins-bd-subtitle">
          <?php echo t('bookdemo.subtitle'); ?>
        </p>
      </div>

      <!-- 2-Column Demo Booking Form + Info Layout -->
      <div class="ins-bd-layout">
        <!-- Left Form Card -->
        <form id="bookFreeDemoForm" class="ins-bd-form-card" novalidate>
          <div class="ins-bd-row-2">
            <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_name"><?php echo t('bookdemo.f.name'); ?></label>
              <input
                id="bd_name"
                name="name"
                type="text"
                class="ins-bd-input"
                placeholder="Aarav Shah"
                autocomplete="name"
                required
              >
            </div>

            <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_company"><?php echo t('bookdemo.f.company'); ?></label>
              <input
                id="bd_company"
                name="company"
                type="text"
                class="ins-bd-input"
                placeholder="Shah Insurance Advisors"
                autocomplete="organization"
                required
              >
            </div>
          </div>

          <div class="ins-bd-row-2">
            <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_email"><?php echo t('bookdemo.f.email'); ?></label>
              <input
                id="bd_email"
                name="email"
                type="email"
                class="ins-bd-input"
                placeholder="you@youragency.com"
                autocomplete="email"
                required
              >
            </div>

            <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_mobile"><?php echo t('bookdemo.f.mobile'); ?></label>
              <input
                id="bd_mobile"
                name="mobile"
                type="tel"
                class="ins-bd-input"
                placeholder="+91 98765 43210"
                autocomplete="tel"
                required
              >
            </div>
          </div>

          <div class="ins-bd-row-2">
            <!-- <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_city">City *</label>
              <input
                id="bd_city"
                name="city"
                type="text"
                class="ins-bd-input"
                placeholder="Surat"
                autocomplete="address-level2"
                required
              >
            </div> -->

            <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_business_type"><?php echo t('bookdemo.f.type'); ?></label>
              <select
                id="bd_business_type"
                name="business_type"
                class="ins-bd-select is-placeholder"
                required
              >
                <option value="" disabled selected><?php echo t('bookdemo.f.type_ph'); ?></option>
                <option value="Independent Insurance Advisor"><?php echo t('bookdemo.f.type1'); ?></option>
                <option value="Multi-Agent Insurance Agency"><?php echo t('bookdemo.f.type2'); ?></option>
                <option value="IMF (Insurance Marketing Firm)"><?php echo t('bookdemo.f.type3'); ?></option>
                <option value="Insurance Broking Firm"><?php echo t('bookdemo.f.type4'); ?></option>
                <option value="Life, Health & Motor Specialist"><?php echo t('bookdemo.f.type5'); ?></option>
                <option value="Insurance, Investment & Loan Advisory"><?php echo t('bookdemo.f.type6'); ?></option>
              </select>
            </div>
             <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_date"><?php echo t('bookdemo.f.date'); ?></label>
              <input
                id="bd_date"
                name="preferred_date"
                type="date"
                class="ins-bd-input"
                min="<?php echo date('Y-m-d'); ?>"
              >
            </div>
          </div>

          <div class="ins-bd-row-2">
            <!-- <div class="ins-bd-field">
              <label class="ins-bd-label" for="bd_team_size">Number of agents / employees *</label>
              <select
                id="bd_team_size"
                name="team_size"
                class="ins-bd-select is-placeholder"
                required
              >
                <option value="" disabled selected>Select team size…</option>
                <option value="1 User (Solo Advisor)">Just me (1 user)</option>
                <option value="2-5 Agents / Staff">2–5 agents / employees</option>
                <option value="6-15 Agents / Staff">6–15 agents / employees</option>
                <option value="16-50 Agents / Staff">16–50 agents / employees</option>
                <option value="50+ Enterprise Team">50+ enterprise team</option>
              </select>
            </div> -->

           
          </div>

          <div class="ins-bd-field">
            <label class="ins-bd-label" for="bd_message"><?php echo t('bookdemo.f.message'); ?></label>
            <textarea
              id="bd_message"
              name="message"
              class="ins-bd-textarea"
              rows="3"
              placeholder="<?php echo t('bookdemo.f.message_ph'); ?>"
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
            id="bd_hp"
            value=""
          >

          <div id="bookDemoFeedback" class="ins-bd-feedback" role="alert" aria-live="polite"></div>

          <button type="submit" id="bookDemoSubmitBtn" class="ins-bd-submit">
            <span class="ins-bd-spinner" aria-hidden="true"></span>
            <span class="ins-bd-submit-label"><?php echo t('bookdemo.f.submit'); ?></span>
            <svg class="ins-bd-submit-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14M13 6l6 6-6 6"></path>
            </svg>
          </button>

          <p class="ins-bd-note">
            <?php echo t('bookdemo.f.note'); ?>
          </p>
        </form>

        <!-- Right Sidebar -->
        <aside class="ins-bd-aside">
          <div class="ins-bd-side-card">
            <div class="ins-bd-side-title"><?php echo t('bookdemo.next.title'); ?></div>
            <ol class="ins-bd-steps">
              <li>
                <b>1.</b>
                <span><?php echo t('bookdemo.next.s1'); ?></span>
              </li>
              <li>
                <b>2.</b>
                <span><?php echo t('bookdemo.next.s2'); ?></span>
              </li>
              <li>
                <b>3.</b>
                <span><?php echo t('bookdemo.next.s3'); ?></span>
              </li>
              <li>
                <b>4.</b>
                <span><?php echo t('bookdemo.next.s4'); ?></span>
              </li>
            </ol>
          </div>

          <div class="ins-bd-side-card">
            <div class="ins-bd-side-title"><?php echo t('bookdemo.direct.title'); ?></div>

            <div class="ins-bd-direct-links">
              <!-- <?php foreach ($emails as $email): ?>
                <a href="mailto:<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" class="ins-bd-direct-link">
                  <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>
                </a>
              <?php endforeach; ?> -->
              <div class="email-num">
                <a href="mailto:contact@insuraa.in"> contact@insuraa.in</a> <br>
               <a href="tel:+917016268071">+91 7016268071</a>
              </div>

              <!-- <?php foreach ($mobiles as $mobile):
                $tel_href = preg_replace('/[^\d+]/', '', $mobile);
                ?>
                <a href="tel:<?php echo htmlspecialchars($tel_href, ENT_QUOTES, 'UTF-8'); ?>" class="ins-bd-direct-link">
                  <?php echo htmlspecialchars($mobile, ENT_QUOTES, 'UTF-8'); ?>
                </a>
              <?php endforeach; ?> -->
            </div>

            <p class="ins-bd-direct-note">
              <?php echo t('bookdemo.direct.note'); ?>
            </p>

            <!-- <?php if (!empty($wa_url)): ?>
              <a href="<?php echo htmlspecialchars($wa_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="ins-bd-wa-btn">
                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                <span>Chat on WhatsApp</span>
              </a>
            <?php endif; ?> -->
          </div>
        </aside>
      </div>
    </div>
  </section>
</main>

<script>
  (function () {
    var form = document.getElementById('bookFreeDemoForm');
    if (!form) return;

    var submitBtn = document.getElementById('bookDemoSubmitBtn');
    var submitLabel = submitBtn ? submitBtn.querySelector('.ins-bd-submit-label') : null;
    var submitArrow = submitBtn ? submitBtn.querySelector('.ins-bd-submit-arrow') : null;
    var feedbackEl = document.getElementById('bookDemoFeedback');
    var businessTypeEl = document.getElementById('bd_business_type');
    var teamSizeEl = document.getElementById('bd_team_size');
    var dateEl = document.getElementById('bd_date');
    var isSubmitting = false;

    function syncSelectPlaceholder(el) {
      if (!el) return;
      el.classList.toggle('is-placeholder', !el.value);
    }

    if (businessTypeEl) {
      businessTypeEl.addEventListener('change', function () { syncSelectPlaceholder(businessTypeEl); });
    }
    if (teamSizeEl) {
      teamSizeEl.addEventListener('change', function () { syncSelectPlaceholder(teamSizeEl); });
    }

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
        feedbackEl.className = 'ins-bd-feedback ' + (type === 'success' ? 'is-success' : 'is-error');
        feedbackEl.textContent = message;
      }
    }

    function clearFeedback() {
      if (feedbackEl) {
        feedbackEl.className = 'ins-bd-feedback';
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
        if (submitLabel) submitLabel.textContent = <?php echo json_encode(t_raw('bookdemo.f.submitting'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        if (submitArrow) submitArrow.style.display = 'none';
      } else {
        submitBtn.classList.remove('is-loading');
        if (submitLabel) submitLabel.textContent = <?php echo json_encode(t_raw('bookdemo.f.submit'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        if (submitArrow) submitArrow.style.display = '';
      }
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (isSubmitting) return;

      clearFeedback();

      var hp = document.getElementById('bd_hp');
      if (hp && hp.value.trim() !== '') {
        return;
      }

      var nameEl = document.getElementById('bd_name');
      var companyEl = document.getElementById('bd_company');
      var emailEl = document.getElementById('bd_email');
      var mobileEl = document.getElementById('bd_mobile');
      var cityEl = document.getElementById('bd_city');
      var messageEl = document.getElementById('bd_message');

      var name = nameEl ? nameEl.value.trim() : '';
      var company = companyEl ? companyEl.value.trim() : '';
      var email = emailEl ? emailEl.value.trim() : '';
      var mobile = mobileEl ? mobileEl.value.trim() : '';
      var city = cityEl ? cityEl.value.trim() : '';
      var businessType = businessTypeEl ? businessTypeEl.value.trim() : '';
      var teamSize = teamSizeEl ? teamSizeEl.value.trim() : '';
      var preferredDate = dateEl ? dateEl.value.trim() : '';
      var rawMessage = messageEl ? messageEl.value.trim() : '';

      var emailValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
      var mobileDigits = mobile.replace(/\D+/g, '');

      if (!name) {
        nameEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.name'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        nameEl.focus();
        return;
      }
      if (!company) {
        companyEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.company'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        companyEl.focus();
        return;
      }
      if (!email || !emailValid) {
        emailEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.email'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        emailEl.focus();
        return;
      }
      if (!mobile || mobileDigits.length < 10) {
        mobileEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.mobile'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        mobileEl.focus();
        return;
      }
      if (cityEl && !city) {
        cityEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.city'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        cityEl.focus();
        return;
      }
      if (businessTypeEl && !businessType) {
        businessTypeEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.type'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        businessTypeEl.focus();
        return;
      }
      if (teamSizeEl && !teamSize) {
        teamSizeEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.team'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        teamSizeEl.focus();
        return;
      }
      if (preferredDate) {
        var todayIso = new Date().toISOString().split('T')[0];
        if (preferredDate < todayIso) {
          dateEl.classList.add('is-invalid');
          notifyUser(<?php echo json_encode(t_raw('bookdemo.v.date'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
          dateEl.focus();
          return;
        }
      }
      if (!rawMessage) {
        messageEl.classList.add('is-invalid');
        notifyUser(<?php echo json_encode(t_raw('bookdemo.v.message'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'error');
        messageEl.focus();
        return;
      }

      var waLines = [
        <?php echo json_encode(t_raw('bookdemo.wa.hello'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        '',
        <?php echo json_encode(t_raw('bookdemo.wa.intro'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
        '',
        <?php echo json_encode(t_raw('bookdemo.wa.name'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + name,
        <?php echo json_encode(t_raw('bookdemo.wa.mobile'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + mobile,
        <?php echo json_encode(t_raw('bookdemo.wa.email'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + email,
        <?php echo json_encode(t_raw('bookdemo.wa.company'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + company
      ];
      if (city) {
        waLines.push(<?php echo json_encode(t_raw('bookdemo.wa.city'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + city);
      }
      if (businessType) {
        waLines.push(<?php echo json_encode(t_raw('bookdemo.wa.type'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + businessType);
      }
      if (teamSize) {
        waLines.push(<?php echo json_encode(t_raw('bookdemo.wa.team'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + teamSize);
      }
      if (preferredDate) {
        waLines.push(<?php echo json_encode(t_raw('bookdemo.wa.date'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + preferredDate);
      }
      waLines.push(
        <?php echo json_encode(t_raw('bookdemo.wa.details'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?> + ': ' + rawMessage,
        '',
        <?php echo json_encode(t_raw('bookdemo.wa.close'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
      );

      var waNumber = '917016268071';
      var waUrl = 'https://wa.me/' + waNumber + '?text=' + encodeURIComponent(waLines.join('\n'));

      var detailsLines = [
        'Source: Book Free Demo Page',
        'Email: ' + email
      ];
      if (businessType) {
        detailsLines.push('Business Type: ' + businessType);
      }
      if (teamSize) {
        detailsLines.push('Team Size: ' + teamSize);
      }
      if (preferredDate) {
        detailsLines.push('Preferred Demo Date: ' + preferredDate);
      }
      detailsLines.push('', rawMessage);
      var composedMessage = detailsLines.join('\n');

      var postData = {
        name: name,
        email: email,
        mobile: mobile,
        company: company,
        city: city,
        business_type: businessType,
        team_size: teamSize,
        preferred_date: preferredDate,
        message: composedMessage
      };

      setLoading(true);

      var waWin = window.open(waUrl, '_blank', 'noopener,noreferrer');
      if (!waWin || waWin.closed || typeof waWin.closed === 'undefined') {
        window.location.href = waUrl;
      }

      form.reset();
      syncSelectPlaceholder(businessTypeEl);
      syncSelectPlaceholder(teamSizeEl);
      notifyUser(<?php echo json_encode(t_raw('bookdemo.v.redirect'), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>, 'success');

      var ajaxFn = (window.jQuery && window.jQuery.ajax) ? window.jQuery.ajax : null;
      if (ajaxFn) {
        ajaxFn({
          url: 'https://crm.insuraa.in/add-demo-lead',
          type: 'POST',
          dataType: 'json',
          data: postData,
          complete: function () {
            setLoading(false);
          }
        });
      } else if (typeof window.fetch === 'function') {
        fetch('https://crm.insuraa.in/add-demo-lead', {
          method: 'POST',
          keepalive: true,
          headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
          body: new URLSearchParams(postData).toString()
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
