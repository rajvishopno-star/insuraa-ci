<style>
    .hero-feature-ui {
        padding: 90px 0;
        background: #f8fbff;
    }

    .hero-feature-image {
        position: relative;
        text-align: center;
    }

    .image-bg {
        width: 430px;
        height: 430px;
        background: linear-gradient(135deg, #13ce96, #0fa77b);
        border-radius: 50%;
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        opacity: .12;
    }

    .main-image {
        position: relative;
        z-index: 2;
        max-width: 95%;
    }

    .floating-card {
        position: absolute;
        bottom: 40px;
        right: 20px;
        background: #fff;
        padding: 18px 24px;
        border-radius: 15px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, .12);
        z-index: 5;
    }

    .floating-card h4 {
        margin: 0;
        color: #13ce96;
        font-size: 30px;
        font-weight: 700;
    }

    .feature-badge {
        display: inline-block;
        background: #13ce9620;
        color: #13ce96;
        padding: 8px 18px;
        border-radius: 30px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .hero-feature-ui h2 {
        font-size: 48px;
        font-weight: 700;
        line-height: 1.25;
        margin-bottom: 20px;
    }

    .hero-feature-ui h2 span {
        color: #13ce96;
    }

    .hero-feature-ui p {
        color: #666;
        font-size: 17px;
        line-height: 30px;
        margin-bottom: 30px;
    }

    .feature-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
        margin-bottom: 35px;
    }

    .feature-list div {
        background: #fff;
        padding: 15px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
        font-weight: 600;
        transition: .3s;
    }

    .feature-list div:hover {
        transform: translateY(-5px);
    }

    .explore {
        color: white;
        background-color: #13CE96;
        border: none
    }

    .explore:hover {
        background-color: #0fa77b;
        color: white;
    }

    .hero-benefits {
        /* max-width: 1100px; */
        /* margin: 40px auto 19px; */
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .hero-benefits .benefit {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        display: flex;
        gap: 16px;
        align-items: center;
        transition: transform .25s, box-shadow .25s, border-color .25s;
    }

    .hero-benefits .benefit:hover {
        transform: translateY(-4px);
        border-color: #bfdbfe;
        box-shadow: 0 16px 32px -16px rgba(15, 23, 42, .25);
    }

    .hero-benefits .icon {
        flex: none;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: grid;
        place-items: center;
    }

    .hero-benefits .icon svg {
        width: 24px;
        height: 24px
    }

    .hero-benefits .icon.blue {
        background: #dbeafe;
        color: #2563eb
    }

    .hero-benefits .icon.amber {
        background: #fef3c7;
        color: #d97706
    }

    .hero-benefits .icon.purple {
        background: #ede9fe;
        color: #7c3aed
    }

    .hero-benefits span {
        display: block;
        margin-bottom: 4px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    .hero-benefits p {
        margin: 0;
        font-size: 12px;
        line-height: 1.5;
        color: #475569;
    }

    @media(max-width:900px) {
        .hero-benefits {
            grid-template-columns: 1fr
        }
    }

    @media(max-width:425px) {

        .image-bg {
            width: 230px;
            height: 230px;
            background: linear-gradient(135deg, #13ce96, #0fa77b);
            border-radius: 50%;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            opacity: .12;
        }

        .hero-feature-ui h2 {
            font-size: 35px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 20px;
        }
    }

    .feature-cards {
        /* max-width: 1100px; */
        margin: 30px auto;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }

    .fcard {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 15px;
        transition: transform .25s, box-shadow .25s, border-color .25s;
    }

    .fcard:hover {
        transform: translateY(-6px);
        border-color: #13ce965c;
        box-shadow: 0 22px 40px -20px rgb(19 216 180 / 21%);
    }

    .ficon {
        width: 40px;
        height: 40px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        margin-bottom: 20px;
    }

    .ficon svg {
        width: 28px;
        height: 28px
    }

    .ficon.blue {
        background: #dbeafe;
        color: #2563eb
    }

    .ficon.amber {
        background: #fef3c7;
        color: #d97706
    }

    .ficon.green {
        background: #d1fae5;
        color: #059669
    }

    .ficon.purple {
        background: #ede9fe;
        color: #7c3aed
    }

    .fcard h3 {
        margin: 0 0 6px;
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }

    .fcard .tagline {
        display: block;
        margin-bottom: 10px;
        font-size: 13px;
        font-weight: 600;
    }

    .tagline.blue {
        color: #2563eb
    }

    .tagline.amber {
        color: #d97706
    }

    .tagline.green {
        color: #059669
    }

    .tagline.purple {
        color: #7c3aed
    }

    .fcard p {
        margin: 0;
        font-size: 12px;
        line-height: 1.65;
        color: #475569;
    }


    .flow-item ul {
        list-style: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .flow-item ul li {
        position: relative;
        display: block;
        padding-left: 18px;
        /* dot mate jagya */
        font-weight: 600;
        color: black;
    }

    .flow-item ul li::before {
        content: "";
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #13ce96;
        /* black dot */
    }

    @media(max-width:768px) {
        .feature-cards {
            grid-template-columns: 1fr
        }

        .fcard {
            padding: 24px
        }
    }
</style>

<style>
    .who-use-section {
        padding: 85px 0;
        background: #ffffff;
        font-family: inherit;
        position: relative;
        overflow: hidden;
    }

    .who-use-wrap {
        position: relative;
    }

    /* Heading */
    .who-use-head {
        text-align: center;
        max-width: 740px;
        margin: 0 auto 50px;
    }

    .who-use-tag {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 6px 20px;
        border-radius: 50px;
        background: #13ce961c;
        color: #13ce96;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }

    .who-use-tag::before,
    .who-use-tag::after {
        content: "";
        width: 24px;
        height: 1.5px;
        background: #13ce96;
        display: inline-block;
    }

    .who-use-head h2 {
        font-size: 42px;
        line-height: 1.25;
        font-weight: 800;
        color: #111827;
        margin: 0 0 16px;
    }

    .who-use-head h2 span.blue-text {
        color: #13ce96;
    }

    .who-use-head p {
        font-size: 15.5px;
        line-height: 1.65;
        color: #6b7280;
        margin: 0;
    }

    /* Layout */
    .who-use-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: start;
    }

    /* Image */
    .who-use-image {
        position: sticky;
        top: 100px;
        align-self: start;
        text-align: center;
    }

    .who-use-image img {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 540px;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    /* Cards - Scrollable side content without visible scrollbar */
    .who-use-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        max-height: 400px;
        overflow-y: auto;
        padding: 8px 6px 8px 2px;
        scrollbar-width: none;
        /* Firefox */
        -ms-overflow-style: none;
        /* IE and Edge */
    }

    .who-use-list::-webkit-scrollbar {
        display: none;
        /* Chrome, Safari and Opera */
        width: 0;
        height: 0;
    }

    .who-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 18px 22px;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none !important;
    }

    .who-card:hover {
        border-color: #13ce96;
        box-shadow: 0 10px 30px rgb(19 206 150 / 12%);
        transform: translateY(-2px);
    }

    .who-card-left {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .who-icon {
        flex: 0 0 52px;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .who-icon.blue {
        background: #e0edff;
        color: #2563eb;
    }

    .who-icon.green {
        background: #dcfce7;
        color: #16a34a;
    }

    .who-icon.purple {
        background: #f3e8ff;
        color: #9333ea;
    }

    .who-icon.orange {
        background: #ffedd5;
        color: #ea580c;
    }

    .who-icon.sky {
        background: #e0f2fe;
        color: #0284c7;
    }

    .who-icon svg {
        width: 24px;
        height: 24px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .who-card-content h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 4px;
    }

    .who-card-content p {
        font-size: 13.5px;
        line-height: 1.5;
        color: #64748b;
        margin: 0;
    }

    .who-card-arrow {
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        transition: all 0.25s ease;
    }

    .who-card-arrow svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .who-card:hover .who-card-arrow {
        background: #13ce96;
        border-color: #13ce96;
        color: #ffffff;
        transform: translateX(3px);
    }
      .readmore {
        padding: 7px 20px;
        background-color: #222;
        margin-top: 20px;
        font-size: 14px;
        width:auto;
    }


    /* Responsive */
    @media (max-width: 1024px) {
        .hero-noimage {
            position: relative;
            padding: 130px 0 180px;
            background: linear-gradient(135deg, #f8fbff, #eef7f3);
        }
    }

    @media (max-width: 991px) {
        .who-use-section {
            padding: 60px 0;
        }

        .who-use-head h2 {
            font-size: 32px;
        }

        .who-use-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .who-use-image {
            position: static;
        }

        .who-use-image img {
            max-width: 100%;
        }

        .who-use-list {
            max-height: none;
            overflow-y: visible;
            padding-right: 0;
        }
    }

    @media (max-width: 575px) {
        .who-use-head h2 {
            font-size: 26px;
        }

        .who-use-head p {
            font-size: 15px;
        }

        .who-card {
            padding: 16px;
            gap: 12px;
        }

        .who-card-left {
            gap: 14px;
        }
    }
</style>
<main>


    <section class="hero-noimage">
        <div class="container">
            <div class="row">
                <div class="hero-content-center col-12 col-xl-6 col-md-12 col-lg-12 col-sm-12 ">

                    <span class="hero-badge">
                        Trusted by Insurance Agents Across India
                    </span>

                    <h1>
                        All-in-One Insurance Agency Software
                    </h1>

                    <h2 class="hero-subtitle">
                        <!-- For a software demo, please call <a href="tel:8980204400">+91 8980204400</a> -->
                    </h2>
                    <p class="hero-desc">
                        Manage policies, customers, agents, renewals and your entire insurance business from one
                        powerful
                        platform — with AI-powered policy extraction, WhatsApp automation and custom development.<br>

                        <b>Manage your entire insurance business from one platform.</b><br>
                        Manage Life & General Insurance policies, customers, agents, sub-agents, renewals, premiums,
                        reports
                        and communications — with AI-powered automation.

                    </p>

                    <!-- BENEFITS -->

                    <!-- CTA -->
                    <!-- <form class="hero-form-center" action="<?php echo base_url('website/waenquiry'); ?>" method="post">
                    <input type="tel" name="number" placeholder="Enter your mobile number" required>
                    <button type="submit">Book Free Demo</button>
                </form> -->



                </div>
                <div class="hero-logo-float col-12 col-xl-6 col-lg-12 col-sm-12 ">
                    <img src="<?php echo base_url('/assets/insura_home1-removebg-preview1.png') ?>" alt="Insuraa Logo">
                </div>


            </div>
            <div class="hero-benefits">
                <div class="benefit">
                    <div class="icon blue">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z" />
                            <path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z" />
                        </svg>
                    </div>
                    <div>
                        <span>AI Policy Extraction</span>
                        <p>Upload policy → Data automatically extracted</p>
                    </div>
                </div>

                <div class="benefit">
                    <div class="icon amber">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.7 21a2 2 0 0 1-3.4 0" />
                        </svg>
                    </div>
                    <div>
                        <span>Smart Renewal Management</span>
                        <p>Never miss upcoming renewals</p>
                    </div>
                </div>

                <div class="benefit">
                    <div class="icon purple">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                        </svg>
                    </div>
                    <div>
                        <span>Customizable Platform</span>
                        <p>Software that adapts to your business</p>
                    </div>
                </div>
            </div>
            <form class="hero-form-center" id="heroDemoForm">
                <input type="tel" id="hero_mobile" placeholder="Enter your mobile number" required>
                <button type="submit">Book Free Demo</button>
            </form>
        </div>
    </section>

  


    <!-- Businesses -->
    <section class="client-area">
        <div class="container">
            <div class="client-wrapper">
                <div class="row">
                    <div class="col-12">
                        <div class="client-text">
                            <h4 class="mt-n3">
                                 <span>100+ Insurance Businesses</span>trust Insuraa to manage their
                                <span>policies, customers, renewals and agency operations with AI-powered Insurance Management Software.</span> 
                            </h4>

                        </div>
                    </div>
                </div>
                <div class="client-logo-slider owl-carousel owl-theme">
                    <?php if (!empty($sliders)): ?>
                        <?php foreach ($sliders as $slider): ?>
                            <div class="client-image">
                                <?php if (!empty($slider['link'])): ?>
                                    <a href="<?php echo htmlspecialchars($slider['link']); ?>" target="_blank" rel="noopener">
                                        <img src="<?php echo base_url($slider['logo']); ?>" alt="Brand Image" />
                                    </a>
                                <?php else: ?>
                                    <img src="<?php echo base_url($slider['logo']); ?>" alt="Brand Image" />
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="client-meta">
                    <ul class="client-review-icon">
                        <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li>
                        <li><i class="fas fa-star"></i></li>
                    </ul>
                    <div class="client-review-number"><span>4.9</span> Stars</div>
                    <div class="client-review"><span>100+</span> Reviews</div>
                </div>
            </div>
        </div>
    </section>
    <!-- end -->


    <!-- About -->
    <section class="features section-padding" id="aboutus">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="features-image">
                        <img src="<?php echo base_url('assets/website/imgs/img11.png'); ?>" alt="Features Image" />

                        <img src="<?php echo base_url(); ?>assets/website/images/features/features-object-2.svg"
                            alt="Features Object" class="features-object2" />
                        <img class="features-object3 object-element" data-paroller-factor="0.05"
                            data-paroller-type="foreground" data-paroller-direction="horizontal"
                            data-paroller-transition="transform .2s linear"
                            src="<?php echo base_url(); ?>assets/website/images/features/features-object-3.svg"
                            alt="Features Object" />
                        <img src="<?php echo base_url(); ?>assets/website/images/features/features-object-4.svg"
                            alt="Features Object" class="features-object4 object-element" data-paroller-factor="0.05"
                            data-paroller-type="foreground" data-paroller-transition="transform .2s linear" />
                        <img src="<?php echo base_url(); ?>assets/website/images/features/features-object-5.svg"
                            alt="Features Object" class="features-object5 object-element"
                            data-paroller-type="foreground" data-paroller-factor="0.1"
                            data-paroller-transition="transform .2s linear" />
                        <div class="round-object"></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="features-content">
                        <h2>About Insuraa</h2>
                        <h5>
                            All-in-One Insurance Agency Management Software
                        </h5>
                        <p>
                            Insuraa is an all-in-one <b>Insurance Agency Management Software</b> built to help insurance
                            agencies, insurance agents, sub-agents and wealth management teams manage their complete
                            business from one platform.
                            From <b>Life & General Insurance Policy Management</b> to customers, renewals, premium
                            calendars, agents, sub-agents, commissions, reports and business dashboards — Insuraa brings
                            everything together in one powerful platform.
                        </p><br>
                        <p>
                            Insuraa also connects with <b>WhatsApp API</b> to automate customer communication such as
                            renewal reminders, birthday messages, anniversary messages and other important
                            notifications.
                            <b>Developed and powered by Digitalks Techno LLP.</b> Insuraa is built to enhance
                            productivity, compliance, and business growth for financial professionals across India.
                        </p><br>
                        
                    </div>
                </div>
                <p>
                            <b>More Than Ready-Made Software</b>
                            Every insurance business works differently. That's why Insuraa goes beyond standard SaaS
                            software by offering <b>customization</b> for your specific business requirements —
                            including custom workflows, reports, integrations, modules and features.
                            Manage your insurance business your way — with Insuraa.
                        </p>
                        <a href="<?php echo base_url('about-us'); ?>" class=" btn-red readmore">Explore About us </a>

            </div>
        </div>
    </section>
    <!-- end -->

    <!-- Pricing  -->
    <section class="pricing-area-two pt-50 pb-50" id="pricing" style="display:none;">
        <div class="container">
            <div class="section-title-center">
                <h2 class="wow fadeInUp">Choose Your Plan</h2>
            </div>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="row align-items-end gy-4 gy-lg-0">
                        <div class="col-lg-4 col-md-6 order-lg-1 pe-28">
                            <div class="pricing-item-3 wow fadeInUp" data-wow-delay="0.1s">
                                <h5>Basic</h5>
                                <div class="price-body">
                                    <div class="price">₹4,999</div>
                                    <ul>
                                        <li class="checked"><span><i class="icon_check"></i></span>100 Customers Add
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Manage Customers
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customers Documents
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Public Profile</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Email Support</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Basic Analytics
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Data Export</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Secure Cloud
                                            Storage
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Basic Dashboard
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Regular Updates
                                        </li>
                                    </ul>
                                    <a href="<?php echo base_url('contact-us?plan=1'); ?>" class="btn">Buy Plan</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 order-lg-2 order-3 px-sm-0 px-3 mx-auto">
                            <div class="pricing-item-3 wow fadeInUp middle" data-wow-delay="0.3s">
                                <h5>Business</h5>
                                <div class="price-body">
                                    <div class="price">₹9,999</div>
                                    <ul>
                                        <li class="checked"><span><i class="icon_check"></i></span>All Basic Features
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>1000 Customers Add
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customers Leads
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Promote by Insuraa
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Advanced Analytics
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Team Collaboration
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>CRM Integration
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Priority Support
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Marketing Tools
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Automated
                                            Follow-ups
                                        </li>
                                    </ul>
                                    <a href="<?php echo base_url('contact-us?plan=2'); ?>" class="btn">Buy Plan</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 order-lg-3 order-2 ps-28">
                            <div class="pricing-item-3 wow fadeInUp" data-wow-delay="0.5s">
                                <h5>Advanced</h5>
                                <div class="price-body">
                                    <div class="price">Customize</div>
                                    <ul>
                                        <li class="checked"><span><i class="icon_check"></i></span>All Business
                                            Features
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customized Software
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Customized App</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>AI-Powered Insights
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Multi-User Access
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Dedicated Account
                                            Manager</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Custom API
                                            Integration</li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Personalized
                                            Reports
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Custom Branding
                                        </li>
                                        <li class="checked"><span><i class="icon_check"></i></span>Advanced Security
                                            Features</li>
                                    </ul>
                                    <a href="<?php echo base_url('contact-us?plan=3'); ?>" class="btn">Buy Plan</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end -->

    <!-- features Area -->



    <section class="hero-feature-ui py-100">
        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT CONTENT -->
                <div class="col-lg-6">

                    <span class="feature-badge">
                        Insurance CRM Software
                    </span>

                    <h2>
                        One Platform
                        <span>Your Entire Insurance </span>
                        Business
                    </h2>

                    <p>
                        Manage policies, customers, agents, renewals and business operations with <b>Insuraa</b> —
                        powered by AI, WhatsApp automation and customizable technology.
                    </p>


                    <a href="<?php echo base_url('insurance-software'); ?>" class="btn explore mt-4">
                        Book Your Free Demo →
                    </a>

                </div>

                <!-- RIGHT IMAGE -->
                <div class="col-lg-6">
                    <div class="hero-feature-image">

                        <div class="image-bg"></div>

                        <img src="<?php echo base_url(); ?>assets/website/imgs/i56.png" class="img-fluid main-image"
                            alt="Insurance CRM">

                        <div class="floating-card">
                            <h4>220+</h4>
                            <span>Trusted Businesses</span>
                        </div>

                    </div>
                </div>
                <div class="feature-cards">

                    <div class="fcard">
                        <div class="ficon blue">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z" />
                                <path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z" />
                            </svg>
                        </div>
                        <h3>AI-Powered Policy Management</h3>
                        <strong class="tagline blue">Upload. Extract. Manage.</strong>
                        <p>AI automatically extracts policy information from uploaded documents.</p>
                    </div>

                    <div class="fcard">
                        <div class="ficon amber">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.7 21a2 2 0 0 1-3.4 0" />
                            </svg>
                        </div>
                        <h3>Smart Renewal Management</h3>
                        <strong class="tagline amber">Never Miss a Renewal.</strong>
                        <p>Track upcoming, urgent and expired policies with automated reminders.</p>
                    </div>

                    <div class="fcard">
                        <div class="ficon green">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="6" y="2" width="12" height="20" rx="3" />
                                <path d="M11 18h2" />
                            </svg>
                        </div>
                        <h3>Connected Business Apps</h3>
                        <strong class="tagline green">Web + Agent + Customer Apps.</strong>
                        <p>Give your team and customers a seamless digital experience.</p>
                    </div>

                    <div class="fcard">
                        <div class="ficon purple">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3" />
                                <path
                                    d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z" />
                            </svg>
                        </div>
                        <h3>Customizable Insurance Software</h3>
                        <strong class="tagline purple">Your Workflow. Your Software.</strong>
                        <p>Customize workflows, reports, integrations and features around your business.</p>
                    </div>

                </div>
            </div>
        </div>
    </section>

   

    <!-- Features crm -->
    <section class="features-area-two section-padding">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6 col-lg-7 order-1">
                    <div class="features-image">
                        <img src="<?php echo base_url(); ?>assets/website/imgs/crmm.png" alt="Features Image" />
                    </div>
                </div>

                <div class="col-md-6 col-lg-5 order-2">
                    <div class="features-content">
                        <h2 class="mt-n4">Powerful Insurance CRM & Lead Management Software</h2>

                        <p>
                            Manage leads, automate follow-ups, and build strong customer relationships using our
                            Insurance CRM Software and CRM Policy Management tools.
                        </p>

                        <div class="features-counter">
                            <span>Trusted By</span>
                            <br />
                            <strong><span class="counter">500</span>+</strong>
                            <br />
                            <p>Businesses & Financial Professionals Across India</p>
                        </div>

                        <a href="<?php echo base_url('crm-software'); ?>" class="btn btn-red readmore2">Read
                            More...</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- end -->

    


    <?php


    $app_images = [];
    if (!empty($customer_mobile_app['images'])) {
        $decoded = json_decode($customer_mobile_app['images'], true);
        if (is_array($decoded))
            $app_images = $decoded;
    }
    ?>
    <?php if (!empty($customer_mobile_app) && !empty($app_images)): ?>
        <section class="mobile-app-area">
            <div class="container">
                <div class="row align-items-center gy-4 gy-lg-0">

                    <div class="col-md-6 mx-auto wow fadeInLeft">
                        <div id="appCarousel" class="carousel slide app-carousel" data-bs-ride="carousel"
                            data-bs-interval="3500">

                            <div class="carousel-indicators">
                                <?php foreach ($app_images as $i => $img): ?>
                                    <button type="button" data-bs-target="#appCarousel" data-bs-slide-to="<?php echo $i; ?>"
                                        class="<?php echo $i === 0 ? 'active' : ''; ?>"></button>
                                <?php endforeach; ?>
                            </div>

                            <div class="carousel-inner">
                                <?php foreach ($app_images as $i => $img): ?>
                                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo base_url($img); ?>" class="d-block w-100">
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button class="carousel-control-prev custom-arrow" type="button" data-bs-target="#appCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next custom-arrow" type="button" data-bs-target="#appCarousel"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>

                        </div>
                    </div>

                    <div class="col-lg-6 ps-lg-5 wow fadeInRight">
                        <h3>
                            <?php echo htmlspecialchars($customer_mobile_app['title'] ?? ''); ?>
                        </h3>
                        <h5><span class="insurence-1">
                                <?php echo htmlspecialchars($customer_mobile_app['subtitle'] ?? ''); ?>
                            </span></h5>

                        <?php echo $customer_mobile_app['description'] ?? ''; ?>

                        <br>
                        <?php if (!empty($customer_mobile_app['appstore'])): ?>
                            <a href="<?php echo htmlspecialchars($customer_mobile_app['appstore']); ?>" target="_blank"
                                class="app-store-link wow fadeInRight" data-wow-delay="0.4s">
                                <i class="fab fa-apple"></i>
                                <p><span>Available on the</span>Apple Store</p>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($customer_mobile_app['playstore'])): ?>
                            <a href="<?php echo htmlspecialchars($customer_mobile_app['playstore']); ?>" target="_blank"
                                class="app-store-link ml-25 wow fadeInLeft" data-wow-delay="0.4s">
                                <i class="fab fa-google-play"></i>
                                <p><span>Android App On</span>Google Play</p>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- end -->

    <!-- Agent Mobile app -->
    <?php
    $agent_app_images = [];
    if (!empty($agent_mobile_app['images'])) {
        $decoded = json_decode($agent_mobile_app['images'], true);
        if (is_array($decoded))
            $agent_app_images = $decoded;
    }
    ?>
    <?php if (!empty($agent_mobile_app) && !empty($agent_app_images)): ?>
        <section class="mobile-app-area">
            <div class="container">
                <div class="row align-items-center gy-4 gy-lg-0">

                    <!-- Text left side -->
                    <div class="col-lg-6 pe-lg-5 order-2 order-lg-1 wow fadeInLeft">
                        <h3>
                            <?php echo htmlspecialchars($agent_mobile_app['title'] ?? ''); ?>
                        </h3>
                        <h5><span class="insurence-1">
                                <?php echo htmlspecialchars($agent_mobile_app['subtitle'] ?? ''); ?>
                            </span></h5>

                        <?php echo $agent_mobile_app['description'] ?? ''; ?>

                        <br>
                        <?php if (!empty($agent_mobile_app['appstore'])): ?>
                            <a href="<?php echo htmlspecialchars($agent_mobile_app['appstore']); ?>" target="_blank"
                                class="app-store-link wow fadeInRight" data-wow-delay="0.4s">
                                <i class="fab fa-apple"></i>
                                <p><span>Available on the</span>Apple Store</p>
                            </a>
                        <?php endif; ?>

                        <?php if (!empty($agent_mobile_app['playstore'])): ?>
                            <a href="<?php echo htmlspecialchars($agent_mobile_app['playstore']); ?>" target="_blank"
                                class="app-store-link ml-25 wow fadeInLeft" data-wow-delay="0.4s">
                                <i class="fab fa-google-play"></i>
                                <p><span>Android App On</span>Google Play</p>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Image carousel right side -->
                    <div class="col-md-6 mx-auto order-1 order-lg-2 wow fadeInRight">
                        <div id="agentAppCarousel" class="carousel slide app-carousel" data-bs-ride="carousel"
                            data-bs-interval="3500">

                            <div class="carousel-indicators">
                                <?php foreach ($agent_app_images as $i => $img): ?>
                                    <button type="button" data-bs-target="#agentAppCarousel"
                                        data-bs-slide-to="<?php echo $i; ?>"
                                        class="<?php echo $i === 0 ? 'active' : ''; ?>"></button>
                                <?php endforeach; ?>
                            </div>

                            <div class="carousel-inner">
                                <?php foreach ($agent_app_images as $i => $img): ?>
                                    <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo base_url($img); ?>" class="d-block w-100">
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button class="carousel-control-prev custom-arrow" type="button"
                                data-bs-target="#agentAppCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next custom-arrow" type="button"
                                data-bs-target="#agentAppCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>

                        </div>
                    </div>

                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- end -->
   <?php
    // =========================================================================
    // DYNAMIC INSTAGRAM REELS (Managed via Admin Panel: admin/video-loop)
    // =========================================================================
    $display_reels = [];
    if (!empty($video_loops) && is_array($video_loops)) {
        foreach ($video_loops as $v) {
            if (!empty($v['instagram_url'])) {
                $display_reels[] = $v['instagram_url'];
            }
        }
    }

   
    ?>

    <section class="video-looping-section wow fadeInUp" data-wow-delay="0.2s">
        <div class="container-fluid px-0">
            <!-- Header with Title & Navigation Arrows -->
            <div class="video-looping-header">
                <h2 class="video-looping-heading">
                    <span class="video-word-regular">See Insuraa in Action</span>
                </h2>
                <div class="video-looping-controls" style="display: none;">
                    <button type="button" class="video-nav-btn video-nav-prev" aria-label="Previous Slide">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" class="video-nav-btn video-nav-next" aria-label="Next Slide">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

            <!-- Swiper Slider Container -->
            <div class="video-looping-slider-container">
                <div class="swiper-container video-looping-swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($display_reels as $index => $instaUrl):
                            $embedUrl = rtrim($instaUrl, '/') . '/embed/';
                            ?>
                            <div class="swiper-slide video-slide-wrapper">
                                <div class="instagram-card-box" data-index="<?= $index; ?>">
                                    <div class="instagram-crop-wrapper">
                                        <iframe class="instagram-embed-iframe" src="<?= htmlspecialchars($embedUrl); ?>"
                                            frameborder="0" scrolling="no" allowtransparency="true"
                                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                                            loading="lazy">
                                        </iframe>
                                    </div>
                                    <!-- Clickable overlay on side slides so swiper slides to clicked slide -->
                                    <div class="slide-click-overlay" title="Click to view"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Video Looping Carousel Styles */
        .video-looping-section {
            padding: 70px 0 80px;
            background: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .video-looping-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .video-looping-heading {
            margin: 0 0 10px;
            font-size: 38px;
            line-height: 1.2;
            display: inline-flex;
            align-items: baseline;
            justify-content: center;
            gap: 12px;
        }

        .video-looping-heading .video-word-regular {
            font-family: inherit;
            font-weight: 700;
            color: #1e293b;
            letter-spacing: -0.5px;
        }

        .video-looping-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 6px;
        }

        .video-nav-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid #d6dbe1;
            background: #ffffff;
            color: #718096;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.25s ease;
            padding: 0;
            outline: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        }

        .video-nav-btn:hover {
            border-color: #1ba1e2;
            color: #1ba1e2;
            background: #f0f9ff;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(27, 161, 226, 0.18);
        }

        .video-nav-btn:active {
            transform: translateY(0);
        }

        .video-looping-slider-container {
            width: 100%;
            overflow: hidden;
            padding: 20px 0 30px;
        }

        .video-looping-swiper {
            width: 100%;
            overflow: visible !important;
        }

        .video-slide-wrapper {
            width: 250px !important;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: transform 0.4s ease;
        }

        /* Card Container - Only Video Display */
        .instagram-card-box {
            width: 250px;
            height: 440px;
            border-radius: 18px;
            overflow: hidden;
            position: relative;
            background: #000000;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
            border: 1px solid #e2e8f0;
            transform: scale(0.9);
            filter: grayscale(40%);
            opacity: 0.85;
            transition: all 0.45s cubic-bezier(0.25, 1, 0.5, 1);
        }

        /* Active Slide (Center Card: Full color, enlarged, high shadow) */
        .swiper-slide-active .instagram-card-box {
            transform: scale(1.04);
            filter: grayscale(0%);
            opacity: 1;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.22);
            z-index: 5;
        }

        /* Crop Wrapper: Accurately hides top profile header & bottom comments/footer */
        .instagram-crop-wrapper {
            position: absolute;
            top: -72px;
            left: 50%;
            transform: translateX(-50%) scale(1.38);
            transform-origin: top center;
            width: 250px;
            height: 560px;
            pointer-events: auto;
        }

        /* Iframe element */
        .instagram-embed-iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
            background: #000000;
        }

        /* Overlay on side slides to slide on click */
        .slide-click-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 4;
            cursor: pointer;
            display: block;
        }

        /* Active slide lets user interact directly with video / play button */
        .swiper-slide-active .slide-click-overlay {
            display: none;
            pointer-events: none;
        }

        /* Responsive Mobile Adjustments */
        @media (max-width: 767px) {
            .video-looping-section {
                padding: 50px 0 60px;
            }
            .video-looping-heading {
                font-size: 30px;
            }
            .video-slide-wrapper {
                width: 230px !important;
            }
            .instagram-card-box {
                width: 230px;
                height: 405px;
            }
            .instagram-crop-wrapper {
                top: -66px;
                transform: translateX(-50%) scale(1.38);
                width: 230px;
                height: 520px;
            }
        }
    </style>
    <!-- ==================== END VIDEO LOOPING SECTION ==================== -->



    <?php if (!empty($faqs)): ?>
        <section class="faq-area wow fadeInUp animate__fast">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title-center">
                            <h2 class="font-bold mt-n3 mt-md-n4">Frequently Asked Questions</h2>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="accordion project_Accordion" id="projectAccordion">

                            <?php foreach ($faqs as $i => $faq): ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq-<?= (int) $faq['id'] ?>">
                                            <span>Q<?= $i + 1 ?>.</span> <?= htmlspecialchars($faq['question']) ?>
                                        </button>
                                    </h2>
                                    <div id="faq-<?= (int) $faq['id'] ?>" class="accordion-collapse collapse">
                                        <div class="accordion-body">
                                            <p><?= nl2br(htmlspecialchars($faq['answer'])) ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php if (count($faqs) > 10): ?>
                                <div class="text-center mt-4">
                                    <button type="button" class="btn btn-pro mt-3" id="faqToggleBtn">
                                        Read More FAQs
                                    </button>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- end -->
    <section class="seo-keyword-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">

                    <div class="seo-content-card text-center">

                        <h2>
                            All-in-One Insurance Management Software
                            <br class="d-none d-md-block">
                            Manage Your Entire Insurance Business in One Place
                        </h2>

                        <div class="seo-divider"></div>

                        <p class="mb-3">
                            Insuraa is an <strong>AI-powered Insurance Management Software</strong>
                            built for insurance agents, agencies, brokers and growing insurance businesses.
                            It brings your <strong>policies, customers, renewals, follow-ups, documents,
                                agents and reports</strong> together in one simple platform.
                        </p>

                        <p class="mb-3">
                            Manage <strong>Life, Health, Motor, Fire, Travel and General Insurance policies</strong>
                            without relying on multiple tools or spreadsheets. From adding new policies
                            to tracking renewals and staying connected with customers, everything is
                            accessible from one centralized dashboard.
                        </p>

                        <p class="mb-3">
                            Insuraa helps reduce repetitive work with
                            <strong>AI-powered policy extraction</strong> that reads important information
                            from uploaded policy documents. Smart reminders also help you stay on top
                            of upcoming renewals and customer follow-ups.
                        </p>

                        <p class="mb-3">
                            Whether you manage a small insurance agency or a growing team of agents
                            and sub-agents, Insuraa provides the tools to
                            <strong>manage customers, track business performance, monitor renewals,
                                automate communication and make better decisions</strong> from one platform.
                        </p>
                        <p class="mt-3 mb-0">
                            <strong>Insuraa — Manage More. Stress Less.</strong>
                        </p>

                    </div>

                </div>
            </div>
        </div>
    </section>



    <section class="smart-feature-unique">
        <div class="container">
            <div class="row align-items-start g-5">

                <!-- LEFT CONTENT -->
                <div class="col-lg-5 unique-left">
                    <h2>
                        Smart Features for Modern Insurance Agencies

                    </h2>
                    <p>
                        <strong>Insuraa </strong>brings your entire insurance operation together in one powerful
                        platform — from <strong>policy management and renewals</strong> to AI automation,
                        <strong>customer management</strong> and <strong>team management</strong>.

                    </p>
                    <P>Manage your insurance business with less manual work, better visibility and smarter automation.
                    </P>

                    <p>
                        The same platform also works as an advanced
                        <strong>Investment Management Software</strong> 
                    </p>

                    <p class="unique-footer">
                        By combining <strong>Insurance Management Software</strong>,
                        <strong>Investment Management Software</strong>,and
                        <strong>CRM Policy Management</strong>,
                        Insuraa helps businesses save time, increase productivity, and scale faster.
                    </p>
                </div>

                <!-- RIGHT FEATURE FLOW -->
                <div class="col-lg-7">
                    <div class="feature-flow">

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>All-in-One Policy Management</li>
                            </ul>
                            <p>Manage Life & General Insurance policies, documents, customers and policy history from
                                one centralized platform.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>AI-Powered Policy Extraction</li>
                            </ul>
                            <p> Upload a policy document and let AI extract relevant policy information automatically —
                                reducing repetitive manual data entry.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>Smart Renewal Management</li>
                            </ul>
                            <p> Track upcoming and expired policies with renewal alerts, premium calendar and timely
                                customer follow-ups.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>Agent & Sub-Agent Management</li>
                            </ul>
                            <p> Manage your team with dedicated agent/sub-agent access, role-based permissions, business
                                tracking and commission reports.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>WhatsApp Customer Automation</li>
                            </ul>
                            <p> Connect WhatsApp API to automate renewal reminders, birthday messages, anniversary
                                messages and important customer notifications.</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <ul>
                                <li>Customizable Insurance Platform</li>
                            </ul>
                            <p> Don't fit your business into fixed software. Customize workflows, reports, integrations
                                and features around your agency's requirements.</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


   



    <section class="who-use-section">
        <div class="container">
            <div class="who-use-wrap">

                <div class="who-use-head">
                    <span class="who-use-tag">Who Can Use Insuraa</span>
                    <h2>Built for Insurance Businesses <br><span class="blue-text">of Every Size</span></h2>
                    <p>
                        Everything You Need to Run Your Insurance Business. Insuraa is designed for
                        professionals and businesses that want to manage their complete insurance
                        operations from one centralized platform.
                    </p>
                </div>

                <div class="who-use-grid">

                    <div class="who-use-image">
                        <img src="<?php echo base_url('assets/website/imgs/built_for_every_size_left.png'); ?>"
                            alt="Insuraa insurance management platform dashboard mockup" loading="lazy">
                    </div>

                    <div class="who-use-list">

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon blue">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Insurance Agency Owners</h3>
                                    <p>Manage customers, policies, renewals, agents, commissions and business reports
                                        from one dashboard.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon green">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                        <circle cx="12" cy="7" r="4" />
                                        <path d="M16 11l2 2 4-4" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Insurance Agents &amp; Advisors</h3>
                                    <p>Organize your client portfolio, policy information, renewals and daily follow-ups
                                        with less manual work.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon purple">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="5" r="2.5" />
                                        <circle cx="5" cy="19" r="2.5" />
                                        <circle cx="19" cy="19" r="2.5" />
                                        <path d="M12 7.5v4M12 11.5l-6 5M12 11.5l6 5" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Sub-Agent Networks</h3>
                                    <p>Give your sub-agents controlled access while maximizing reach and management.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon orange">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Wealth Management Teams</h3>
                                    <p>Manage insurance-related client portfolios, policies, renewals and customer
                                        communication alongside your existing business workflows.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                        <div class="who-card">
                            <div class="who-card-left">
                                <div class="who-icon sky">
                                    <svg viewBox="0 0 24 24">
                                        <line x1="18" y1="20" x2="18" y2="10" />
                                        <line x1="12" y1="20" x2="12" y2="4" />
                                        <line x1="6" y1="20" x2="6" y2="14" />
                                    </svg>
                                </div>
                                <div class="who-card-content">
                                    <h3>Growing Insurance Businesses</h3>
                                    <p>Start with the ready-to-use platform and customize Insurance as your business and
                                        operational requirements grow.</p>
                                </div>
                            </div>
                            <div class="who-card-arrow">
                                <svg viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="seo-section">
        <div class="container">

            <h2 class="text-center mb-2">
                What Solutions You Can Get from Insuraa?
            </h2>
            <div class="seo-divider"></div>
            <p class="text-center mb-5">
                Insuraa is an all-in-one <strong>Insurance Management Software</strong> that also works as
                <strong>Investment Management Software</strong>,and advanced <strong>CRM Policy Management</strong> platform for Indian financial businesses.
            </p>

            <div class="row text-center g-4">

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Dashboard</h5>
                        <p>
                            Centralized dashboard to monitor insurance, investment in real-time.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Manage Clients</h5>
                        <p>
                            Powerful CRM Policy Management to manage leads, clients, follow-ups & relationships.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Policy Management</h5>
                        <p>
                            Complete Insurance Management Software to manage all policy types efficiently.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-3">
                    <div class="solution-card">
                        <div class="solution-icon">✓</div>
                        <h5>Renewal & Alerts</h5>
                        <p>
                            Automated renewal, EMI & payment alerts using  Software.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <section class="seo-section-1">
        <div class="container">

            <h2 class="text-center mb-2">
                Who Uses Insuraa Management Software?
            </h2>
            <div class="seo-divider"></div>
            <p class="text-center mb-5">
                Insuraa is trusted by professionals who need reliable
                <strong>Insurance Management Software</strong> with smart
                <strong>CRM Policy Management</strong>.
            </p>

            <div class="row g-4">

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="user-card text-center">
                        <div class="user-icon">✓</div>
                        <h5>Policy Holders</h5>
                        <p>
                            Track insurance policies, renewals, payments and documents using
                            Insurance Management Software with customer access.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="user-card text-center">
                        <div class="user-icon">✓</div>
                        <h5>Insurance Agents</h5>
                        <p>
                            Use Insurance CRM Software to manage clients, policies, commissions,
                            renewals and daily operations.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="user-card text-center">
                        <div class="user-icon">✓</div>
                        <h5>Brokers & Agencies</h5>
                        <p>
                            All-in-one platform combining Insurance & Investment 
                            in one system.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <section class="crm-feature-section">
        <div class="container">

            <h2>Features of Insurance CRM Software</h2>
            <div class="crm-accent"></div>

            <div class="row g-4">

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="crm-feature">
                        <div class="crm-icon">✓</div>
                        <div class="text-center" style="margin-top: 10px;">
                            <h5>Client Information Centralization</h5>
                            <p>
                                CRM Policy Management stores client data, policies and
                                investments securely.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="crm-feature">
                        <div class="crm-icon">✓</div>
                        <div class="text-center"  style="margin-top: 10px;">
                            <h5>Efficient Client Onboarding</h5>
                            <p>
                                Insurance Management Software simplifies onboarding with digital
                                documentation.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="crm-feature">
                        <div class="crm-icon">✓</div>
                        <div class="text-center"  style="margin-top: 10px;">
                            <h5>Policy Tracking</h5>
                            <p>
                                Track policy status, renewals and payments using
                                Investment Management Software.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>


    <section class="agent-box-section">
        <div class="container">

            <div class="agent-box">

                <h2>Software for Insurance Agents</h2>
                <div class="agent-divider"></div>

                <p>
                    Insuraa is a comprehensive <strong>Insurance Management Software</strong>
                    designed specifically for insurance agents in India. It helps agents manage
                    policies, customers, commissions, renewals and follow-ups using advanced
                    <strong>CRM Policy Management</strong>.
                </p>

                <p>
                    Agents can also manage investment portfolios using
                    <strong>Investment Management Software</strong> and — all from one dashboard.
                </p>

            </div>

        </div>
    </section>


    <section class="cloud-section">
        <div class="container text-center">

            <h2 class="mb-3">Cloud-Based Insurance Management Software</h2>
            <div class="crm-accent"></div>
            <p class="mb-4">
                Insuraa is a cloud-based Insurance Management Software that provides
                secure, scalable and anytime-anywhere access.
            </p>

            <div class="row g-3">
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Multi-Device Access</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Policy & EMI Tracking</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Customizable Reports</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Automated Workflows</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ CRM Policy Management</div>
                </div>
                <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4">
                    <div class="cloud-feature">✔ Secure Data Storage</div>
                </div>
            </div>

        </div>
    </section>


    <section class="agency-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">

                    <h2 class="mb-4">
                        Agency Management Software for Insurance Businesses
                    </h2>

                    <p>
                        Insuraa provides top-level <strong>Agency Management Software</strong>
                        with benefits like improved efficiency, enhanced accuracy,
                        better customer satisfaction, scalability and security.
                    </p>

                    <ul>
                        <li>✔ Improved Efficiency & Automation</li>
                        <li>✔ Better Customer Communication</li>
                        <li>✔ Scalable Insurance Management Software</li>
                        <li>✔ Advanced CRM Policy Management</li>
                        <li>✔ Cost Savings & Real-Time Analytics</li>
                    </ul>

                </div>
            </div>
        </div>
    </section>


    

    <section class="seo-popular-searches py-5">
        <div class="container">

            <h4>Popular Insurance & Financial Software Searches in India</h4>

            <div class="search-tags">
                <?php if (!empty($routes)): ?>
                    <?php foreach ($routes as $row): ?>
                        <a href="<?php echo base_url($row['route_name']); ?>" class="search-tag">
                            <?php echo htmlspecialchars($row['title1']); ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </section>



    <!-- Contact -->
    <section class="contact-address-area">
        <div class="container">

            <!-- Heading -->
            <div class="row">
                <div class="col-12">
                    <div class="section-title-center text-center">
                        <h2>Contact Us</h2>
                    </div>
                </div>
            </div>

            <!-- Contact Info Cards -->
            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-lg-4">
                    <div class="contact-info">
                        <img src="<?php echo base_url(); ?>assets/website/images/icon/icon-9.svg" alt="">
                        <h4>
                             <a href="<?php echo htmlspecialchars($setting['maplink'] ?? ''); ?>" target="_blank">
                                <?php echo htmlspecialchars($setting['address'] ?? ''); ?>
                            </a>
                        </h4>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="contact-info">
                        <img src="<?php echo base_url(); ?>assets/website/images/icon/icon-10.svg" alt="">
                        <h4><a href="tel:+918866779008">+91 8980204400</a></h4>
                        <h4><a href="tel:+918866779008">+91 8866779008</a></h4>
                        <h4><a href="tel:+917016268071">+91 7016268071</a></h4>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-4">
                    <div class="contact-info">
                        <img src="<?php echo base_url(); ?>assets/website/images/icon/icon-11.svg" alt="">
                        <h4>
                            <a href="mailto:contact@insuraa.in">contact@insuraa.in</a><br>
                            <a href="mailto:help@insuraa.in">help@insuraa.in</a>
                        </h4>
                    </div>
                </div>
            </div>

            <!-- Map & Form -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="contact-form">
                        <div class="google-map">
                            <?php
                            $maplink = $setting['maplink'] ?? '';
                            if (!empty($maplink)) {
                                if (stripos($maplink, '<iframe') !== false) {
                                    echo $maplink;
                                } else {
                                    $address = !empty($setting['address']) ? $setting['address'] : 'Surat, Gujarat';
                                    $clean_address = str_replace(['(', ')'], '', $address);
                                    // Remove any trailing typo mashes if present
                                    $clean_address = str_replace('gbfbffgnnf', '', $clean_address);

                                    $embed_url = 'https://maps.google.com/maps?q=' . urlencode(trim($clean_address)) . '&z=15&hl=en&output=embed';
                                    echo '<iframe src="' . htmlspecialchars($embed_url) . '" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="contact-form">
                        <form id="contactDemoForm">
                            <div class="mb-3">
                                <label>Your Name</label>
                                <input type="text" id="contact_name" required>
                            </div>

                            <div class="mb-3">
                                <label>Your Number</label>
                                <input type="tel" id="contact_number" required>
                            </div>

                            <div class="mb-3">
                                <label>Company Name</label>
                                <input type="text" id="contact_company" required>
                            </div>

                            <div class="mb-3">
                                <label>City</label>
                                <input type="text" id="contact_city" required>
                            </div>

                            <div class="mb-3">
                                <label>Message</label>
                                <textarea id="contact_message" required></textarea>
                            </div>

                            <div class="contact-form-button">
                                <button type="submit" class="btn btn-red">Book A Demo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- end -->
</main>

<script src="https://newtest.insuraa.in/assets/libs/jquery/jquery.min.js?v26487"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
    $(document).on('submit', '#contactDemoForm', function (e) {
        e.preventDefault();

        var name = $('#contact_name').val().trim();
        var mobile = $('#contact_number').val().trim();
        var company = $('#contact_company').val().trim();
        var city = $('#contact_city').val().trim();
        var message = $('#contact_message').val().trim();

        if (!name || !mobile) {
            showToast('Please enter your name and mobile number.', 'error');
            return;
        }

        $.ajax({
            url: "https://crm.insuraa.in/add-demo-lead",
            type: "POST",
            dataType: "json",
            data: { name, mobile, company, city, message },
            success: function (response) {
                if (response.status) {
                    var modalInstance = bootstrap.Modal.getInstance(document.getElementById('demoContactModal'));
                    if (modalInstance) modalInstance.hide();
                    $('#contactDemoForm')[0].reset();
                    showToast(response.message, 'success');
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                showToast('Something went wrong. Please try again.', 'error');
            }
        });
    });

    // Reusable toast function
    function showToast(message, type = 'success') {
        Toastify({
            text: message,
            duration: 3000,
            gravity: "top",
            position: "right",
            stopOnFocus: true,
            style: {
                background: type === 'success'
                    ? "linear-gradient(to right, #13ce96, #0f9c73)"
                    : "linear-gradient(to right, #ff5f6d, #ffc371)",
            }
        }).showToast();
    }
</script>

<script>
    $(document).on('submit', '#bkp_contactDemoForm', function (e) {
        e.preventDefault();

        var name = $('#contact_name').val().trim();
        var number = $('#contact_number').val().trim();
        var company = $('#contact_company').val().trim();
        var city = $('#contact_city').val().trim();
        var message = $('#contact_message').val().trim();

        if (!name || !number || !company || !city || !message) {
            alert('Please fill all fields.');
            return;
        }

        // Popup માં જે same WhatsApp number વાપરો છો એ જ અહીં
        var waNumber = "<?= preg_replace('/\D+/', '', $setting['bookdemonumber']); ?>";

        if (waNumber.length === 10) {
            waNumber = '91' + waNumber;
        }

        var text = "Hello, I want to book a Free Demo.%0A%0A"
            + "Name: " + encodeURIComponent(name) + "%0A"
            + "Mobile: " + encodeURIComponent(number) + "%0A"
            + "Company: " + encodeURIComponent(company) + "%0A"
            + "City: " + encodeURIComponent(city) + "%0A"
            + "Message: " + encodeURIComponent(message);

        var waUrl = "https://wa.me/" + waNumber + "?text=" + text;

        window.open(waUrl, '_blank');
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const allFaqs = document.querySelectorAll(
            "#projectAccordion > .accordion-item"
        );

        const toggleBtn = document.getElementById("faqToggleBtn");
        const limit = 10;
        let isExpanded = false;

        // Safety check
        if (!allFaqs.length || !toggleBtn) {
            console.error("FAQ items or button not found");
            return;
        }

        // Hide FAQs after 10
        allFaqs.forEach((item, index) => {
            if (index >= limit) {
                item.classList.add("faq-hidden");
            }
        });

        // Button click
        toggleBtn.addEventListener("click", function () {
            isExpanded = !isExpanded;

            allFaqs.forEach((item, index) => {
                if (index >= limit) {
                    item.classList.toggle("faq-hidden", !isExpanded);
                }
            });

            toggleBtn.innerText = isExpanded ?
                "Show Less FAQs" :
                "Read More FAQs";
        });

    });
</script>
<script>
    $(document).ready(function () {
        $('.client-logo-slider').owlCarousel({
            loop: true,
            margin: 20,
            autoplay: true,
            autoplayTimeout: 1000,      // 1 second ma next slide
            autoplayHoverPause: true,
            smartSpeed: 600,
            nav: false,
            dots: false,
            responsive: {
                0: { items: 2 },
                576: { items: 3 },
                768: { items: 4 },
                992: { items: 5 },
                1200: { items: 6 }
            }
        });
    });
</script>
<script>
    $('#heroDemoForm').on('submit', function (e) {
        e.preventDefault();

        var mobile = $('#hero_mobile').val().trim();

        if (mobile == '') {
            alert('Please enter mobile number.');
            return;
        }

        // Popup માં mobile autofill કરો
        $('#demo_mobile').val(mobile);

        // Popup open કરો
        var demoModal = new bootstrap.Modal(document.getElementById('demoContactModal'));
        demoModal.show();

        // જરૂર હોય તો focus name પર મૂકો
        $('#demo_name').focus();
    });

</script>


<script>
    /* ==================== INSTAGRAM REELS LOOPING SLIDER JS ==================== */
    $(document).ready(function () {
        function initInstagramSwiper() {
            if (typeof Swiper === 'undefined') {
                setTimeout(initInstagramSwiper, 100);
                return;
            }

            if ($('.video-looping-swiper').length === 0) return;

            var instaSwiper = new Swiper('.video-looping-swiper', {
                slidesPerView: 'auto',
                centeredSlides: true,
                spaceBetween: 24,
                loop: true,
                loopedSlides: 6,
                speed: 700,
                slideToClickedSlide: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                navigation: {
                    nextEl: '.video-nav-next',
                    prevEl: '.video-nav-prev',
                },
                keyboard: {
                    enabled: true,
                },
                breakpoints: {
                    320: {
                        spaceBetween: 14,
                    },
                    768: {
                        spaceBetween: 20,
                    },
                    1024: {
                        spaceBetween: 28,
                    }
                }
            });

            // Clicking on a side slide's overlay moves it into the center
            $(document).on('click', '.slide-click-overlay', function () {
                var $slide = $(this).closest('.swiper-slide');
                if (instaSwiper) {
                    var slideIndex = $slide.index();
                    instaSwiper.slideTo(slideIndex);
                }
            });
        }

        initInstagramSwiper();
    });
</script>