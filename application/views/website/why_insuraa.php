<main>
  <style>
    .why-page {
      font-family: var(--font-sans);
      color: #1e293b;
      background: #ffffff;
      overflow-x: hidden;
    }

    /* ----------------------------------------------------
       HERO SECTION
    ---------------------------------------------------- */
    .why-hero-sec {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .why-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 7px 18px;
      border-radius: 50px;
      background: var(--primary-light, #eef2fb);
      color: var(--primary-color, #2b439b);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .8px;
      text-transform: uppercase;
      margin-bottom: 22px;
    }

    .why-badge svg {
      width: 14px;
      height: 14px;
      fill: var(--secondary-color, #18cb96);
    }

    .why-hero-title {
      font-size: 52px;
      line-height: 1.16;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 22px;
      letter-spacing: -0.5px;
    }

    .why-hero-title .brand-green {
      color: var(--primary-color, #2b439b);
      display: inline-block;
    }

    .why-hero-desc {
      font-size: 16px;
      line-height: 1.75;
      color: #475569;
      margin-bottom: 30px;
     
    }

    .why-hero-img-wrap {
      position: relative;
      text-align: center;
    }

    .why-hero-img {
      max-width: 100%;
      height: auto;
      filter: drop-shadow(0 20px 35px rgba(0, 201, 136, 0.08));
    }

    /* ----------------------------------------------------
       CARDS SECTION (6 FEATURES / PILLARS)
    ---------------------------------------------------- */
    .why-cards-sec {
      padding: 40px 0 80px;
      background: #ffffff;
    }

    .why-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 20px;
      padding: 32px 30px;
      height: 100%;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
      position: relative;
    }

    .why-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 36px rgba(15, 23, 42, 0.08);
      border-color: #cbd5e1;
    }

    .why-card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 24px;
    }

    .why-card-icon {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.3s ease;
    }

    .why-card:hover .why-card-icon {
      transform: scale(1.08);
    }

    .why-card-num {
      font-size: 13px;
      font-weight: 700;
      padding: 4px 12px;
      border-radius: 50px;
      letter-spacing: .3px;
    }

    .why-card-title {
      font-size: 22px;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 12px;
      line-height: 1.3;
    }

    .why-card-desc {
      font-size: 15px;
      line-height: 1.65;
      color: #64748b;
      margin-bottom: 28px;
      flex-grow: 1;
    }

    .why-card-bar {
      width: 46px;
      height: 3.5px;
      border-radius: 4px;
      margin-top: auto;
    }

    /* Card Color Variants */
    /* 01 - Blue */
    .icon-blue { background: #e0f2fe; color: #2563eb; }
    .num-blue { background: #eff6ff; color: #2563eb; }
    .bar-blue { background: #2563eb; }

    /* 02 - Green */
    .icon-green { background: #d1fae5; color: #10b981; }
    .num-green { background: #ecfdf5; color: #10b981; }
    .bar-green { background: #10b981; }

    /* 03 - Purple */
    .icon-purple { background: #f3e8ff; color: #8b5cf6; }
    .num-purple { background: #faf5ff; color: #8b5cf6; }
    .bar-purple { background: #8b5cf6; }

    /* 04 - Rose / Coral */
    .icon-rose { background: #ffe4e6; color: #f43f5e; }
    .num-rose { background: #fff1f2; color: #f43f5e; }
    .bar-rose { background: #f43f5e; }

    /* 05 - Amber / Orange */
    .icon-amber { background: #fef3c7; color: #d97706; }
    .num-amber { background: #fffbeb; color: #d97706; }
    .bar-amber { background: #f59e0b; }

    /* 06 - Teal / Aqua */
    .icon-teal { background: #ccfbf1; color: #0d9488; }
    .num-teal { background: #f0fdfa; color: #0d9488; }
    .bar-teal { background: #0d9488; }

    /* ----------------------------------------------------
       CTA BANNER SECTION
    ---------------------------------------------------- */
    .why-cta-sec {
      padding: 20px 0 90px;
      background: #ffffff;
    }

    .why-cta-banner {
      background: linear-gradient(115deg, #091e3a 0%, var(--primary-color, #2b439b) 55%, var(--secondary-hover, #12a87c) 100%);
      border-radius: 28px;
      padding: 50px 54px;
      color: #ffffff;
      overflow: hidden;
      position: relative;
      box-shadow: 0 20px 45px var(--primary-soft, rgba(43, 67, 155, 0.2));
    }

    .why-cta-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      color: var(--secondary-color, #18cb96);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      margin-bottom: 16px;
    }

    .why-cta-eyebrow .eyebrow-line {
      display: inline-block;
      width: 14px;
      height: 2px;
      background: var(--secondary-color, #18cb96);
    }

    .why-cta-eyebrow .eyebrow-arrow {
      font-size: 8px;
    }

    .why-cta-title {
      font-size: 40px;
      font-weight: 800;
      line-height: 1.25;
      color: #ffffff;
      margin-bottom: 18px;
    }

    .why-cta-title .green-highlight {
      color: var(--secondary-color, #18cb96);
    }

    .why-cta-desc {
      font-size: 16px;
      line-height: 1.65;
      color: #cbd5e1;
      margin-bottom: 28px;
      max-width: 480px;
    }

    .why-cta-btn {
      background: var(--secondary-color, #18cb96);
      color: #0f172a !important;
      font-weight: 700;
      font-size: 15px;
      padding: 13px 32px;
      border-radius: 50px;
      border: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 10px 25px var(--secondary-soft, rgba(24, 203, 150, 0.35));
      text-decoration: none;
    }

    .why-cta-btn:hover {
      background: #00b378;
      transform: translateY(-2px);
      box-shadow: 0 14px 30px rgba(0, 201, 136, 0.45);
      color: #ffffff !important;
    }

    .why-cta-subtext {
      color: rgba(255, 255, 255, 0.7);
      font-size: 13px;
      margin-top: 16px;
      margin-bottom: 0;
    }

    .why-cta-graphic-wrap {
      text-align: center;
    }

    .why-cta-graphic {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
    }

    /* ----------------------------------------------------
       RESPONSIVE BREAKPOINTS
    ---------------------------------------------------- */
    @media (max-width: 991px) {
      .why-hero-sec {
        padding: 110px 0 50px;
      }
      .why-hero-title {
        font-size: 38px;
      }
      .why-hero-img-wrap {
        margin-top: 40px;
      }
      .why-cta-banner {
        padding: 40px 30px;
      }
      .why-cta-title {
        font-size: 30px;
      }
      .why-cta-graphic-wrap {
        margin-top: 35px;
      }
    }

    @media (max-width: 575px) {
      .why-hero-title {
        font-size: 32px;
      }
      .why-card {
        padding: 26px 22px;
      }
      .why-cta-banner {
        padding: 32px 20px;
        border-radius: 20px;
      }
      .why-cta-title {
        font-size: 26px;
      }
      .why-cta-btn {
        width: 100%;
        justify-content: center;
      }
    }
  </style>

  <div class="why-page">

    <!-- HERO SECTION -->
    <section class="why-hero-sec">
      <div class="container">
        <div class="row align-items-center">

          <!-- Left Column: Text & Heading -->
          <div class="col-lg-6">
            <div class="why-badge">
              <svg viewBox="0 0 24 24">
                <path d="M12 2L14.4 9.6L22 12L14.4 14.4L12 22L9.6 14.4L2 12L9.6 9.6L12 2Z" />
              </svg>
              <span>WHY INSURAA</span>
            </div>

            <h1 class="why-hero-title">
              Why Insurance
              Businesses Choose<br>
              <span class="brand-green">Insuraa</span>
            </h1>

            <p class="why-hero-desc">
              Built with modern technology and designed for real business needs, Insuraa helps insurance agencies, agents and teams work smarter, faster and grow with confidence.
            </p>
          </div>

          <!-- Right Column: Laptop Graphic Mockup -->
          <div class="col-lg-6">
            <div class="why-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/why_insuraa_hero_2x.png'); ?>" alt="Why Insurance Businesses Choose Insuraa" class="img-fluid why-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 6 VALUE PROPOSITION CARDS (3x2 GRID) -->
    <section class="why-cards-sec">
      <div class="container">
        <div class="row g-4">

          <!-- Card 01: One Platform -->
          <div class="col-lg-4 col-md-6">
            <div class="why-card">
              <div class="why-card-top">
                <div class="why-card-icon icon-blue">
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L2 7L12 12L22 7L12 2Z" opacity="0.9" />
                    <path d="M2 12L12 17L22 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M2 17L12 22L22 17" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </div>
                <div class="why-card-num num-blue">01</div>
              </div>
              <h3 class="why-card-title">One Platform</h3>
              <p class="why-card-desc">
                Manage your insurance operations from one centralized system.
              </p>
              <div class="why-card-bar bar-blue"></div>
            </div>
          </div>

          <!-- Card 02: AI-Powered -->
          <div class="col-lg-4 col-md-6">
            <div class="why-card">
              <div class="why-card-top">
                <div class="why-card-icon icon-green">
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 4.44-2.04" />
                    <path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-4.44-2.04" />
                    <circle cx="8" cy="9" r="1" fill="currentColor" />
                    <circle cx="16" cy="9" r="1" fill="currentColor" />
                    <circle cx="7" cy="15" r="1" fill="currentColor" />
                    <circle cx="17" cy="15" r="1" fill="currentColor" />
                  </svg>
                </div>
                <div class="why-card-num num-green">02</div>
              </div>
              <h3 class="why-card-title">AI-Powered</h3>
              <p class="why-card-desc">
                Reduce repetitive policy data entry with AI-powered document extraction.
              </p>
              <div class="why-card-bar bar-green"></div>
            </div>
          </div>

          <!-- Card 03: Automated -->
          <div class="col-lg-4 col-md-6">
            <div class="why-card">
              <div class="why-card-top">
                <div class="why-card-icon icon-purple">
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                  </svg>
                </div>
                <div class="why-card-num num-purple">03</div>
              </div>
              <h3 class="why-card-title">Automated</h3>
              <p class="why-card-desc">
                Automate renewals and customer communication.
              </p>
              <div class="why-card-bar bar-purple"></div>
            </div>
          </div>

          <!-- Card 04: Connected -->
          <div class="col-lg-4 col-md-6">
            <div class="why-card">
              <div class="why-card-top">
                <div class="why-card-icon icon-rose">
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                  </svg>
                </div>
                <div class="why-card-num num-rose">04</div>
              </div>
              <h3 class="why-card-title">Connected</h3>
              <p class="why-card-desc">
                Web + Agent App + Customer App + WhatsApp.
              </p>
              <div class="why-card-bar bar-rose"></div>
            </div>
          </div>

          <!-- Card 05: Customizable -->
          <div class="col-lg-4 col-md-6">
            <div class="why-card">
              <div class="why-card-top">
                <div class="why-card-icon icon-amber">
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="7" x2="20" y2="7"></line>
                    <circle cx="16" cy="7" r="2.5" fill="currentColor"></circle>
                    <line x1="4" y1="12" x2="20" y2="12"></line>
                    <circle cx="8" cy="12" r="2.5" fill="currentColor"></circle>
                    <line x1="4" y1="17" x2="20" y2="17"></line>
                    <circle cx="14" cy="17" r="2.5" fill="currentColor"></circle>
                  </svg>
                </div>
                <div class="why-card-num num-amber">05</div>
              </div>
              <h3 class="why-card-title">Customizable</h3>
              <p class="why-card-desc">
                Adapt the software to your business requirements.
              </p>
              <div class="why-card-bar bar-amber"></div>
            </div>
          </div>

          <!-- Card 06: Continuously Improving -->
          <div class="col-lg-4 col-md-6">
            <div class="why-card">
              <div class="why-card-top">
                <div class="why-card-icon icon-teal">
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                    <polyline points="17 6 23 6 23 12"></polyline>
                  </svg>
                </div>
                <div class="why-card-num num-teal">06</div>
              </div>
              <h3 class="why-card-title">Continuously Improving</h3>
              <p class="why-card-desc">
                Insuraa is continuously enhanced with new features, improvements and automation capabilities.
              </p>
              <div class="why-card-bar bar-teal"></div>
            </div>
          </div>

        </div>
      </div>
    </section>

    

  </div>
</main>
