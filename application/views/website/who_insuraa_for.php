<main>
  <style>
    .who-page {
      font-family: var(--font-sans);
      color: #1e293b;
      background: #ffffff;
      position: relative;
      overflow-x: hidden;
      padding: 130px 0 80px;
    }

    /* ----------------------------------------------------
       HEADER / INTRO SECTION
    ---------------------------------------------------- */
    .who-header {
      text-align: center;
      max-width: 820px;
      margin: 0 auto 50px;
    }

    .who-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      color: var(--primary-color, #2b439b);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      margin-bottom: 18px;
    }

    .who-eyebrow .eyebrow-line {
      display: inline-block;
      width: 32px;
      height: 1.5px;
      background: var(--secondary-color, #18cb96);
    }

    .who-title {
      font-size: 50px;
      line-height: 1.18;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 20px;
      letter-spacing: -0.5px;
    }

    .who-title .title-green {
      color: var(--primary-color, #2b439b);
    }

    .who-subtitle {
      font-size: 16px;
      line-height: 1.7;
      color: #64748b;
      max-width: 680px;
      margin: 0 auto;
    }

    /* ----------------------------------------------------
       CARDS GRID (3x2)
    ---------------------------------------------------- */
    .who-cards-sec {
      position: relative;
      z-index: 2;
    }

    .who-card {
      border-radius: 20px;
      padding: 26px 22px 22px 26px;
      height: 100%;
      display: flex;
      align-items: stretch;
      justify-content: space-between;
      gap: 14px;
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      position: relative;
      overflow: hidden;
      box-shadow: 0 4px 18px rgba(15, 23, 42, 0.02);
    }

    .who-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 16px 32px rgba(15, 23, 42, 0.07);
    }

    .who-card-left {
      display: flex;
      flex-direction: column;
      flex: 1;
      min-width: 0;
      z-index: 2;
    }

    .who-card-icon {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #ffffff;
      font-size: 17px;
      margin-bottom: 18px;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease;
    }

    .who-card:hover .who-card-icon {
      transform: scale(1.08);
    }

    .who-card-title {
      font-size: 19px;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.3;
      margin-bottom: 10px;
    }

    .who-card-desc {
      font-size: 13.5px;
      line-height: 1.6;
      color: #64748b;
      margin-bottom: 0;
    }

    .who-card-right {
      flex-shrink: 0;
      width: 122px;
      display: flex;
      align-items: flex-end;
      justify-content: center;
      position: relative;
    }

    .who-card-img {
      max-width: 100%;
      height: auto;
      object-fit: contain;
      transition: transform 0.35s ease;
    }

    .who-card:hover .who-card-img {
      transform: scale(1.04);
    }

    /* Card Variant Styles */
    /* 1. Insurance Agency Owners (Blue) */
    .card-owner {
      background: linear-gradient(135deg, #f0f7ff 0%, #ffffff 100%);
      border: 1px solid #dbeafe;
    }
    .icon-owner {
      background: #2563eb;
    }

    /* 2. Insurance Agents (Green) */
    .card-agents {
      background: linear-gradient(135deg, #f0fdf9 0%, #ffffff 100%);
      border: 1px solid #d1fae5;
    }
    .icon-agents {
      background: #10b981;
    }

    /* 3. Sub-Agent Networks (Purple) */
    .card-networks {
      background: linear-gradient(135deg, #faf5ff 0%, #ffffff 100%);
      border: 1px solid #ede9fe;
    }
    .icon-networks {
      background: #8b5cf6;
    }

    /* 4. Insurance Advisors (Amber) */
    .card-advisors {
      background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);
      border: 1px solid #fef3c7;
    }
    .icon-advisors {
      background: #f59e0b;
    }

    /* 5. Wealth Management Teams (Teal) */
    .card-wealth {
      background: linear-gradient(135deg, #f0fdfa 0%, #ffffff 100%);
      border: 1px solid #ccfbf1;
    }
    .icon-wealth {
      background: #0d9488;
    }

    /* 6. Growing Agencies (Rose) */
    .card-growing {
      background: linear-gradient(135deg, #fff1f2 0%, #ffffff 100%);
      border: 1px solid #ffe4e6;
    }
    .icon-growing {
      background: #f43f5e;
    }

    /* ----------------------------------------------------
       BOTTOM ACTION BUTTON
    ---------------------------------------------------- */
    .who-action-wrap {
      text-align: center;
      margin-top: 50px;
      position: relative;
      z-index: 2;
    }

    .who-action-inner {
      display: inline-flex;
      align-items: center;
      gap: 18px;
    }

    .who-action-line {
      display: inline-block;
      width: 44px;
      height: 1.5px;
      background: var(--secondary-color, #18cb96);
    }

    .who-explore-btn {
      background: #ffffff;
      color: var(--primary-color, #2b439b) !important;
      border: 1.5px solid var(--primary-color, #2b439b);
      border-radius: 50px;
      padding: 10px 30px;
      font-size: 15px;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      text-decoration: none;
      box-shadow: 0 4px 15px var(--primary-soft, rgba(43, 67, 155, 0.08));
    }

    .who-explore-btn:hover {
      background: var(--primary-color, #2b439b);
      color: #ffffff !important;
      transform: translateY(-2px);
      box-shadow: 0 8px 24px var(--primary-soft, rgba(43, 67, 155, 0.25));
    }

    /* ----------------------------------------------------
       DECORATIVE BOTTOM ELEMENTS (DOTS & WAVES)
    ---------------------------------------------------- */
    .who-dots-accent {
      position: absolute;
      bottom: 60px;
      left: 35px;
      z-index: 1;
      opacity: 0.6;
      pointer-events: none;
    }

    .who-bottom-waves {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      line-height: 0;
      pointer-events: none;
      z-index: 0;
    }

    /* ----------------------------------------------------
       RESPONSIVE BREAKPOINTS
    ---------------------------------------------------- */
    @media (max-width: 1024px) {
        .who-card-right {
            display: none;
        }
    }
    @media (max-width: 991px) {
      .who-page {
        padding: 110px 0 60px;
      }
      .who-title {
        font-size: 38px;
      }
      .who-card {
        padding: 24px 20px;
      }
      .who-card-title {
        font-size: 18px;
      }
    }

    @media (max-width: 767px) {
      .who-card-right {
        width: 100px;
      }
    }

    @media (max-width: 575px) {
      .who-title {
        font-size: 30px;
      }
      .who-subtitle {
        font-size: 15px;
      }
      .who-card {
        flex-direction: column-reverse;
        align-items: center;
        text-align: center;
        padding: 24px 20px;
      }
      .who-card-icon {
        margin: 0 auto 16px;
      }
      .who-card-right {
        width: 110px;
        margin-bottom: 12px;
      }
      .who-action-line {
        width: 24px;
      }
      .who-explore-btn {
        padding: 9px 22px;
        font-size: 14px;
      }
      .who-dots-accent {
        display: none;
      }
    }
  </style>

  <div class="who-page">

    <!-- HEADER / INTRO -->
    <div class="container">
      <div class="who-header">
        <div class="who-eyebrow">
          <span class="eyebrow-line"></span>
          <span>WHO IS INSURAA FOR?</span>
          <span class="eyebrow-line"></span>
        </div>

        <h1 class="who-title">
          Built for Modern<br>
          <span class="who-title-green">Insurance Businesses</span>
        </h1>

        <p class="who-subtitle">
          Insuraa is designed for every stakeholder in the insurance ecosystem, helping businesses, teams and individuals work smarter and grow faster.
        </p>
      </div>
    </div>

    <!-- 6 VALUE PROPOSITION CARDS (3x2 GRID) -->
    <div class="who-cards-sec">
      <div class="container">
        <div class="row g-4">

          <!-- Card 1: Insurance Agency Owners -->
          <div class="col-lg-4 col-md-6">
            <div class="who-card card-owner">
              <div class="who-card-left">
                <div class="who-card-icon icon-owner">
                  <i class="fas fa-user"></i>
                </div>
                <h3 class="who-card-title">Insurance Agency Owners</h3>
                <p class="who-card-desc">
                  Manage customers, policies, renewals, agents and business reports.
                </p>
              </div>
              <div class="who-card-right">
                <img src="<?php echo base_url('assets/website/imgs/who_insuraa_for_1.png'); ?>" alt="Insurance Agency Owners" class="who-card-img">
              </div>
            </div>
          </div>

          <!-- Card 2: Insurance Agents -->
          <div class="col-lg-4 col-md-6">
            <div class="who-card card-agents">
              <div class="who-card-left">
                <div class="who-card-icon icon-agents">
                  <i class="fas fa-user-tie"></i>
                </div>
                <h3 class="who-card-title">Insurance Agents</h3>
                <p class="who-card-desc">
                  Organize customers, policies and follow-ups.
                </p>
              </div>
              <div class="who-card-right">
                <img src="<?php echo base_url('assets/website/imgs/who_insuraa_for_2.png'); ?>" alt="Insurance Agents" class="who-card-img">
              </div>
            </div>
          </div>

          <!-- Card 3: Sub-Agent Networks -->
          <div class="col-lg-4 col-md-6">
            <div class="who-card card-networks">
              <div class="who-card-left">
                <div class="who-card-icon icon-networks">
                  <i class="fas fa-users"></i>
                </div>
                <h3 class="who-card-title">Sub-Agent Networks</h3>
                <p class="who-card-desc">
                  Manage sub-agents and access permissions.
                </p>
              </div>
              <div class="who-card-right">
                <img src="<?php echo base_url('assets/website/imgs/who_insuraa_for_3.png'); ?>" alt="Sub-Agent Networks" class="who-card-img">
              </div>
            </div>
          </div>

          <!-- Card 4: Insurance Advisors -->
          <div class="col-lg-4 col-md-6">
            <div class="who-card card-advisors">
              <div class="who-card-left">
                <div class="who-card-icon icon-advisors">
                  <i class="fas fa-user"></i>
                </div>
                <h3 class="who-card-title">Insurance Advisors</h3>
                <p class="who-card-desc">
                  Centralize client and policy information.
                </p>
              </div>
              <div class="who-card-right">
                <img src="<?php echo base_url('assets/website/imgs/who_insuraa_for_4.png'); ?>" alt="Insurance Advisors" class="who-card-img">
              </div>
            </div>
          </div>

          <!-- Card 5: Wealth Management Teams -->
          <div class="col-lg-4 col-md-6">
            <div class="who-card card-wealth">
              <div class="who-card-left">
                <div class="who-card-icon icon-wealth">
                  <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="who-card-title">Wealth Management Teams</h3>
                <p class="who-card-desc">
                  Manage insurance-related client portfolios and communication.
                </p>
              </div>
              <div class="who-card-right">
                <img src="<?php echo base_url('assets/website/imgs/who_insuraa_for_5.png'); ?>" alt="Wealth Management Teams" class="who-card-img">
              </div>
            </div>
          </div>

          <!-- Card 6: Growing Agencies -->
          <div class="col-lg-4 col-md-6">
            <div class="who-card card-growing">
              <div class="who-card-left">
                <div class="who-card-icon icon-growing">
                  <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="who-card-title">Growing Agencies</h3>
                <p class="who-card-desc">
                  Start with the platform and customize it as your business grows.
                </p>
              </div>
              <div class="who-card-right">
                <img src="<?php echo base_url('assets/website/imgs/who_insuraa_for_6.png'); ?>" alt="Growing Agencies" class="who-card-img">
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- BOTTOM ACTION BUTTON -->
    <div class="who-action-wrap">
      <div class="who-action-inner">
        <span class="who-action-line"></span>
        <a href="<?php echo base_url('features'); ?>" class="btn who-explore-btn">
          Explore All Features <i class="fas fa-arrow-right"></i>
        </a>
        <span class="who-action-line"></span>
      </div>
    </div>

    <!-- DECORATIVE DOTS ACCENT (BOTTOM-LEFT) -->
    <div class="who-dots-accent">
      <svg width="110" height="60" viewBox="0 0 110 60" fill="none">
        <defs>
          <pattern id="dotPattern" x="0" y="0" width="14" height="14" patternUnits="userSpaceOnUse">
            <circle cx="2.5" cy="2.5" r="2.5" fill="#5eead4" opacity="0.75" />
          </pattern>
        </defs>
        <rect width="110" height="60" fill="url(#dotPattern)" />
      </svg>
    </div>

    <!-- DECORATIVE BOTTOM WAVES -->
    <div class="who-bottom-waves">
      <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="width: 100%; height: 80px;">
        <path d="M0 120L0 70C320 20 540 100 860 60C1180 20 1340 75 1440 60L1440 120L0 120Z" fill="rgba(20, 184, 166, 0.12)" />
        <path d="M0 120L0 85C260 45 620 110 940 70C1200 35 1360 85 1440 75L1440 120L0 120Z" fill="rgba(0, 201, 136, 0.15)" />
      </svg>
    </div>

  </div>
</main>
