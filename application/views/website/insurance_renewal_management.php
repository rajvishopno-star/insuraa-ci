<main>
  <style>
    .renewal-mgmt-page {
      font-family: inherit;
      color: #1e293b;
      background: #ffffff;
    }

    .green-text {
      color: var(--primary-color, #2b439b) !important;
    }

    /* Hero Section */
    .renewal-hero {
      padding: 130px 0 60px;
      background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }

    .renewal-badge {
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

    .renewal-hero h1 {
      font-size: 44px;
      line-height: 1.2;
      font-weight: 800;
      color: #111827;
      margin-bottom: 20px;
    }

    .renewal-hero p.hero-desc {
      font-size: 16px;
      line-height: 1.7;
      color: #4b5563;
      margin-bottom: 32px;
      max-width: 540px;
    }

    .renewal-btn-primary, .ai-btn-primary {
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

    .renewal-btn-primary:hover, .ai-btn-primary:hover {
      background: var(--primary-hover, #21347a);
      border-color: var(--primary-hover, #21347a);
      transform: translateY(-2px);
      box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
    }

    .renewal-hero-img-wrap {
      text-align: center;
    }

    .renewal-hero-img {
      max-width: 100%;
      height: auto;
    }

    /* 4 Status Category Cards Section */
    .status-cards-sec {
      padding: 50px 0 70px;
      background: #ffffff;
    }

    .status-card {
      border-radius: 20px;
      padding: 28px 22px;
      height: 100%;
      transition: all 0.3s ease;
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .status-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 14px 30px rgba(0, 0, 0, 0.06);
    }

    .status-card.card-urgent {
      background: #fff5f5;
      border: 1px solid #fee2e2;
    }

    .status-card.card-upcoming {
      background: #fffbeb;
      border: 1px solid #fef3c7;
    }

    .status-card.card-later {
      background: #f0f9ff;
      border: 1px solid var(--primary-light, #eef2fb);
    }

    .status-card.card-expired {
      background: #f8fafc;
      border: 1px solid #f1f5f9;
    }

    .status-card-icon {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      margin-bottom: 20px;
    }

    .urgent-icon { background: #fee2e2; color: #ef4444; }
    .upcoming-icon { background: #fef3c7; color: #f59e0b; }
    .later-icon { background: var(--primary-light, #eef2fb); color: #3b82f6; }
    .expired-icon { background: #e2e8f0; color: #64748b; }

    .status-card h3 {
      font-size: 22px;
      font-weight: 800;
      color: #0f172a;
      margin-bottom: 10px;
    }

    .status-tag {
      display: inline-block;
      padding: 5px 16px;
      border-radius: 50px;
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 14px;
    }

    .tag-urgent { background: #ef4444; color: #ffffff; }
    .tag-upcoming { background: #f59e0b; color: #ffffff; }
    .tag-later { background: #60a5fa; color: #ffffff; }
    .tag-expired { background: #cbd5e1; color: #334155; }

    .status-card p {
      font-size: 14px;
      color: #64748b;
      margin: 0;
      line-height: 1.5;
    }

    /* Premium Calendar Section */
    .calendar-feature-sec {
      padding: 70px 0 90px;
      background: linear-gradient(180deg, #ffffff 0%, var(--secondary-light, #e8fbf5) 100%);
    }

    .calendar-feature-sec h2 {
      font-size: 38px;
      font-weight: 800;
      line-height: 1.25;
      color: #0f172a;
      margin-bottom: 24px;
    }

    .feature-checklist {
      list-style: none;
      padding: 0;
      margin: 0 0 32px 0;
    }

    .feature-checklist li {
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 16px;
      font-weight: 500;
      color: #475569;
      margin-bottom: 14px;
    }

    .feature-checklist li i {
      color: var(--primary-color, #2b439b);
      font-size: 18px;
      flex-shrink: 0;
    }

    /* Calendar Visual Mockup */
    .calendar-visual-wrap {
      position: relative;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 24px;
      padding: 20px 22px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
    }

    .calendar-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      flex-wrap: nowrap;
      margin-bottom: 16px;
      padding-bottom: 12px;
      border-bottom: 1px solid #f1f5f9;
    }

    .calendar-header h4 {
      font-size: 16px;
      font-weight: 800;
      color: #1e293b;
      margin: 0;
      white-space: nowrap;
    }

    .calendar-nav-wrap {
      display: flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
      flex-shrink: 0;
    }

    .calendar-nav-btn {
      background: none;
      border: none;
      color: #94a3b8;
      font-size: 13px;
      cursor: pointer;
      padding: 2px 6px;
    }

    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 6px;
      text-align: center;
    }

    .calendar-day-head {
      font-size: 12px;
      font-weight: 700;
      color: #64748b;
      padding-bottom: 8px;
    }

    .calendar-date-cell {
      aspect-ratio: 1;
      max-width: 36px;
      width: 100%;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      font-weight: 600;
      color: #334155;
      border-radius: 50%;
      position: relative;
    }

    .date-active-green { background: var(--primary-color, #2b439b); color: #ffffff; font-weight: 700; }
    .date-active-red { background: #ef4444; color: #ffffff; font-weight: 700; }
    .date-active-yellow { background: #f59e0b; color: #ffffff; font-weight: 700; }
    .date-active-blue { background: #3b82f6; color: #ffffff; font-weight: 700; }
    .date-active-purple { background: #a855f7; color: #ffffff; font-weight: 700; }

    /* Calendar Legend Side Overlay */
    .calendar-legend-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 18px;
      padding: 16px 18px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      height: 100%;
    }

    .legend-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-bottom: 10px;
      font-size: 13px;
    }

    .legend-item:last-child { margin-bottom: 0; }

    .legend-info {
      display: flex;
      align-items: center;
      gap: 8px;
      min-width: 0;
    }

    .legend-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .legend-dot.green { background: var(--primary-color, #2b439b); }
    .legend-dot.yellow { background: #f59e0b; }
    .legend-dot.blue { background: #3b82f6; }
    .legend-dot.red { background: #ef4444; }

    .legend-name {
      font-weight: 700;
      color: #1e293b;
      white-space: nowrap;
    }

    .legend-count {
      color: #64748b;
      font-size: 12px;
      white-space: nowrap;
      flex-shrink: 0;
    }

    /* Floating Collected Badge */
    .collected-badge-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 16px;
      padding: 14px 18px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
      display: flex;
      align-items: center;
      gap: 12px;
      margin-top: 0;
    }

    .collected-badge-card i {
      font-size: 24px;
      color: var(--primary-color, #2b439b);
      flex-shrink: 0;
    }

    .collected-info p { margin: 0; }
    .collected-title { font-size: 12px; font-weight: 700; color: #1e293b; white-space: nowrap; }
    .collected-sub { font-size: 11px; color: #64748b; white-space: nowrap; }
    .collected-amount { font-size: 15px; font-weight: 800; color: var(--primary-color, #2b439b); margin-top: 2px !important; white-space: nowrap; }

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
      .renewal-hero h1 { font-size: 34px; }
      .calendar-feature-sec h2 { font-size: 28px; }
      .ai-cta-banner { padding: 36px 24px; }
      .ai-cta-banner h2 { font-size: 28px; }
      .calendar-visual-wrap { margin-top: 30px; }
    }

    @media (max-width: 575px) {
      .renewal-hero h1 { font-size: 28px; }
      .status-card { padding: 22px 18px; }
    }
  </style>

  <div class="renewal-mgmt-page">

    <!-- HERO SECTION -->
    <section class="renewal-hero">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Text Content -->
          <div class="col-lg-6">
            <span class="renewal-badge">
              <i class="far fa-calendar-alt"></i> RENEWAL MANAGEMENT
            </span>

            <h1>
              Never Lose Track of Your <span class="green-text">Insurance Renewals</span>
            </h1>

            <p class="hero-desc">
              Keep your team informed about upcoming and expired policies with Insuraa's renewal management system.
            </p>

            <div>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn renewal-btn-primary">
                Explore Renewal Management <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Right Graphic -->
          <div class="col-lg-6">
            <div class="renewal-hero-img-wrap">
              <img src="<?php echo base_url('assets/website/imgs/f3.png'); ?>" alt="Insurance Renewal Management System" class="img-fluid renewal-hero-img">
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 4 STATUS CATEGORY CARDS SECTION -->
    <section class="status-cards-sec">
      <div class="container">
        <div class="row gy-4">

          <!-- Card 1: 0-7 Days -->
          <div class="col-lg-3 col-sm-6">
            <div class="status-card card-urgent">
              <div class="status-card-icon urgent-icon">
                <i class="fas fa-exclamation-circle"></i>
              </div>
              <h3>0–7 Days</h3>
              <span class="status-tag tag-urgent">Urgent</span>
              <p>Renewals due within 7 days.</p>
            </div>
          </div>

          <!-- Card 2: 8-15 Days -->
          <div class="col-lg-3 col-sm-6">
            <div class="status-card card-upcoming">
              <div class="status-card-icon upcoming-icon">
                <i class="far fa-calendar-alt"></i>
              </div>
              <h3>8–15 Days</h3>
              <span class="status-tag tag-upcoming">Upcoming</span>
              <p>Renewals due in next 8–15 days.</p>
            </div>
          </div>

          <!-- Card 3: 16+ Days -->
          <div class="col-lg-3 col-sm-6">
            <div class="status-card card-later">
              <div class="status-card-icon later-icon">
                <i class="far fa-calendar-check"></i>
              </div>
              <h3>16+ Days</h3>
              <span class="status-tag tag-later">Later</span>
              <p>Renewals due in more than 16 days.</p>
            </div>
          </div>

          <!-- Card 4: Expired -->
          <div class="col-lg-3 col-sm-6">
            <div class="status-card card-expired">
              <div class="status-card-icon expired-icon">
                <i class="far fa-clock"></i>
              </div>
              <h3>Expired</h3>
              <span class="status-tag tag-expired">Follow-up Required</span>
              <p>Policies already expired. Take action.</p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- PREMIUM CALENDAR FEATURE SECTION -->
    <section class="calendar-feature-sec">
      <div class="container">
        <div class="row align-items-center gy-4">

          <!-- Left Text Content -->
          <div class="col-lg-6">
            <span class="renewal-badge">
              <i class="far fa-calendar-alt"></i> PREMIUM CALENDAR
            </span>

            <h2>
              Track Premium Due Dates and Collection Schedules <span class="green-text">from One Place.</span>
            </h2>

            <ul class="feature-checklist">
              <li><i class="fas fa-check-circle"></i> View all premium due dates in a calendar view.</li>
              <li><i class="fas fa-check-circle"></i> Set reminders for upcoming payments.</li>
              <li><i class="fas fa-check-circle"></i> Track collection status and overdue premiums.</li>
              <li><i class="fas fa-check-circle"></i> Manage multiple policies and customers easily.</li>
            </ul>

            <div>
              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal" class="btn renewal-btn-primary">
                Explore Renewal Management <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>

          <!-- Right Interactive Visual Card Mockup -->
          <div class="col-lg-6">
            <div class="row g-3 align-items-stretch">

              <!-- Calendar Box -->
              <div class="col-12 col-xl-7">
                <div class="calendar-visual-wrap">
                  <div class="calendar-header">
                    <h4>Premium Calendar</h4>
                    <div class="calendar-nav-wrap">
                      <button class="calendar-nav-btn"><i class="fas fa-chevron-left"></i></button>
                      <span class="small font-weight-bold mx-1">May 2025</span>
                      <button class="calendar-nav-btn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                  </div>

                  <div class="calendar-grid">
                    <div class="calendar-day-head">Sun</div>
                    <div class="calendar-day-head">Mon</div>
                    <div class="calendar-day-head">Tue</div>
                    <div class="calendar-day-head">Wed</div>
                    <div class="calendar-day-head">Thu</div>
                    <div class="calendar-day-head">Fri</div>
                    <div class="calendar-day-head">Sat</div>

                    <!-- Days Grid -->
                    <div class="calendar-date-cell text-muted">27</div>
                    <div class="calendar-date-cell text-muted">28</div>
                    <div class="calendar-date-cell text-muted">29</div>
                    <div class="calendar-date-cell text-muted">30</div>
                    <div class="calendar-date-cell">1</div>
                    <div class="calendar-date-cell">2</div>
                    <div class="calendar-date-cell">3</div>

                    <div class="calendar-date-cell">4</div>
                    <div class="calendar-date-cell">5</div>
                    <div class="calendar-date-cell date-active-green">6</div>
                    <div class="calendar-date-cell">7</div>
                    <div class="calendar-date-cell">8</div>
                    <div class="calendar-date-cell">9</div>
                    <div class="calendar-date-cell date-active-red">10</div>

                    <div class="calendar-date-cell">11</div>
                    <div class="calendar-date-cell">12</div>
                    <div class="calendar-date-cell">13</div>
                    <div class="calendar-date-cell">14</div>
                    <div class="calendar-date-cell">15</div>
                    <div class="calendar-date-cell date-active-yellow">16</div>
                    <div class="calendar-date-cell">17</div>

                    <div class="calendar-date-cell">18</div>
                    <div class="calendar-date-cell">19</div>
                    <div class="calendar-date-cell">20</div>
                    <div class="calendar-date-cell">21</div>
                    <div class="calendar-date-cell">22</div>
                    <div class="calendar-date-cell date-active-blue">23</div>
                    <div class="calendar-date-cell">24</div>

                    <div class="calendar-date-cell">25</div>
                    <div class="calendar-date-cell">26</div>
                    <div class="calendar-date-cell">27</div>
                    <div class="calendar-date-cell date-active-purple">28</div>
                    <div class="calendar-date-cell">29</div>
                    <div class="calendar-date-cell">30</div>
                    <div class="calendar-date-cell">31</div>
                  </div>
                </div>
              </div>

              <!-- Right Legends & Floating Card -->
              <div class="col-12 col-xl-5">
                <div class="row g-3 h-100">

                  <div class="col-12 col-sm-6 col-xl-12">
                    <div class="calendar-legend-card">
                      <div class="legend-item">
                        <div class="legend-info">
                          <span class="legend-dot green"></span>
                          <span class="legend-name">Due Today</span>
                        </div>
                        <span class="legend-count">6 policies</span>
                      </div>

                      <div class="legend-item">
                        <div class="legend-info">
                          <span class="legend-dot yellow"></span>
                          <span class="legend-name">Due This Week</span>
                        </div>
                        <span class="legend-count">12 policies</span>
                      </div>

                      <div class="legend-item">
                        <div class="legend-info">
                          <span class="legend-dot blue"></span>
                          <span class="legend-name">Due This Month</span>
                        </div>
                        <span class="legend-count">24 policies</span>
                      </div>

                      <div class="legend-item">
                        <div class="legend-info">
                          <span class="legend-dot red"></span>
                          <span class="legend-name">Overdue</span>
                        </div>
                        <span class="legend-count">8 policies</span>
                      </div>
                    </div>
                  </div>

                  <div class="col-12 col-sm-6 col-xl-12">
                    <div class="collected-badge-card">
                      <i class="fas fa-check-circle"></i>
                      <div class="collected-info">
                        <p class="collected-title">Premium Collected</p>
                        <p class="collected-sub">Life Insurance - P-12345</p>
                        <p class="collected-amount">₹ 25,000</p>
                      </div>
                    </div>
                  </div>

                </div>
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
