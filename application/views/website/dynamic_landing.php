<?php
// application/views/website/dynamic_landing.php
// Dynamic version of the Bootstrap 5 Insuraa design — pulls content from $record,
// $client_logos/$sliders, $features, $reviews, $faqs (same variable names/logic as the
// original dynamic_landing.php)
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: var(--primary-color, #2b439b);
        --secondary: var(--secondary-color, #18cb96);
        --lightbg: var(--primary-light, #eef2fb);
        --faqbg: #e8eff5;
        --textgray: #5a6b7c;
        --shadow-soft: 0 10px 40px -10px rgba(0, 0, 0, 0.08);
        --shadow-card: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .dynamic-landing-wrap {
        font-family: var(--font-sans);
        color: #4b5563;
        background-color: #ffffff;
    }

    .dynamic-landing-wrap *:not(i):not([class*="fa-"]):not([class*="icon"]) {
        font-family: var(--font-sans);
    }

    .dynamic-landing-wrap .text-primary {
        color: var(--primary) !important;
    }

    .dynamic-landing-wrap .bg-primary {
        background-color: var(--primary) !important;
    }

    .dynamic-landing-wrap .border-primary {
        border-color: var(--primary) !important;
    }

    .dynamic-landing-wrap .hover-border-primary:hover {
        border-color: var(--primary) !important;
    }

    .dynamic-landing-wrap .text-secondary {
        color: var(--secondary) !important;
    }

    .dynamic-landing-wrap .bg-secondary {
        background-color: var(--secondary) !important;
    }

    .dynamic-landing-wrap .border-secondary {
        border-color: var(--secondary) !important;
    }

    .dynamic-landing-wrap .hover-bg-secondary:hover {
        background-color: var(--secondary) !important;
        color: white !important;
    }

    .dynamic-landing-wrap .text-textgray {
        color: var(--textgray) !important;
    }

    .dynamic-landing-wrap .bg-lightbg {
        background-color: var(--lightbg) !important;
    }

    .dynamic-landing-wrap .bg-faqbg {
        background-color: var(--faqbg) !important;
    }

    .dynamic-landing-wrap .shadow-soft {
        box-shadow: var(--shadow-soft) !important;
    }

    .dynamic-landing-wrap .shadow-card {
        box-shadow: var(--shadow-card) !important;
    }

    .dynamic-landing-wrap .text-12 {
        font-size: 12px;
    }

    .dynamic-landing-wrap .text-13 {
        font-size: 13px;
    }

    .dynamic-landing-wrap .text-13-5 {
        font-size: 13.5px;
    }

    .dynamic-landing-wrap .text-14 {
        font-size: 14px;
    }

    .dynamic-landing-wrap .text-15 {
        font-size: 15px;
    }

    .dynamic-landing-wrap .text-16 {
        font-size: 16px;
    }

    .dynamic-landing-wrap .fw-medium {
        font-weight: 500;
    }

    .dynamic-landing-wrap .fw-semibold {
        font-weight: 600;
    }

    .dynamic-landing-wrap .tracking-wider {
        letter-spacing: 0.05em;
    }

    .dynamic-landing-wrap .tracking-widest {
        letter-spacing: 0.1em;
    }

    .dynamic-landing-wrap .tracking-tight {
        letter-spacing: -0.025em;
    }

    .dynamic-landing-wrap .leading-none {
        line-height: 1;
    }

    .dynamic-landing-wrap .leading-tight {
        line-height: 1.25;
    }

    .dynamic-landing-wrap .leading-relaxed {
        line-height: 1.625;
    }

    .dynamic-landing-wrap .leading-custom {
        line-height: 1.8;
    }

    .dynamic-landing-wrap .rounded-xl {
        border-radius: 0.75rem;
    }

    .dynamic-landing-wrap .rounded-16 {
        border-radius: 16px;
    }

    .dynamic-landing-wrap .rounded-14 {
        border-radius: 14px;
    }

    .dynamic-landing-wrap .hero-bg {
        background-color: #f4f7fb;
        position: relative;
        overflow: hidden;
        padding-bottom: 8rem;
    }

    .dynamic-landing-wrap .hero-bg::before {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 250px;
        background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg"><path fill="%23ffffff" fill-opacity="1" d="M0,96L48,117.3C96,139,192,181,288,181.3C384,181,480,139,576,144C672,149,768,203,864,224C960,245,1056,235,1152,213.3C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom center;
        background-size: cover;
        z-index: 0;
    }

    .dynamic-landing-wrap .blob-1 {
        position: absolute;
        top: 2.5rem;
        right: 5rem;
        width: 8rem;
        height: 8rem;
        background-color: var(--primary-light, #eef2fb);
        border-radius: 50%;
        mix-blend-mode: multiply;
        filter: blur(24px);
        opacity: 0.7;
    }

    .dynamic-landing-wrap .blob-2 {
        position: absolute;
        bottom: 5rem;
        left: 2.5rem;
        width: 10rem;
        height: 10rem;
        background-color: #ccfbf1;
        border-radius: 50%;
        mix-blend-mode: multiply;
        filter: blur(24px);
        opacity: 0.7;
    }

    .dynamic-landing-wrap .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .dynamic-landing-wrap .hover-lift:hover {
        transform: translateY(-0.25rem);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08) !important;
    }

    .dynamic-landing-wrap .accordion-content {
        display: none;
    }

    .dynamic-landing-wrap .accordion-item.active .accordion-content {
        display: block;
    }

    .dynamic-landing-wrap .accordion-item.active .accordion-icon {
        transform: rotate(45deg);
    }

    .dynamic-landing-wrap .accordion-icon {
        transition: transform 0.3s ease;
    }

    .dynamic-landing-wrap .faq-watermark {
        position: absolute;
        top: 10%;
        left: 50%;
        transform: translateX(-50%);
        font-size: 6rem;
        font-weight: 800;
        color: rgba(0, 0, 0, 0.02);
        white-space: nowrap;
        z-index: 0;
        pointer-events: none;
        user-select: none;
    }

    .dynamic-landing-wrap .client-logo-card {
        height: 112px;
    }

    /* .dynamic-landing-wrap .client-logo-card img {
        max-height: 46px;
        width: auto;
        object-fit: contain;
        filter: grayscale(20%);
        transition: all 0.3s ease;
    } */

    .dynamic-landing-wrap .client-logo-card:hover img {
        filter: grayscale(0%);
        transform: scale(1.05);
    }

    .dynamic-landing-wrap .popular-tag-pill {
        display: inline-block;
        padding: 12px 24px;
        border: 1px solid var(--secondary);
        border-radius: 50px;
        color: var(--primary);
        font-size: 15px;
        font-weight: 600;
        background: #ffffff;
        cursor: default;
        transition: all 0.25s ease;
        white-space: nowrap;
    }

    .dynamic-landing-wrap .popular-tag-pill:hover {
        background: var(--secondary);
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(32, 201, 151, 0.25);
    }

    @media (min-width: 1200px) {
        .dynamic-landing-wrap .col-xl-1-5 {
            flex: 0 0 auto;
            width: 20%;
        }
    }
</style>

<div class="dynamic-landing-wrap">

    <!-- Section 1: Hero Banner -->
    <section class="hero-bg pt-5 pb-5 position-relative">
        <div class="blob-1"></div>
        <div class="blob-2"></div>

        <div class="container position-relative py-5" style="z-index:1;">
            <div class="row align-items-center mb-5 pt-5">
                <!-- Left Content -->
                <div class="col-lg-7 text-start mb-5 mb-lg-0 pe-lg-5">
                    <h1 class="fw-bold text-primary mb-3 leading-tight tracking-tight display-5">
                        <?php echo htmlspecialchars($record['title1'] ?? ''); ?>
                    </h1>
                    <h2 class="fs-4 fw-semibold text-secondary mb-4 leading-tight">
                        <?php echo htmlspecialchars($record['sub_title1'] ?? ''); ?>
                    </h2>
                    <?php if (!empty($record['description1'])): ?>
                        <p class="text-textgray text-15 mb-4 leading-relaxed pe-lg-4">
                            <?php echo htmlspecialchars($record['description1']); ?>
                        </p>
                    <?php endif; ?>
                    <!-- <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#demoContactModal"
                        class="btn btn-light border hover-border-primary fw-semibold text-15 px-4 py-2 shadow-sm">
                        <?php echo !empty($record['btn1']) ? htmlspecialchars($record['btn1']) : 'Book A Demo'; ?>
                        <i class="fa-solid fa-arrow-right ms-2 text-12"></i>
                    </a> -->
                </div>

                <!-- Right Form -->
                <div class="col-lg-5">
                    <div class="position-relative mx-auto" style="max-width: 420px;">
                        <div class="position-absolute w-100 h-100 rounded-xl"
                            style="background-color: rgba(32, 201, 151, 0.2); transform: translate(1rem, 1rem); z-index: -1;">
                        </div>

                        <div class="bg-white rounded-xl shadow p-4 p-md-5 border">
                            <form id="contactDemoForm" class="d-flex flex-column gap-3">

    <div>
        <input type="text"
               id="contact_name"
               name="name"
               placeholder="Your Name"
               class="form-control py-2 text-14"
               required>
    </div>

    <div>
        <input type="tel"
               id="contact_number"
               name="mobile"
               placeholder="Mobile Number"
               class="form-control py-2 text-14"
               maxlength="10"
               required>
    </div>

    <div>
        <input type="text"
               id="contact_company"
               name="company"
               placeholder="Company Name"
               class="form-control py-2 text-14">
    </div>

    <div>
        <input type="text"
               id="contact_city"
               name="city"
               placeholder="City"
               class="form-control py-2 text-14">
    </div>

    <div>
        <textarea id="contact_message"
                  name="message"
                  placeholder="Message"
                  rows="3"
                  class="form-control py-2 text-14"></textarea>
    </div>

    <button type="submit"
            id="demoSubmitBtn"
            class="btn bg-secondary text-white fw-bold py-2 mt-2 shadow-sm border-0">
        Book Demo
    </button>

</form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

  
    <?php if (!empty($home_sliders_c)): ?>
        <section class="position-relative px-3" style="z-index:2; margin-top: -4rem; margin-bottom: 5rem;">
            <div class="container-fluid">
                <h3 class="fs-4 fw-bold text-primary mb-4 text-center">Our Clients</h3>

                <div class="row g-3">
                    <?php foreach ($home_sliders_c as $slider): ?>
                        <?php if (!empty($slider['logo'])): ?>
                            <div class="col-6 col-md-3 col-xl-1-5">
                                <div
                                    class="client-logo-card bg-white rounded shadow-sm border d-flex align-items-center justify-content-center text-center hover-lift">
                                    <?php if (!empty($slider['link'])): ?>
                                        <a href="<?php echo htmlspecialchars($slider['link']); ?>" target="_blank" rel="noopener">
                                            <img src="<?php echo base_url($slider['logo']); ?>" alt="Client Logo">
                                        </a>
                                    <?php else: ?>
                                        <img src="<?php echo base_url($slider['logo']); ?>" alt="Client Logo">
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Section 3: About the Software -->
    <section class="p-0 section-padding" id="aboutus">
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
                            All-in-One Insurance, & CRM Management Software
                        </h5>
                        <p>
                            Insuraa is an advanced <?php echo htmlspecialchars($record['title1'] ?? ''); ?> designed to simplify Insurance,
                            Investment, Loan, and CRM Policy Management for agents and businesses.
                            With smart automation and intuitive tools, Insuraa helps you manage policies, clients,
                            renewals, commissions, loans, and investments efficiently from a single platform.
                        </p>
                        <p>
                            Developed and powered by <strong><a class="acolor" href="https://digitalkstechno.com/"
                                    target="_blank">Digitalks Techno LLP.</a></strong>,
                            Insuraa is built to enhance productivity, compliance, and business growth for financial
                            professionals across India.
                        </p>
                        <a href="<?php echo base_url('about-us'); ?>" class=" btn-red readmore">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- end -->
    <section class="seo-keyword-section ">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">

                    <div class="seo-content-card text-center">

                        <h2>
                            All-in-One Insurance, Investment & Loan
                            <br class="d-none d-md-block">
                            Management Software
                        </h2>

                        <div class="seo-divider"></div>

                        <p class="mb-3">
                            Insuraa is a complete <strong><?php echo htmlspecialchars($record['title1'] ?? ''); ?></strong> designed for agents,
                            brokers, and financial businesses in India. Along with insurance, Insuraa also works as a
                            powerful <strong>Investment Management Software</strong>,
                            <strong>Loan Management Software</strong>, and advanced
                            <strong>CRM Policy Management</strong> platform.
                        </p>

                        <p class="mb-3">
                            Using Insuraa, businesses can manage insurance policies, customer data, renewals,
                            commissions, investment portfolios, loan applications, EMIs, and CRM follow-ups from a
                            single dashboard. This unified approach helps eliminate manual work, reduce errors, and
                            improve overall efficiency.
                        </p>

                        <p class="mb-0">
                            Whether you are an insurance agent, investment advisor, or loan consultant,
                            Insuraa’s <strong><?php echo htmlspecialchars($record['title1'] ?? ''); ?></strong> and
                            <strong>CRM Policy Management</strong> system ensures smooth operations,
                            better customer engagement, and faster business growth.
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
                        Smart Features for Insurance, Investment, Loan & CRM Policy Management
                    </h2>
                    <p>
                        Insuraa provides feature-rich <strong><?php echo htmlspecialchars($record['title1'] ?? ''); ?></strong> with built-in
                        <strong>CRM Policy Management</strong> to handle leads, customers, policies, and renewals
                        efficiently.
                    </p>

                    <p>
                        The same platform also works as an advanced
                        <strong>Investment Management Software</strong> and
                        <strong>Loan Management Software</strong> for complete financial operations.
                    </p>

                    <p class="unique-footer">
                        By combining <strong><?php echo htmlspecialchars($record['title1'] ?? ''); ?></strong>,
                        <strong>Investment Management Software</strong>,
                        <strong>Loan Management Software</strong>, and
                        <strong>CRM Policy Management</strong>,
                        Insuraa helps businesses save time, increase productivity, and scale faster.
                    </p>
                </div>

                <!-- RIGHT FEATURE FLOW -->
                <div class="col-lg-7">
                    <div class="feature-flow">

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <p>Centralized <?php echo htmlspecialchars($record['title1'] ?? ''); ?> for policies, renewals & commissions</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <p>Integrated CRM Policy Management for leads, follow-ups & communication</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <p>Investment Management Software to track portfolios & client investments</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <p>Loan Management Software for applications, EMIs, payments & approvals</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <p>WhatsApp & email automation across Insurance, Investment & Loan workflows</p>
                        </div>

                        <div class="flow-item">
                            <span class="flow-dot"></span>
                            <p>Secure document storage for insurance, investment & loan records</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="who-use-section">
        <div class="container">
            <div class="who-use-wrap">

                <h2>Who Can Use Insuraa Management Software?</h2>
                <div class="who-divider"></div>

                <p>
                    Insuraa is built for professionals and businesses who want a reliable
                    <strong><?php echo htmlspecialchars($record['title1'] ?? ''); ?></strong> combined with
                    <strong>Investment Management Software</strong>,
                    <strong>Loan Management Software</strong>, and smart
                    <strong>CRM Policy Management</strong>.
                </p>

                <p>
                    Insurance agents use Insuraa to manage policies, renewals, and commissions.
                    Investment advisors rely on Insuraa’s
                    <strong>Investment Management Software</strong>
                    to track client portfolios and performance.
                    Loan agents use the
                    <strong>Loan Management Software</strong>
                    to manage applications, EMIs, and payments.
                </p>

                <p>
                    With built-in <strong>CRM Policy Management</strong>, businesses can handle
                    leads, customers, follow-ups, and communication effortlessly.
                    This makes Insuraa an ideal choice for small, medium, and large financial
                    businesses across India.
                </p>

            </div>
        </div>
    </section>

    <!-- Section 4: Top Features Grid -->
    <?php
    if (empty($features)) {
        $ci =& get_instance();
        $ci->load->model('feature_model');
        $features = $ci->feature_model->get_random(9);
    }
    ?>
    <?php if (!empty($features)): ?>
        <section class="py-5 bg-white text-center">
            <div class="container py-4" style="max-width: 1200px;">
                <h2 class="fs-2 fw-bold text-primary mb-3 mx-auto leading-tight" style="max-width: 800px;">
                    <?php echo htmlspecialchars(!empty($record['title4']) ? $record['title4'] : 'Top Features'); ?>
                </h2>
                <?php if (!empty($record['sub_title8'])): ?>
                    <p class="text-textgray text-15 mb-5 mx-auto fw-medium" style="max-width: 600px;">
                        <?php echo htmlspecialchars($record['sub_title8']); ?>
                    </p>
                <?php endif; ?>

                <div class="row g-4 text-start">
                    <?php foreach ($features as $f): ?>
                        <div class="col-12 col-md-6 col-lg-4 text-center">
                            <div class="p-4 shadow-card hover-lift rounded-14 border border-secondary"
                                style="background-color: rgba(240, 253, 250, 0.5); height: 100%;">
                                <?php if (!empty($f['icon'])): ?>
                                    <div class="bg-white rounded-3 mb-4 mx-auto d-flex align-items-center justify-content-center shadow-sm"
                                        style="width: 56px; height: 56px;">
                                        <img src="<?php echo base_url($f['icon']); ?>" width="32" height="32" alt="Feature Icon">
                                    </div>
                                <?php endif; ?>
                                <h3 class="fw-bold text-16 text-dark mb-2 tracking-wide">
                                    <?php echo htmlspecialchars($f['title']); ?>
                                </h3>
                                <p class="text-13-5 text-muted leading-relaxed fw-medium mb-0">
                                    <?php echo htmlspecialchars($f['description']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Section 5: Reviews / Testimonials -->
    <?php if (!empty($reviews)): ?>
        <section class="py-5 bg-light text-center position-relative overflow-hidden" style="z-index:0;">
            <div class="container py-4 position-relative" style="max-width: 1600px;">
                <h2 class="fs-2 fw-bold text-dark mb-2 leading-tight tracking-tight">
                    <?php echo htmlspecialchars($record['title5'] ?? 'What Our Clients Say'); ?>
                </h2>
                <?php if (!empty($record['sub_title18'])): ?>
                    <p class="text-textgray text-15 mb-4 fw-medium">
                        <?php echo htmlspecialchars($record['sub_title18']); ?>
                    </p>
                <?php endif; ?>
                <div class="bg-secondary mx-auto mb-5 rounded-pill" style="width: 48px; height: 2px;"></div>

                <div class="row g-4 text-start justify-content-center">
                    <?php foreach ($reviews as $rv): ?>
                        <?php
                        $stars = intval($rv['rating']);
                        $initials = '';
                        $nameParts = explode(' ', trim($rv['name']));
                        foreach (array_slice($nameParts, 0, 2) as $np) {
                            $initials .= strtoupper(substr($np, 0, 1));
                        }
                        ?>
                        <div class="col-12 col-md-6 col-lg-4 col-xl-1-5">
                            <div class="bg-white p-4 rounded-16 shadow-soft d-flex flex-column h-100 hover-lift">
                                <div class="text-secondary text-12 mb-3 d-flex gap-1">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="fa-solid fa-star<?php echo $s > $stars ? ' text-muted opacity-25' : ''; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <p class="text-muted text-13-5 mb-4 leading-custom flex-grow-1 fw-medium">
                                    "<?php echo htmlspecialchars($rv['review']); ?>"
                                </p>
                                <div class="d-flex align-items-center gap-3 mt-auto">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-dark text-13"
                                        style="width: 40px; height: 40px; background-color: #f4f7fb;">
                                        <?php echo htmlspecialchars($initials); ?>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-14 text-dark mb-0 leading-tight">
                                            <?php echo htmlspecialchars($rv['name']); ?>
                                        </h4>
                                        <p class="text-12 text-muted mt-1 fw-medium mb-0">
                                            <?php echo htmlspecialchars($rv['city']); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Section 6: FAQs -->
    <?php if (!empty($faqs)): ?>
        <section class="py-5 bg-white position-relative overflow-hidden">
            <div class="faq-watermark">FAQS</div>
            <div class="container text-center position-relative py-5" style="max-width: 900px; z-index:1;">
                <div class="mb-5">
                    <h2 class="fs-2 fw-bold text-dark mb-3">
                        <?php echo htmlspecialchars($record['title7'] ?? 'Frequently Asked Questions'); ?>
                    </h2>
                    <?php if (!empty($record['sub_title20'])): ?>
                        <p class="text-textgray text-15 fw-medium">
                            <?php echo htmlspecialchars($record['sub_title20']); ?>
                        </p>
                    <?php endif; ?>
                    <div class="bg-secondary mx-auto mt-4 rounded-pill" style="width: 64px; height: 3px;"></div>
                </div>

                <div class="d-flex flex-column gap-3 text-start">
                    <?php foreach ($faqs as $i => $fq): ?>
                        <div class="accordion-item rounded bg-light border border-secondary"
                            style="border-radius: 10px !important;">
                            <button
                                class="btn w-100 px-4 py-3 d-flex justify-content-between align-items-center text-15 fw-medium border-0 text-start shadow-none"
                                onclick="toggleFaq(this)">
                                <span class="d-flex gap-2 text-dark">
                                    <span class="text-secondary fw-bold">Q<?php echo $i + 1; ?>.</span>
                                    <?php echo htmlspecialchars($fq['question']); ?>
                                </span>
                                <i class="fa-solid fa-plus text-secondary text-14 accordion-icon"></i>
                            </button>
                            <div class="accordion-content px-4 pb-4 pt-1 text-14 text-muted fw-medium">
                                <?php echo htmlspecialchars($fq['answer']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Section 7: Popular Tags -->
    <?php
    $tags_list = [];
    if (!empty($record['tags'])) {
        $tags_list = array_filter(array_map('trim', explode(',', $record['tags'])));
    }
    ?>
    <?php if (!empty($tags_list)): ?>
        <section class="py-5 bg-light">
            <div class="container text-center" style="max-width: 1100px;">
                <h2 class="fs-2 fw-bold text-dark mb-3">Popular Tags</h2>
                <div class="bg-secondary mx-auto mb-5 rounded-pill" style="width: 48px; height: 2px;"></div>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <?php foreach ($tags_list as $tag): ?>
                        <span class="popular-tag-pill">
                            <?php echo htmlspecialchars(ucwords(str_replace('-', ' ', $tag))); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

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
                            <a target="_blank"
                                href="https://www.google.com/maps/place/21%C2%B014'32.2%22N+72%C2%B053'19.2%22E">
                                No-6, 2nd Floor, Shreenathji Bungalow,
                                Peddar Rd, Surat, Gujarat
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

        </div>
    </section>                

    

</div>

<script>
    function toggleFaq(btn) {
        const item = btn.parentElement;
        const isActive = item.classList.contains('active');

        document.querySelectorAll('.accordion-item').forEach(el => el.classList.remove('active'));

        if (!isActive) {
            item.classList.add('active');
        }
    }
</script>
<script src="https://newtest.insuraa.in/assets/libs/jquery/jquery.min.js?v26487"></script>

<link rel="stylesheet"
      type="text/css"
      href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>
$(document).on('submit', '#contactDemoForm', function (e) {

    e.preventDefault();

    var form = $(this);
    var submitBtn = $('#demoSubmitBtn');

    var name    = $('#contact_name').val().trim();
    var mobile  = $('#contact_number').val().trim();
    var company = $('#contact_company').val().trim();
    var city    = $('#contact_city').val().trim();
    var message = $('#contact_message').val().trim();

    // Name validation
    if (!name) {
        showToast('Please enter your name.', 'error');
        $('#contact_name').focus();
        return;
    }

    // Mobile validation
    if (!mobile) {
        showToast('Please enter your mobile number.', 'error');
        $('#contact_number').focus();
        return;
    }

    if (!/^[6-9]\d{9}$/.test(mobile)) {
        showToast('Please enter a valid 10 digit mobile number.', 'error');
        $('#contact_number').focus();
        return;
    }

    // Disable button
    submitBtn.prop('disabled', true);
    submitBtn.text('Submitting...');

    $.ajax({
        url: "https://crm.insuraa.in/add-demo-lead",
        type: "POST",
        dataType: "json",
        data: {
            name: name,
            mobile: mobile,
            company: company,
            city: city,
            message: message
        },

        success: function (response) {

            if (response.status) {

                form[0].reset();

                showToast(
                    response.message || 'Demo request submitted successfully.',
                    'success'
                );

            } else {

                showToast(
                    response.message || 'Unable to submit your request.',
                    'error'
                );
            }
        },

        error: function (xhr, status, error) {

            console.log('AJAX Error:', error);
            console.log('Response:', xhr.responseText);

            showToast(
                'Something went wrong. Please try again.',
                'error'
            );
        },

        complete: function () {

            submitBtn.prop('disabled', false);
            submitBtn.text('Book Demo');
        }
    });
});


// Toast function
function showToast(message, type = 'success') {

    Toastify({
        text: message,
        duration: 3000,
        gravity: "top",
        position: "right",
        stopOnFocus: true,

        style: {
            background: type === 'success'
                ? "linear-gradient(to right, #2b439b, #18cb96)"
                : "linear-gradient(to right, #ff5f6d, #ffc371)"
        }

    }).showToast();
}
</script>