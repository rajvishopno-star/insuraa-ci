<main>
  <style>
    .custapp-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
      overflow-x: hidden;
    }

    .green-text {
      color: var(--primary-color, #2b439b) !important;
    }

    /* Hero Section */
    .custapp-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .custapp-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 18px;
      border-radius: 50px;
      background: var(--primary-light, #eef2fb);
      color: var(--primary-color, #2b439b);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .5px;
      margin-bottom: 24px;
      text-transform: uppercase;
    }

    .custapp-badge i {
      font-size: 13px;
    }

    .custapp-hero h1 {
      font-size: 46px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .custapp-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 24px;
      
    }

    .custapp-tagline-wrap {
      margin-top: 20px;
    }

    .custapp-tagline-dash {
      width: 28px;
      height: 2.5px;
      background: var(--secondary-color, #18cb96);
      border-radius: 2px;
      margin-bottom: 12px;
    }

    .custapp-tagline {
      font-size: 24px;
      font-weight: 700;
      color: var(--primary-color, #2b439b);
      font-style: italic;
      font-family: var(--font-sans);
      line-height: 1.3;
      display: inline-block;
      position: relative;
    }

    .custapp-tagline-curve {
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 100%;
      height: 8px;
    }

    .custapp-hero-img-wrap {
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .custapp-hero-img {
      max-width: 100%;
      height: auto;
      filter: drop-shadow(0 15px 35px rgba(0, 0, 0, 0.05));
      transition: transform 0.35s ease;
    }

    .custapp-hero-img:hover {
      transform: translateY(-4px);
    }

    /* Section Tag & Headers */
    .custapp-sec-header {
      text-align: center;
      margin-bottom: 48px;
    }

    .custapp-sec-tag {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: var(--primary-color, #2b439b);
      text-transform: uppercase;
      display: inline-flex;
      align-items: center;
      gap: 14px;
    }

    .custapp-sec-tag::before,
    .custapp-sec-tag::after {
      content: "";
      display: inline-block;
      width: 28px;
      height: 2px;
      background: var(--secondary-color, #18cb96);
      border-radius: 2px;
    }

    /* Possible Features Section */
    .custapp-features-sec {
      padding: 50px 0 40px;
      background: #ffffff;
    }

    .custapp-feat-card {
      background: #ffffff;
      border: 1px solid #edf2f7;
      border-radius: 22px;
      padding: 32px 28px;
      height: 100%;
      transition: all 0.35s ease;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .custapp-feat-card:hover {
      transform: translateY(-6px);
      border-color: var(--secondary-color, #18cb96);
      box-shadow: 0 16px 36px var(--primary-soft, rgba(43, 67, 155, 0.12));
    }

    .custapp-card-icon {
      width: 56px;
      height: 56px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 22px;
      transition: transform 0.3s ease;
    }

    .custapp-feat-card:hover .custapp-card-icon {
      transform: scale(1.08);
    }

    /* Card Icon Color Variations */
    .custapp-card-icon.mint {
      background: var(--secondary-light, #e8fbf5);
      color: var(--secondary-text, #0f8f69);
    }

    .custapp-card-icon.purple {
      background: #f3e8ff;
      color: #9333ea;
    }

    .custapp-card-icon.blue {
      background: var(--primary-light, #eef2fb);
      color: #3b82f6;
    }

    .custapp-card-icon.orange {
      background: #fff7ed;
      color: #f97316;
    }

    .custapp-card-icon.rose {
      background: #ffe4e6;
      color: #e11d48;
    }

    .custapp-card-icon.teal {
      background: #f0fdfa;
      color: #0d9488;
    }

    .custapp-card-title {
      font-size: 19px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 8px;
    }

    .custapp-card-desc {
      font-size: 14px;
      line-height: 1.6;
      color: #64748b;
      margin: 0;
    }

    /* Highlight Banner Strip */
    .custapp-highlight-sec {
      padding: 20px 0 60px;
      background: #ffffff;
    }

    .custapp-highlight-card {
      background: linear-gradient(90deg, var(--primary-light, #eef2fb) 0%, var(--secondary-light, #e8fbf5) 100%);
      border: 1px solid var(--secondary-soft, rgba(24, 203, 150, 0.35));
      border-radius: 24px;
      padding: 28px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      box-shadow: 0 6px 25px var(--primary-soft, rgba(43, 67, 155, 0.06));
      position: relative;
      overflow: hidden;
    }

    .custapp-highlight-left {
      display: flex;
      align-items: center;
      gap: 28px;
    }

    .custapp-highlight-icon {
      width: 64px;
      height: 64px;
      border-radius: 20px;
      background: var(--secondary-light, #e8fbf5);
      color: var(--primary-color, #2b439b);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      flex-shrink: 0;
    }

    .custapp-highlight-divider {
      width: 1.5px;
      height: 48px;
      background: #cbd5e1;
      opacity: 0.6;
    }

    .custapp-highlight-title {
      font-size: 25px;
      font-weight: 800;
      color: #0f172a;
      margin: 0;
      line-height: 1.3;
    }

    .custapp-doodle-arrow {
      color: var(--primary-color, #2b439b);
      flex-shrink: 0;
    }

    /* CTA Banner Section (exact from ai_policy_extraction.php) */
    .ai-cta-sec {
      padding: 0px 0 70px;
      background: #ffffff;
    }

    .ai-cta-banner {
      background: linear-gradient(135deg, var(--primary-dark, #162457) 0%, var(--primary-color, #2b439b) 55%, var(--secondary-hover, #12a87c) 100%);
      border-radius: 28px;
      padding: 50px 60px;
      color: #ffffff;
      overflow: hidden;
      position: relative;
    }

    .cta-mini-dash {
      display: inline-block;
      width: 28px;
      height: 3px;
      background: var(--secondary-color, #18cb96);
      border-radius: 2px;
      margin-bottom: 20px;
    }

    .ai-cta-banner h2 {
      font-size: 36px;
      font-weight: 800;
      line-height: 1.25;
      margin-bottom: 16px;
    }

    .ai-cta-banner p.desc {
      font-size: 16px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.8);
      margin-bottom: 28px;
      max-width: 480px;
    }

    .ai-btn-primary {
      background: var(--secondary-color, #18cb96);
      color: #0f172a !important;
      border-radius: 5px;
      padding: 13px 30px;
      font-weight: 700;
      font-size: 15px;
      border: 2px solid var(--secondary-color, #18cb96);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px var(--secondary-soft, rgba(24, 203, 150, 0.25));
      text-decoration: none;
    }

    .ai-btn-primary:hover {
      background: #ffffff;
      border-color: #ffffff;
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.18);
      color: var(--primary-color, #2b439b) !important;
    }

    .ai-cta-img-wrap {
      text-align: center;
    }

    .ai-cta-img {
      max-width: 100%;
      height: auto;
    }

    .ai-sec-tag {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--primary-color, #2b439b);
      text-transform: uppercase;
      display: block;
      margin-bottom: 10px;
    }

    /* Responsive */
    @media (max-width: 991px) {
      .custapp-hero {
        padding: 100px 0 50px;
      }
      .custapp-hero h1 {
        font-size: 34px;
      }
      .custapp-highlight-title {
        font-size: 24px;
      }
      .ai-cta-banner {
        padding: 36px 24px;
      }
      .ai-cta-banner h2 {
        font-size: 28px;
      }
      .custapp-features-sec {
        padding: 40px 0 30px;
      }
    }

    @media (max-width: 767px) {
      .custapp-highlight-card {
        flex-direction: column;
        text-align: center;
        padding: 24px 20px;
      }
      .custapp-highlight-left {
        flex-direction: column;
        gap: 16px;
      }
      .custapp-highlight-divider {
        display: none;
      }
      .custapp-doodle-arrow {
        transform: rotate(90deg);
      }
    }

    @media (max-width: 575px) {
      .custapp-hero h1 {
        font-size: 28px;
      }
      .custapp-tagline {
        font-size: 20px;
      }
      .custapp-highlight-title {
        font-size: 20px;
      }
      .custapp-feat-card {
        padding: 24px 20px;
      }
    }
  </style>

  <div class="custapp-page">

    <!-- HERO SECTION -->
    <section class="custapp-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Content -->
          <div class="col-lg-6">
            <span class="custapp-badge">
              <i class="fas fa-user-circle"></i>CUSTOMER APP
            </span>

            <h1>
              Give Customers Their<br>
              Own <span class="green-text">Insurance App</span>
            </h1>

            <p class="hero-desc">
              Help customers access their insurance information and stay connected with your agency through a dedicated customer mobile experience.
            </p>

            <div class="custapp-tagline-wrap">
              <div class="custapp-tagline-dash"></div>
              <div class="custapp-tagline">
                Your agency in your customer's pocket.
                <svg class="custapp-tagline-curve" viewBox="0 0 200 8" fill="none" preserveAspectRatio="none">
                  <path d="M2,6 C60,2 140,2 198,6" stroke="#18cb96" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- Right Hero Graphic -->
          <div class="col-lg-6">
            <div class="custapp-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/customer_app_hero.png'); ?>" alt="Give Customers Their Own Insurance App - Insuraa" class="img-fluid custapp-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- POSSIBLE FEATURES SECTION -->
    <section class="custapp-features-sec">
      <div class="container">

        <!-- Section Tag -->
        <div class="custapp-sec-header">
          <span class="custapp-sec-tag">POSSIBLE FEATURES</span>
        </div>

        <div class="row g-4">

          <!-- Card 1: My Policies -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="custapp-feat-card">
              <div class="custapp-card-icon mint">
                <i class="fas fa-file-alt"></i>
              </div>
              <h3 class="custapp-card-title">My Policies</h3>
              <p class="custapp-card-desc">View all your active and past policies in one place.</p>
            </div>
          </div>

          <!-- Card 2: Documents -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="custapp-feat-card">
              <div class="custapp-card-icon purple">
                <i class="fas fa-file-invoice"></i>
              </div>
              <h3 class="custapp-card-title">Documents</h3>
              <p class="custapp-card-desc">Access your policy documents, receipts and more.</p>
            </div>
          </div>

          <!-- Card 3: Renewals -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="custapp-feat-card">
              <div class="custapp-card-icon blue">
                <i class="far fa-calendar-alt"></i>
              </div>
              <h3 class="custapp-card-title">Renewals</h3>
              <p class="custapp-card-desc">Track upcoming renewals and never miss a date.</p>
            </div>
          </div>

          <!-- Card 4: Notifications -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="custapp-feat-card">
              <div class="custapp-card-icon orange">
                <i class="fas fa-bell"></i>
              </div>
              <h3 class="custapp-card-title">Notifications</h3>
              <p class="custapp-card-desc">Get the latest updates and important alerts.</p>
            </div>
          </div>

          <!-- Card 5: Support -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="custapp-feat-card">
              <div class="custapp-card-icon rose">
                <i class="fas fa-headset"></i>
              </div>
              <h3 class="custapp-card-title">Support</h3>
              <p class="custapp-card-desc">Contact your agency for quick help.</p>
            </div>
          </div>

          <!-- Card 6: Customer Information -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="custapp-feat-card">
              <div class="custapp-card-icon teal">
                <i class="fas fa-user-circle"></i>
              </div>
              <h3 class="custapp-card-title">Customer Information</h3>
              <p class="custapp-card-desc">View and manage your personal details.</p>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- HIGHLIGHT CALLOUT BANNER STRIP -->
    <section class="custapp-highlight-sec">
      <div class="container">
        <div class="custapp-highlight-card">
          <div class="custapp-highlight-left">
            <div class="custapp-highlight-icon">
              <i class="fas fa-mobile-alt"></i>
            </div>
            <div class="custapp-highlight-divider"></div>
            <h2 class="custapp-highlight-title">
              Your agency in your <span class="green-text">customer's pocket.</span>
            </h2>
          </div>
          <div class="custapp-doodle-arrow">
            <svg width="68" height="42" viewBox="0 0 68 42" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M58 8 C42 16, 22 28, 6 36 M6 36 L18 33 M6 36 L14 23" stroke="#18cb96" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA BANNER SECTION (Exact from ai_policy_extraction.php) -->
    <section class="ai-cta-sec">
      <div class="container">
        <div class="ai-cta-banner">
          <div class="row align-items-center gy-4">

            <!-- Left CTA text -->
            <div class="col-lg-6">
              <span class="ai-sec-tag text-white-50">— READY TO GET STARTED</span>
              <h2 class="text-white">
                Ready to Manage Your<br>
                Insurance Business <span class="green-text">Smarter?</span>
              </h2>

              <p class="desc">
                Bring policies, customers, renewals, agents, automation and reporting together with Insuraa.
              </p>

              <div>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn ai-btn-primary">
                  Book Your Free Demo <i class="fas fa-arrow-right"></i>
                </a>
              </div>

              <p class="mt-3 text-white-50 small mb-0">
                See Insuraa in action. Ask about customization.
              </p>
            </div>

            <!-- Right CTA Graphic -->
            <div class="col-lg-6">
              <div class="ai-cta-img-wrap">
                <img src="<?php echo base_url('assets/website/imgs/f1-contact.png'); ?>" alt="Insuraa Smart Insurance Platform" class="img-fluid ai-cta-img">
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

  </div>
</main>
