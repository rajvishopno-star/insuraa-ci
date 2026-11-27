<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title><?php echo $mtitle; ?></title>

    <meta name="description" content="<?php echo $mdiscription; ?>">
    <meta name="keywords" content="<?php echo $mkeyword; ?>">

    <?php
    $current_url = current_url();
    ?>
    <?php if ($current_url == base_url()) { ?>

        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@graph": [
                                                                                                                                {
                                                                                                                                  "@type": "Organization",
                                                                                                                                  "@id": "https://insuraa.in/#organization",
                                                                                                                                  "name": "Insuraa",
                                                                                                                                  "legalName": "Insuraa Insurance Management Software",
                                                                                                                                  "url": "https://insuraa.in/",
                                                                                                                                  "logo": "https://insuraa.in/assets/logo.png",
                                                                                                                                  "image": "https://insuraa.in/assets/logo.png",
                                                                                                                                  "email": "contact@insuraa.in",
                                                                                                                                  "telephone": "+91-8866779008",
                                                                                                                                  "foundingLocation": "India",
                                                                                                                                  "address": {
                                                                                                                                    "@type": "PostalAddress",
                                                                                                                                    "streetAddress": "2nd Floor, Shreenathji Bungalow, 6, Peddar Rd, near Raghuvir Shoppers",
                                                                                                                                    "addressLocality": "Mota Varachha",
                                                                                                                                    "addressRegion": "Gujarat",
                                                                                                                                    "postalCode": "394101",
                                                                                                                                    "addressCountry": "IN"
                                                                                                                                  },
                                                                                                                                  "contactPoint": {
                                                                                                                                    "@type": "ContactPoint",
                                                                                                                                    "telephone": "+91-8866779008",
                                                                                                                                    "contactType": "customer support",
                                                                                                                                    "areaServed": "IN",
                                                                                                                                    "availableLanguage": ["en", "hi", "gu"]
                                                                                                                                  },
                                                                                                                                  "sameAs": [
                                                                                                                                    "https://www.facebook.com/profile.php?id=61572830352858",
                                                                                                                                    "https://www.instagram.com/insuraa.in/",
                                                                                                                                    "https://www.youtube.com/@insuraa-soft"
                                                                                                                                  ]
                                                                                                                                },

                                                                                                                                {
                                                                                                                                  "@type": "WebSite",
                                                                                                                                  "@id": "https://insuraa.in/#website",
                                                                                                                                  "url": "https://insuraa.in/",
                                                                                                                                  "name": "Insuraa – Insurance Management Software in India",
                                                                                                                                  "publisher": { "@id": "https://insuraa.in/#organization" },
                                                                                                                                  "potentialAction": {
                                                                                                                                    "@type": "SearchAction",
                                                                                                                                    "target": "https://insuraa.in/?s={search_term_string}",
                                                                                                                                    "query-input": "required name=search_term_string"
                                                                                                                                  },
                                                                                                                                  "inLanguage": "en-IN"
                                                                                                                                },

                                                                                                                                {
                                                                                                                                  "@type": "WebPage",
                                                                                                                                  "@id": "https://insuraa.in/#webpage",
                                                                                                                                  "url": "https://insuraa.in/",
                                                                                                                                  "name": "Insurance Management Software in India | Insurance CRM, Policy, Investment & Loan System – Insuraa",
                                                                                                                                  "isPartOf": { "@id": "https://insuraa.in/#website" },
                                                                                                                                  "about": { "@id": "https://insuraa.in/#software" },
                                                                                                                                  "primaryImageOfPage": {
                                                                                                                                    "@type": "ImageObject",
                                                                                                                                    "url": "https://insuraa.in/assets/logo.png"
                                                                                                                                  }
                                                                                                                                },

                                                                                                                                {
                                                                                                                                  "@type": "SoftwareApplication",
                                                                                                                                  "@id": "https://insuraa.in/#software",
                                                                                                                                  "name": "Insuraa",
                                                                                                                                  "url": "https://insuraa.in/",
                                                                                                                                  "applicationCategory": "BusinessApplication",
                                                                                                                                  "applicationSubCategory": "Insurance Management Software",
                                                                                                                                  "operatingSystem": "Web, Android, iOS",
                                                                                                                                  "description": "Insuraa is a cloud-based Insurance Management Software in India for insurance agents, brokers and companies. It provides Insurance CRM, policy tracking, renewal reminders, commission management, investment management and loan management from one unified digital platform.",
                                                                                                                                  "publisher": { "@id": "https://insuraa.in/#organization" },
                                                                                                                                  "offers": [
                                                                                                                                    {
                                                                                                                                      "@type": "Offer",
                                                                                                                                      "name": "Free Demo",
                                                                                                                                      "price": "0",
                                                                                                                                      "priceCurrency": "INR",
                                                                                                                                      "availability": "https://schema.org/InStock",
                                                                                                                                      "url": "https://insuraa.in/"
                                                                                                                                    },
                                                                                                                                    {
                                                                                                                                      "@type": "Offer",
                                                                                                                                      "name": "Annual Subscription",
                                                                                                                                      "price": "4999",
                                                                                                                                      "priceCurrency": "INR",
                                                                                                                                      "availability": "https://schema.org/InStock",
                                                                                                                                      "url": "https://insuraa.in/"
                                                                                                                                    }
                                                                                                                                  ],
                                                                                                                                  "aggregateRating": {
                                                                                                                                    "@type": "AggregateRating",
                                                                                                                                    "ratingValue": "4.8",
                                                                                                                                    "ratingCount": "150"
                                                                                                                                  }
                                                                                                                                }
                                                                                                                              ]
                                                                                                                            }
                                                                                                                            </script>
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "FAQPage",
                                                                                                                              "@id": "https://insuraa.in/#faq",
                                                                                                                              "mainEntity": [
                                                                                                                                {
                                                                                                                                  "@type": "Question",
                                                                                                                                  "name": "What is Insurance Management Software in India?",
                                                                                                                                  "acceptedAnswer": {
                                                                                                                                    "@type": "Answer",
                                                                                                                                    "text": "Insurance Management Software in India helps insurance agents, brokers and companies manage policies, CRM, renewals, commissions, investments and loans digitally from a single platform."
                                                                                                                                  }
                                                                                                                                },
                                                                                                                                {
                                                                                                                                  "@type": "Question",
                                                                                                                                  "name": "Is Insuraa suitable for insurance agents and brokers?",
                                                                                                                                  "acceptedAnswer": {
                                                                                                                                    "@type": "Answer",
                                                                                                                                    "text": "Yes, Insuraa is designed for insurance agents, brokers, financial advisors and agencies to manage insurance CRM, policy tracking, renewal reminders and commission management efficiently."
                                                                                                                                  }
                                                                                                                                },
                                                                                                                                {
                                                                                                                                  "@type": "Question",
                                                                                                                                  "name": "Does Insuraa support policy renewal reminders?",
                                                                                                                                  "acceptedAnswer": {
                                                                                                                                    "@type": "Answer",
                                                                                                                                    "text": "Yes, Insuraa provides automated SMS and notification reminders for insurance policy renewals, premium due dates and follow-ups."
                                                                                                                                  }
                                                                                                                                },
                                                                                                                                {
                                                                                                                                  "@type": "Question",
                                                                                                                                  "name": "Can Insuraa manage investment and loan records?",
                                                                                                                                  "acceptedAnswer": {
                                                                                                                                    "@type": "Answer",
                                                                                                                                    "text": "Yes, Insuraa also works as an Investment Management Software and Loan Management Software for financial advisors and agents."
                                                                                                                                  }
                                                                                                                                },
                                                                                                                                {
                                                                                                                                  "@type": "Question",
                                                                                                                                  "name": "How can I start using Insuraa Insurance Software?",
                                                                                                                                  "acceptedAnswer": {
                                                                                                                                    "@type": "Answer",
                                                                                                                                    "text": "You can book a free demo of Insuraa directly from the official website and start managing your insurance, investment and loan business digitally."
                                                                                                                                  }
                                                                                                                                }
                                                                                                                              ]
                                                                                                                            }
                                                                                                                            </script>



    <?php } elseif ($current_url == base_url('about-us')) { ?>

        <!-- ABOUT US PAGE SCHEMA -->
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "AboutPage",
                                                                                                                              "name": "About Insuraa",
                                                                                                                              "url": "https://insuraa.in/about-us",
                                                                                                                              "description": "About Insuraa, an insurance software company in India providing digital solutions for agents and brokers."
                                                                                                                            }
                                                                                                                            </script>

    <?php } elseif ($current_url == base_url('features')) { ?>

        <!-- FEATURES PAGE SCHEMA -->
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "WebPage",
                                                                                                                              "name": "Insuraa Features",
                                                                                                                              "url": "https://insuraa.in/features",
                                                                                                                              "description": "Explore features of Insuraa insurance software including CRM, policy management and renewals."
                                                                                                                            }
                                                                                                                            </script>

    <?php } elseif ($current_url == base_url('contact-us')) { ?>

        <!-- CONTACT PAGE SCHEMA -->
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "ContactPage",
                                                                                                                              "url": "https://insuraa.in/contact-us",
                                                                                                                              "contactPoint": {
                                                                                                                                "@type": "ContactPoint",
                                                                                                                                "telephone": "+91-9586890010",
                                                                                                                                "contactType": "customer support",
                                                                                                                                "email": "contact@insuraa.in",
                                                                                                                                "areaServed": "IN"
                                                                                                                              }
                                                                                                                            }
                                                                                                                            </script>

    <?php } elseif ($current_url == base_url('insurance-software')) { ?>

        <!-- INSURANCE SOFTWARE PAGE SCHEMA -->
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "SoftwareApplication",
                                                                                                                              "name": "Insurance Agent Software",
                                                                                                                              "applicationCategory": "Insurance Management Software",
                                                                                                                              "description": "Insurance agent software in India to manage policies, clients, renewals and commissions.",
                                                                                                                              "url": "https://insuraa.in/insurance-software",
                                                                                                                              "areaServed": "India"
                                                                                                                            }
                                                                                                                            </script>

    <?php } elseif ($current_url == base_url('investment-software')) { ?>

        <!-- INVESTMENT SOFTWARE PAGE SCHEMA -->
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "SoftwareApplication",
                                                                                                                              "name": "Investment Management Software",
                                                                                                                              "applicationCategory": "Investment Software",
                                                                                                                              "description": "Investment management software to track portfolios, returns and client investments efficiently.",
                                                                                                                              "url": "https://insuraa.in/investment-software",
                                                                                                                              "areaServed": "India"
                                                                                                                            }
                                                                                                                            </script>

    <?php } elseif ($current_url == base_url('loan-software')) { ?>

        <!-- LOAN SOFTWARE PAGE SCHEMA -->
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "SoftwareApplication",
                                                                                                                              "name": "Loan Management Software",
                                                                                                                              "applicationCategory": "Loan Management Software",
                                                                                                                              "description": "Loan management software to manage applications, EMIs, payments and customer records.",
                                                                                                                              "url": "https://insuraa.in/loan-software",
                                                                                                                              "areaServed": "India"
                                                                                                                            }
                                                                                                                            </script>

    <?php } elseif ($current_url == base_url('crm-software')) { ?>

        <!-- CRM SOFTWARE PAGE SCHEMA -->
        <script type="application/ld+json">
                                                                                                                            {
                                                                                                                              "@context": "https://schema.org",
                                                                                                                              "@type": "SoftwareApplication",
                                                                                                                              "name": "Insurance CRM Software",
                                                                                                                              "applicationCategory": "CRM Software",
                                                                                                                              "description": "Insurance CRM software to manage leads, clients, follow-ups and renewals.",
                                                                                                                              "url": "https://insuraa.in/crm-software",
                                                                                                                              "areaServed": "India"
                                                                                                                            }
                                                                                                                            </script>

    <?php } ?>

    <?php
    // ── FIX 2: Dynamic route (dynamic_routes table) nu header_script
    // (Seo_generator thi banelu SoftwareApplication + Breadcrumb schema)
    // aa var pahela kyay pan echo j nathi thatu — have print thashe.
    if (!empty($header_script)) {
        echo $header_script;
    }
    ?>

    <?php
    // ── FIX 3: FAQ Schema — dynamic_route_fallback() controller ma
    // $faqs = $this->faq_model->get_random(10) already load thay che,
    // pan aa data ni FAQPage schema kyay banti nathi hati. Have banse.
    //
    // NOTE: 'question'/'answer' column naam guess karyu che based on
    // common naming. Jo tamara faq_model / tbl_faq ma alag column
    // naam hoy (jem faq_question/faq_answer) to niche $q / $a wali
    // line ma column naam badli do.
    if (!empty($faqs) && is_array($faqs)) {
        $faq_items = [];
        foreach ($faqs as $faq) {
            $q = $faq['question'] ?? ($faq['faq_question'] ?? '');
            $a = $faq['answer'] ?? ($faq['faq_answer'] ?? '');
            if (empty($q) || empty($a)) {
                continue;
            }
            $faq_items[] = [
                "@type" => "Question",
                "name" => $q,
                "acceptedAnswer" => [
                    "@type" => "Answer",
                    "text" => strip_tags($a)
                ]
            ];
        }

        if (!empty($faq_items)) {
            $faq_schema = [
                "@context" => "https://schema.org",
                "@type" => "FAQPage",
                "mainEntity" => $faq_items
            ];
            echo "<!-- FAQ Schema (dynamic page) -->\n";
            echo "<script type=\"application/ld+json\">\n";
            echo json_encode($faq_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            echo "\n</script>\n";
        }
    }
    ?>

    <meta name="author" content="Insuraa">
    <meta name="robots" content="index, follow">

    <!-- FIX 1: canonical hardcoded home URL na badle vaastvik current page URL -->
    <link rel="canonical" href="<?php echo $current_url; ?>" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <!-- FIX 1: og:url pan hardcoded home na badle vaastvik current page URL -->
    <meta property="og:url" content="<?php echo $current_url; ?>" />
    <meta property="og:title" content="<?php echo $mtitle; ?>" />
    <meta property="og:description" content="<?php echo $mdiscription; ?>" />
    <meta property="og:image" content="<?php echo base_url('assets/preview.png'); ?>" />
    <meta property="og:site_name" content="Insuraa" />

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $mtitle; ?>">
    <meta name="twitter:description" content="<?php echo $mdiscription; ?>">
    <meta name="twitter:image" content="<?php echo base_url('assets/preview.png'); ?>">

    <!-- Business Contact -->
    <meta property="business:contact_data:country_name" content="India" />
    <meta property="business:contact_data:region" content="Gujarat" />
    <meta property="business:contact_data:locality" content="Surat" />
    <meta property="business:contact_data:email" content="contact@insuraa.in" />
    <meta property="business:contact_data:phone_number" content="+91 8866779008" />
    <meta property="business:contact_data:website" content="https://insuraa.in/" />

    <!-- <link rel="icon" href="<?php echo base_url('assets/favicon.png'); ?>" type="image/png"> -->
    <link rel="icon"
        href="<?= !empty($setting['favicon']) ? base_url($setting['favicon']) : base_url('assets/favicon.png'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/website/css/fontawesome.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/website/css/elegant-icons.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/website/css/animate.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/website/css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/website/css/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/website/css/jquery.fancybox.min.css" />
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/website/css/style.css?v=<?php echo rand(100, 100000); ?>" />
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/website/css/responsive.css?v=<?php echo rand(100, 100000); ?>" />
    <script src="<?php echo base_url(); ?>assets/website/js/plugin/jquery-3.5.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>



    <style>
        .header_logo img.main_logo {
            width: 150px;
        }

        .bg-red-150 {
            background: #c1f2e366;
        }

        .testimonial-area-two .swiper-slide-active .testimonial-review {
            background: #c1f2e366;
        }

        .features-content h2::before,
        .features-content h2::before {
            background: #c1f2e366;
        }

        .testimonial-review {
            background: #c1f2e366;
        }

        .features-image .round-object {
            background: #c1f2e366;
        }

        .footer-area .footer-shape {
            background-color: #13ce96;
        }

        .menu>.nav-item>.nav-link:after {
            display: none;
        }

        .testimonial-title {
            width: 100%;
        }

        .acolor {
            color: #222 !important;
        }

        .tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .tags span {
            background-color: #000;
            color: #fff;
            font-size: 13px;
            padding: 0px 12px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3sease-in-out;
            cursor: pointer;
            margin-bottom: 0.10rem;
        }

        .tags span:hover {
            background-color: #222;
            transform: scale(1.05);
        }

        .testimonial-content p {
            font-size: 0.9375rem;
            color: #222;
        }

        .btn-red:hover {
            color: #ffffff;
            background-color: #118663;
        }

        .footerp {
            color: #fff;
        }

        footer ul li a {
            color: rgb(255 255 255);
        }

        footer ul li a:hover {
            margin-left: 5px;
        }

        .fright {
            float: right;
        }

        .readmore {
            padding: 7px 20px;
            background-color: #222;
            margin-top: 20px;
            font-size: 14px;
        }

        .readmore2 {
            color: #222;
            padding: 0px;
            background-color: #fff;
            margin-top: 20px;
            font-size: 14px;
            border: none !important;
        }

        .readmore2:hover {
            color: #222;
            padding: 0px;
            background-color: #fff;
            margin-top: 20px;
            font-size: 14px;
            border: none !important;
        }

        .contact-form {
            border: none;
            margin-top: 0.8125rem;
            padding: 2rem;
            background-color: #fff;
        }

        .contact-form iframe {
            border: 0;
            width: 100%;
            min-height: 560px;
        }

        .contact-address-area {
            background-color: #fafafa;
            padding: 70px 0px;
        }

        .contact-info {
            background-color: #ffffff;
            padding: 30px 20px;
        }

        .contact-form-button button {
            width: 100%;
            border: none;
        }

        .btn-check:focus+.btn,
        .btn:focus {
            outline: 0;
            box-shadow: 0 0 0 .25rem rgb(19 206 150 / 28%);
        }

        .navbar .right-nav a {
            margin-left: 15px;
        }

        .software-item .new-text {
            right: 2px;
            top: 2px;
        }

        .software-titles li.active {
            background-color: #13ce96;
            color: #fff;
            border-radius: 6px;
            box-shadow: 0px 6px 14px 0px rgb(19 206 150 / 10%);
        }

        .software-item .item-link {
            background-image: linear-gradient(73.52deg, #45539b 4.35%, #2a439f 59.44%);
            box-shadow: 0px 6px 15px 0px rgb(157 162 200);
        }

        .software-area {
            border-top: 1px solid #eee;
            padding-top: 50px;
        }

        .software-titles {
            border: 1px solid #e1e1e1;
            border-radius: 6px;
            margin-bottom: 35px;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
            margin-top: -15px;
        }

        @media (max-width: 425px) {

            .contact-address-area {
                background-color: #fafafa;
                padding: 40px 0px;
            }
        }

        @media screen and (min-width: 768px) {
            .features-content h2 {
                font-size: 2.4rem;
                line-height: 3.875rem;
            }
        }

        @media screen and (min-width: 992px) {
            .features-area-two.section-padding {
                padding-bottom: 2.75rem;
            }
        }

        .client-image {
            padding: 0px;
        }

        .client-image img {
            opacity: 1;
            border: 1px solid #ddd;
        }

        /* SEO CONTENT STYLING */
        .seo-content-area {
            padding: 60px 0;
            background: #ffffff;
        }

        .seo-content {
            max-width: 100%;
            margin: 0 auto;
            font-family: "Inter", "Poppins", sans-serif;
            color: #2b2b2b;
            line-height: 1.8;
        }

        .seo-content h1 {
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #0f172a;
        }

        .seo-content h2 {
            font-size: 26px;
            font-weight: 600;
            margin: 40px 0 15px;
            color: #0f172a;
        }

        .seo-content p {
            font-size: 16px;
            margin-bottom: 18px;
        }

        .seo-content p.intro {
            font-size: 18px;
            font-weight: 500;
            color: #374151;
        }

        .seo-content strong {
            color: #0ea5e9;
            /* highlight keywords */
        }

        .seo-list {
            margin: 20px 0 30px;
            padding-left: 20px;
        }

        .seo-list li {
            margin-bottom: 10px;
            font-size: 16px;
            list-style: disc;
        }

        /* Mobile Optimization */
        @media (max-width: 768px) {
            .seo-content h1 {
                font-size: 26px;
            }

            .seo-content h2 {
                font-size: 22px;
            }

            .seo-content p,
            .seo-list li {
                font-size: 15px;
            }
        }

        .banner-left h1 {
            font-size: 45px;
            line-height: 60px;
        }

        /* Solutions Mega Dropdown Styles */
        .nav-item.dropdown-mega {
            position: static;
            /* Required for full-width mega menu */
        }

        @media (min-width: 992px) {
            .nav-item.dropdown-mega:hover .mega-menu-content {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }
        }

        .mega-menu-content {
            position: absolute;
            top: 100%;
            left: 15%;
            right: 5%;
            width: 70%;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 30px 40px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: all 0.3s ease-in-out;
            z-index: 999;
        }

        .mega-menu-row {
            display: flex;
            justify-content: space-between;
            gap: 30px;
        }

        .mega-menu-col {
            flex: 1;
            min-width: 250px;
        }

        .mega-menu-col:not(:last-child) {
            border-right: 1px solid #f0f0f0;
            padding-right: 20px;
        }

        .mega-menu-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .mega-menu-list li {
            margin-bottom: 12px;
        }

        .mega-menu-list li a {
            display: flex;
            align-items: center;
            font-size: 14.5px;
            font-weight: 500;
            color: #333333;
            text-decoration: none;
            padding: 6px 0;
            transition: all 0.2s ease;
        }

        .mega-menu-list li a:hover {
            color: #29449C;
            padding-left: 5px;
        }

        .mega-menu-list li a .arrow-icon {
            font-size: 9px;
            color: #367fa9;
            margin-right: 10px;
            transition: transform 0.2s ease;
        }

        .mega-menu-list li a:hover .arrow-icon {
            transform: translateX(3px);
        }

        /* Solutions arrow indicator */
        .solutions-nav-link::after {
            content: '\f107';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            margin-left: 6px;
            font-size: 12px;
            transition: transform 0.2s ease-in-out;
            display: inline-block;
        }

        .nav-item.dropdown-mega:hover .solutions-nav-link::after {
            transform: rotate(180deg);
        }

        @media (max-width: 991px) {
            .nav-item.dropdown-mega {
                position: relative;
            }

            .mega-menu-content {
                position: static;
                width: 100%;
                opacity: 1;
                visibility: visible;
                transform: none;
                box-shadow: none;
                border: none;
                padding: 10px 15px;
                display: none;
            }

            .nav-item.dropdown-mega.active-mobile .mega-menu-content {
                display: block;
            }

            .mega-menu-row {
                flex-direction: column;
                gap: 15px;
            }

            .mega-menu-col:not(:last-child) {
                border-right: none;
                padding-right: 0;
                border-bottom: 1px solid #f0f0f0;
                padding-bottom: 15px;
            }
        }

        @media (max-width: 1199px) {
            .menu > .nav-item + .nav-item {
                margin-left: 0;
            }
            .navbar .right-nav a {
                margin-left: 0;
            }
            .menu {
                background-color: transparent;
                padding: 0;
                box-shadow: none;
            }
            .navbar-collapse {
                background-color: #fff;
                padding: 0.625rem;
                box-shadow: 3px 5px 5px 0px rgba(23, 23, 23, 0.1);
                border-radius: 5px;
            }
            .navbar .right-nav {
                flex-direction: column;
                align-items: flex-start;
                margin-left: 0;
            }
            .navbar .right-nav a {
                margin: 0.625rem 0;
            }
            .navbar .right-nav a:last-child {
                margin-bottom: 0;
            }
            .navbar_fixed .navbar-collapse {
                background-color: #fff;
                padding: 0.625rem;
                box-shadow: none;
            }
        }
    </style>

    <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
    <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>

    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-EFYN3RV6KD"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-EFYN3RV6KD');
    </script>

    <!-- Header Area -->
    <style>
        .demo-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }

        .btn-demo {
            background: var(--brand);
            color: white;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(0, 107, 255, 0.3);
            border: none;
        }

        .btn-demo:hover {
            background: #0056d6;
            color: white;
        }

        .modal-dialog {
            max-width: 1200px;
        }

        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .modal-body {
            padding: 0;
        }

        .booking-wrapper {
            display: flex;
            height: auto;
        }

        .left-sidebar {
            width: 400px;
            background: #ffffff;
            padding: 40px 35px;
            border-right: 1px solid #e6e6e6;
            flex-shrink: 0;
        }

        .company-name {
            color: #8b8b8b;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .meeting-title {
            color: #1a1a1a;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 30px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 25px;
        }

        .info-icon {
            color: #8b8b8b;
            font-size: 18px;
            width: 20px;
            margin-top: 2px;
        }

        .info-text {
            color: #4d4d4d;
            font-size: 15px;
            line-height: 1.5;
        }

        .company-desc {
            color: #666666;
            font-size: 15px;
            line-height: 1.6;
            margin-top: 40px;
        }

        .selected-time-info {
            display: none;
        }

        .right-content {
            flex: 1;
            background: #ffffff;
            padding: 50px 50px 40px 50px;
            overflow-y: auto;
            position: relative;
        }

        .Insuraa-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: #5c5c5c;
            color: white;
            padding: 8px 50px;
            font-size: 11px;
            font-weight: 600;
            transform: rotate(45deg) translate(32%, -50%);
            transform-origin: center;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .section-title {
            color: #1a1a1a;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .calendar-time-container {
            display: flex;
            gap: 30px;
            transition: all 0.3s ease;
        }

        .calendar-section {
            flex: 1;
            max-width: 100%;
            transition: all 0.3s ease;
        }

        .calendar-section.shrink {
            flex: 0 0 350px;
            max-width: 350px;
        }

        .timeslots-section {
            flex: 1;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .timeslots-section.show {
            display: block;
            opacity: 1;
        }

        .calendar-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .month-display {
            color: #1a1a1a;
            font-size: 16px;
            font-weight: 600;
        }

        .month-nav-btn {
            background: none;
            border: none;
            color: var(--brand);
            font-size: 18px;
            cursor: pointer;
            padding: 5px 10px;
        }

        .month-nav-btn:hover {
            background: #f0f7ff;
            border-radius: 4px;
        }

        .calendar-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .weekday-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            margin-bottom: 8px;
        }

        .weekday-label {
            text-align: center;
            color: #666666;
            font-size: 11px;
            font-weight: 600;
            padding: 8px 0;
        }

        .dates-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
        }

        .date-cell {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            color: #1a1a1a;
            transition: all 0.2s;
        }

        .calendar-section {
            flex: 1;
            max-width: 100%;
            transition: all 0.3s ease;
        }

        .calendar-section.shrink {
            flex: 0 0 240px;
            max-width: 240px;
        }

        .month-nav-btn:hover {
            background: #f0f7ff;
            border-radius: 4px;
        }

        .date-cell.empty {
            cursor: default;
        }

        .date-cell.disabled {
            color: #cccccc;
            cursor: not-allowed;
        }

        .date-cell.available {
            color: var(--brand);
            font-weight: 600;
        }

        .date-cell.available:hover {
            background: #e6f0ff;
        }

        .date-cell.selected {
            background: var(--brand);
            color: white;
        }

        .date-cell.today {
            background: #14ae8533;
        }

        .timezone-box {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 8px;
            background: #f8f9fa;
            border-radius: 5px;
            color: #4d4d4d;
            font-size: 10px;
        }

        .timezone-icon {
            font-size: 11px;
        }

        .selected-date-header {
            color: #1a1a1a;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .timeslots-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            max-height: 350px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .timeslots-grid::-webkit-scrollbar {
            width: 6px;
        }

        .timeslots-grid::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .timeslots-grid::-webkit-scrollbar-thumb {
            background: #cccccc;
            border-radius: 3px;
        }

        .time-button {
            padding: 12px 16px;
            border: 2px solid #e6e6e6;
            background: white;
            border-radius: 6px;
            color: var(--brand);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .time-button:hover {
            border-color: var(--brand);
            background: #f0f7ff;
        }

        .time-button.selected {
            background: var(--brand);
            color: white;
            border-color: var(--brand);
        }

        .action-buttons {
            margin-top: 20px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn-next-step {
            background: var(--brand);
            color: white;
            padding: 10px 35px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-next-step:hover {
            background: #0056d6;
        }

        .selected-slot-display {
            background: #e6f0ff;
            padding: 15px 20px;
            border-radius: 8px;
            color: #1a1a1a;
            font-weight: 600;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            color: #1a1a1a;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d1d1;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(0, 107, 255, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .add-guests-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--brand);
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            border: 2px solid var(--brand);
            padding: 10px 20px;
            border-radius: 6px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
        }

        .add-guests-link:hover {
            background: var(--brand);
            color: white;
        }

        .terms-notice {
            color: #666666;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 25px;
        }

        .terms-notice a {
            color: var(--brand);
            text-decoration: none;
        }

        .btn-schedule {
            background: var(--brand);
            color: white;
            padding: 14px 40px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
        }

        .btn-schedule:hover {
            background: #0056d6;
        }

        .success-container {
            text-align: center;
            padding: 60px 40px;
        }

        .success-icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 25px;
        }

        .success-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 15px;
        }

        .success-message {
            font-size: 16px;
            color: #666666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .confirmed-time-box {
            display: inline-block;
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        @media (max-width: 992px) {
            .booking-wrapper {
                flex-direction: column;
                height: auto;
            }

            .left-sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #e6e6e6;
                padding: 30px 20px;
            }

            .meeting-title {
                font-size: 24px;
            }

            .right-content {
                padding: 30px 20px;
            }

            .calendar-time-container {
                flex-direction: column;
                gap: 20px;
            }

            .calendar-section {
                flex: 1;
                max-width: 100%;
            }

            .calendar-section.shrink {
                flex: 1;
                max-width: 100%;
            }

            .timeslots-grid {
                grid-template-columns: 1fr;
            }

            .modal-dialog {
                max-width: 95%;
                margin: 10px auto;
            }
        }

        @media (max-width: 576px) {
            .right-content {
                padding: 20px 15px;
            }

            .section-title {
                font-size: 20px;
            }

            .dates-grid {
                gap: 3px;
            }

            .date-cell {
                font-size: 11px;
                padding: 6px;
            }
        }

        .back-arrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--brand);
            font-size: 14px;
            font-weight: 600;
            background: none;
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .back-arrow:hover {
            background: #f0f7ff;
        }

        .modal {
            z-index: 10000;
        }

        .demo-modal-box {
            background: #fff;
            border-radius: 4px;
            padding: 35px 30px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
            pointer-events: auto;
            position: relative;
        }

        .demo-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .demo-modal-header h3 {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .demo-modal-close {
            background: none;
            border: none;
            font-size: 26px;
            line-height: 1;
            color: #333;
            cursor: pointer;
        }

        .demo-form-group {
            margin-bottom: 14px;
        }

        .demo-form-control {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid #e2e2e2;
            border-radius: 8px;
            font-size: 15px;
            color: #333;
            transition: all 0.2s;
        }

        .demo-form-control:focus {
            outline: none;
            border-color: #13ce96;
            box-shadow: 0 0 0 3px rgba(19, 206, 150, 0.15);
        }

        textarea.demo-form-control {
            resize: vertical;
            min-height: 80px;
        }

        .demo-whatsapp-btn {
            width: 100%;
            background: #25D366;
            color: #fff;
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 5px;
        }

        .demo-whatsapp-btn:hover {
            background: #1ebe5d;
            color: #fff;
        }

        .demo-modal-dialog {
            max-width: 550px;
            width: 90%;
        }

        #demoContactModal .modal-dialog {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 1rem);
            margin: auto;
        }

        .demo-modal-box {
            width: 100%;
            padding: 40px;
            border-radius: 4px;
        }

        .demo-form-control {
            height: 52px;
            font-size: 16px;
        }

        textarea.demo-form-control {
            height: 120px;
        }

        .header-container{
            max-width: 1500px;
        }

        /* ===== Global Manrope Font Family ===== */
        body, input, button, select, textarea {
            font-family: 'Manrope', system-ui, -apple-system, 'Segoe UI', sans-serif !important;
        }

        h1, h2, h3, h4, h5, h6,
        p, li, label, figure, blockquote, dl, dd,
        a:not([class*="fa"]):not([class*="icon"]),
        span:not([class*="fa"]):not([class*="icon"]):not(.hamburger):not(.hamburger-cross) {
            font-family: 'Manrope', system-ui, -apple-system, 'Segoe UI', sans-serif !important;
        }

        /* ===== IndiSell-Style Insuraa Navbar ===== */
        .ins-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1111;
            background: #ffffff;
            transition: box-shadow 0.25s ease;
        }

        .ins-header.is-scrolled {
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08);
        }

        /* Top Dark Announcement Bar */
        .ins-topbar {
            background: #090d16;
            color: #cbd5e1;
            padding: 7px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .ins-topbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 13px;
            line-height: 1.35;
        }

        .ins-topbar-sparkle {
            display: inline-flex;
            align-items: center;
            color: #fbbf24;
            flex-shrink: 0;
        }

        .ins-topbar-text {
            color: #cbd5e1;
            font-weight: 500;
            font-size: 13px;
        }

        .ins-topbar-text strong {
            color: #ffffff;
            font-weight: 700;
        }

        .ins-topbar-cta {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none !important;
            transition: background-color 0.2s ease, border-color 0.2s ease;
            white-space: nowrap;
        }

        .ins-topbar-cta:hover {
            background: rgba(255, 255, 255, 0.14);
            border-color: rgba(255, 255, 255, 0.42);
            color: #ffffff !important;
        }

        /* Main White Navbar */
        .ins-navbar,
        .ins-navbar.sticky-nav,
        .ins-navbar.sticky-nav.navbar_fixed {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            width: 100%;
            background: #ffffff !important;
            border-bottom: 1px solid #eef0f4;
            box-shadow: none !important;
            padding: 0 !important;
            z-index: 20;
        }

        .ins-nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            height: 66px;
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 24px;
        }

        .ins-brand {
            justify-self: start;
            display: inline-flex;
            align-items: center;
            text-decoration: none !important;
            flex-shrink: 0;
        }

        .ins-brand img.main_logo {
            height: 34px;
            width: auto;
            max-width: 150px;
            object-fit: contain;
            display: block;
        }

        .ins-nav-list {
            justify-self: center;
            display: flex;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .ins-nav-item {
            position: relative;
        }

        .ins-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border-radius: 999px;
            font-size: 14.5px;
            font-weight: 500;
            line-height: 1.3;
            color: #334155 !important;
            text-decoration: none !important;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: background-color 0.18s ease, color 0.18s ease;
            white-space: nowrap;
        }

        .ins-nav-link:hover,
        .ins-nav-link.active,
        .ins-dropdown-item:hover > .ins-nav-link,
        .ins-dropdown-item.is-open > .ins-nav-link {
            background-color: #f6f4ec;
            color: #0f172a !important;
            font-weight: 600;
        }

        .ins-chevron {
            width: 14px;
            height: 14px;
            color: #64748b;
            transition: transform 0.2s ease, color 0.2s ease;
            flex-shrink: 0;
        }

        .ins-dropdown-item:hover > .ins-nav-link .ins-chevron,
        .ins-dropdown-item.is-open > .ins-nav-link .ins-chevron {
            transform: rotate(180deg);
            color: #0f172a;
        }

        /* Mega Dropdown Card */
        .ins-mega-menu {
            position: absolute;
            top: calc(100% + 12px);
            left: 50%;
            width: 640px;
            max-width: calc(100vw - 32px);
            background: #ffffff;
            border: 1px solid #e8ebf0;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12), 0 4px 16px rgba(15, 23, 42, 0.04);
            opacity: 0;
            visibility: hidden;
            transform: translateX(-50%) translateY(8px);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
            z-index: 1200;
        }

        .ins-mega-menu::before {
            content: "";
            position: absolute;
            top: -16px;
            left: 0;
            right: 0;
            height: 16px;
        }

        @media (min-width: 992px) {
            .ins-dropdown-item:hover > .ins-mega-menu,
            .ins-dropdown-item:focus-within > .ins-mega-menu,
            .ins-dropdown-item.is-open > .ins-mega-menu {
                opacity: 1;
                visibility: visible;
                transform: translateX(-50%) translateY(0);
                pointer-events: auto;
            }
        }

        .ins-mega-card-inner {
            border-radius: 20px;
            overflow: hidden;
            background: #ffffff;
        }

        .ins-mega-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 24px;
            padding: 24px 26px 20px;
        }

        .ins-mega-col-title {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748b;
            margin: 0 0 12px 10px;
        }

        .ins-mega-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 10px;
            border-radius: 12px;
            text-decoration: none !important;
            transition: background-color 0.18s ease;
        }

        .ins-mega-item + .ins-mega-item {
            margin-top: 4px;
        }

        .ins-mega-item:hover {
            background-color: #f6f7fb;
        }

        .ins-mega-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eef2ff;
            color: #4b64ff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .ins-mega-icon svg {
            width: 18px;
            height: 18px;
        }

        .ins-mega-item-title {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            line-height: 1.3;
            color: #0f172a;
            margin-bottom: 3px;
        }

        .ins-mega-item-desc {
            display: block;
            font-size: 12.5px;
            font-weight: 400;
            line-height: 1.45;
            color: #64748b;
        }

        .ins-mega-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 28px;
            background: #f7f6f0;
            border-top: 1px solid #efede6;
            color: #0f172a !important;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none !important;
            transition: background-color 0.18s ease;
        }

        .ins-mega-footer:hover {
            background: #f1efe6;
            color: #0f172a !important;
        }

        .ins-mega-footer svg {
            width: 16px;
            height: 16px;
            transition: transform 0.18s ease;
        }

        .ins-mega-footer:hover svg {
            transform: translateX(3px);
        }

        /* Right Action Buttons */
        .ins-nav-right {
            justify-self: end;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ins-btn-login {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a !important;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.3;
            text-decoration: none !important;
            transition: background-color 0.18s ease, border-color 0.18s ease;
            white-space: nowrap;
        }

        .ins-btn-login:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a !important;
        }

        .ins-btn-demo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 7px 8px 7px 18px;
            border-radius: 999px;
            background: #4b64ff;
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.3;
            text-decoration: none !important;
            box-shadow: 0 6px 18px rgba(75, 100, 255, 0.30);
            transition: background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            white-space: nowrap;
        }

        .ins-btn-demo:hover {
            background: #3d56f0;
            color: #ffffff !important;
            box-shadow: 0 8px 22px rgba(75, 100, 255, 0.40);
            transform: translateY(-1px);
        }

        .ins-btn-demo-arrow {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
        }

        .ins-btn-demo:hover .ins-btn-demo-arrow {
            transform: translateX(2px);
        }

        /* Mobile Toggle & Drawer */
        .ins-mobile-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            cursor: pointer;
            padding: 0;
        }

        .ins-mobile-drawer {
            display: none;
            background: #ffffff;
            border-bottom: 1px solid #e8ebf0;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.10);
            padding: 14px 20px 20px;
            max-height: calc(100vh - 104px);
            overflow-y: auto;
        }

        .ins-mobile-drawer.is-open {
            display: block;
        }

        .ins-mobile-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .ins-mobile-link,
        .ins-mobile-accordion-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            color: #0f172a !important;
            text-decoration: none !important;
            background: transparent;
            border: none;
            text-align: left;
            cursor: pointer;
        }

        .ins-mobile-link:hover,
        .ins-mobile-link.active,
        .ins-mobile-accordion-btn[aria-expanded="true"] {
            background: #f6f4ec;
        }

        .ins-mobile-sub {
            display: none;
            padding: 6px 8px 8px 12px;
            flex-direction: column;
            gap: 4px;
        }

        .ins-mobile-sub.is-open {
            display: flex;
        }

        .ins-mobile-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #eef0f4;
        }

        .ins-mobile-actions .ins-btn-login,
        .ins-mobile-actions .ins-btn-demo {
            width: 100%;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        @media (max-width: 1150px) and (min-width: 992px) {
            .ins-nav-container {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                padding: 0 16px;
            }

            .ins-nav-link {
                padding: 7px 11px;
                font-size: 13.5px;
            }

            .ins-btn-login,
            .ins-btn-demo {
                font-size: 13px;
            }
        }

        @media (max-width: 991px) {
            .ins-nav-list,
            .ins-nav-right {
                display: none;
            }

            .ins-mobile-toggle {
                display: inline-flex;
            }

            .ins-nav-container {
                display: flex;
                justify-content: space-between;
                padding: 0 16px;
                height: 62px;
            }
        }

        @media (max-width: 640px) {
            .ins-topbar {
                padding: 6px 12px;
            }

            .ins-topbar-inner {
                gap: 8px;
                font-size: 12px;
            }

            .ins-topbar-desc {
                display: none;
            }
        }
    </style>


    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '1988532788377674');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=1988532788377674&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->

