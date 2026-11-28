<main>
  <style>
    .crm-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
    }

    .green-text {
      color: var(--primary-color, #2b439b) !important;
    }

    /* Hero Section */
    .crm-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .crm-badge {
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

    .crm-hero h1 {
      font-size: 44px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .crm-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 20px;
      /* max-width: 540px; */
    }

    .crm-tagline {
      font-size: 16px;
      font-weight: 700;
      color: var(--primary-color, #2b439b);
      margin: 0;
    }

    .crm-btn-primary {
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
      margin-top: 24px;
    }

    .crm-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
    }

    .crm-hero-img-wrap {
      text-align: center;
    }

    .crm-hero-img {
      max-width: 100%;
      height: auto;
    }

    /* 7 Key Feature Cards Section */
    .crm-features-sec {
      padding: 60px 0 80px;
      background: #ffffff;
    }

    .crm-sec-header {
      text-align: center;
      margin-bottom: 48px;
    }

    .crm-sec-tag {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 1px;
      color: var(--primary-color, #2b439b);
      text-transform: uppercase;
      display: block;
      margin-bottom: 10px;
    }

    .crm-sec-header h2 {
      font-size: 36px;
      font-weight: 800;
      color: #111827;
      margin: 0;
    }

    .crm-features-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 16px;
    }

    .crm-feat-card {
      background: #f8fafc;
      border: 1px solid #eef2f6;
      border-radius: 20px;
      padding: 24px 16px;
      text-align: center;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      height: 100%;
    }

    .crm-feat-card:hover {
      border-color: var(--primary-color, #2b439b);
      box-shadow: 0 12px 30px rgba(43, 67, 155, 0.12);
      transform: translateY(-4px);
    }

    .crm-feat-icon {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      margin-bottom: 18px;
      flex-shrink: 0;
    }

    .crm-feat-icon.blue { background: var(--primary-light, #eef2fb); color: var(--primary-color, #2b439b); }
    .crm-feat-icon.green { background: #dcfce7; color: #16a34a; }
    .crm-feat-icon.purple { background: #f3e8ff; color: #9333ea; }
    .crm-feat-icon.orange { background: #ffedd5; color: #ea580c; }
    .crm-feat-icon.sky { background: var(--primary-light, #eef2fb); color: #0284c7; }
    .crm-feat-icon.cyan { background: #cffafe; color: #0891b2; }
    .crm-feat-icon.pink { background: #ffe4e6; color: #e11d48; }

    .crm-feat-card h3 {
      font-size: 15px;
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 8px;
      line-height: 1.3;
    }

    .crm-feat-card p {
      font-size: 12px;
      line-height: 1.5;
      color: #64748b;
      margin: 0;
    }

    /* Experience Highlight Section */
    .crm-experience-sec {
      padding: 50px 0 90px;
      background: linear-gradient(180deg, #ffffff 0%, var(--secondary-light, #e8fbf5) 100%);
    }

    .crm-experience-sec h2 {
      font-size: 38px;
      font-weight: 800;
      line-height: 1.25;
      color: #0f172a;
      margin-bottom: 16px;
    }

    .crm-sec-desc {
      font-size: 16px;
      color: #64748b;
      margin-bottom: 28px;
    }

    .crm-checklist {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .crm-checklist li {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 16px;
      font-weight: 500;
      color: #475569;
      margin-bottom: 14px;
    }

    .crm-checklist li i {
      color: var(--primary-color, #2b439b);
      font-size: 18px;
      flex-shrink: 0;
    }

    /* UI Dashboard Visual Mockup */
    .crm-dashboard-visual {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 24px;
      padding: 24px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
      position: relative;
    }

    .crm-dash-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 20px;
    }

    .crm-dash-title {
      font-size: 18px;
      font-weight: 800;
      color: #1e293b;
      margin: 0;
    }

    .crm-add-btn {
      background: var(--primary-color, #2b439b);
      color: #ffffff;
      border: none;
      border-radius: 50px;
      padding: 6px 16px;
      font-size: 12px;
      font-weight: 700;
    }

    .crm-customer-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 10px;
    }

    .crm-customer-row {
      background: #f8fafc;
      border-radius: 12px;
    }

    .crm-customer-cell {
      padding: 12px 14px;
      font-size: 13px;
      vertical-align: middle;
    }

    .crm-customer-cell:first-child { border-radius: 12px 0 0 12px; }
    .crm-customer-cell:last-child { border-radius: 0 12px 12px 0; }

    .crm-user-info {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .crm-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: #cbd5e1;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      color: #ffffff;
      font-size: 14px;
      flex-shrink: 0;
    }

    .crm-status-badge {
      padding: 4px 12px;
      border-radius: 50px;
      font-size: 11px;
      font-weight: 700;
    }

    .badge-active { background: #dcfce7; color: #15803d; }
    .badge-follow { background: #fef3c7; color: #b45309; }

    /* Floating Customers Count Badge */
    .total-cust-badge {
      position: absolute;
      bottom: -18px;
      left: -18px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 12px 20px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .total-cust-badge i {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: var(--primary-light, #eef2fb);
      color: var(--primary-color, #2b439b);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
    }

    .total-cust-info h5 {
      font-size: 18px;
      font-weight: 800;
      color: #0f172a;
      margin: 0;
      line-height: 1.2;
    }

    .total-cust-info p {
      font-size: 11px;
      color: #64748b;
      margin: 0;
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
    @media (max-width: 1199px) {
      .crm-features-grid {
        grid-template-columns: repeat(4, 1fr);
      }
    }

    @media (max-width: 991px) {
      .crm-hero h1 { font-size: 34px; }
      .crm-experience-sec h2 { font-size: 28px; }
      .crm-features-grid { grid-template-columns: repeat(3, 1fr); }
      .ai-cta-banner { padding: 36px 24px; }
      .ai-cta-banner h2 { font-size: 28px; }
      .crm-dashboard-visual { margin-bottom: 30px; }
    }

    @media (max-width: 767px) {
      .crm-features-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 575px) {
      .crm-hero h1 { font-size: 28px; }
      .crm-features-grid { grid-template-columns: 1fr; }
    }
  </style>

  <div class="crm-page">

    <!-- HERO SECTION -->
    <section class="crm-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Text Content -->
          <div class="col-lg-6">
            <span class="crm-badge">
              <i class="fas fa-users"></i> CUSTOMER MANAGEMENT
            </span>

            <h1>
              Manage Every Customer<br>
              From <span class="green-text">One Place</span>
            </h1>

            <p class="hero-desc">
              Keep your customer information and insurance portfolio organized with a centralized customer management system.
            </p>

            <p class="crm-tagline">
              — One customer. Complete insurance view.
            </p>

            <div>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn crm-btn-primary">
                Explore Customer Management <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Right Graphic -->
          <div class="col-lg-6">
            <div class="crm-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/f4.png'); ?>" alt="Customer Management System" class="img-fluid crm-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 7 KEY FEATURES GRID SECTION -->
    <section class="crm-features-sec">
      <div class="container">

        <div class="crm-sec-header">
          <span class="crm-sec-tag">— MANAGE CUSTOMER INFORMATION —</span>
          <h2>Key <span class="green-text">Features</span></h2>
        </div>

        <div class="crm-features-grid">

          <!-- Feature 1 -->
          <div class="crm-feat-card">
            <div class="crm-feat-icon blue">
              <i class="fas fa-user"></i>
            </div>
            <h3>Customer profile</h3>
            <p>View and manage complete customer profiles.</p>
          </div>

          <!-- Feature 2 -->
          <div class="crm-feat-card">
            <div class="crm-feat-icon green">
              <i class="fas fa-phone-alt"></i>
            </div>
            <h3>Contact information</h3>
            <p>Keep phone, email and address details updated.</p>
          </div>

          <!-- Feature 3 -->
          <div class="crm-feat-card">
            <div class="crm-feat-icon purple">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>Policy portfolio</h3>
            <p>See all policies and coverage details.</p>
          </div>

          <!-- Feature 4 -->
          <div class="crm-feat-card">
            <div class="crm-feat-icon orange">
              <i class="fas fa-file-alt"></i>
            </div>
            <h3>Policy documents</h3>
            <p>Store and access important policy documents.</p>
          </div>

          <!-- Feature 5 -->
          <div class="crm-feat-card">
            <div class="crm-feat-icon sky">
              <i class="fas fa-calendar-alt"></i>
            </div>
            <h3>Renewal information</h3>
            <p>Track renewal dates and get reminders.</p>
          </div>

          <!-- Feature 6 -->
          <div class="crm-feat-card">
            <div class="crm-feat-icon cyan">
              <i class="fas fa-history"></i>
            </div>
            <h3>Customer history</h3>
            <p>View past interactions, payments and activities.</p>
          </div>

          <!-- Feature 7 -->
          <div class="crm-feat-card">
            <div class="crm-feat-icon pink">
              <i class="fas fa-bell"></i>
            </div>
            <h3>Follow-up information</h3>
            <p>Manage follow-ups and next actions easily.</p>
          </div>

        </div>

      </div>
    </section>

    <!-- EXPERIENCE HIGHLIGHT SECTION -->
    <section class="crm-experience-sec">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left UI Dashboard Visual Mockup -->
          <div class="col-lg-6">
            <div class="crm-dashboard-visual">
              <div class="crm-dash-header">
                <h4 class="crm-dash-title">Customers</h4>
                <button class="crm-add-btn">+ Add Customer</button>
              </div>

              <table class="crm-customer-table">
                <tbody>
                  <!-- Customer 1 -->
                  <tr class="crm-customer-row">
                    <td class="crm-customer-cell">
                      <div class="crm-user-info">
                        <div class="crm-avatar" style="background: #3b82f6;">RS</div>
                        <div>
                          <strong style="color: #1e293b; display: block; font-size: 13px;">Rohan Sharma</strong>
                          <span style="font-size: 11px; color: #94a3b8;">CUST001</span>
                        </div>
                      </div>
                    </td>
                    <td class="crm-customer-cell">
                      <span class="crm-status-badge badge-active">Active</span>
                    </td>
                    <td class="crm-customer-cell text-muted" style="font-size: 12px;">
                      +91 98765 43210
                    </td>
                  </tr>

                  <!-- Customer 2 -->
                  <tr class="crm-customer-row">
                    <td class="crm-customer-cell">
                      <div class="crm-user-info">
                        <div class="crm-avatar" style="background: #ec4899;">PP</div>
                        <div>
                          <strong style="color: #1e293b; display: block; font-size: 13px;">Priya Patel</strong>
                          <span style="font-size: 11px; color: #94a3b8;">CUST002</span>
                        </div>
                      </div>
                    </td>
                    <td class="crm-customer-cell">
                      <span class="crm-status-badge badge-active">Active</span>
                    </td>
                    <td class="crm-customer-cell text-muted" style="font-size: 12px;">
                      +91 87654 32109
                    </td>
                  </tr>

                  <!-- Customer 3 -->
                  <tr class="crm-customer-row">
                    <td class="crm-customer-cell">
                      <div class="crm-user-info">
                        <div class="crm-avatar" style="background: var(--primary-color, #2b439b);">AS</div>
                        <div>
                          <strong style="color: #1e293b; display: block; font-size: 13px;">Amit Singh</strong>
                          <span style="font-size: 11px; color: #94a3b8;">CUST003</span>
                        </div>
                      </div>
                    </td>
                    <td class="crm-customer-cell">
                      <span class="crm-status-badge badge-active">Active</span>
                    </td>
                    <td class="crm-customer-cell text-muted" style="font-size: 12px;">
                      +91 76543 21098
                    </td>
                  </tr>

                  <!-- Customer 4 -->
                  <tr class="crm-customer-row">
                    <td class="crm-customer-cell">
                      <div class="crm-user-info">
                        <div class="crm-avatar" style="background: #f59e0b;">NG</div>
                        <div>
                          <strong style="color: #1e293b; display: block; font-size: 13px;">Neha Gupta</strong>
                          <span style="font-size: 11px; color: #94a3b8;">CUST004</span>
                        </div>
                      </div>
                    </td>
                    <td class="crm-customer-cell">
                      <span class="crm-status-badge badge-follow">Follow-up</span>
                    </td>
                    <td class="crm-customer-cell text-muted" style="font-size: 12px;">
                      +91 65432 10987
                    </td>
                  </tr>
                </tbody>
              </table>

              <!-- Floating Total Customers Badge -->
              <div class="total-cust-badge">
                <i class="fas fa-user-friends"></i>
                <div class="total-cust-info">
                  <p>Total Customers</p>
                  <h5>248 <span style="font-size: 11px; color: #16a34a;">↑ +12%</span></h5>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Text Content -->
          <div class="col-lg-6">
            <span class="crm-sec-tag text-start">— CUSTOMER MANAGEMENT</span>
            <h2>
              Everything You Need for<br>
              a Better <span class="green-text">Customer Experience</span>
            </h2>

            <p class="crm-sec-desc">
              Organize, track and manage your customers efficiently — all in one place.
            </p>

            <ul class="crm-checklist">
              <li><i class="fas fa-check-circle"></i> View complete customer profiles and history</li>
              <li><i class="fas fa-check-circle"></i> Track policy portfolio and renewals</li>
              <li><i class="fas fa-check-circle"></i> Manage documents and follow-ups</li>
              <li><i class="fas fa-check-circle"></i> Improve communication and retention</li>
              <li><i class="fas fa-check-circle"></i> Build stronger customer relationships</li>
            </ul>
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
