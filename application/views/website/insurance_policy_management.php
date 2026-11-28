<main>
    <style>
        .policy-mgmt-page {
            font-family: inherit;
            color: #1e293b;
            background: #ffffff;
        }

        .green-text {
            color: var(--primary-color, #2b439b) !important;
        }

        /* Hero Section */
        .policy-hero {
            padding: 130px 0 60px;
            background: linear-gradient(180deg, var(--secondary-light, #e8fbf5) 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }

        .policy-badge {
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

        .policy-hero h1 {
            font-size: 44px;
            line-height: 1.2;
            font-weight: 800;
            color: #111827;
            margin-bottom: 20px;
        }

        .policy-hero p.hero-desc {
            font-size: 16px;
            line-height: 1.7;
            color: #4b5563;
            margin-bottom: 32px;
            max-width: 540px;
        }

        .policy-btn-primary,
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

        .policy-btn-primary:hover,
        .ai-btn-primary:hover {
            background: var(--primary-hover, #21347a);
            border-color: var(--primary-hover, #21347a);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(43, 67, 155, 0.35);
        }

        .policy-btn-outline {
            background: #ffffff;
            color: var(--primary-color, #2b439b) !important;
            border-radius: 50px;
            padding: 12px 32px;
            font-weight: 700;
            font-size: 15px;
            border: 1.5px solid var(--primary-color, #2b439b);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .policy-btn-outline:hover {
            background: var(--secondary-light, #e8fbf5);
            transform: translateY(-2px);
        }

        .policy-hero-img-wrap {
            text-align: center;
        }

        .policy-hero-img {
            max-width: 100%;
            height: auto;
        }

        /* Policy Cards Section */
        .policy-types-sec {
            padding: 30px 0 70px;
            background: #ffffff;
        }

        .policy-type-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 36px 32px;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }

        .policy-type-card.life-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
        }

        .policy-type-card.general-card {
            background: linear-gradient(135deg, #f0fdf4 0%, var(--secondary-light, #e8fbf5) 100%);
            border: 1px solid var(--secondary-light, #e8fbf5);
        }

        .policy-type-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.06);
        }

        .policy-card-icon {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .policy-card-icon.blue-bg {
            background: var(--primary-color, #2b439b);
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.25);
        }

        .policy-card-icon.green-bg {
            background: var(--primary-color, #2b439b);
            color: #ffffff;
            box-shadow: 0 8px 18px rgba(43, 67, 155, 0.25);
        }

        .policy-type-card h2 {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .policy-manage-label {
            font-size: 15px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 16px;
        }

        .policy-feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .policy-feature-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 12px;
        }

        .policy-feature-list li i {
            color: var(--primary-color, #2b439b);
            font-size: 18px;
            flex-shrink: 0;
        }

        /* Card Graphic Illustrations */
        .card-graphic-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            min-height: 250px;
            position: relative;
        }

        /* Life Insurance Illustration Container */
        .life-illustration-wrap {
            position: relative;
            width: 100%;
            max-width: 260px;
            height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* General Insurance Illustration Container */
        .gen-illustration-wrap {
            position: relative;
            width: 100%;
            max-width: 280px;
            height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* CTA Banner Section - Exact match with ai_policy_extraction.php */
        .ai-cta-sec {
            padding: 50px 0;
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
            .policy-hero h1 {
                font-size: 34px;
            }

            .policy-type-card h2 {
                font-size: 24px;
            }

            .ai-cta-banner {
                padding: 36px 24px;
            }

            .ai-cta-banner h2 {
                font-size: 28px;
            }

            .card-graphic-wrap {
                margin-top: 30px;
            }
        }

        @media (max-width: 575px) {
            .policy-hero h1 {
                font-size: 28px;
            }

            .policy-type-card {
                padding: 24px 20px;
            }

            .card-graphic-wrap {
                margin-top: 30px;
                display: none;
            }
        }
    </style>

    <div class="policy-mgmt-page">

        <!-- HERO SECTION -->
        <section class="policy-hero">
            <div class="container">
                <div class="row align-items-center gy-4">

                    <!-- Left Text Content -->
                    <div class="col-lg-6">
                        <span class="policy-badge">
                            <i class="fas fa-shield-alt"></i> POLICY MANAGEMENT
                        </span>

                        <h1>
                            Complete Insurance <span class="green-text">Policy Management</span>
                        </h1>

                        <p class="hero-desc">
                            Manage your insurance portfolio from one centralized platform instead of relying on
                            spreadsheets, files and disconnected systems.
                        </p>

                        <div>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                                class="btn policy-btn-primary">
                                Explore Policy Management <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right Graphic -->
                    <div class="col-lg-6">
                        <div class="policy-hero-img-wrap">
                            <img src="<?php echo base_url('assets/website/imgs/f2.png'); ?>"
                                alt="Complete Insurance Policy Management" class="img-fluid policy-hero-img">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- POLICY TYPES SECTION -->
        <section class="policy-types-sec">
            <div class="container">
                <div class="row gy-4">

                    <!-- Life Insurance Card -->
                    <div class="col-lg-6">
                        <div class="policy-type-card life-card">
                            <div class="row align-items-center">

                                <div class="col-md-7">
                                    <div class="policy-card-icon blue-bg">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <h2>Life Insurance</h2>
                                    <p class="policy-manage-label">Manage:</p>

                                    <ul class="policy-feature-list">
                                        <li><i class="fas fa-check-circle"></i> Policy details</li>
                                        <li><i class="fas fa-check-circle"></i> Customer information</li>
                                        <li><i class="fas fa-check-circle"></i> Premium information</li>
                                        <li><i class="fas fa-check-circle"></i> Policy documents</li>
                                        <li><i class="fas fa-check-circle"></i> Installments</li>
                                        <li><i class="fas fa-check-circle"></i> Policy history</li>
                                    </ul>
                                </div>

                                <div class="col-md-5">
                                    <div class="card-graphic-wrap">
                                        <div class="life-illustration-wrap">
                                            <svg viewBox="0 0 240 220" width="100%" height="100%"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <defs>
                                                    <linearGradient id="bgGradBlue" x1="0%" y1="0%" x2="100%" y2="100%">
                                                        <stop offset="0%" stop-color="var(--primary-light, #eef2fb)" />
                                                        <stop offset="100%" stop-color="#bae6fd" />
                                                    </linearGradient>
                                                    <linearGradient id="shieldGradBlue" x1="0%" y1="0%" x2="100%"
                                                        y2="100%">
                                                        <stop offset="0%" stop-color="#3b82f6" />
                                                        <stop offset="100%" stop-color="#1d4ed8" />
                                                    </linearGradient>
                                                    <filter id="shadow" x="-10%" y="-10%" width="120%" height="120%">
                                                        <feDropShadow dx="0" dy="8" stdDeviation="6"
                                                            flood-color="#0284c7" flood-opacity="0.18" />
                                                    </filter>
                                                </defs>

                                                <!-- Background Glow Blob -->
                                                <path
                                                    d="M40 110 C40 50, 90 20, 150 30 C200 40, 220 90, 210 140 C200 190, 140 210, 80 200 C30 190, 40 160, 40 110 Z"
                                                    fill="url(#bgGradBlue)" opacity="0.75" />

                                                <!-- Family Silhouette Vector -->
                                                <g transform="translate(35, 45)">
                                                    <!-- Father -->
                                                    <circle cx="85" cy="45" r="16" fill="#1e3a8a" />
                                                    <path d="M65 110 C65 75, 75 70, 85 70 C95 70, 105 75, 105 110 Z"
                                                        fill="#2b439b" />

                                                    <!-- Mother -->
                                                    <circle cx="45" cy="52" r="15" fill="#1e3a8a" />
                                                    <path d="M28 110 C28 82, 38 77, 45 77 C52 77, 62 82, 62 110 Z"
                                                        fill="#38bdf8" />

                                                    <!-- Child -->
                                                    <circle cx="65" cy="72" r="11" fill="#1e3a8a" />
                                                    <path d="M52 115 C52 95, 58 92, 65 92 C72 92, 78 95, 78 115 Z"
                                                        fill="#facc15" />
                                                </g>

                                                <!-- Protection Shield Badge -->
                                                <g transform="translate(140, 105)" filter="url(#shadow)">
                                                    <path
                                                        d="M35 5 C55 5, 70 18, 70 40 C70 70, 42 90, 35 95 C28 90, 0 70, 0 40 C0 18, 15 5, 35 5 Z"
                                                        fill="url(#shieldGradBlue)" />
                                                    <path d="M22 44 L31 54 L48 34" stroke="#ffffff" stroke-width="6"
                                                        stroke-linecap="round" stroke-linejoin="round" fill="none" />
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- General Insurance Card -->
                    <div class="col-lg-6">
                        <div class="policy-type-card general-card">
                            <div class="row align-items-center">

                                <div class="col-md-7">
                                    <div class="policy-card-icon green-bg">
                                        <i class="fas fa-car"></i>
                                    </div>
                                    <h2>General Insurance</h2>
                                    <p class="policy-manage-label">Manage:</p>

                                    <ul class="policy-feature-list">
                                        <li><i class="fas fa-check-circle"></i> Health Insurance</li>
                                        <li><i class="fas fa-check-circle"></i> Motor Insurance</li>
                                        <li><i class="fas fa-check-circle"></i> Fire Insurance</li>
                                        <li><i class="fas fa-check-circle"></i> Marine Insurance</li>
                                        <li><i class="fas fa-check-circle"></i> Travel Insurance</li>
                                        <li><i class="fas fa-check-circle"></i> Other General Insurance policies</li>
                                    </ul>
                                </div>

                                <div class="col-md-5">
                                    <div class="card-graphic-wrap">
                                        <div class="gen-illustration-wrap">
                                            <svg viewBox="0 0 260 230" width="100%" height="100%"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <defs>
                                                    <linearGradient id="bgGradGreen" x1="0%" y1="0%" x2="100%"
                                                        y2="100%">
                                                        <stop offset="0%" stop-color="#dcfce7" />
                                                        <stop offset="100%" stop-color="#a7f3d0" />
                                                    </linearGradient>
                                                    <linearGradient id="shieldGradGreen" x1="0%" y1="0%" x2="100%"
                                                        y2="100%">
                                                        <stop offset="0%" stop-color="#18cb96" />
                                                        <stop offset="100%" stop-color="#059669" />
                                                    </linearGradient>
                                                    <filter id="shadowGen" x="-10%" y="-10%" width="120%" height="120%">
                                                        <feDropShadow dx="0" dy="8" stdDeviation="6"
                                                            flood-color="#059669" flood-opacity="0.2" />
                                                    </filter>
                                                </defs>

                                                <!-- Background Circle Glow -->
                                                <circle cx="130" cy="115" r="95" fill="url(#bgGradGreen)"
                                                    opacity="0.65" />

                                                <!-- Floating Category Badges -->
                                                <!-- Health Icon -->
                                                <g transform="translate(45, 30)">
                                                    <circle cx="18" cy="18" r="18" fill="#ffffff"
                                                        filter="url(#shadowGen)" />
                                                    <path
                                                        d="M18 25 L16.5 23.6 C11.3 18.9 8 15.9 8 12.2 C8 9.2 10.4 6.8 13.4 6.8 C15.1 6.8 16.7 7.6 18 8.9 C19.3 7.6 20.9 6.8 22.6 6.8 C25.6 6.8 28 9.2 28 12.2 C28 15.9 24.7 18.9 19.5 23.6 L18 25 Z"
                                                        fill="#18cb96" />
                                                </g>

                                                <!-- Home Icon -->
                                                <g transform="translate(195, 35)">
                                                    <circle cx="18" cy="18" r="18" fill="#ffffff"
                                                        filter="url(#shadowGen)" />
                                                    <path
                                                        d="M18 10 L8 18 L10.5 18 L10.5 26 L15.5 26 L15.5 21 L20.5 21 L20.5 26 L25.5 26 L25.5 18 L28 18 Z"
                                                        fill="#0284c7" />
                                                </g>

                                                <!-- Fire Icon -->
                                                <g transform="translate(205, 95)">
                                                    <circle cx="18" cy="18" r="18" fill="#ffffff"
                                                        filter="url(#shadowGen)" />
                                                    <path
                                                        d="M18 8 C18 8 12 14 12 19 C12 22.3 14.7 25 18 25 C21.3 25 24 22.3 24 19 C24 14 18 8 18 8 Z"
                                                        fill="#ea580c" />
                                                </g>

                                                <!-- Flight Icon -->
                                                <g transform="translate(190, 155)">
                                                    <circle cx="18" cy="18" r="18" fill="#ffffff"
                                                        filter="url(#shadowGen)" />
                                                    <path
                                                        d="M25 17 L19 13.5 L19 8 C19 6.9 18.1 6 17 6 C15.9 6 15 6.9 15 8 L15 13.5 L9 17 L9 19 L15 17.5 L15 22 L13 23.5 L13 25 L17 24 L21 25 L21 23.5 L19 22 L19 17.5 L25 19 Z"
                                                        fill="#2b439b" />
                                                </g>

                                                <!-- Motor / Car Icon -->
                                                <g transform="translate(15, 145)">
                                                    <circle cx="18" cy="18" r="18" fill="#ffffff"
                                                        filter="url(#shadowGen)" />
                                                    <path
                                                        d="M23 14 L22 10 C21.7 9.4 21 9 20.3 9 L13.7 9 C13 9 12.3 9.4 12 10 L11 14 C9.8 14.4 9 15.6 9 17 L9 24 C9 24.6 9.4 25 10 25 L11 25 C11.6 25 12 24.6 12 24 L12 23 L22 23 L22 24 C22 24.6 22.4 25 23 25 L24 25 C24.6 25 25 24.6 25 24 L25 17 C25 15.6 24.2 14.4 23 14 Z M13.5 20 C12.7 20 12 19.3 12 18.5 C12 17.7 12.7 17 13.5 17 C14.3 17 15 17.7 15 18.5 C15 19.3 14.3 20 13.5 20 Z M20.5 20 C19.7 20 19 19.3 19 18.5 C19 17.7 19.7 17 20.5 17 C21.3 17 22 17.7 22 18.5 C22 19.3 21.3 20 20.5 20 Z M12.8 14 L13.5 11 L20.5 11 L21.2 14 Z"
                                                        fill="#059669" />
                                                </g>

                                                <!-- Central Main Blue Car & Umbrella Visual -->
                                                <g transform="translate(68, 85)">
                                                    <!-- Blue Car -->
                                                    <rect x="15" y="40" width="80" height="35" rx="12" fill="#2b439b" />
                                                    <path d="M25 40 L35 22 L75 22 L85 40 Z" fill="#1d4ed8" />
                                                    <circle cx="35" cy="75" r="10" fill="#1e293b" />
                                                    <circle cx="35" cy="75" r="4" fill="#94a3b8" />
                                                    <circle cx="75" cy="75" r="10" fill="#1e293b" />
                                                    <circle cx="75" cy="75" r="4" fill="#94a3b8" />
                                                    <ellipse cx="23" cy="52" rx="4" ry="6" fill="#fef08a" />
                                                    <ellipse cx="87" cy="52" rx="4" ry="6" fill="#fef08a" />
                                                </g>

                                                <!-- Protection Green Shield Badge -->
                                                <g transform="translate(145, 125)" filter="url(#shadowGen)">
                                                    <path
                                                        d="M30 4 C48 4, 60 15, 60 34 C60 60, 36 76, 30 80 C24 76, 0 60, 0 34 C0 15, 12 4, 30 4 Z"
                                                        fill="url(#shieldGradGreen)" />
                                                    <path d="M19 38 L27 46 L42 28" stroke="#ffffff" stroke-width="5"
                                                        stroke-linecap="round" stroke-linejoin="round" fill="none" />
                                                </g>
                                            </svg>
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