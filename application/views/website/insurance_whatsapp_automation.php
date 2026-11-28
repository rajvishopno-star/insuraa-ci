<main>
  <style>
    .wa-automation-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
    }

    .green-text {
      color: var(--primary-color, #2b439b) !important;
    }

    /* Hero Section */
    .wa-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .wa-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 18px;
      border-radius: 50px;
      background: var(--secondary-light, #e8fbf5);
      color: var(--primary-color, #2b439b);
      font-size: 13px;
      font-weight: 700;
      letter-spacing: .5px;
      margin-bottom: 24px;
      text-transform: uppercase;
    }

    .wa-hero h1 {
      font-size: 44px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .wa-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 32px;
      max-width: 540px;
    }

    .wa-btn-primary, .ai-btn-primary {
      background: var(--primary-color, #2b439b);
      color: #ffffff !important;
      border-radius: 5px;
      padding: 13px 30px;
      font-weight: 700;
      font-size: 15px;
      border: 2px solid var(--primary-color, #2b439b);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px rgba(43, 67, 155, 0.25);
    }

    .wa-btn-primary:hover, .ai-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
    }

    .wa-hero-img-wrap {
      text-align: center;
    }

    .wa-hero-img {
      max-width: 100%;
      height: auto;
    }

    /* 5 Automation Examples Grid Section */
    .wa-examples-sec {
      padding: 60px 0 80px;
      background: #ffffff;
    }

    .wa-sec-header {
      text-align: center;
      margin-bottom: 48px;
    }

    .wa-sec-tag {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--primary-color, #2b439b);
      text-transform: uppercase;
      display: block;
      margin-bottom: 10px;
    }

    .wa-examples-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 18px;
    }

    .wa-feat-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 28px 18px;
      text-align: center;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      height: 100%;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    }

    .wa-feat-card:hover {
      border-color: var(--primary-color, #2b439b);
      box-shadow: 0 12px 30px rgba(43, 67, 155, 0.12);
      transform: translateY(-4px);
    }

    .wa-feat-icon {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 18px;
      flex-shrink: 0;
    }

    .wa-feat-icon.green { background: #dcfce7; color: #16a34a; }
    .wa-feat-icon.purple { background: #f3e8ff; color: #9333ea; }
    .wa-feat-icon.pink { background: #ffe4e6; color: #e11d48; }
    .wa-feat-icon.sky { background: var(--primary-light, #eef2fb); color: #0284c7; }
    .wa-feat-icon.orange { background: #fef3c7; color: #d97706; }

    .wa-feat-card h3 {
      font-size: 16px;
      font-weight: 800;
      color: #1e293b;
      margin-bottom: 8px;
      line-height: 1.3;
    }

    .wa-feat-card p {
      font-size: 13px;
      line-height: 1.5;
      color: #64748b;
      margin: 0;
    }

    .wa-subheading {
      font-size: 32px;
      font-weight: 800;
      color: #0f172a;
      text-align: center;
      margin-top: 56px;
    }

    /* CTA Banner Section - Exact match with ai_policy_extraction.php */
    .ai-cta-sec {
      padding: 0px 0 50px;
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

    /* Responsive adjustments */
    @media (max-width: 991px) {
      .wa-hero h1 { font-size: 34px; }
      .wa-subheading { font-size: 26px; }
      .wa-examples-grid { grid-template-columns: repeat(3, 1fr); }
      .ai-cta-banner { padding: 36px 24px; }
      .ai-cta-banner h2 { font-size: 28px; }
    }

    @media (max-width: 767px) {
      .wa-examples-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 575px) {
      .wa-hero h1 { font-size: 28px; }
      .wa-examples-grid { grid-template-columns: 1fr; }
    }
  </style>

  <div class="wa-automation-page">

    <!-- HERO SECTION -->
    <section class="wa-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Text Content -->
          <div class="col-lg-6">
            <span class="wa-badge">
              <i class="fab fa-whatsapp"></i> — WHATSAPP AUTOMATION —
            </span>

            <h1>
              Turn WhatsApp Into Your<br>
              Customer Communication<br>
              <span class="green-text">Assistant</span>
            </h1>

            <p class="hero-desc">
              Connect WhatsApp API with Insuraa to automate important customer communications.
            </p>

            <div>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn wa-btn-primary">
                Explore WhatsApp Automation <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Right Graphic -->
          <div class="col-lg-6">
            <div class="wa-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/f6.png'); ?>" alt="WhatsApp Automation Assistant" class="img-fluid wa-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 5 AUTOMATION EXAMPLES GRID SECTION -->
    <section class="wa-examples-sec">
      <div class="container">

        <div class="wa-sec-header">
          <span class="wa-sec-tag">— AUTOMATION EXAMPLES —</span>
        </div>

        <div class="wa-examples-grid">

          <!-- Card 1 -->
          <div class="wa-feat-card">
            <div class="wa-feat-icon green">
              <i class="fas fa-bell"></i>
            </div>
            <h3>Renewal Reminder</h3>
            <p>Notify customers before their policy renewal date.</p>
          </div>

          <!-- Card 2 -->
          <div class="wa-feat-card">
            <div class="wa-feat-icon purple">
              <i class="fas fa-birthday-cake"></i>
            </div>
            <h3>Birthday Message</h3>
            <p>Send warm birthday wishes to your customers.</p>
          </div>

          <!-- Card 3 -->
          <div class="wa-feat-card">
            <div class="wa-feat-icon pink">
              <i class="fas fa-heart"></i>
            </div>
            <h3>Anniversary Message</h3>
            <p>Celebrate special moments with your customers.</p>
          </div>

          <!-- Card 4 -->
          <div class="wa-feat-card">
            <div class="wa-feat-icon sky">
              <i class="fas fa-file-alt"></i>
            </div>
            <h3>Policy Notification</h3>
            <p>Share policy updates, documents and important information.</p>
          </div>

          <!-- Card 5 -->
          <div class="wa-feat-card">
            <div class="wa-feat-icon orange">
              <i class="fas fa-bullhorn"></i>
            </div>
            <h3>Customer Updates</h3>
            <p>Keep customers informed about new plans, offers and news.</p>
          </div>

        </div>

        <h2 class="wa-subheading">
          Right Message. <span class="green-text">Right Customer. Right Time.</span>
        </h2>

       

      </div>
    </section>

    <!-- CTA BANNER SECTION -->
    <section class="ai-cta-sec">
      <div class="container">
        <div class="ai-cta-banner">
          <div class="row align-items-center gy-4">

            <!-- Left CTA text -->
            <div class="col-lg-6">
              <span class="ai-sec-tag text-white-50">— READY TO GET STARTED</span>
              <h2 class="text-white mt-2">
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