</head>

<body>
    <!-- Preloader -->
    <div id="preloader" style="display:none;">
        <div id="ctn-preloader" class="ctn-preloader">
            <div class="round_spinner">
                <div class="spinner"></div>
                <div class="text">
                    <img class="mx-auto" src="<?php echo base_url(); ?>assets/insuraa.png" alt=""
                        style="padding:40px" />
                </div>
            </div>
        </div>
    </div>

    <!-- Header Area -->
    <?php
    $segment = $this->uri->segment(1);
    $solution_segments = [
        'insurance-software',
        'who-is-insuraa-for',
        'insurance-agent-app',
        'insurance-customer-app',
        'ai-policy-extraction'
    ];
    $is_solution_active = in_array($segment, $solution_segments, true);
    ?>
    <header class="header-area ins-header" id="insHeader">
        <!-- Top Announcement Bar -->
        <div class="ins-topbar">
            <div class="ins-topbar-inner">
                <span class="ins-topbar-sparkle" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L14.2 8.4L20.6 10.6L14.2 12.8L12 19.2L9.8 12.8L3.4 10.6L9.8 8.4L12 2Z" />
                    </svg>
                </span>
                <span class="ins-topbar-text">
                    <strong>AI-Powered Insurance CRM</strong>
                    <span class="ins-topbar-desc"> — book a free 20-minute walkthrough for your agency</span>
                </span>
                <a href="javascript:void(0);" class="ins-topbar-cta" data-bs-toggle="modal" data-bs-target="#demoContactModal">
                    Book a demo
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Main Navbar -->
        <nav class="ins-navbar sticky-nav" aria-label="Main navigation">
            <div class="ins-nav-container">
                <a class="ins-brand header_logo" href="<?php echo base_url(); ?>">
                    <img class="main_logo"
                        src="<?= !empty($setting['header_logo']) ? base_url($setting['header_logo']) : base_url('assets/insuraa.png'); ?>"
                        alt="Insuraa">
                </a>

                <ul class="ins-nav-list">
                        <li class="ins-nav-item">
                            <a href="<?php echo base_url('features'); ?>"
                                class="ins-nav-link <?php echo ($segment == 'features') ? 'active' : ''; ?>">Features</a>
                        </li>

                        <li class="ins-nav-item ins-dropdown-item" id="insSolutionsDropdown">
                            <button type="button"
                                class="ins-nav-link <?php echo $is_solution_active ? 'active' : ''; ?>"
                                id="insSolutionsToggle"
                                aria-expanded="false"
                                aria-haspopup="true">
                                <span>Solutions</span>
                                <svg class="ins-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div class="ins-mega-menu" role="menu" aria-labelledby="insSolutionsToggle">
                                <div class="ins-mega-card-inner">
                                    <div class="ins-mega-grid">
                                        <div>
                                            <div class="ins-mega-col-title">FOR TEAMS &amp; FIRMS</div>
                                            <a href="<?php echo base_url('insurance-software'); ?>" class="ins-mega-item" role="menuitem">
                                                <span class="ins-mega-icon" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M3 21h18" />
                                                        <path d="M5 21V7l8-4v18" />
                                                        <path d="M19 21V11l-6-4" />
                                                        <path d="M9 9v.01" />
                                                        <path d="M9 12v.01" />
                                                        <path d="M9 15v.01" />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <span class="ins-mega-item-title">Insurance agencies</span>
                                                    <span class="ins-mega-item-desc">Manage clients, policies, renewals &amp; agency operations.</span>
                                                </span>
                                            </a>

                                            <a href="<?php echo base_url('who-is-insuraa-for'); ?>" class="ins-mega-item" role="menuitem">
                                                <span class="ins-mega-icon" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                                        <circle cx="9" cy="7" r="4" />
                                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <span class="ins-mega-item-title">IMFs</span>
                                                    <span class="ins-mega-item-desc">Built for Insurance Marketing Firms &amp; advisor networks.</span>
                                                </span>
                                            </a>
                                        </div>

                                        <div>
                                            <div class="ins-mega-col-title">APPS &amp; AI AUTOMATION</div>
                                            <a href="<?php echo base_url('insurance-agent-app'); ?>" class="ins-mega-item" role="menuitem">
                                                <span class="ins-mega-icon" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="7" y="2" width="10" height="20" rx="2" />
                                                        <path d="M11 18h2" />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <span class="ins-mega-item-title">Mobile apps</span>
                                                    <span class="ins-mega-item-desc">Connected Agent &amp; Customer apps on iOS and Android.</span>
                                                </span>
                                            </a>

                                            <a href="<?php echo base_url('ai-policy-extraction'); ?>" class="ins-mega-item" role="menuitem">
                                                <span class="ins-mega-icon" aria-hidden="true">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z" />
                                                        <path d="M19 15l.8 2 2 .8-2 .8-.8 2-.8-2-2-.8 2-.8z" />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <span class="ins-mega-item-title">AI policy extraction</span>
                                                    <span class="ins-mega-item-desc">Upload policy PDFs and auto-extract details instantly.</span>
                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <a href="<?php echo base_url('who-is-insuraa-for'); ?>" class="ins-mega-footer">
                                        <span>Explore all Insuraa solutions</span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14" />
                                            <path d="m12 5 7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </li>

                        <li class="ins-nav-item">
                            <a href="<?php echo base_url('pricing'); ?>"
                                class="ins-nav-link <?php echo ($segment == 'pricing') ? 'active' : ''; ?>">Pricing</a>
                        </li>

                        <li class="ins-nav-item">
                            <a href="<?php echo base_url('blog'); ?>"
                                class="ins-nav-link <?php echo ($segment == 'blog' || $segment == 'blogs') ? 'active' : ''; ?>">Blog</a>
                        </li>

                        <li class="ins-nav-item">
                            <a href="<?php echo base_url('contact-us'); ?>"
                                class="ins-nav-link <?php echo ($segment == 'contact-us') ? 'active' : ''; ?>">Contact Us</a>
                        </li>
                    </ul>

                <div class="ins-nav-right">
                    <a href="<?php echo base_url('distribution-partner'); ?>" class="ins-btn-login">Partner With Us</a>
                    <a href="javascript:void(0);" class="ins-btn-demo" data-bs-toggle="modal" data-bs-target="#demoContactModal">
                        <span>Book Free Demo</span>
                        <span class="ins-btn-demo-arrow" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </a>
                </div>

                <button type="button" class="ins-mobile-toggle" id="insMobileToggle" aria-label="Toggle navigation" aria-expanded="false">
                    <svg id="insIconOpen" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg id="insIconClose" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="display:none;">
                        <path d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobile Drawer -->
            <div class="ins-mobile-drawer" id="insMobileDrawer">
                <ul class="ins-mobile-list">
                    <li>
                        <a href="<?php echo base_url('features'); ?>"
                            class="ins-mobile-link <?php echo ($segment == 'features') ? 'active' : ''; ?>">Features</a>
                    </li>
                    <li>
                        <button type="button" class="ins-mobile-accordion-btn" id="insMobileSolutionsBtn" aria-expanded="false">
                            <span>Solutions</span>
                            <svg class="ins-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div class="ins-mobile-sub" id="insMobileSolutionsSub">
                            <a href="<?php echo base_url('insurance-software'); ?>" class="ins-mega-item">
                                <span class="ins-mega-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="ins-mega-item-title">Insurance agencies</span>
                                    <span class="ins-mega-item-desc">Policies, renewals &amp; agency management</span>
                                </span>
                            </a>
                            <a href="<?php echo base_url('who-is-insuraa-for'); ?>" class="ins-mega-item">
                                <span class="ins-mega-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="ins-mega-item-title">IMFs</span>
                                    <span class="ins-mega-item-desc">Insurance Marketing Firms &amp; networks</span>
                                </span>
                            </a>
                            <a href="<?php echo base_url('insurance-agent-app'); ?>" class="ins-mega-item">
                                <span class="ins-mega-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="7" y="2" width="10" height="20" rx="2" />
                                        <path d="M11 18h2" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="ins-mega-item-title">Mobile apps</span>
                                    <span class="ins-mega-item-desc">Agent &amp; Customer mobile apps</span>
                                </span>
                            </a>
                            <a href="<?php echo base_url('ai-policy-extraction'); ?>" class="ins-mega-item">
                                <span class="ins-mega-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 3l1.9 4.6L18.5 9l-4.6 1.9L12 15.5l-1.9-4.6L5.5 9l4.6-1.4z" />
                                    </svg>
                                </span>
                                <span>
                                    <span class="ins-mega-item-title">AI policy extraction</span>
                                    <span class="ins-mega-item-desc">Auto-extract policy data with AI</span>
                                </span>
                            </a>
                        </div>
                    </li>
                    <li>
                        <a href="<?php echo base_url('pricing'); ?>"
                            class="ins-mobile-link <?php echo ($segment == 'pricing') ? 'active' : ''; ?>">Pricing</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('blog'); ?>"
                            class="ins-mobile-link <?php echo ($segment == 'blog' || $segment == 'blogs') ? 'active' : ''; ?>">Blog</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('contact-us'); ?>"
                            class="ins-mobile-link <?php echo ($segment == 'contact-us') ? 'active' : ''; ?>">Contact Us</a>
                    </li>
                </ul>

                <div class="ins-mobile-actions">
                    <a href="<?php echo base_url('distribution-partner'); ?>" class="ins-btn-login">Partner With Us</a>
                    <a href="javascript:void(0);" class="ins-btn-demo" data-bs-toggle="modal" data-bs-target="#demoContactModal">
                        <span>Book Free Demo</span>
                        <span class="ins-btn-demo-arrow" aria-hidden="true">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <script>
        (function () {
            var header = document.getElementById('insHeader');
            var solutionsWrap = document.getElementById('insSolutionsDropdown');
            var solutionsToggle = document.getElementById('insSolutionsToggle');
            var mobileToggle = document.getElementById('insMobileToggle');
            var mobileDrawer = document.getElementById('insMobileDrawer');
            var iconOpen = document.getElementById('insIconOpen');
            var iconClose = document.getElementById('insIconClose');
            var mobileSolBtn = document.getElementById('insMobileSolutionsBtn');
            var mobileSolSub = document.getElementById('insMobileSolutionsSub');

            window.addEventListener('scroll', function () {
                if (header) {
                    header.classList.toggle('is-scrolled', window.scrollY > 8);
                }
            }, { passive: true });

            if (solutionsToggle && solutionsWrap) {
                solutionsToggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    var isOpen = solutionsWrap.classList.toggle('is-open');
                    solutionsToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });

                document.addEventListener('click', function (e) {
                    if (!solutionsWrap.contains(e.target)) {
                        solutionsWrap.classList.remove('is-open');
                        solutionsToggle.setAttribute('aria-expanded', 'false');
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        solutionsWrap.classList.remove('is-open');
                        solutionsToggle.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            if (mobileToggle && mobileDrawer) {
                mobileToggle.addEventListener('click', function () {
                    var open = mobileDrawer.classList.toggle('is-open');
                    mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    if (iconOpen && iconClose) {
                        iconOpen.style.display = open ? 'none' : 'block';
                        iconClose.style.display = open ? 'block' : 'none';
                    }
                });
            }

            if (mobileSolBtn && mobileSolSub) {
                mobileSolBtn.addEventListener('click', function () {
                    var open = mobileSolSub.classList.toggle('is-open');
                    mobileSolBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                    var chev = mobileSolBtn.querySelector('.ins-chevron');
                    if (chev) {
                        chev.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
                    }
                });
            }
        })();
    </script>

    <div id="bookingModal" class="modal fade" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div id="step1" class="booking-wrapper">
                        <div class="left-sidebar">
                            <div class="company-name">Insuraa</div>
                            <h1 class="meeting-title">45 Minute Meeting</h1>

                            <div class="info-item">
                                <i class="far fa-clock info-icon"></i>
                                <div class="info-text">45 min</div>
                            </div>

                            <div class="info-item">
                                <i class="fas fa-video info-icon"></i>
                                <div class="info-text">Web conferencing details provided upon confirmation.</div>
                            </div>

                            <div class="company-desc">
                                Insuraa is India's leading software for Insurance, Investment, Loan, and CRM.
                                Effortlessly manage policies, clients, loans, and renewals with our advanced tools.
                            </div>
                        </div>

                        <div class="right-content">

                            <div class="calendar-time-container">
                                <div class="calendar-section">
                                    <div class="calendar-nav">
                                        <button class="month-nav-btn" onclick="changeMonth(-1)">
                                            <i class="fas fa-chevron-left"></i>
                                        </button>
                                        <div class="month-display" id="monthYear">January 2026</div>
                                        <button class="month-nav-btn" onclick="changeMonth(1)">
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                    </div>

                                    <div class="calendar-table">
                                        <div class="weekday-header">
                                            <div class="weekday-label">MON</div>
                                            <div class="weekday-label">TUE</div>
                                            <div class="weekday-label">WED</div>
                                            <div class="weekday-label">THU</div>
                                            <div class="weekday-label">FRI</div>
                                            <div class="weekday-label">SAT</div>
                                            <div class="weekday-label">SUN</div>
                                        </div>

                                        <div class="dates-grid" id="datesGrid"></div>
                                    </div>

                                </div>

                                <div class="timeslots-section" id="timeslotsSection">
                                    <h3 class="selected-date-header" id="selectedDateDisplay">Select a date</h3>

                                    <div class="timeslots-grid" id="timeslotsGrid"></div>

                                    <div class="action-buttons">
                                        <button class="btn-next-step" onclick="goToStep2()">
                                            Next <i class="fas fa-arrow-right ms-1"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="step2" class="booking-wrapper" style="display: none;">
                        <div class="left-sidebar">
                            <button class="back-arrow" onclick="goToStep1()">
                                <i class="fas fa-arrow-left"></i>
                                Back
                            </button>

                            <div class="company-name">Insuraa</div>
                            <h1 class="meeting-title">45 Minute Meeting</h1>

                            <div class="info-item">
                                <i class="far fa-clock info-icon"></i>
                                <div class="info-text">45 min</div>
                            </div>

                            <div class="info-item">
                                <i class="fas fa-video info-icon"></i>
                                <div class="info-text">Web conferencing details provided upon confirmation.</div>
                            </div>

                            <div class="info-item selected-time-info">
                                <i class="far fa-calendar info-icon"></i>
                                <div class="info-text" id="sidebarDateTime">9:00am - 9:45am, Thursday, January 15, 2026
                                </div>
                            </div>

                            <div class="info-item selected-time-info">
                                <i class="fas fa-globe info-icon"></i>
                                <div class="info-text">India Standard Time</div>
                            </div>

                            <div class="company-desc">
                                Insuraa is India's leading software for Insurance, Investment, Loan, and CRM.
                                Effortlessly manage policies, clients, loans, and renewals with our advanced tools.
                            </div>
                        </div>

                        <div class="right-content">
                            <div class="Insuraa-badge">Powered by Insuraa</div>

                            <h2 class="section-title">Enter Details</h2>

                            <div class="selected-slot-display">
                                <i class="far fa-calendar-check"></i>
                                <span id="topDateTime">Thursday, January 15 at 9:00am</span>
                            </div>

                            <form id="bookingForm">
                                <div class="form-group">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="full_name" class="form-control" />
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" />
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" />
                                </div>

                                <input type="hidden" id="selected_date" name="selected_date">
                                <input type="hidden" id="selected_time" name="selected_time">

                                <button type="submit" class="btn btn-schedule">Book Now</button>
                            </form>


                            <div id="bookingSuccess" class="success-container" style="display:none;">
                                <i class="fas fa-check-circle success-icon"></i>
                                <h2 class="success-title">Booking Confirmed!</h2>
                                <p class="success-message">Your meeting has been scheduled successfully.</p>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <!-- Book Free Demo Modal -->
    <div id="demoContactModal" class="modal fade" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <!-- <div class="modal-dialog modal-dialog-centered" style="max-width: 300px;"> -->
        <div class="modal-dialog modal-dialog-centered demo-modal-dialog">
            <div class="demo-modal-box">
                <div class="demo-modal-header">
                    <h3>Book Free Demo</h3>
                    <button type="button" class="demo-modal-close" data-bs-dismiss="modal"
                        aria-label="Close">&times;</button>
                </div>

                <form id="demoContactForm">
                    <div class="demo-form-group">
                        <input type="text" id="demo_name" class="demo-form-control" placeholder="Your Name" required>
                    </div>
                    <div class="demo-form-group">
                        <input type="tel" id="demo_mobile" class="demo-form-control" placeholder="Mobile Number"
                            required>
                    </div>
                    <div class="demo-form-group">
                        <input type="text" id="demo_company" class="demo-form-control" placeholder="Company Name"
                            required>
                    </div>
                    <div class="demo-form-group">
                        <input type="text" id="demo_city" class="demo-form-control" placeholder="City" required>
                    </div>
                    <div class="demo-form-group">
                        <textarea id="demo_message" class="demo-form-control" rows="3" placeholder="Message"
                            required></textarea>
                    </div>

                    <button type="submit" class="demo-whatsapp-btn">
                        <i class="fas fa-paper-plane me-2"></i> Send Inquiry
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.2/js/bootstrap.bundle.min.js"></script>
    <script>
        let modalInstance;
        let currentYear = 2026;
        let currentMonth = 0;
        let selectedDate = null;
        let selectedDay = null;
        let selectedTime = null;
        let selectedFullDate = null;

        const monthNames = ['January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'];

        const dayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        const timeSlots = [
            '9:00am', '9:45am', '10:30am', '11:15am', '12:00pm', '12:45pm',
            '1:30pm', '2:15pm', '3:00pm', '3:45pm', '4:30pm', '5:15pm'
        ];

        function openModal() {
            const modal = document.getElementById('bookingModal');
            modalInstance = new bootstrap.Modal(modal);
            modalInstance.show();
            renderCalendar();
        }

        function closeModal() {
            if (modalInstance) {
                modalInstance.hide();
                setTimeout(() => {
                    resetModal();
                }, 300);
            }
        }

        function resetModal() {
            document.getElementById('step1').style.display = 'flex';
            document.getElementById('step2').style.display = 'none';
            document.getElementById('step3').style.display = 'none';
            currentYear = 2026;
            currentMonth = 0;
            selectedDate = null;
            selectedDay = null;
            selectedTime = null;
            document.querySelector('.calendar-section').classList.remove('shrink');
            document.getElementById('timeslotsSection').classList.remove('show');
            renderCalendar();
        }

        function renderCalendar() {
            const firstDay = new Date(currentYear, currentMonth, 1);
            const lastDay = new Date(currentYear, currentMonth + 1, 0);
            const daysInMonth = lastDay.getDate();
            const startingDayOfWeek = firstDay.getDay();

            document.getElementById('monthYear').textContent = `${monthNames[currentMonth]} ${currentYear}`;

            const datesGrid = document.getElementById('datesGrid');
            datesGrid.innerHTML = '';

            const adjustedStart = startingDayOfWeek === 0 ? 6 : startingDayOfWeek - 1;
            for (let i = 0; i < adjustedStart; i++) {
                const emptyCell = document.createElement('div');
                emptyCell.className = 'date-cell empty';
                datesGrid.appendChild(emptyCell);
            }

            const today = new Date();
            for (let day = 1; day <= daysInMonth; day++) {
                const dateCell = document.createElement('div');
                const cellDate = new Date(currentYear, currentMonth, day);
                const dayOfWeek = cellDate.getDay();

                const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;
                const isPast = cellDate < new Date(today.getFullYear(), today.getMonth(), today.getDate());

                if (isPast) {
                    dateCell.className = 'date-cell disabled';
                } else if (isWeekend) {
                    dateCell.className = 'date-cell disabled';
                } else {
                    dateCell.className = 'date-cell available';
                    dateCell.onclick = () => selectDate(day, cellDate);
                }

                if (cellDate.toDateString() === today.toDateString()) {
                    dateCell.classList.add('today');
                }

                dateCell.textContent = day;
                datesGrid.appendChild(dateCell);
            }

            document.getElementById('timeslotsGrid').innerHTML = '';
        }

        function changeMonth(direction) {
            currentMonth += direction;

            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            } else if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }

            selectedDate = null;
            selectedDay = null;
            selectedTime = null;
            document.querySelector('.calendar-section').classList.remove('shrink');
            document.getElementById('timeslotsSection').classList.remove('show');
            renderCalendar();
        }

        function selectDate(day, dateObj) {
            selectedDate = day;
            selectedDay = dayNames[dateObj.getDay()];
            selectedFullDate = dateObj;
            selectedTime = null;

            const cells = document.querySelectorAll('.date-cell');
            cells.forEach(cell => {
                cell.classList.remove('selected');
            });
            event.target.classList.add('selected');

            document.getElementById('selectedDateDisplay').textContent =
                `${selectedDay}, ${monthNames[currentMonth]} ${day}`;

            // Shrink calendar and show time slots
            document.querySelector('.calendar-section').classList.add('shrink');
            document.getElementById('timeslotsSection').classList.add('show');
            renderTimeSlots();
        }

        function renderTimeSlots() {
            const timeslotsGrid = document.getElementById('timeslotsGrid');
            timeslotsGrid.innerHTML = '';

            timeSlots.forEach(time => {
                const button = document.createElement('button');
                button.className = 'time-button';
                button.textContent = time;
                button.onclick = () => selectTime(time, button);
                timeslotsGrid.appendChild(button);
            });
        }

        function selectTime(time, buttonElement) {
            selectedTime = time;

            const buttons = document.querySelectorAll('.time-button');
            buttons.forEach(btn => btn.classList.remove('selected'));
            buttonElement.classList.add('selected');
        }

        function goToStep2() {
            if (!selectedDate || !selectedTime) {
                alert('Please select both a date and time slot');
                return;
            }

            const endTime = getEndTime(selectedTime);
            const dateStr = `${selectedDay}, ${monthNames[currentMonth]} ${selectedDate}`;

            document.getElementById('sidebarDateTime').textContent =
                `${selectedTime} - ${endTime}, ${dateStr}, ${currentYear}`;
            document.getElementById('topDateTime').textContent =
                `${dateStr} at ${selectedTime}`;

            $('#selected_date').val(`${dateStr}, ${currentYear}`);
            $('#selected_time').val(selectedTime);

            document.querySelectorAll('.selected-time-info').forEach(el => {
                el.style.display = 'flex';
            });

            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').style.display = 'flex';
        }

        function goToStep1() {
            document.getElementById('step2').style.display = 'none';
            document.getElementById('step1').style.display = 'flex';
        }

        function submitForm(e) {
            e.preventDefault();

            const dateStr = `${selectedDay}, ${monthNames[currentMonth]} ${selectedDate}, ${currentYear}`;
            document.getElementById('finalConfirmation').textContent =
                `${dateStr} at ${selectedTime} IST`;

            document.getElementById('step2').style.display = 'none';
            document.getElementById('step3').style.display = 'block';
        }

        function getEndTime(start) {
            const times = {
                '9:00am': '9:45am',
                '9:45am': '10:30am',
                '10:30am': '11:15am',
                '11:15am': '12:00pm',
                '12:00pm': '12:45pm',
                '12:45pm': '1:30pm',
                '1:30pm': '2:15pm',
                '2:15pm': '3:00pm',
                '3:00pm': '3:45pm',
                '3:45pm': '4:30pm',
                '4:30pm': '5:15pm',
                '5:15pm': '6:00pm'
            };
            return times[start] || '9:45am';
        }

        $(document).ready(function () {
            $('.solutions-nav-link').on('click', function (e) {
                if ($(window).width() < 992) {
                    e.preventDefault();
                    $(this).parent('.dropdown-mega').toggleClass('active-mobile');
                }
            });
        });
    </script>
    <script src="https://newtest.insuraa.in/assets/libs/jquery/jquery.min.js?v26487"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <script>
        $(document).on('submit', '#demoContactForm', function (e) {
            e.preventDefault();

            var name = $('#demo_name').val().trim();
            var mobile = $('#demo_mobile').val().trim();
            var company = $('#demo_company').val().trim();
            var city = $('#demo_city').val().trim();
            var message = $('#demo_message').val().trim();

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
                        $('#demoContactForm')[0].reset();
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
        $(document).on('submit', '#aaaademoContactForm', function (e) {
            e.preventDefault();

            var name = $('#demo_name').val().trim();
            var mobile = $('#demo_mobile').val().trim();
            var company = $('#demo_company').val().trim();
            var city = $('#demo_city').val().trim();
            var message = $('#demo_message').val().trim();

            if (!name || !mobile) {
                alert('Please enter your name and mobile number.');
                return;
            }

            // WhatsApp number jya message jashe (bookdemonumber, cleaned)
            var waNumber = "<?= preg_replace('/\D+/', '', $setting['bookdemonumber']); ?>";
            // Agar number 91 na hoy to India code add karo (jaruriyat pramane)
            if (waNumber.length === 10) {
                waNumber = '91' + waNumber;
            }

            var text = "Hello, I want to book a Free Demo.%0A%0A"
                + "Name: " + encodeURIComponent(name) + "%0A"
                + "Mobile: " + encodeURIComponent(mobile) + "%0A"
                + (company ? "Company: " + encodeURIComponent(company) + "%0A" : "")
                + (city ? "City: " + encodeURIComponent(city) + "%0A" : "")
                + (message ? "Message: " + encodeURIComponent(message) : "");

            var waUrl = "https://wa.me/" + waNumber + "?text=" + text;

            window.open(waUrl, '_blank');

            // Modal close ane form reset
            var modalEl = document.getElementById('demoContactModal');
            var modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();
            $('#demoContactForm')[0].reset();
        });
    </script>