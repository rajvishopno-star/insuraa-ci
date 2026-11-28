<main>
    <style>
        .reports-mgmt-page {
            font-family: inherit;
            color: #1e293b;
            background: #ffffff;
        }

        .green-text {
            color: var(--primary-color, #2b439b) !important;
        }

        /* Hero Section */
        .reports-hero {
            padding: 130px 0 60px;
            background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }

        .reports-badge {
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

        .reports-hero h1 {
            font-size: 44px;
            line-height: 1.2;
            font-weight: 800;
            color: #111827;
            margin-bottom: 20px;
        }

        .reports-hero p.hero-desc {
            font-size: 16px;
            line-height: 1.7;
            color: #4b5563;
            margin-bottom: 32px;
            /* max-width: 540px; */
        }

        .reports-btn-primary,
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

        .reports-btn-primary:hover,
        .ai-btn-primary:hover {
            background: var(--primary-hover, #21347a);
            border-color: var(--primary-hover, #21347a);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
        }

        .reports-hero-img-wrap {
            text-align: center;
        }

        .reports-hero-img {
            max-width: 100%;
            height: auto;
        }

        /* Reports Grid Section */
        .reports-grid-sec {
            padding: 50px 0 70px;
            background: #ffffff;
        }

        .reports-card {
            border-radius: 24px;
            padding: 36px 32px;
            height: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .reports-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.06);
        }

        .reports-card.general-card {
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
            border: 1px solid var(--secondary-light, #e8fbf5);
        }

        .reports-card.life-card {
            background: linear-gradient(135deg, #fef4ff 0%, #ffffff 100%);
            border: 1px solid #f3e8ff;
        }

        .reports-card.business-card {
            background: linear-gradient(135deg, #f0f9ff 0%, #ffffff 100%);
            border: 1px solid var(--primary-light, #eef2fb);
        }

        .reports-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .reports-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .reports-card-icon {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .reports-card-icon.green {
            background: #dcfce7;
            color: #16a34a;
        }

        .reports-card-icon.purple {
            background: #f3e8ff;
            color: #9333ea;
        }

        .reports-card-icon.blue {
            background: var(--primary-light, #eef2fb);
            color: var(--primary-color, #2b439b);
        }

        .reports-card h2 {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .reports-arrow {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #ffffff;
            flex-shrink: 0;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .reports-arrow.green {
            background: var(--primary-color, #2b439b);
        }

        .reports-arrow.purple {
            background: #a855f7;
        }

        .reports-arrow.blue {
            background: #3b82f6;
        }

        .reports-arrow:hover {
            transform: scale(1.08);
        }

        .reports-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .reports-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 12px;
        }

        .reports-list li i {
            font-size: 16px;
            flex-shrink: 0;
        }

        .reports-card.general-card .reports-list li i {
            color: var(--primary-color, #2b439b);
        }

        .reports-card.life-card .reports-list li i {
            color: #a855f7;
        }

        .reports-card.business-card .reports-list li i {
            color: #3b82f6;
        }

        /* Card Graphic Illustrations */
        .reports-graphic-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 180px;
            height: 100%;
        }

        /* Note Summary Banner */
        .reports-note-banner {
            background: #f0fdf4;
            border: 1px solid var(--secondary-light, #e8fbf5);
            border-radius: 20px;
            padding: 24px 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 40px;
        }

        .note-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--primary-color, #2b439b);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .reports-note-banner p {
            font-size: 15px;
            color: #334155;
            line-height: 1.6;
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

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .reports-card h2 {
                font-size: 20px;
                font-weight: 800;
                color: #0f172a;
                margin: 0;
            }



            .reports-arrow {
                width: 40px;
                height: 40px;
            }
        }

        @media (max-width: 991px) {
            .reports-hero h1 {
                font-size: 34px;
            }

            .reports-card h2 {
                font-size: 20px;
            }

            .ai-cta-banner {
                padding: 36px 24px;
            }

            .ai-cta-banner h2 {
                font-size: 28px;
            }

            .reports-graphic-wrap {
                margin-top: 24px;
            }
        }

        @media (max-width: 575px) {
            .reports-hero h1 {
                font-size: 28px;
            }

            .reports-card {
                padding: 24px 20px;
            }

            .reports-note-banner {
                padding: 18px 16px;
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <div class="reports-mgmt-page">

        <!-- HERO SECTION -->
        <section class="reports-hero">
            <div class="container">
                <div class="row align-items-center gy-4">

                    <!-- Left Text Content -->
                    <div class="col-lg-6">
                        <span class="reports-badge">
                            <i class="fas fa-chart-bar"></i> REPORTS
                        </span>

                        <h1>
                            Powerful Reports for<br>
                            Better Business<br>
                            <span class="green-text">Decisions</span>
                        </h1>

                        <p class="hero-desc">
                            Get detailed and easy-to-understand reports to track your policies, customers, renewals,
                            premiums, new business, renewal business and commissions — all in one place.
                        </p>

                        <div>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                                class="btn reports-btn-primary">
                                Explore Reports <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right Graphic -->
                    <div class="col-lg-6">
                        <div class="reports-hero-img-wrap">
                            <img src="<?php echo base_url('assets/website/imgs/f7.png'); ?>"
                                alt="Powerful Reports and Analytics Dashboard" class="img-fluid reports-hero-img">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- REPORTS GRID SECTION -->
        <section class="reports-grid-sec">
            <div class="container">
                <div class="row gy-4">

                    <!-- Card 1: General Reports -->
                    <div class="col-lg-4">
                        <div class="reports-card general-card">
                            <div class="reports-card-header">
                                <div class="reports-header-left">
                                    <div class="reports-card-icon green">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <h2>General Reports</h2>
                                </div>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                                    class="reports-arrow green">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>

                            <div class="row align-items-start">
                                <div class="col-md-12">
                                    <ul class="reports-list">
                                        <li><i class="fas fa-check"></i> Policy Register</li>
                                        <li><i class="fas fa-check"></i> Policy History</li>
                                        <li><i class="fas fa-check"></i> Vehicle Documents Validity</li>
                                        <li><i class="fas fa-check"></i> Upcoming Renewal</li>
                                        <li><i class="fas fa-check"></i> Premium Calendar</li>
                                        <li><i class="fas fa-check"></i> Client Portfolio</li>
                                    </ul>
                                </div>


                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Life Insurance Reports -->
                    <div class="col-lg-4">
                        <div class="reports-card life-card">
                            <div class="reports-card-header">
                                <div class="reports-header-left">
                                    <div class="reports-card-icon purple">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <h2>Life Insurance Reports</h2>
                                </div>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                                    class="reports-arrow purple">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>

                            <div class="row align-items-start">
                                <div class="col-md-12">
                                    <ul class="reports-list">
                                        <li><i class="fas fa-check"></i> Life Insurance Report</li>
                                        <li><i class="fas fa-check"></i> Upcoming Installments</li>
                                    </ul>
                                </div>


                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Business Reports -->
                    <div class="col-lg-4">
                        <div class="reports-card business-card">
                            <div class="reports-card-header">
                                <div class="reports-header-left">
                                    <div class="reports-card-icon blue">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <h2>Business Reports</h2>
                                </div>
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                                    class="reports-arrow blue">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>

                            <div class="row align-items-start">
                                <div class="col-md-12">
                                    <ul class="reports-list">
                                        <li><i class="fas fa-check"></i> Business Summary</li>
                                        <li><i class="fas fa-check"></i> New & Renew Business</li>
                                        <li><i class="fas fa-check"></i> Commission Report</li>
                                        <li><i class="fas fa-check"></i> Agent Commission Report</li>
                                    </ul>
                                </div>


                            </div>
                        </div>
                    </div>

                </div>

                <!-- Note Summary Banner -->
                <div class="reports-note-banner">
                    <div class="note-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <p class="mb-0">
                        <strong>Insuraa insurance agency reports</strong> help businesses track policies, customers,
                        renewals, premiums, new business, renewal business and commissions from one centralized
                        reporting system.
                    </p>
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