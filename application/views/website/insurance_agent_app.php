<main>
  <style>
    .agent-mgmt-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
    }

    .green-text {
      color: var(--primary-color, #2b439b) !important;
    }

    /* Hero Section */
    .agent-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .agent-badge {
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

    .agent-hero h1 {
      font-size: 44px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .agent-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 32px;
      /* max-width: 540px; */
    }

    .agent-btn-primary, .ai-btn-primary {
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

    .agent-btn-primary:hover, .ai-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
    }

    .agent-hero-img-wrap {
      text-align: center;
    }

    .agent-hero-img {
      max-width: 100%;
      height: auto;
    }

    /* 6 Feature Cards Section */
    .agent-features-sec {
      padding: 0px 0 0px;
      background: #ffffff;
    }

    .agent-cards-wrapper {
      /* background: #f8fafc;
      border: 1px solid #eef2f6; */
      border-radius: 28px;
      padding: 40px 36px;
    }

    .agent-feat-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 28px 24px;
      text-align: left;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 20px;
      height: 100%;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    }

    .agent-feat-card:hover {
      border-color: var(--primary-color, #2b439b);
      box-shadow: 0 12px 30px rgba(43, 67, 155, 0.12);
      transform: translateY(-4px);
    }

    .agent-feat-icon {
      width: 56px;
      height: 56px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      flex-shrink: 0;
    }

    .agent-feat-icon.green { background: #dcfce7; color: #16a34a; }
    .agent-feat-icon.blue { background: var(--primary-light, #eef2fb); color: var(--primary-color, #2b439b); }
    .agent-feat-icon.purple { background: #f3e8ff; color: #9333ea; }
    .agent-feat-icon.mint { background: var(--secondary-light, #e8fbf5); color: #059669; }
    .agent-feat-icon.orange { background: #ffedd5; color: #ea580c; }
    .agent-feat-icon.sky { background: var(--primary-light, #eef2fb); color: #0284c7; }

    .agent-feat-card h3 {
      font-size: 18px;
      font-weight: 800;
      color: #1e293b;
      margin: 0;
      line-height: 1.3;
    }

    /* CTA Banner Section - Exact match with ai_policy_extraction.php */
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

    /* Responsive adjustments */
    @media (max-width: 991px) {
      .agent-hero h1 { font-size: 34px; }
      .agent-cards-wrapper { padding: 28px 20px; }
      .ai-cta-banner { padding: 36px 24px; }
      .ai-cta-banner h2 { font-size: 28px; }
    }

    @media (max-width: 575px) {
      .agent-hero h1 { font-size: 28px; }
      .agent-feat-card { padding: 20px 16px; gap: 14px; }
      .agent-feat-card h3 { font-size: 16px; }
    }
  </style>

  <div class="agent-mgmt-page">

    <!-- HERO SECTION -->
    <section class="agent-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Text Content -->
          <div class="col-lg-6">
            <span class="agent-badge">
              <i class="fas fa-user-tie"></i> AGENT MANAGEMENT
            </span>

            <h1>
              Manage Your Entire<br>
              <span class="green-text">Insurance Team</span>
            </h1>

            <p class="hero-desc">
              Insuraa helps agency owners manage agents and sub-agents with centralized access, permissions and business information.
            </p>

            <div>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn agent-btn-primary">
                Explore Agent Management <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Right Graphic -->
          <div class="col-lg-6">
            <div class="agent-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/f5.png'); ?>" alt="Manage Insurance Agents & Sub-Agents" class="img-fluid agent-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 6 FEATURE CARDS SECTION -->
    <section class="agent-features-sec">
      <div class="container">

        <div class="agent-cards-wrapper">
          <div class="row g-4">

            <!-- Card 1 -->
            <div class="col-lg-4 col-md-6">
              <div class="agent-feat-card">
                <div class="agent-feat-icon green">
                  <i class="fas fa-users"></i>
                </div>
                <h3>Agent Management</h3>
              </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-4 col-md-6">
              <div class="agent-feat-card">
                <div class="agent-feat-icon blue">
                  <i class="fas fa-user-plus"></i>
                </div>
                <h3>Sub-Agent Management</h3>
              </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-4 col-md-6">
              <div class="agent-feat-card">
                <div class="agent-feat-icon purple">
                  <i class="fas fa-user-shield"></i>
                </div>
                <h3>Role-Based Permissions</h3>
              </div>
            </div>

            <!-- Card 4 -->
            <div class="col-lg-4 col-md-6">
              <div class="agent-feat-card">
                <div class="agent-feat-icon mint">
                  <i class="fas fa-briefcase"></i>
                </div>
                <h3>Agent Business</h3>
              </div>
            </div>

            <!-- Card 5 -->
            <div class="col-lg-4 col-md-6">
              <div class="agent-feat-card">
                <div class="agent-feat-icon orange">
                  <i class="fas fa-coins"></i>
                </div>
                <h3>Commission Reports</h3>
              </div>
            </div>

            <!-- Card 6 -->
            <div class="col-lg-4 col-md-6">
              <div class="agent-feat-card">
                <div class="agent-feat-icon sky">
                  <i class="fas fa-chart-line"></i>
                </div>
                <h3>Agent Performance</h3>
              </div>
            </div>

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
