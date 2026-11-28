<main>
  <style>
    .feat-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
    }

    /* Hero Section */
    .feat-hero {
      padding: 120px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .feat-badge {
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
      text-transform: uppercase;
      margin-bottom: 24px;
    }

    .feat-badge i {
      font-size: 12px;
    }

    .feat-hero h1 {
      font-size: 44px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .feat-hero h1 span.green-text {
      color: var(--primary-color, #2b439b);
    }

    .feat-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 32px;
      /* max-width: 520px; */
    }

    .feat-btn-group {
      display: flex;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }

    .feat-btn-primary {
      background: var(--primary-color, #2b439b);
      color: #ffffff !important;
      border-radius: 50px;
      padding: 12px 28px;
      font-weight: 700;
      font-size: 15px;
      border: 2px solid var(--primary-color, #2b439b);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px var(--primary-soft, rgba(43, 67, 155, 0.25));
    }

    .feat-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      transform: translateY(-2px);
      box-shadow: 0 12px 25px var(--primary-soft, rgba(43, 67, 155, 0.35));
    }

    .feat-btn-outline {
      background: #ffffff;
      color: var(--primary-color, #2b439b) !important;
      border-radius: 50px;
      padding: 12px 28px;
      font-weight: 700;
      font-size: 15px;
      border: 1.5px solid var(--secondary-color, #18cb96);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
    }

    .feat-btn-outline:hover {
      background: var(--secondary-light, #e8fbf5);
      transform: translateY(-2px);
    }

    .feat-hero-img-wrap {
     display: flex;
     justify-content: center;
    }

    .feat-hero-img {
      max-width: 100%;
      height: auto;
    }

    /* Section Header */
    .feat-section-header {
      text-align: center;
      padding: 60px 0 40px;
    }

    .feat-bar {
      width: 40px;
      height: 3.5px;
      background: var(--secondary-color, #18cb96);
      border-radius: 3px;
      margin: 0 auto 16px;
    }

    .feat-section-header h2 {
      font-size: 36px;
      font-weight: 800;
      color: #111827;
      margin-bottom: 14px;
    }

    .feat-section-header h2 span.green-text {
      color: var(--primary-color, #2b439b);
    }

    .feat-section-header p {
      font-size: 16px;
      line-height: 1.65;
      color: #64748b;
      max-width: 680px;
      margin: 0 auto;
    }

    /* Cards Grid */
    .feat-grid-sec {
      padding-bottom: 90px;
    }

    .feat-card {
      background: #ffffff;
      border: 1px solid var(--secondary-soft, rgba(24, 203, 150, 0.25));
      border-radius: 20px;
      padding: 0 0 28px 0;
      text-align: center;
      height: 100%;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      overflow: hidden;
    }

    .feat-card:hover {
      transform: translateY(-6px);
      border-color: var(--secondary-color, #18cb96);
      box-shadow: 0 16px 40px var(--primary-soft, rgba(43, 67, 155, 0.14));
    }

    .feat-card-icon {
      width: 100%;
      height: 220px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      background: #f8fafc;
      padding: 6px;
      border-bottom: 1px solid #eef2f6;
    }

    .feat-card-icon img {
      width: 100%;
      height: 100%;
      object-fit: fill;
      border-top-left-radius: 18px;
      border-top-right-radius: 18px;
    }

    .feat-card-content {
      padding: 0 24px;
    }

    .feat-card h3 {
      font-size: 18px;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 12px;
    }

    .feat-card p {
      font-size: 14px;
      line-height: 1.6;
      color: #64748b;
      margin: 0;
    }

    .feat-read-more {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 14px;
      font-size: 14px;
      font-weight: 700;
      color: var(--primary-color, #2b439b) !important;
      text-decoration: none !important;
      transition: all 0.25s ease;
    }

    .feat-read-more:hover {
      color: var(--secondary-text, #0f8f69) !important;
      gap: 10px;
    }

    .feat-read-more i {
      font-size: 12px;
      transition: transform 0.25s ease;
    }

    .feat-read-more:hover i {
      transform: translateX(3px);
    }

    /* Responsive */
     @media (max-width: 1440px) {
      .feat-hero {
        padding: 110px 0 40px;
      }

      
    }
    @media (max-width: 1024px) {
      .feat-hero {
        padding: 100px 0 40px;
      }

      
    }
    @media (max-width: 991px) {
      .feat-hero {
        padding: 50px 0 40px;
      }

      .feat-hero h1 {
        font-size: 34px;
      }

      .feat-section-header h2 {
        font-size: 28px;
      }
    }

    @media (max-width: 575px) {
      .feat-hero h1 {
        font-size: 28px;
      }

      .feat-card-content {
        padding: 0 16px;
      }
    }
  </style>

  <div class="feat-page">

    <!-- HERO SECTION -->
    <section class="feat-hero">
      <div class="container">
        <div class="row align-items-center gy-4 mt-0 md:mt-5">

          <!-- Left Text Content -->
          <div class="col-lg-6 col-md-12">

            <h1>
              Everything You Need to 
              Manage Your <span class="green-text">Insurance Business</span>
            </h1>

            <p class="hero-desc">
              Insuraa is an all-in-one Insurance Agency Management Software that helps insurance agencies, agents, sub-agents and wealth management teams manage policies, customers, renewals, teams, communication and business operations from one powerful platform.
            </p>

            <div class="feat-btn-group">
              <a href="<?php echo base_url('contact-us'); ?>" class="btn feat-btn-primary">
                <i class="fas fa-user-friends"></i> Talk to an Expert
              </a>
            
            </div>
          </div>

          <!-- Right Hero Graphic -->
          <div class="col-lg-6 col-md-12">
            <div class="feat-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/feature-hero.png'); ?>" alt="Insuraa Features Platform" class="img-fluid feat-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- SECTION HEADER -->
    <section class="container">
      <div class="feat-section-header">
        <div class="feat-bar"></div>
        <h2>One Platform. <span class="green-text">Complete Insurance Management.</span></h2>
        <p>
          From policy entry to renewal, customer communication to team management, Insuraa brings your daily insurance operations together in one centralized platform.
        </p>
      </div>
    </section>

    <!-- 8 FEATURES GRID -->
    <section class="container feat-grid-sec">
      <div class="row g-4">

        <!-- Card 1 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f1.png'); ?>" alt="Insuraa AI policy extraction software for automatically extracting insurance policy information">
            </div>
            <div class="feat-card-content">
              <h3>AI Policy Extraction</h3>
              <p>Upload policy documents and automatically extract relevant policy information.</p>
              <a href="<?php echo base_url('ai-policy-extraction'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f2.png'); ?>" alt="Insuraa insurance policy management software for Life and General Insurance">
            </div>
            <div class="feat-card-content">
              <h3>Policy Management</h3>
              <p>Manage Life and General Insurance policies, documents, history and customer information.</p>
              <a href="<?php echo base_url('insurance-policy-management'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f3.png'); ?>" alt="Insuraa insurance renewal management software with renewal alerts and premium calendar">
            </div>
            <div class="feat-card-content">
              <h3>Renewal Management</h3>
              <p>Track upcoming and expired policies with renewal alerts and premium schedules.</p>
              <a href="<?php echo base_url('insurance-renewal-management'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f4.png'); ?>" alt="Insuraa customer management software for insurance agencies with policy portfolios and family management">
            </div>
            <div class="feat-card-content">
              <h3>Customer Management</h3>
              <p>Manage customer profiles, policy portfolios and relationship information.</p>
              <a href="<?php echo base_url('insurance-crm'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f5.png'); ?>" alt="Insuraa agent and sub-agent management software with permissions, business and commission tracking">
            </div>
            <div class="feat-card-content">
              <h3>Agent &amp; Sub-Agent Management</h3>
              <p>Manage your team, permissions, business and commission information.</p>
              <a href="<?php echo base_url('insurance-agent-app'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f6.png'); ?>" alt="Insuraa WhatsApp automation software for insurance renewal reminders and customer communication">
            </div>
            <div class="feat-card-content">
              <h3>WhatsApp Automation</h3>
              <p>Automate renewal reminders, birthday, anniversary and other customer communications.</p>
              <a href="<?php echo base_url('insurance-whatsapp-automation'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 7 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f7.png'); ?>" alt="Insuraa insurance reports and dashboard software for policies, renewals, commissions and agency performance">
            </div>
            <div class="feat-card-content">
              <h3>Reports</h3>
              <p>Monitor policies, renewals, business, commissions and agency performance.</p>
              <a href="<?php echo base_url('insurance-reports'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Card 8 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f8.png'); ?>" alt="Insuraa customizable insurance agency software with custom workflows, reports and integrations">
            </div>
            <div class="feat-card-content">
              <h3>Customization</h3>
              <p>Customize workflows, reports, integrations and features around your business.</p>
              <a href="<?php echo base_url('insurance-customization'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
         <div class="col-12 col-md-6 col-lg-4">
          <div class="feat-card">
            <div class="feat-card-icon">
              <img src="<?php echo base_url('assets/website/imgs/f7.png'); ?>" alt="Insuraa insurance reports and dashboard software for policies, renewals, commissions and agency performance">
            </div>
            <div class="feat-card-content">
              <h3>Dashboard</h3>
              <p>Monitor policies, renewals, business, commissions and agency performance.</p>
              <a href="<?php echo base_url('insurance-software'); ?>" class="feat-read-more">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

      </div>
    </section>

  </div>
</main>