<main>
    <style>
        .agent-page {
            font-family: inherit;
            color: #1e293b;
            background: #ffffff;
            overflow-x: hidden;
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

        .agent-badge i {
            font-size: 13px;
        }

        .agent-hero h1 {
            font-size: 46px;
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
            max-width: 520px;
        }

        .agent-btn-primary {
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

        .agent-btn-primary:hover {
            background: var(--primary-hover, #21347a);
            border-color: var(--primary-hover, #21347a);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
            color: #ffffff !important;
        }

        .agent-hero-img-wrap {
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .agent-hero-img {
            max-width: 100%;
            height: auto;
            filter: drop-shadow(0 15px 35px rgba(0, 0, 0, 0.05));
            transition: transform 0.35s ease;
        }

        .agent-hero-img:hover {
            transform: translateY(-4px);
        }

        /* Section Tag & Headers */
        .agent-sec-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .agent-sec-tag {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--primary-color, #2b439b);
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .agent-sec-tag::before,
        .agent-sec-tag::after {
            content: "";
            display: inline-block;
            width: 28px;
            height: 2px;
            background: var(--primary-color, #2b439b);
            border-radius: 2px;
        }

        /* Features Section */
        .agent-features-sec {
            padding: 50px 0 80px;
            background: #ffffff;
        }

        .agent-feat-card {
            background: #ffffff;
            border: 1px solid #edf2f7;
            border-radius: 20px;
            padding: 30px 24px;
            height: 100%;
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }

        .agent-feat-card:hover {
            transform: translateY(-6px);
            border-color: var(--primary-color, #2b439b);
            box-shadow: 0 16px 36px rgba(43, 67, 155, 0.12);
        }

        .agent-card-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 22px;
            transition: transform 0.3s ease;
        }

        .agent-feat-card:hover .agent-card-icon {
            transform: scale(1.08);
        }

        /* Card Icon Color Variations */
        .agent-card-icon.mint {
            background: var(--secondary-light, #e8fbf5);
            color: var(--primary-color, #2b439b);
        }

        .agent-card-icon.blue {
            background: var(--primary-light, #eef2fb);
            color: #3b82f6;
        }

        .agent-card-icon.purple {
            background: #f3e8ff;
            color: #9333ea;
        }

        .agent-card-icon.rose {
            background: #ffe4e6;
            color: #e11d48;
        }

        .agent-card-icon.orange {
            background: #fff7ed;
            color: #f97316;
        }

        .agent-card-icon.teal {
            background: #f0fdfa;
            color: #0d9488;
        }

        .agent-card-icon.lavender {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .agent-card-title {
            font-size: 19px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .agent-card-desc {
            font-size: 14px;
            line-height: 1.6;
            color: #64748b;
            margin: 0;
        }

        /* CTA Banner Section (exact from ai_policy_extraction.php) */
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
            .agent-hero {
                padding: 100px 0 50px;
            }

            .agent-hero h1 {
                font-size: 34px;
            }

            .ai-cta-banner {
                padding: 36px 24px;
            }

            .ai-cta-banner h2 {
                font-size: 28px;
            }

            .agent-features-sec {
                padding: 40px 0 60px;
            }
        }

        @media (max-width: 575px) {
            .agent-hero h1 {
                font-size: 28px;
            }

            .agent-feat-card {
                padding: 24px 20px;
            }
        }
    </style>

    <div class="agent-page">

        <!-- HERO SECTION -->
        <section class="agent-hero">
            <div class="container">
                <div class="row align-items-center gy-4">

                    <!-- Left Content -->
                    <div class="col-lg-6">
                        <span class="agent-badge">
                            <i class="fas fa-mobile-alt"></i> AGENT APP
                        </span>

                        <h1>
                            Give Your Agents a<br>
                            <span class="green-text">Mobile Business<br>Experience</span>
                        </h1>

                        <p class="hero-desc">
                            Your agents don't need to depend on the office desktop for every task. Give them access to
                            relevant customer and policy information through a dedicated mobile experience.
                        </p>

                        <div>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                                class="btn agent-btn-primary">
                                Explore Agent App <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right Hero Graphic -->
                    <div class="col-lg-6">
                        <div class="agent-hero-img-wrap">
                            <img src="<?php echo base_url('assets/website/imgs/agent_hero.png'); ?>"
                                alt="Give Your Agents a Mobile Business Experience - Insuraa Agent App"
                                class="img-fluid agent-hero-img">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- AGENT APP FEATURES SECTION -->
        <section class="agent-features-sec">
            <div class="container">

                <!-- Section Tag -->
                <div class="agent-sec-header">
                    <span class="agent-sec-tag">AGENT APP FEATURES</span>
                </div>

                <!-- Row 1: 4 Cards -->
                <div class="row g-4 mb-4">

                    <!-- Card 1: My Clients -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="agent-feat-card">
                            <div class="agent-card-icon mint">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <h3 class="agent-card-title">My Clients</h3>
                            <p class="agent-card-desc">View and manage your customer details easily.</p>
                        </div>
                    </div>

                    <!-- Card 2: Policies -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="agent-feat-card">
                            <div class="agent-card-icon blue">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h3 class="agent-card-title">Policies</h3>
                            <p class="agent-card-desc">Check policy details, status and documents.</p>
                        </div>
                    </div>

                    <!-- Card 3: Renewals -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="agent-feat-card">
                            <div class="agent-card-icon purple">
                                <i class="far fa-calendar-alt"></i>
                            </div>
                            <h3 class="agent-card-title">Renewals</h3>
                            <p class="agent-card-desc">Track upcoming renewals and never miss a date.</p>
                        </div>
                    </div>

                    <!-- Card 4: Leads -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="agent-feat-card">
                            <div class="agent-card-icon rose">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <h3 class="agent-card-title">Leads</h3>
                            <p class="agent-card-desc">View and follow up on new leads.</p>
                        </div>
                    </div>

                    <!-- Card 5: Commission -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="agent-feat-card">
                            <div class="agent-card-icon orange">
                                <i class="fas fa-rupee-sign"></i>
                            </div>
                            <h3 class="agent-card-title">Commission</h3>
                            <p class="agent-card-desc">Track your commission earnings in real time.</p>
                        </div>
                    </div>

                    <!-- Card 6: Reports -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="agent-feat-card">
                            <div class="agent-card-icon teal">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3 class="agent-card-title">Reports</h3>
                            <p class="agent-card-desc">Access quick reports on your performance.</p>
                        </div>
                    </div>

                    <!-- Card 7: Notifications -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="agent-feat-card">
                            <div class="agent-card-icon lavender">
                                <i class="fas fa-bell"></i>
                            </div>
                            <h3 class="agent-card-title">Notifications</h3>
                            <p class="agent-card-desc">Stay updated with the latest alerts and changes.</p>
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
                            <span class="ai-sec-tag text-white-50">— READY TO GET STARTED</span>
                            <h2 class="text-white">
                                Ready to Manage Your<br>
                                Insurance Business <span class="green-text">Smarter?</span>
                            </h2>

                            <p class="desc">
                                Bring policies, customers, renewals, agents, automation and reporting together with
                                Insuraa.
                            </p>

                            <div>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                                    class="btn ai-btn-primary">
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
                                <img src="<?php echo base_url('assets/website/imgs/f1-contact.png'); ?>"
                                    alt="Insuraa Smart Insurance Platform" class="img-fluid ai-cta-img">
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

    </div>
</main>