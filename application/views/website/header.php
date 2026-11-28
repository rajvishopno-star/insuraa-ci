<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <?php
    $safe_mtitle = htmlspecialchars((string)($mtitle ?? ''), ENT_QUOTES, 'UTF-8');
    $safe_mdescription = htmlspecialchars((string)($mdiscription ?? ''), ENT_QUOTES, 'UTF-8');
    $safe_mkeyword = htmlspecialchars((string)($mkeyword ?? ''), ENT_QUOTES, 'UTF-8');
    ?>
    <title><?php echo $safe_mtitle; ?></title>

    <meta name="description" content="<?php echo $safe_mdescription; ?>">
    <meta name="keywords" content="<?php echo $safe_mkeyword; ?>">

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

    <?php $safe_current_url = htmlspecialchars($current_url, ENT_QUOTES, 'UTF-8'); ?>
    <!-- FIX 1: canonical hardcoded home URL na badle vaastvik current page URL -->
    <link rel="canonical" href="<?php echo $safe_current_url; ?>" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <!-- FIX 1: og:url pan hardcoded home na badle vaastvik current page URL -->
    <meta property="og:url" content="<?php echo $safe_current_url; ?>" />
    <meta property="og:title" content="<?php echo $safe_mtitle; ?>" />
    <meta property="og:description" content="<?php echo $safe_mdescription; ?>" />
    <meta property="og:image" content="<?php echo base_url('assets/preview.png'); ?>" />
    <meta property="og:site_name" content="Insuraa" />

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $safe_mtitle; ?>">
    <meta name="twitter:description" content="<?php echo $safe_mdescription; ?>">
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
    <link rel="stylesheet"
        href="<?php echo base_url(); ?>assets/website/css/navbar-indisell.css?v=<?php echo @filemtime(FCPATH . 'assets/website/css/navbar-indisell.css') ?: 1; ?>" />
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
            background: var(--primary-light, #eef2fb);
        }

        .testimonial-area-two .swiper-slide-active .testimonial-review {
            background: var(--primary-light, #eef2fb);
        }

        .features-content h2::before,
        .features-content h2::before {
            background: var(--secondary-soft, rgba(24, 203, 150, 0.14));
        }

        .testimonial-review {
            background: var(--primary-light, #eef2fb);
        }

        .features-image .round-object {
            background: var(--secondary-soft, rgba(24, 203, 150, 0.14));
        }

        .footer-area .footer-shape {
            background-color: var(--secondary-color, #18cb96);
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
            background-color: var(--primary-hover, #21347a);
        }

        .footerp {
            color: #fff;
        }

        footer ul li a {
            color: rgb(255 255 255);
        }

        footer ul li a:hover {
            margin-left: 5px;
            color: var(--secondary-color, #18cb96);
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
            box-shadow: 0 0 0 .25rem var(--primary-soft, rgba(43, 67, 155, 0.2));
        }

        .navbar .right-nav a {
            margin-left: 15px;
        }

        .software-item .new-text {
            right: 2px;
            top: 2px;
        }

        .software-titles li.active {
            background-color: var(--primary-color, #2b439b);
            color: #fff;
            border-radius: 6px;
            box-shadow: 0px 6px 14px 0px var(--primary-soft, rgba(43, 67, 155, 0.14));
        }

        .software-item .item-link {
            background-image: linear-gradient(73.52deg, var(--primary-color, #2b439b) 4.35%, var(--primary-hover, #21347a) 59.44%);
            box-shadow: 0px 6px 15px 0px var(--primary-soft, rgba(43, 67, 155, 0.25));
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
            font-family: var(--font-sans);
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
            color: var(--primary-color, #2b439b);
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
            color: var(--primary-color, #2b439b);
            padding-left: 5px;
        }

        .mega-menu-list li a .arrow-icon {
            font-size: 9px;
            color: var(--secondary-color, #18cb96);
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
            background: var(--primary-color, #2b439b);
            color: white;
            padding: 15px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 12px var(--primary-soft, rgba(43, 67, 155, 0.25));
            border: none;
        }

        .btn-demo:hover {
            background: var(--primary-hover, #21347a);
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
            color: var(--primary-color, #2b439b);
            font-size: 18px;
            cursor: pointer;
            padding: 5px 10px;
        }

        .month-nav-btn:hover {
            background: var(--primary-light, #eef2fb);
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
            color: var(--primary-color, #2b439b);
            font-weight: 600;
        }

        .date-cell.available:hover {
            background: var(--primary-light, #eef2fb);
        }

        .date-cell.selected {
            background: var(--primary-color, #2b439b);
            color: white;
        }

        .date-cell.today {
            background: var(--secondary-soft, rgba(24, 203, 150, 0.14));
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
            color: var(--primary-color, #2b439b);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .time-button:hover {
            border-color: var(--primary-color, #2b439b);
            background: var(--primary-light, #eef2fb);
        }

        .time-button.selected {
            background: var(--primary-color, #2b439b);
            color: white;
            border-color: var(--primary-color, #2b439b);
        }

        .action-buttons {
            margin-top: 20px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn-next-step {
            background: var(--primary-color, #2b439b);
            color: white;
            padding: 10px 35px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-next-step:hover {
            background: var(--primary-hover, #21347a);
        }

        .selected-slot-display {
            background: var(--primary-light, #eef2fb);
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
            border-color: var(--primary-color, #2b439b);
            box-shadow: 0 0 0 3px var(--primary-soft, rgba(43, 67, 155, 0.12));
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .add-guests-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color, #2b439b);
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            border: 2px solid var(--primary-color, #2b439b);
            padding: 10px 20px;
            border-radius: 6px;
            background: white;
            cursor: pointer;
            transition: all 0.2s;
        }

        .add-guests-link:hover {
            background: var(--primary-color, #2b439b);
            color: white;
        }

        .terms-notice {
            color: #666666;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 25px;
        }

        .terms-notice a {
            color: var(--primary-color, #2b439b);
            text-decoration: none;
        }

        .btn-schedule {
            background: var(--primary-color, #2b439b);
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
            color: var(--primary-color, #2b439b);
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
            background: var(--primary-light, #eef2fb);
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
            border-color: var(--primary-color, #2b439b);
            box-shadow: 0 0 0 3px var(--primary-soft, rgba(43, 67, 155, 0.15));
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
    <?php $this->load->view('website/_navbar'); ?>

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
                        ? "linear-gradient(to right, #2b439b, #18cb96)"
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