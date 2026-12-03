<?php i18n_load('feat_dashboard'); /* text: application/language/<language>/feat_dashboard_lang.php */ ?>
<main>
  <style>
    .dash-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
      overflow-x: hidden;
    }

    .green-text {
      color: var(--primary-color, #2b439b) !important;
    }

    /* Hero Section */
    .dash-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .dash-badge {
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

    .dash-badge i {
      font-size: 13px;
    }

    .dash-hero h1 {
      font-size: 46px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .dash-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 32px;
      /* max-width: 520px; */
    }

    .dash-btn-primary {
      background: var(--primary-color, #2b439b);
      color: #ffffff !important;
      border-radius: 6px;
      padding: 12px 28px;
      font-weight: 700;
      font-size: 15px;
      border: 2px solid var(--primary-color, #2b439b);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px rgba(43, 67, 155, 0.25);
      text-decoration: none;
    }

    .dash-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      color: #ffffff !important;
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
    }

    .dash-hero-img-wrap {
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dash-hero-img {
      max-width: 100%;
      height: auto;
      filter: drop-shadow(0 15px 35px rgba(0, 0, 0, 0.05));
      transition: transform 0.35s ease;
    }

    .dash-hero-img:hover {
      transform: translateY(-4px);
    }

    /* Section Header */
    .dash-sec-header {
      text-align: center;
      margin-bottom: 48px;
    }

    .dash-sec-tag {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: var(--primary-color, #2b439b);
      text-transform: uppercase;
      display: inline-flex;
      align-items: center;
      gap: 14px;
    }

    .dash-sec-tag::before,
    .dash-sec-tag::after {
      content: "";
      display: inline-block;
      width: 28px;
      height: 2px;
      background: var(--primary-color, #2b439b);
      border-radius: 2px;
    }

    /* Dashboard Metrics Section */
    .dash-metrics-sec {
      padding: 0px 0 80px;
      background: #ffffff;
    }

    .dash-metric-card {
      background: #ffffff;
      border: 1px solid #edf2f7;
      border-radius: 22px;
      padding: 32px 28px;
      position: relative;
      overflow: hidden;
      transition: all 0.35s ease;
      height: 100%;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
    }

    .dash-metric-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.07);
      border-color: #e2e8f0;
    }

    .metric-icon-wrap {
      width: 58px;
      height: 58px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 22px;
      transition: transform 0.3s ease;
    }

    .dash-metric-card:hover .metric-icon-wrap {
      transform: scale(1.05);
    }

    /* Metric Icon Color Themes */
    .metric-icon-wrap.blue {
      background: var(--primary-light, #eef2fb);
      color: #3b82f6;
    }

    .metric-icon-wrap.green {
      background: var(--secondary-light, #e8fbf5);
      color: var(--secondary-text, #0f8f69);
    }

    .metric-icon-wrap.orange {
      background: #fff7ed;
      color: #f97316;
    }

    .metric-icon-wrap.purple {
      background: #faf5ff;
      color: #9333ea;
    }

    .metric-icon-wrap.teal {
      background: #f0fdfa;
      color: #0d9488;
    }

    .metric-icon-wrap.rose {
      background: #fff1f2;
      color: #e11d48;
    }

    .metric-title {
      font-size: 19px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 6px;
    }

    .metric-subtitle {
      font-size: 14px;
      color: #64748b;
      margin-bottom: 24px;
      line-height: 1.5;
    }

    .metric-value {
      font-size: 32px;
      font-weight: 800;
      color: #0f172a;
      letter-spacing: -0.5px;
      margin-top: auto;
      position: relative;
      z-index: 2;
    }

    /* Wave Background Graphic in bottom-right */
    .metric-wave-blob {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 150px;
      height: 110px;
      pointer-events: none;
      z-index: 1;
      opacity: 0.85;
      transition: transform 0.35s ease;
    }

    .dash-metric-card:hover .metric-wave-blob {
      transform: scale(1.08);
    }

    .metric-wave-blob.blue { color: #ebf4ff; }
    .metric-wave-blob.green { color: #eafaf1; }
    .metric-wave-blob.orange { color: #fff3e8; }
    .metric-wave-blob.purple { color: #f7edff; }
    .metric-wave-blob.teal { color: #e4faf6; }
    .metric-wave-blob.rose { color: #fdecee; }

    /* Round Arrow Button */
    .metric-arrow-btn {
      position: absolute;
      bottom: 24px;
      right: 24px;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      z-index: 2;
      transition: all 0.3s ease;
    }

    .dash-metric-card:hover .metric-arrow-btn {
      transform: translateX(3px) scale(1.08);
    }

    .metric-arrow-btn.blue { background: var(--primary-light, #eef2fb); color: var(--primary-color, #2b439b); }
    .metric-arrow-btn.green { background: var(--secondary-light, #e8fbf5); color: #059669; }
    .metric-arrow-btn.orange { background: #ffedd5; color: #ea580c; }
    .metric-arrow-btn.purple { background: #f3e8ff; color: #9333ea; }
    .metric-arrow-btn.teal { background: #ccfbf1; color: #0f766e; }
    .metric-arrow-btn.rose { background: #ffe4e6; color: #e11d48; }

    /* CTA Banner Section (exact from ai_policy_extraction.php) */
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

    .cta-mini-dash {
      display: inline-block;
      width: 28px;
      height: 3px;
      background: var(--primary-color, #2b439b);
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
      text-decoration: none;
    }

    .ai-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
      color: #ffffff !important;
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
      .dash-hero {
        padding: 100px 0 50px;
      }
      .dash-hero h1 {
        font-size: 34px;
      }
      .ai-cta-banner {
        padding: 36px 24px;
      }
      .ai-cta-banner h2 {
        font-size: 28px;
      }
      .dash-metrics-sec {
        padding: 40px 0 60px;
      }
    }

    @media (max-width: 575px) {
      .dash-hero h1 {
        font-size: 28px;
      }
      .metric-value {
        font-size: 28px;
      }
      .dash-metric-card {
        padding: 26px 22px;
      }
    }
  </style>

  <div class="dash-page">

    <!-- HERO SECTION -->
    <section class="dash-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Content -->
          <div class="col-lg-6">
            <span class="dash-badge">
              <i class="fas fa-th-large"></i> <?php echo t_html('feat_dashboard.001'); ?>

            <h1>
              <?php echo t_html('feat_dashboard.002'); ?>
            </h1>

            <p class="hero-desc">
              <?php echo t_html('feat_dashboard.003'); ?>
            </p>

            <div>
              <a href="<?php echo lurl('contact-us'); ?>" class="btn dash-btn-primary">
                <i class="fas fa-user-friends"></i> <?php echo t_html('feat_dashboard.004'); ?>
              </a>
            </div>
          </div>

          <!-- Right Hero Graphic -->
          <div class="col-lg-6">
            <div class="dash-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/dashboard_hero.png'); ?>" alt="See Your Insurance Business at a Glance - Insuraa Dashboard" class="img-fluid dash-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- DASHBOARD METRICS SECTION -->
    <section class="dash-metrics-sec">
      <div class="container">

        <!-- Section Tag -->
        <div class="dash-sec-header">
          <?php echo t_html('feat_dashboard.005'); ?>
        </div>

        <div class="row g-4">

          <!-- Card 1: Customers -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="dash-metric-card">
              <div class="metric-icon-wrap blue">
                <i class="fas fa-users"></i>
              </div>
              <h3 class="metric-title"><?php echo t_html('feat_dashboard.006'); ?></h3>
              <p class="metric-subtitle"><?php echo t_html('feat_dashboard.007'); ?></p>
              <div class="metric-value">1,248</div>

              <!-- Wave blob -->
              <svg class="metric-wave-blob blue" viewBox="0 0 160 120" preserveAspectRatio="none">
                <path d="M40,120 C75,75 110,50 160,25 L160,120 Z" fill="currentColor"/>
              </svg>

              <!-- Arrow button -->
              <div class="metric-arrow-btn blue">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>

          <!-- Card 2: Active Policies -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="dash-metric-card">
              <div class="metric-icon-wrap green">
                <i class="fas fa-shield-alt"></i>
              </div>
              <h3 class="metric-title"><?php echo t_html('feat_dashboard.008'); ?></h3>
              <p class="metric-subtitle"><?php echo t_html('feat_dashboard.009'); ?></p>
              <div class="metric-value">1,032</div>

              <!-- Wave blob -->
              <svg class="metric-wave-blob green" viewBox="0 0 160 120" preserveAspectRatio="none">
                <path d="M40,120 C75,75 110,50 160,25 L160,120 Z" fill="currentColor"/>
              </svg>

              <!-- Arrow button -->
              <div class="metric-arrow-btn green">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>

          <!-- Card 3: Upcoming Renewals -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="dash-metric-card">
              <div class="metric-icon-wrap orange">
                <i class="far fa-calendar-alt"></i>
              </div>
              <h3 class="metric-title"><?php echo t_html('feat_dashboard.010'); ?></h3>
              <p class="metric-subtitle"><?php echo t_html('feat_dashboard.011'); ?></p>
              <div class="metric-value">456</div>

              <!-- Wave blob -->
              <svg class="metric-wave-blob orange" viewBox="0 0 160 120" preserveAspectRatio="none">
                <path d="M40,120 C75,75 110,50 160,25 L160,120 Z" fill="currentColor"/>
              </svg>

              <!-- Arrow button -->
              <div class="metric-arrow-btn orange">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>

          <!-- Card 4: Premium -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="dash-metric-card">
              <div class="metric-icon-wrap purple">
                <i class="fas fa-rupee-sign"></i>
              </div>
              <h3 class="metric-title"><?php echo t_html('feat_dashboard.012'); ?></h3>
              <p class="metric-subtitle"><?php echo t_html('feat_dashboard.013'); ?></p>
              <div class="metric-value">₹ 4,85,760</div>

              <!-- Wave blob -->
              <svg class="metric-wave-blob purple" viewBox="0 0 160 120" preserveAspectRatio="none">
                <path d="M40,120 C75,75 110,50 160,25 L160,120 Z" fill="currentColor"/>
              </svg>

              <!-- Arrow button -->
              <div class="metric-arrow-btn purple">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>

          <!-- Card 5: Business -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="dash-metric-card">
              <div class="metric-icon-wrap teal">
                <i class="fas fa-chart-line"></i>
              </div>
              <h3 class="metric-title"><?php echo t_html('feat_dashboard.014'); ?></h3>
              <p class="metric-subtitle"><?php echo t_html('feat_dashboard.015'); ?></p>
              <div class="metric-value">₹ 7,32,450</div>

              <!-- Wave blob -->
              <svg class="metric-wave-blob teal" viewBox="0 0 160 120" preserveAspectRatio="none">
                <path d="M40,120 C75,75 110,50 160,25 L160,120 Z" fill="currentColor"/>
              </svg>

              <!-- Arrow button -->
              <div class="metric-arrow-btn teal">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
          </div>

          <!-- Card 6: Commission -->
          <div class="col-lg-4 col-md-6 col-12">
            <div class="dash-metric-card">
              <div class="metric-icon-wrap rose">
                <i class="fas fa-donate"></i>
              </div>
              <h3 class="metric-title"><?php echo t_html('feat_dashboard.016'); ?></h3>
              <p class="metric-subtitle"><?php echo t_html('feat_dashboard.017'); ?></p>
              <div class="metric-value">₹ 1,12,430</div>

              <!-- Wave blob -->
              <svg class="metric-wave-blob rose" viewBox="0 0 160 120" preserveAspectRatio="none">
                <path d="M40,120 C75,75 110,50 160,25 L160,120 Z" fill="currentColor"/>
              </svg>

              <!-- Arrow button -->
              <div class="metric-arrow-btn rose">
                <i class="fas fa-arrow-right"></i>
              </div>
            </div>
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
              <?php echo t_html('feat_dashboard.018'); ?>
              <h2 class="text-white">
                <?php echo t_html('feat_dashboard.019'); ?>
              </h2>

              <p class="desc">
                <?php echo t_html('feat_dashboard.020'); ?>
              </p>

              <div>
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn ai-btn-primary">
                  <?php echo t_html('feat_dashboard.021'); ?> <i class="fas fa-arrow-right"></i>
                </a>
              </div>

              <p class="mt-3 text-white-50 small mb-0">
                <?php echo t_html('feat_dashboard.022'); ?>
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
