<main>
  <style>
    .cust-page {
      font-family: var(--font-sans);
      color: #334155;
      background: #ffffff;
      overflow-x: hidden;
    }

    .green-text {
      color: var(--primary-color, #2b439b);
    }

    /* Hero Section */
    .cust-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    }

    .cust-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--secondary-light, #e8fbf5);
      color: #0d9488;
      font-weight: 700;
      font-size: 13px;
      padding: 6px 16px;
      border-radius: 50px;
      margin-bottom: 24px;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .cust-hero h1 {
      font-size: 44px;
      font-weight: 800;
      line-height: 1.2;
      color: #0f172a;
      margin-bottom: 20px;
    }

    .cust-hero .hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #475569;
      margin-bottom: 16px;
    }

    .cust-btn-primary {
      background: var(--primary-color, #2b439b);
      color: #ffffff;
      font-weight: 700;
      font-size: 15px;
      padding: 14px 32px;
      border-radius: 5px;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      border: none;
      transition: all 0.3s ease;
      box-shadow: 0 10px 25px rgba(43, 67, 155, 0.3);
      text-decoration: none;
    }

    .cust-btn-primary:hover {
      background: var(--secondary-text, #0f8f69);
      color: #ffffff;
      transform: translateY(-2px);
      box-shadow: 0 14px 28px rgba(43, 67, 155, 0.4);
    }

    .cust-hero-img-wrap {
      text-align: center;
    }

    .cust-hero-img {
      max-width: 100%;
      height: auto;
    }

    /* Section Headers */
    .cust-sec-header {
      text-align: center;
      max-width: 700px;
      margin: 0 auto 50px;
    }

    .cust-sec-tag {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: var(--primary-color, #2b439b);
      margin-bottom: 10px;
      display: block;
    }

    .cust-sec-header h2 {
      font-size: 36px;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 14px;
    }

    .cust-sec-desc {
      font-size: 15px;
      color: #64748b;
      line-height: 1.6;
    }

    /* WE CAN CUSTOMIZE Section */
    .cust-features-sec {
      padding: 80px 0;
      background: #f8fafc;
    }

    .cust-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 30px;
      height: 100%;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
    }

    .cust-card:hover {
      border-color: var(--primary-color, #2b439b);
      box-shadow: 0 12px 30px rgba(43, 67, 155, 0.12);
      transform: translateY(-4px);
    }

    .cust-card-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      background: var(--secondary-light, #e8fbf5);
      color: var(--primary-color, #2b439b);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 20px;
    }

    .cust-card h3 {
      font-size: 18px;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 12px;
    }

    .cust-card p {
      font-size: 14px;
      line-height: 1.6;
      color: #64748b;
      margin: 0;
    }

    /* Requirements Banner Section */
    .cust-req-sec {
      padding: 0px 0 80px;
      background: #f8fafc;
    }

    .cust-req-card {
      background: var(--secondary-light, #e8fbf5);
      border: 1px dashed var(--primary-color, #2b439b);
      border-radius: 24px;
      padding: 40px 50px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
    }

    .cust-req-content {
      display: flex;
      align-items: center;
      gap: 24px;
    }

    .cust-req-icon {
      font-size: 40px;
      color: var(--primary-color, #2b439b);
      flex-shrink: 0;
    }

    .cust-req-text h3 {
      font-size: 24px;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 6px;
    }

    .cust-req-text p {
      font-size: 15px;
      color: #475569;
      margin: 0;
    }

    /* CTA Banner Section */
    .ai-cta-sec {
      padding: 70px 0;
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

    /* Responsive */
    @media (max-width: 991px) {
      .cust-hero h1 { font-size: 34px; }
      .cust-sec-header h2 { font-size: 28px; }
      .cust-req-card { flex-direction: column; text-align: center; padding: 30px; }
      .cust-req-content { flex-direction: column; text-align: center; }
      .ai-cta-banner { padding: 36px 24px; }
      .ai-cta-banner h2 { font-size: 28px; }
    }

    @media (max-width: 575px) {
      .cust-hero h1 { font-size: 28px; }
    }
  </style>

  <div class="cust-page">

    <!-- HERO SECTION -->
    <section class="cust-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Text Content -->
          <div class="col-lg-6">
            <span class="cust-badge">
              ⚙️ CUSTOMIZATION
            </span>

            <h1>
              Not Just Ready-Made Software. Built Around <span class="green-text">Your Business.</span>
            </h1>

            <p class="hero-desc">
              Every insurance agency operates differently. Standard off-the-shelf software often forces you to change your processes to fit the software.
            </p>

            <p class="hero-desc">
              With Insuraa, the software adapts to you. We provide custom development and tailored workflows so the platform fits your exact business needs, operational rules, and reporting structures.
            </p>

            <div class="mt-4">
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn cust-btn-primary">
                Explore Customization <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Right Graphic -->
          <div class="col-lg-6">
            <div class="cust-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/f8.png'); ?>" alt="Insuraa Customization" class="img-fluid cust-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- WE CAN CUSTOMIZE SECTION -->
    <section class="cust-features-sec">
      <div class="container">

        <div class="cust-sec-header">
          <span class="cust-sec-tag">— WE CAN CUSTOMIZE —</span>
          <h2>Tailored Solutions for <span class="green-text">Your Unique Workflow</span></h2>
          <p class="cust-sec-desc">From custom reports to full feature development — we build what your business needs.</p>
        </div>

        <div class="row g-4">

          <!-- Card 1 -->
          <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="cust-card-icon">
                <i class="fas fa-sitemap"></i>
              </div>
              <h3>Custom Workflows</h3>
              <p>Modify policy creation, approval stages, status movement, and endorsement processes to match how your office operates.</p>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="cust-card-icon">
                <i class="fas fa-chart-pie"></i>
              </div>
              <h3>Custom Reports</h3>
              <p>Need specialized reports for specific business lines, sales teams, or financial tracking? We build custom report formats for your business.</p>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="cust-card-icon">
                <i class="fas fa-plug"></i>
              </div>
              <h3>Custom Integrations</h3>
              <p>Connect Insuraa with existing tools, accounting systems, third-party platforms, custom WhatsApp APIs, or external databases.</p>
            </div>
          </div>

          <!-- Card 4 -->
          <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="cust-card-icon">
                <i class="fas fa-cube"></i>
              </div>
              <h3>Custom Modules</h3>
              <p>Require a specialized module specific to your insurance niche? We construct dedicated modules built to your exact specifications.</p>
            </div>
          </div>

          <!-- Card 5 -->
          <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="cust-card-icon">
                <i class="fas fa-mobile-alt"></i>
              </div>
              <h3>Mobile App Features</h3>
              <p>Custom agent mobile app features including branded interfaces, specialized field tools, and tailored agent workflows.</p>
            </div>
          </div>

          <!-- Card 6 -->
          <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="cust-card-icon">
                <i class="fas fa-comments"></i>
              </div>
              <h3>Communication Automation</h3>
              <p>Custom message templates, multi-channel alert sequences, and automated reminders configured for your customer communication flow.</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="cust-card-icon">
                 <i class="fas fa-user-shield"></i>
              </div>
              <h3>Role &amp; Permission Structures</h3>
              <p>Configure complex staff, manager, agent, and branch permission levels aligned with your organizational hierarchy.</p>
            </div>
          </div>

          <!-- Card 7 -->
          <!-- <div class="col-lg-3 col-md-6">
            <div class="cust-card">
              <div class="d-flex align-items-start gap-4 flex-column flex-md-row">
                <div class="cust-card-icon mb-0">
                  <i class="fas fa-user-shield"></i>
                </div>
                <div>
                  <h3>Role &amp; Permission Structures</h3>
                  <p>Configure complex staff, manager, agent, and branch permission levels aligned with your organizational hierarchy.</p>
                </div>
              </div>
            </div>
          </div> -->

        </div>

      </div>
    </section>

    <!-- REQUIREMENTS BANNER SECTION -->
    <section class="cust-req-sec">
      <div class="container">
        <div class="cust-req-card">
          <div class="cust-req-content">
            <div class="cust-req-icon">
              <i class="fas fa-bullseye"></i>
            </div>
            <div class="cust-req-text">
              <h3>Your Business. Your Workflow. <span class="green-text">Your Insuraa.</span></h3>
              <p>Tell us what custom features or integrations your agency needs.</p>
            </div>
          </div>
          <div>
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn cust-btn-primary text-nowrap">
              Talk About Your Requirements <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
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
              <h2 class="text-white">
                Ready to Manage Your<br>
                Insurance Business <span class="green-text">Smarter?</span>
              </h2>

              <p class="desc">
                Bring policies, customers, renewals, agents, automation and reporting together with Insuraa.
              </p>

              <div>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn cust-btn-primary">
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
