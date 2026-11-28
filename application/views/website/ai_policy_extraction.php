<main>
  <style>
    .ai-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
    }

    .green-text {
      color: var(--primary-color, #2b439b) !important;
    }

    /* Hero Section */
    .ai-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .ai-badge {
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
    }

    .ai-hero h1 {
      font-size: 44px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .ai-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 32px;
      /* max-width: 520px; */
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
    }

    .ai-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
    }

    .ai-btn-outline {
      background: #ffffff;
      color: var(--primary-color, #2b439b) !important;
      border-radius: 50px;
      padding: 12px 28px;
      font-weight: 700;
      font-size: 15px;
      border: 1.5px solid var(--primary-color, #2b439b);
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
    }

    .ai-btn-outline:hover {
      background: var(--secondary-light, #e8fbf5);
      transform: translateY(-2px);
    }

    .ai-hero-img-wrap {
      text-align: center;
    }

    .ai-hero-img {
      max-width: 100%;
      height: auto;
    }

    /* Section Tag & Headers */
    .ai-sec-header {
      text-align: center;
      margin-bottom: 48px;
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

    .ai-sec-header h2 {
      font-size: 36px;
      font-weight: 800;
      color: #111827;
      margin-bottom: 12px;
    }

    .ai-sec-desc {
      font-size: 16px;
      color: #64748b;
      margin: 0 auto;
      max-width: 600px;
    }

    /* Workflow Steps */
    .ai-workflow-sec {
      padding: 30px 0;
      background: #ffffff;
    }

    .ai-steps-wrap {
      display: flex;
      /* align-items: flex-start; */
      justify-content: space-between;
      gap: 12px;
      position: relative;
    }

    .ai-step-card {
      background: #ffffff;
      border: 1px solid #eef2f6;
      border-radius: 18px;
      padding: 24px 16px;
      text-align: center;
      flex: 1;
      position: relative;
      transition: all 0.3s ease;
    }

    .ai-step-card:hover {
      border-color: var(--primary-color, #2b439b);
      box-shadow: 0 10px 30px rgba(43, 67, 155, 0.12);
      transform: translateY(-4px);
    }

    .ai-step-num {
      position: absolute;
      top: -14px;
      left: 16px;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--primary-color, #2b439b);
      color: #ffffff;
      font-size: 13px;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .ai-step-icon {
      width: 56px;
      height: 56px;
      border-radius: 50%;
      margin: 10px auto 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
    }

    .ai-step-icon.blue { background: var(--primary-light, #eef2fb); color: var(--primary-color, #2b439b); }
    .ai-step-icon.green { background: #dcfce7; color: #16a34a; }
    .ai-step-icon.purple { background: #f3e8ff; color: #9333ea; }
    .ai-step-icon.sky { background: var(--primary-light, #eef2fb); color: #0284c7; }
    .ai-step-icon.mint { background: var(--secondary-light, #e8fbf5); color: var(--primary-color, #2b439b); }

    .ai-step-card h3 {
      font-size: 16px;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 8px;
    }

    .ai-step-card p {
      font-size: 13px;
      line-height: 1.5;
      color: #64748b;
      margin: 0;
    }

    .ai-step-arrow {
      display: flex;
      align-items: center;
      justify-content: center;
      color: #cbd5e1;
      font-size: 16px;
      padding-top: 50px;
    }

    /* Benefits Section */
    .ai-benefits-sec {
      padding: 80px 0;
      background: #f8fafc;
    }

    .ai-benefits-grid {
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      gap: 18px;
    }

    .ai-benefit-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 18px;
      padding: 28px 20px;
      text-align: center;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .ai-benefit-card:hover {
      border-color: var(--primary-color, #2b439b);
      box-shadow: 0 12px 30px rgba(43, 67, 155, 0.12);
      transform: translateY(-4px);
    }

    .ai-benefit-icon {
      width: 52px;
      height: 52px;
      border-radius: 16px;
      background: var(--secondary-light, #e8fbf5);
      color: var(--primary-color, #2b439b);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 18px;
    }

    .ai-benefit-card h3 {
      font-size: 16px;
      font-weight: 700;
      color: #1e293b;
      line-height: 1.4;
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

    /* Responsive */
    @media (max-width: 991px) {
      .ai-hero h1 { font-size: 34px; }
      .ai-sec-header h2 { font-size: 28px; }
      .ai-steps-wrap { flex-direction: column; gap: 24px; }
      .ai-step-arrow { display: none; }
      .ai-benefits-grid { grid-template-columns: repeat(2, 1fr); }
      .ai-cta-banner { padding: 36px 24px; }
      .ai-cta-banner h2 { font-size: 28px; }
       

    }

    @media (max-width: 575px) {
      .ai-hero h1 { font-size: 28px; }
      .ai-benefits-grid { grid-template-columns: 1fr; }
    }
  </style>

  <div class="ai-page">

    <!-- HERO SECTION -->
    <section class="ai-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Text Content -->
          <div class="col-lg-6">
            <span class="ai-badge">
              ✨ AI-Powered Policy Extraction
            </span>

            <h1>
              Stop Entering Policy
              Data <span class="green-text">Manually</span>
            </h1>

            <p class="hero-desc">
              Upload an insurance policy document and let Insuraa's AI-powered policy extraction system read the document and capture relevant policy information.
            </p>

            <div>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn ai-btn-primary">
                Explore AI Policy Extraction <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Right Graphic -->
          <div class="col-lg-6">
            <div class="ai-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/f1.png'); ?>" alt="AI Policy Extraction System" class="img-fluid ai-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- WORKFLOW SECTION -->
    <section class="ai-workflow-sec" id="workflow">
      <div class="container">

        <div class="ai-sec-header">
          <span class="ai-sec-tag">— WORKFLOW —</span>
          <h2>From Document to Digital — In <span class="green-text">5 Simple Steps</span></h2>
          <p class="ai-sec-desc">Our AI-powered system makes policy extraction fast, accurate and effortless.</p>
        </div>

        <div class="ai-steps-wrap">

          <!-- Step 1 -->
          <div class="ai-step-card">
            <span class="ai-step-num">1</span>
            <div class="ai-step-icon blue">
              <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <h3>Upload Policy</h3>
            <p>Upload your insurance policy document in PDF or image format.</p>
          </div>

          <div class="ai-step-arrow"><i class="fas fa-arrow-right"></i></div>

          <!-- Step 2 -->
          <div class="ai-step-card">
            <span class="ai-step-num">2</span>
            <div class="ai-step-icon green">
              <i class="fas fa-microchip"></i>
            </div>
            <h3>AI Reads Document</h3>
            <p>Our AI scans and understands the document content.</p>
          </div>

          <div class="ai-step-arrow"><i class="fas fa-arrow-right"></i></div>

          <!-- Step 3 -->
          <div class="ai-step-card">
            <span class="ai-step-num">3</span>
            <div class="ai-step-icon purple">
              <i class="fas fa-file-invoice"></i>
            </div>
            <h3>Extract Policy Information</h3>
            <p>Relevant policy data is extracted with high accuracy.</p>
          </div>

          <div class="ai-step-arrow"><i class="fas fa-arrow-right"></i></div>

          <!-- Step 4 -->
          <div class="ai-step-card">
            <span class="ai-step-num">4</span>
            <div class="ai-step-icon sky">
              <i class="fas fa-database"></i>
            </div>
            <h3>Add to Insuraa</h3>
            <p>Information is added to your Insuraa system automatically.</p>
          </div>

          <div class="ai-step-arrow"><i class="fas fa-arrow-right"></i></div>

          <!-- Step 5 -->
          <div class="ai-step-card">
            <span class="ai-step-num">5</span>
            <div class="ai-step-icon mint">
              <i class="fas fa-chart-line"></i>
            </div>
            <h3>Manage &amp; Track Policy</h3>
            <p>View, manage and track policies from your dashboard.</p>
          </div>

        </div>

      </div>
    </section>

    <!-- BENEFITS SECTION -->
    <section class="ai-benefits-sec">
      <div class="container">

        <div class="ai-sec-header">
          <span class="ai-sec-tag">— BENEFITS —</span>
          <h2>Why Choose <span class="green-text">AI Policy Extraction?</span></h2>
          <p class="ai-sec-desc">Save time, reduce errors and work smarter with Insuraa's intelligent policy extraction.</p>
        </div>

        <div class="ai-benefits-grid">

          <div class="ai-benefit-card">
            <div class="ai-benefit-icon">
              <i class="far fa-clock"></i>
            </div>
            <h3>Reduce repetitive data entry</h3>
          </div>

          <div class="ai-benefit-card">
            <div class="ai-benefit-icon">
              <i class="fas fa-user-friends"></i>
            </div>
            <h3>Save team time</h3>
          </div>

          <div class="ai-benefit-card">
            <div class="ai-benefit-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>Reduce manual work</h3>
          </div>

          <div class="ai-benefit-card">
            <div class="ai-benefit-icon">
              <i class="fas fa-bolt"></i>
            </div>
            <h3>Faster policy onboarding</h3>
          </div>

          <div class="ai-benefit-card">
            <div class="ai-benefit-icon">
              <i class="fas fa-database"></i>
            </div>
            <h3>Centralized policy records</h3>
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
