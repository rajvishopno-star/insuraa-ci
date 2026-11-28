<main>
    <style>
        .role-page {
            font-family: inherit;
            color: #1e293b;
            background: #ffffff;
            overflow-x: hidden;
        }

        .green-text {
            color: var(--primary-color, #2b439b) !important;
        }

        /* Hero Section */
        .role-hero {
            padding: 130px 0 60px;
            background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }

        .role-badge {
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

        .role-badge i {
            font-size: 13px;
        }

        .role-hero h1 {
            font-size: 46px;
            line-height: 1.2;
            font-weight: 800;
            color: #111827;
            margin-bottom: 16px;
        }

        .role-hero-sub {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 14px;
            line-height: 1.4;
        }

        .role-hero p.hero-desc {
            font-size: 16px;
            line-height: 1.7;
            color: #4b5563;
            margin-bottom: 32px;

        }

        .role-hero-img-wrap {
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .role-hero-img {
            max-width: 100%;
            height: auto;
            filter: drop-shadow(0 15px 35px rgba(0, 0, 0, 0.05));
            transition: transform 0.35s ease;
        }

        .role-hero-img:hover {
            transform: translateY(-4px);
        }

        /* Section Tag & Headers */
        .role-sec-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .role-sec-tag {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--primary-color, #2b439b);
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .role-sec-tag::before,
        .role-sec-tag::after {
            content: "";
            display: inline-block;
            width: 28px;
            height: 2px;
            background: var(--primary-color, #2b439b);
            border-radius: 2px;
        }

        /* Example Section */
        .role-example-sec {
            padding: 0px 0 80px;
            background: #ffffff;
        }

        .role-card {
            background: #ffffff;
            border: 1px solid #edf2f7;
            border-radius: 22px;
            padding: 40px 24px 28px;
            height: 100%;
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }

        .role-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.07);
            border-color: #e2e8f0;
        }

        .role-icon-wrap {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 24px;
            transition: transform 0.3s ease;
        }

        .role-card:hover .role-icon-wrap {
            transform: scale(1.08);
        }

        /* Role Colors */
        .role-icon-wrap.green {
            background: var(--secondary-light, #e8fbf5);
            color: var(--primary-color, #2b439b);
        }

        .role-icon-wrap.blue {
            background: var(--primary-light, #eef2fb);
            color: #3b82f6;
        }

        .role-icon-wrap.purple {
            background: #f3e8ff;
            color: #9333ea;
        }

        .role-icon-wrap.orange {
            background: #fff7ed;
            color: #f97316;
        }

        .role-title {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            margin-bottom: 8px;
        }

        .role-subtitle {
            font-size: 15px;
            color: #64748b;
            margin-bottom: 36px;
            line-height: 1.5;
        }

        /* Bottom Line Indicators */
        .role-bottom-line {
            width: 72%;
            height: 4.5px;
            border-radius: 4px;
            margin-top: auto;
            transition: width 0.3s ease;
        }

        .role-card:hover .role-bottom-line {
            width: 85%;
        }

        .role-bottom-line.green {
            background: var(--primary-color, #2b439b);
        }

        .role-bottom-line.blue {
            background: var(--primary-color, #2b439b);
        }

        .role-bottom-line.purple {
            background: #9333ea;
        }

        .role-bottom-line.orange {
            background: #f59e0b;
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
            .role-hero {
                padding: 100px 0 50px;
            }

            .role-hero h1 {
                font-size: 34px;
            }

            .role-hero-sub {
                font-size: 18px;
            }

            .ai-cta-banner {
                padding: 36px 24px;
            }

            .ai-cta-banner h2 {
                font-size: 28px;
            }

            .role-example-sec {
                padding: 0px 0 60px;
            }
        }

        @media (max-width: 575px) {
            .role-hero h1 {
                font-size: 28px;
            }

            .role-title {
                font-size: 20px;
            }

            .role-card {
                padding: 32px 20px 24px;
            }
        }
    </style>

    <div class="role-page">

        <!-- HERO SECTION -->
        <section class="role-hero">
            <div class="container">
                <div class="row align-items-center gy-4">

                    <!-- Left Content -->
                    <div class="col-lg-6">
                        <span class="role-badge">
                            <i class="fas fa-shield-alt"></i> Role &amp; Permission
                        </span>

                        <h1>
                            Role &amp; Permission<br>
                            <span class="green-text">Management</span>
                        </h1>

                        <h3 class="role-hero-sub">Give Every Team Member the Right Access</h3>

                        <p class="hero-desc">
                            Control what your administrators, staff, agents and sub-agents can view, create, edit or
                            manage with role-based permissions.
                        </p>
                    </div>

                    <!-- Right Hero Graphic -->
                    <div class="col-lg-6">
                        <div class="role-hero-img-wrap">
                            <img src="<?php echo base_url('assets/website/imgs/role_permission_hero.png'); ?>"
                                alt="Role & Permission Management - Insuraa" class="img-fluid role-hero-img">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- EXAMPLE SECTION -->
        <section class="role-example-sec">
            <div class="container">

                <!-- Section Tag -->
                <div class="role-sec-header">
                    <span class="role-sec-tag">EXAMPLE</span>
                </div>

                <div class="row g-4">

                    <!-- Card 1: Admin -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="role-card">
                            <div class="role-icon-wrap green">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h3 class="role-title">Admin</h3>
                            <p class="role-subtitle">Full control</p>
                            <div class="role-bottom-line green"></div>
                        </div>
                    </div>

                    <!-- Card 2: Staff -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="role-card">
                            <div class="role-icon-wrap blue">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <h3 class="role-title">Staff</h3>
                            <p class="role-subtitle">Assigned operations</p>
                            <div class="role-bottom-line blue"></div>
                        </div>
                    </div>

                    <!-- Card 3: Agent -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="role-card">
                            <div class="role-icon-wrap purple">
                                <i class="fas fa-user"></i>
                            </div>
                            <h3 class="role-title">Agent</h3>
                            <p class="role-subtitle">Customer &amp; policy access</p>
                            <div class="role-bottom-line purple"></div>
                        </div>
                    </div>

                    <!-- Card 4: Sub-Agent -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="role-card">
                            <div class="role-icon-wrap orange">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <h3 class="role-title">Sub-Agent</h3>
                            <p class="role-subtitle">Controlled access</p>
                            <div class="role-bottom-line orange"></div>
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