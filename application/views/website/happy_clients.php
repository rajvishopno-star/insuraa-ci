<main class="happy-clients-page">
  <style>
    .happy-clients-page {
      font-family: var(--font-sans);
      background: #fff;
      color: #1f2937;
      overflow-x: hidden;
      position: relative;
    }

    /* Ambient glow */
    .hc-bg-glow-left {
      position: absolute;
      top: -120px;
      left: -120px;
      width: 480px;
      height: 480px;
      background: radial-gradient(circle, rgba(167, 243, 208, .45) 0%, rgba(255, 255, 255, 0) 70%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
    }

    .hc-bg-glow-right {
      position: absolute;
      top: -60px;
      right: -80px;
      width: 650px;
      height: 650px;
      background: radial-gradient(circle, rgba(186, 230, 253, .5) 0%, rgba(209, 250, 229, .35) 45%, rgba(255, 255, 255, 0) 70%);
      border-radius: 50%;
      pointer-events: none;
      z-index: 0;
    }

    .hc-dot-matrix {
      position: absolute;
      top: 40px;
      right: 40px;
      display: grid;
      grid-template-columns: repeat(5, 6px);
      gap: 12px;
      opacity: .35;
      pointer-events: none;
      z-index: 0;
    }

    .hc-dot-matrix span {
      width: 6px;
      height: 6px;
      background: var(--secondary-color, #18cb96);
      border-radius: 50%;
    }

    /* HERO */
    .hc-hero-section {
      position: relative;
      padding: 130px 0 0;
      z-index: 1;
    }

    .hc-hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      color: var(--primary-color, #2b439b);
      font-weight: 700;
      font-size: 13px;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      margin-bottom: 18px;
    }

    .hc-hero-badge-dash {
      display: inline-block;
      width: 24px;
      height: 2.5px;
      background: var(--secondary-color, #18cb96);
      border-radius: 2px;
    }

    .hc-hero-title {
      font-size: 52px;
      font-weight: 800;
      line-height: 1.12;
      color: var(--primary-color, #2b439b);
      margin-bottom: 20px;
      letter-spacing: -1px;
    }

    .hc-hero-title-green {
      color: var(--secondary-text, #0f8f69);
      display: block;
    }

    .hc-hero-subtitle {
      font-size: 16px;
      color: #6b7280;
      line-height: 1.65;
      margin-bottom: 36px;
      max-width: 520px;
    }

    .hc-hero-cta-group {
      display: flex;
      align-items: center;
      gap: 14px;
      flex-wrap: wrap;
    }

    .hc-btn-visit-website {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      border: 1.5px solid #0284c7;
      background: #fff;
      color: #0284c7 !important;
      padding: 6px 10px;
      border-radius: 5px;
      font-size: 13.5px;
      font-weight: 600;
      text-decoration: none !important;
      transition: all .25s ease;
      box-shadow: 0 3px 12px rgba(2, 132, 199, .08);
    }

    .hc-btn-visit-website:hover {
      background: #0284c7;
      color: #fff !important;
      transform: translateY(-2px);
    }

    .hc-btn-hero-store {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      background: #000;
      color: #fff !important;
      padding: 9px 20px;
      border-radius: 5px;
      text-decoration: none !important;
      transition: all .25s ease;
      box-shadow: 0 3px 12px rgba(0, 0, 0, .12);
    }

    .hc-btn-hero-store:hover {
      background: #1f2937;
      transform: translateY(-2px);
      color: #fff !important;
    }

    .hc-btn-hero-store svg {
      width: 18px;
      height: 18px;
      flex-shrink: 0;
    }

    .hc-btn-store-col {
      display: flex;
      flex-direction: column;
      line-height: 1.1;
      text-align: left;
    }

    .hc-btn-store-sub {
      font-size: 7.5px;
      text-transform: uppercase;
      opacity: .85;
      letter-spacing: .3px;
      white-space: nowrap;
    }

    .hc-btn-store-main {
      font-size: 12px;
      font-weight: 700;
      letter-spacing: -.2px;
      white-space: nowrap;
    }

    .hc-hero-visual-wrapper {
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px 0;
      min-height: 450px;
    }

    .hc-handwritten-box {
      position: absolute;
      top: 5px;
      right: 40px;
      z-index: 10;
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      pointer-events: none;
    }

    .hc-handwritten-text {
      font-family: var(--font-sans);
      font-size: 20px;
      font-weight: 700;
      font-style: italic;
      color: #0284c7;
      transform: rotate(-6deg);
      white-space: nowrap;
    }

    .hc-handwritten-arrow {
      width: 60px;
      height: 40px;
      margin-right: 35px;
      margin-top: -6px;
    }

    .hc-phone-screen {
      width: 100%;
      height: 100%;
      overflow: hidden;
      box-sizing: border-box;
    }

    /* ============ CLIENTS SECTION ============ */
    .hc-clients-section {
      position: relative;
      padding: 70px 0 90px;
      z-index: 1;
    }

    .hc-sec-header {
      text-align: center;
      max-width: 720px;
      margin: 0 auto 56px;
    }

    .hc-sec-badge-wrapper {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 12px;
    }

    .hc-sec-badge-dash {
      width: 24px;
      height: 2px;
      background: var(--secondary-color, #18cb96);
      display: inline-block;
      border-radius: 2px;
    }

    .hc-sec-badge-text {
      color: var(--primary-color, #2b439b);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
    }

    .hc-sec-title {
      font-size: 40px;
      font-weight: 800;
      color: var(--primary-color, #2b439b);
      margin-bottom: 12px;
      letter-spacing: -.6px;
    }

    .hc-sec-subtitle {
      font-size: 15px;
      color: #6b7280;
      line-height: 1.6;
      margin: 0;
    }

    .hc-cards-grid {
      --bs-gutter-x: 1.75rem;
      --bs-gutter-y: 1.75rem;
    }

    /* ---- Card ---- */
    .hc-card {
      --accent: #10b981;
      --accent-2: #34d399;
      --accent-soft: #ecfdf5;
      position: relative;
      height: 100%;
      display: flex;
      flex-direction: column;
      background: #fff;
      border-radius: 22px;
      overflow: hidden;
      border: 1px solid #e8edf3;
      box-shadow: 0 1px 2px rgba(15, 32, 80, .04), 0 8px 24px rgba(15, 32, 80, .05);
      transition: transform .35s cubic-bezier(.2, .8, .2, 1), box-shadow .35s ease, border-color .35s ease;
      opacity: 0;
      transform: translateY(24px);
    }

    .hc-card.hc-in {
      opacity: 1;
      transform: translateY(0);
      transition: opacity .6s ease var(--delay, 0s), transform .6s cubic-bezier(.2, .8, .2, 1) var(--delay, 0s), box-shadow .35s ease, border-color .35s ease;
    }

    .hc-card.hc-in:hover {
      transform: translateY(-8px);
      border-color: var(--accent);
      box-shadow: 0 22px 44px rgba(15, 32, 80, .12), 0 0 0 4px var(--accent-soft);
      transition-delay: 0s;
    }

    .hc-c-emerald {
      --accent: #10b981;
      --accent-2: #34d399;
      --accent-soft: #e7f9f1;
    }

    .hc-c-sky {
      --accent: #0284c7;
      --accent-2: #38bdf8;
      --accent-soft: #e6f4fc;
    }

    .hc-c-violet {
      --accent: #7c3aed;
      --accent-2: #a78bfa;
      --accent-soft: #f1ebfe;
    }

    .hc-c-amber {
      --accent: #f59e0b;
      --accent-2: #fbbf24;
      --accent-soft: #fff6e0;
    }

    .hc-c-rose {
      --accent: #e11d48;
      --accent-2: #fb7185;
      --accent-soft: #ffeaee;
    }

    .hc-c-teal {
      --accent: #0d9488;
      --accent-2: #2dd4bf;
      --accent-soft: #e2f7f4;
    }

    /* top accent bar */
    .hc-card::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--accent), var(--accent-2));
      z-index: 3;
    }

    /* logo stage */
    .hc-card-top {
      position: relative;
      padding: 34px 22px 26px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(160deg, var(--accent-soft) 0%, #fff 85%);
    }

    .hc-card-top::after {
      content: "";
      position: absolute;
      right: -40px;
      top: -40px;
      width: 130px;
      height: 130px;
      border-radius: 50%;
      background: radial-gradient(circle, var(--accent-2) 0%, rgba(255, 255, 255, 0) 70%);
      opacity: .22;
      pointer-events: none;
    }

    .hc-card-no {
      position: absolute;
      top: 16px;
      left: 18px;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--accent);
      background: #fff;
      border: 1px solid var(--accent-soft);
      padding: 3px 10px;
      border-radius: 50px;
    }

    .hc-logo-tile {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 180px;
      height: 100px;
      background: #fff;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 12px 18px;
      box-shadow: 0 8px 22px rgba(15, 32, 80, .09);
      border: 1px solid #f0f3f8;
      transition: transform .3s ease, box-shadow .3s ease;
    }

    .hc-card:hover .hc-logo-tile {
      transform: scale(1.04);
      box-shadow: 0 12px 28px rgba(15, 32, 80, .14);
    }

    .hc-logo-tile img {
      max-width: 100%;
      max-height: 100%;
      width: auto;
      height: auto;
      object-fit: contain;
    }

    .hc-logo-fallback {
      font-weight: 800;
      font-size: 20px;
      color: var(--accent);
    }

    /* body */
    .hc-card-body {
      padding: 20px 24px 6px;
      flex-grow: 1;
    }

    .hc-card-title {
      font-size: 17px;
      font-weight: 700;
      color: #0f2050;
      margin: 0 0 8px;
      letter-spacing: -.2px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .hc-card-title::before {
      content: "";
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--accent);
      flex-shrink: 0;
      box-shadow: 0 0 0 4px var(--accent-soft);
    }

    .hc-quote-text {
      font-size: 13px;
      color: #6b7280;
      line-height: 1.7;
      margin: 0;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      min-height: calc(13px * 1.7 * 3);
    }

    /* footer actions */
    .hc-card-foot {
      padding: 16px 24px 22px;
    }

    .hc-card-divider {
      height: 1px;
      background: linear-gradient(90deg, var(--accent-soft), #e8edf3, var(--accent-soft));
      margin-bottom: 16px;
    }

    .hc-card-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .hc-btn-card-store {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      flex: 1;
      background: #0b1220;
      color: #fff !important;
      padding: 9px 10px;
      border-radius: 5px;
      text-decoration: none !important;
      transition: all .25s ease;
    }

    .hc-btn-card-store:hover {
      background: var(--accent);
      color: #fff !important;
      transform: translateY(-2px);
      box-shadow: 0 8px 16px rgba(15, 32, 80, .18);
    }

    .hc-btn-card-store svg {
      width: 17px;
      height: 17px;
      flex-shrink: 0;
    }

    .hc-card-store-txt {
      display: flex;
      flex-direction: column;
      line-height: 1;
      text-align: left;
      gap: 3px;
    }

    .hc-card-store-sub {
      font-size: 6.5px;
      text-transform: uppercase;
      opacity: .8;
      letter-spacing: .3px;
      white-space: nowrap;
    }

    .hc-card-store-main {
      font-size: 11.5px;
      font-weight: 700;
      white-space: nowrap;
    }

    .hc-card-visit {
      display: inline-flex;
      align-items: center;
      justify-content: space-between;
      width: 100%;
      margin-top: 12px;
      padding: 10px 14px;
      border-radius: 12px;
      background: var(--accent-soft);
      color: var(--accent) !important;
      font-size: 13px;
      font-weight: 600;
      text-decoration: none !important;
      transition: all .25s ease;
    }

    .hc-card-visit svg {
      width: 16px;
      height: 16px;
      transition: transform .25s ease;
    }

    .hc-card-visit:hover {
      background: var(--accent);
      color: #fff !important;
    }

    .hc-card-visit:hover svg {
      transform: translateX(4px);
    }

    /* Footer accent */
    .hc-bottom-accent {
      margin-top: 64px;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
    }

    .hc-bottom-line {
      width: 36px;
      height: 2px;
      background: var(--secondary-color, #18cb96);
      display: inline-block;
      border-radius: 2px;
    }

    .hc-bottom-text {
      font-size: 14px;
      font-weight: 700;
      color: var(--primary-color, #2b439b);
      letter-spacing: .5px;
    }

    @media (prefers-reduced-motion: reduce) {
      .hc-card {
        opacity: 1;
        transform: none;
        transition: none;
      }
    }

    @media (max-width: 1199px) {
      .hc-hero-title {
        font-size: 44px;
      }
    }

    @media (max-width: 991px) {
      .hc-hero-title {
        font-size: 38px;
      }

      .hc-hero-visual-wrapper {
        margin-top: 30px;
        min-height: auto;
      }

      .hc-sec-title {
        font-size: 32px;
      }

      .hc-handwritten-box {
        display: none;
      }
    }

    @media (max-width: 767px) {
      .hc-hero-title {
        font-size: 32px;
      }

      .hc-hero-cta-group {
        flex-direction: column;
        align-items: stretch;
      }

      .hc-btn-visit-website,
      .hc-btn-hero-store {
        justify-content: center;
        width: 100%;
      }

      .hc-sec-title {
        font-size: 28px;
      }
    }
  </style>

  <!-- Ambient glow -->
  <div class="hc-bg-glow-left"></div>
  <div class="hc-bg-glow-right"></div>
  <div class="hc-dot-matrix">
    <?php for ($d = 0; $d < 20; $d++): ?><span></span><?php endfor; ?>
  </div>

  <!-- SECTION 1: HERO -->
  <section class="hc-hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="hc-hero-badge"><span class="hc-hero-badge-dash"></span>TRUSTED BY BUSINESSES</div>

          <h1 class="hc-hero-title">
            Our Happy Clients
            <span class="hc-hero-title-green">Using Insuraa</span>
          </h1>

          <p class="hc-hero-subtitle">
            Trusted by businesses and individuals across various industries, our clients love the simplicity, security
            and value Insuraa provides.
          </p>

          <div class="hc-hero-cta-group">
            <a href="#" class="hc-btn-visit-website">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="12" cy="12" r="10" />
                <line x1="2" y1="12" x2="22" y2="12" />
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
              </svg>
              Visit Website &rarr;
            </a>
            <a href="#" class="hc-btn-hero-store">
              <svg viewBox="0 0 512 512" fill="none">
                <path d="M325.3 234.3L104.6 13l280.8 161.2-60.1 60.1z" fill="#ea4335" />
                <path d="M47 38l.1 436.1 218.6-218.6L47 38z" fill="#4285f4" />
                <path d="M325.3 277.7l60.1 60.1L104.6 499l220.7-221.3z" fill="#34a853" />
                <path
                  d="M465 256c0 14.2-8 27-20.7 33.3l-58.9 33.8-60.1-67.1 60.1-67.1 58.9 33.8c12.7 6.3 20.7 19.1 20.7 33.3z"
                  fill="#fbbc04" />
              </svg>
              <div class="hc-btn-store-col"><span class="hc-btn-store-sub">GET IT ON</span><span
                  class="hc-btn-store-main">Google Play</span></div>
            </a>
            <a href="#" class="hc-btn-hero-store">
              <svg viewBox="0 0 384 512" fill="currentColor">
                <path
                  d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 66.8 30.4 125.1c17.5 33.2 43.1 70.3 75.3 69.3 27.6-1 39-17.7 73.1-17.7 33.6 0 43.6 17.7 72.6 17 31.9-.7 55.4-32.9 72.8-66.1 19.8-37.7 27.8-74.2 28.2-76.1-.7-.3-57.8-21.7-57.7-86.3zM250.7 89.2c16.2-20 27.7-47.7 24.3-76.2-24.3 1.2-53.6 16.6-70.5 36.6-14.8 17.2-28.2 45.4-24.5 73.3 27.2 2 54.5-13.7 70.7-33.7z" />
              </svg>
              <div class="hc-btn-store-col"><span class="hc-btn-store-sub">Download on the</span><span
                  class="hc-btn-store-main">App Store</span></div>
            </a>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hc-hero-visual-wrapper">
            <!-- <div class="hc-handwritten-box">
              <span class="hc-handwritten-text">Insurance Made Simple</span>
              <svg class="hc-handwritten-arrow" viewBox="0 0 60 40" fill="none">
                <path d="M 52,6 Q 22,10 12,32" stroke="#0284c7" stroke-width="2.2" stroke-linecap="round" fill="none" />
                <path d="M 6,24 L 12,33 L 20,27" stroke="#0284c7" stroke-width="2.2" stroke-linecap="round"
                  stroke-linejoin="round" fill="none" />
              </svg>
            </div> -->
            <div>
              <img src="<?php echo base_url('assets/images/happy-clients-hero.png'); ?>" alt="Insuraa App Screenshot"
                class="hc-phone-screen">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2: CLIENTS GRID (dynamic from home_sliders) -->
  <section class="hc-clients-section">
    <div class="container">
      <div class="hc-sec-header">
        <div class="hc-sec-badge-wrapper">
          <span class="hc-sec-badge-dash"></span>
          <span class="hc-sec-badge-text">OUR CLIENTS</span>
          <span class="hc-sec-badge-dash"></span>
        </div>
        <h2 class="hc-sec-title">Trusted Across Industries</h2>
        <p class="hc-sec-subtitle">
          From individuals to businesses, our clients rely on Insuraa for simple, secure and reliable insurance
          solutions.
        </p>
      </div>

      <?php
      $card_classes = ['hc-c-emerald', 'hc-c-sky', 'hc-c-violet', 'hc-c-amber', 'hc-c-rose', 'hc-c-teal'];
      $apple_svg = '<svg viewBox="0 0 384 512" fill="currentColor"><path d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 66.8 30.4 125.1c17.5 33.2 43.1 70.3 75.3 69.3 27.6-1 39-17.7 73.1-17.7 33.6 0 43.6 17.7 72.6 17 31.9-.7 55.4-32.9 72.8-66.1 19.8-37.7 27.8-74.2 28.2-76.1-.7-.3-57.8-21.7-57.7-86.3zM250.7 89.2c16.2-20 27.7-47.7 24.3-76.2-24.3 1.2-53.6 16.6-70.5 36.6-14.8 17.2-28.2 45.4-24.5 73.3 27.2 2 54.5-13.7 70.7-33.7z"/></svg>';
      $play_svg = '<svg viewBox="0 0 512 512" fill="none"><path d="M325.3 234.3L104.6 13l280.8 161.2-60.1 60.1z" fill="#ea4335"/><path d="M47 38l.1 436.1 218.6-218.6L47 38z" fill="#4285f4"/><path d="M325.3 277.7l60.1 60.1L104.6 499l220.7-221.3z" fill="#34a853"/><path d="M465 256c0 14.2-8 27-20.7 33.3l-58.9 33.8-60.1-67.1 60.1-67.1 58.9 33.8c12.7 6.3 20.7 19.1 20.7 33.3z" fill="#fbbc04"/></svg>';
      $arrow_svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';
      // Sort cards by sort_order (1 pehla), same hoy to navo record pehla
        if (!empty($clients)) {
            usort($clients, function ($a, $b) {
                $sa = (int)($a['sort_order'] ?? 0);
                $sb = (int)($b['sort_order'] ?? 0);

                if ($sa === $sb) {
                    return (int)($b['id'] ?? 0) <=> (int)($a['id'] ?? 0);
                }
                return $sa <=> $sb;
            });
        }
      ?>

      <div class="row hc-cards-grid">
        <?php if (!empty($clients)): ?>
          <?php foreach ($clients as $i => $client): ?>
            <?php
            $cls = $card_classes[$i % count($card_classes)];
            $title = htmlspecialchars($client['title'] ?? '');
            $desc = htmlspecialchars($client['description'] ?? '');
            $link = trim($client['link'] ?? '');
            $appstore = trim($client['appstore'] ?? '');
            $playstore = trim($client['playstore'] ?? '');
            $delay = number_format(($i % 3) * 0.12, 2);
            ?>
            <div class="col-lg-4 col-md-6">
              <article class="hc-card <?php echo $cls; ?>" style="--delay: <?php echo $delay; ?>s;">

                <!-- Logo stage (click = website) -->
                <div class="hc-card-top">
                  <span class="hc-card-no"><?php echo str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></span>
                  <a href="<?php echo $link !== '' ? htmlspecialchars($link) : 'javascript:void(0);'; ?>"
                    class="hc-logo-tile <?php echo $link === '' ? 'hc-no-link' : ''; ?>" data-name="Website"
                    title="<?php echo $title; ?>" <?php echo $link !== '' ? 'target="_blank" rel="noopener"' : ''; ?>>
                    <?php if (!empty($client['logo'])): ?>
                      <img src="<?php echo base_url($client['logo']); ?>" alt="<?php echo $title; ?>" loading="lazy">
                    <?php else: ?>
                      <span class="hc-logo-fallback"><?php echo $title; ?></span>
                    <?php endif; ?>
                  </a>
                </div>

                <!-- Title + description -->
                <div class="hc-card-body">
                  <?php if ($title !== ''): ?>
                    <h3 class="hc-card-title"><?php echo $title; ?></h3><?php endif; ?>
                  <p class="hc-quote-text" title="<?php echo $desc; ?>"><?php echo $desc; ?></p>
                </div>

                <!-- Actions -->
                <div class="hc-card-foot">
                  <div class="hc-card-divider"></div>
                  <div class="hc-card-actions">
                    <a href="<?php echo $playstore !== '' ? htmlspecialchars($playstore) : 'javascript:void(0);'; ?>"
                      class="hc-btn-card-store <?php echo $playstore === '' ? 'hc-no-link' : ''; ?>" data-name="Google Play"
                      <?php echo $playstore !== '' ? 'target="_blank" rel="noopener"' : ''; ?>>
                      <?php echo $play_svg; ?>
                      <div class="hc-card-store-txt">
                        <span class="hc-card-store-sub">GET IT ON</span>
                        <span class="hc-card-store-main">Google Play</span>
                      </div>
                    </a>

                    <a href="<?php echo $appstore !== '' ? htmlspecialchars($appstore) : 'javascript:void(0);'; ?>"
                      class="hc-btn-card-store <?php echo $appstore === '' ? 'hc-no-link' : ''; ?>" data-name="App Store"
                      <?php echo $appstore !== '' ? 'target="_blank" rel="noopener"' : ''; ?>>
                      <?php echo $apple_svg; ?>
                      <div class="hc-card-store-txt">
                        <span class="hc-card-store-sub">Download on the</span>
                        <span class="hc-card-store-main">App Store</span>
                      </div>
                    </a>
                  </div>

                  <!-- <a href="<?php echo $link !== '' ? htmlspecialchars($link) : 'javascript:void(0);'; ?>"
                     class="hc-card-visit <?php echo $link === '' ? 'hc-no-link' : ''; ?>"
                     data-name="Website"
                     <?php echo $link !== '' ? 'target="_blank" rel="noopener"' : ''; ?>>
                    <span>Visit Website</span><?php echo $arrow_svg; ?>
                  </a> -->
                </div>

              </article>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-12 text-center">
            <p>No clients found.</p>
          </div>
        <?php endif; ?>
      </div>

      <div class="hc-bottom-accent">
        <span class="hc-bottom-line"></span>
        <span class="hc-bottom-text">Together for a Safer Tomorrow</span>
        <span class="hc-bottom-line"></span>
      </div>
    </div>
  </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  /* Coming Soon popup for empty links */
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
        confirmButtonColor: '#10b981'
      });
    } else {
      alert(name + ' is coming soon. Stay tuned!');
    }
  });

  /* Smooth reveal on scroll */
  (function () {
    var cards = document.querySelectorAll('.hc-card');
    if (!('IntersectionObserver' in window)) {
      cards.forEach(function (c) { c.classList.add('hc-in'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('hc-in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    cards.forEach(function (c) { io.observe(c); });
  })();
</script>