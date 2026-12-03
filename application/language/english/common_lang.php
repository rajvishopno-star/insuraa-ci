<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Shared website strings (header, footer, forms, modals). ENGLISH IS THE SOURCE.
| Every key here must also exist in gujarati/ and hindi/ (check:
| php application/tools/i18n_check.php). Glossary: docs/INSURAA_I18N_GLOSSARY.md.
*/

// Language switcher
$lang['common.lang.switcher_label'] = 'Language';
$lang['common.lang.english_only']   = 'English only';
$lang['common.lang.preview_notice'] = 'Preview for review: this language is not public yet.';

// FAQ component (footer.php)
$lang['common.faq.eyebrow']       = 'FAQ';
$lang['common.faq.title_home']    = 'Frequently asked questions <b>about Insuraa.</b>';
$lang['common.faq.title_pricing'] = 'Frequently asked questions <b>about pricing.</b>';
$lang['common.faq.title_default'] = 'The questions every demo <b>starts with.</b>';
$lang['common.faq.intro_default'] = 'Short answers here. Need full details on policy imports, WhatsApp renewals, permissions or plans? Our team is happy to walk you through.';
$lang['common.faq.browse']        = 'Browse the full FAQ';
$lang['common.faq.fewer']         = 'Show fewer FAQs';
$lang['common.faq.ask']           = 'Ask a human';

// Closing call to action (footer.php) and WhatsApp
$lang['common.cta.title_default'] = 'See Insuraa working for your agency';
$lang['common.cta.text_default']  = 'Book a free demo and see policies, renewals, WhatsApp reminders and the apps in one live walkthrough.';
$lang['common.cta.book_demo']     = 'Book Free Demo';
$lang['common.cta.whatsapp']      = 'WhatsApp us';
$lang['common.cta.call']          = 'Call {phone}';
$lang['common.wa.prefill']        = 'Hi, I want a demo of Insuraa.';
$lang['common.wa.float_label']    = 'Chat with Insuraa on WhatsApp';

// Top bar and navigation (_navbar.php, _nav_items.php)
$lang['common.top.title']        = 'Book a live demo';
$lang['common.top.desc']         = ' — AI-Powered Insurance CRM walkthrough in 20 minutes, free';
$lang['common.top.cta']          = 'Book a demo →';
$lang['common.nav.home_aria']    = 'Insuraa home';
$lang['common.nav.main_aria']    = 'Main';
$lang['common.nav.mobile_aria']  = 'Mobile';
$lang['common.nav.features']     = 'Features';
$lang['common.nav.solutions']    = 'Solutions';
$lang['common.nav.pricing']      = 'Pricing';
$lang['common.nav.customers']    = 'Customer';
$lang['common.nav.resources']    = 'Resources';
$lang['common.nav.what_title']   = 'What Insuraa does';
$lang['common.nav.all_features'] = 'All features';
$lang['common.nav.all_solutions'] = 'All solutions';
$lang['common.nav.learn']        = 'Learn';
$lang['common.nav.blog']         = 'Blog';
$lang['common.nav.blog_desc']    = 'Insurance CRM guides, product updates & insights';
$lang['common.nav.about']        = 'About Us';
$lang['common.nav.about_desc']   = 'Our story and mission for Indian agencies';
$lang['common.nav.faq']          = 'FAQ';
$lang['common.nav.faq_desc']     = 'Policy imports, WhatsApp renewals, pricing & setup';
$lang['common.nav.contact']      = 'Contact us';
$lang['common.nav.partner']      = 'Partner with us';
$lang['common.nav.book_demo']    = 'Book Free Demo';
$lang['common.nav.open_menu']    = 'Open menu';
$lang['common.nav.close_menu']   = 'Close menu';
$lang['common.nav.group_business'] = 'By business';
$lang['common.nav.group_line']   = 'By insurance line';
$lang['common.nav.group_goal']   = 'By goal';
$lang['common.nav.s_agents']     = 'Independent agents';
$lang['common.nav.s_agents_desc'] = 'Clients and renewals, without the diary';
$lang['common.nav.s_agencies']   = 'Agencies & sub-agents';
$lang['common.nav.s_agencies_desc'] = 'Team, permissions and business';
$lang['common.nav.s_life']       = 'Life & LIC agents';
$lang['common.nav.s_life_desc']  = 'Installments and due dates';
$lang['common.nav.s_health']     = 'Health insurance';
$lang['common.nav.s_health_desc'] = 'Members, documents, renewals';
$lang['common.nav.s_motor']      = 'Motor insurance';
$lang['common.nav.s_motor_desc'] = 'Expiries and vehicle documents';
$lang['common.nav.s_general']    = 'General & commercial';
$lang['common.nav.s_general_desc'] = 'Fire, marine, travel and more';
$lang['common.nav.s_crm']        = 'Leads & customers';
$lang['common.nav.s_crm_desc']   = 'From enquiry to every policy';
$lang['common.nav.s_renewals']   = 'Renewals & retention';
$lang['common.nav.s_renewals_desc'] = 'See what is due and follow up';
$lang['common.nav.s_commission'] = 'Commission tracking';
$lang['common.nav.s_commission_desc'] = 'Expected, received and payable';
$lang['common.nav.f_ai']         = 'AI policy extraction';
$lang['common.nav.f_ai_desc']    = 'Read details from policy documents';
$lang['common.nav.f_policy']     = 'Policy management';
$lang['common.nav.f_policy_desc'] = 'Life and General policies';
$lang['common.nav.f_whatsapp']   = 'WhatsApp automation';
$lang['common.nav.f_whatsapp_desc'] = 'Renewal messages and greetings';
$lang['common.nav.f_reports']    = 'Reports & dashboard';
$lang['common.nav.f_reports_desc'] = 'Policies, renewals, commission';
$lang['common.nav.f_agent']      = 'Agent app';
$lang['common.nav.f_agent_desc'] = 'For agents, on Android and iOS';
$lang['common.nav.f_customer']   = 'Customer app';
$lang['common.nav.f_customer_desc'] = 'Policies and documents for clients';
$lang['common.nav.f_custom']     = 'Customisation';
$lang['common.nav.f_custom_desc'] = 'Workflows, reports and modules';

// Footer (footer.php)
$lang['common.footer.trust1'] = 'Role-based access for agents & sub-agents';
$lang['common.footer.trust2']    = 'All-in-one Life, Health & General CRM';
$lang['common.footer.trust3']    = 'WhatsApp-native renewal reminders';
$lang['common.footer.desc']      = 'Insuraa is insurance management software for agents, sub-agents and agencies in India. Built by Digitalks Techno LLP, Surat.';
$lang['common.footer.reach']     = 'Reach us at';
$lang['common.footer.col_features']  = 'Features';
$lang['common.footer.col_solutions'] = 'Solutions';
$lang['common.footer.col_resources'] = 'Resources';
$lang['common.footer.col_company']   = 'Company';
$lang['common.footer.l_ai']        = 'AI Policy Extraction';
$lang['common.footer.l_policy']    = 'Policy Management';
$lang['common.footer.l_whatsapp']  = 'WhatsApp Automation';
$lang['common.footer.l_reports']   = 'Reports & Analytics';
$lang['common.footer.l_dashboard'] = 'Business Dashboard';
$lang['common.footer.l_agent']     = 'Agent App';
$lang['common.footer.l_customer']  = 'Customer App';
$lang['common.footer.l_custom']    = 'Customisation';
$lang['common.footer.l_software']  = 'Insurance Software';
$lang['common.footer.l_all_features'] = 'All Features';
$lang['common.footer.l_agents']    = 'Independent Agents';
$lang['common.footer.l_agencies']  = 'Agencies & Sub-Agents';
$lang['common.footer.l_life']      = 'Life & LIC Agents';
$lang['common.footer.l_health']    = 'Health Insurance';
$lang['common.footer.l_motor']     = 'Motor Insurance';
$lang['common.footer.l_general']   = 'General & Commercial';
$lang['common.footer.l_crm']       = 'Leads & Customers';
$lang['common.footer.l_renewals']  = 'Renewals & Retention';
$lang['common.footer.l_commission'] = 'Commission Tracking';
$lang['common.footer.l_all_solutions'] = 'All Solutions';
$lang['common.footer.l_pricing']   = 'Pricing';
$lang['common.footer.l_customers'] = 'Customers';
$lang['common.footer.l_blog']      = 'Blog';
$lang['common.footer.l_why']       = 'Why Insuraa';
$lang['common.footer.l_referral']  = 'Referral Program';
$lang['common.footer.l_about']     = 'About Us';
$lang['common.footer.l_contact']   = 'Contact Us';
$lang['common.footer.l_demo']      = 'Book a Demo';
$lang['common.footer.l_privacy']   = 'Privacy Policy';
$lang['common.footer.l_terms']     = 'Terms & Conditions';
$lang['common.footer.l_refund']    = 'Refund & Cancellation';
$lang['common.footer.l_security']  = 'Data Security Policy';
$lang['common.footer.b_privacy']   = 'Privacy';
$lang['common.footer.b_terms']     = 'Terms';
$lang['common.footer.b_refunds']   = 'Refunds';
$lang['common.footer.on_facebook'] = 'Insuraa on Facebook';
$lang['common.footer.on_instagram'] = 'Insuraa on Instagram';
$lang['common.footer.on_youtube']  = 'Insuraa on YouTube';
$lang['common.footer.built_for']   = 'Built for Indian Insurance Agencies';
$lang['common.footer.copyright']   = '© {year} Digitalks Techno LLP. Insuraa is a product of';

// Demo form modal (header.php)
$lang['common.demo.title']        = 'Book Free Demo';
$lang['common.demo.close']        = 'Close';
$lang['common.demo.name_label']   = 'Your name';
$lang['common.demo.name_ph']      = 'Your Name';
$lang['common.demo.mobile_label'] = 'Mobile number';
$lang['common.demo.mobile_ph']    = 'Mobile Number';
$lang['common.demo.company_label'] = 'Agency or company name (optional)';
$lang['common.demo.company_ph']   = 'Agency / Company Name (optional)';
$lang['common.demo.city_label']   = 'City (optional)';
$lang['common.demo.city_ph']      = 'City (optional)';
$lang['common.demo.message_label'] = 'Message (optional)';
$lang['common.demo.message_ph']   = 'What would you like to see? (optional)';
$lang['common.demo.submit']       = 'Send Inquiry';
$lang['common.demo.required']     = 'Please enter your name and mobile number.';
$lang['common.demo.success']      = 'Thank you. Our team will contact you soon to fix your free demo.';
$lang['common.demo.error']        = 'Something went wrong. Please try again.';

// Solutions pages shared parts (views/website/solutions/_kit.php)
$lang['common.sol.breadcrumb'] = 'Breadcrumb';
$lang['common.sol.home']       = 'Home';
$lang['common.sol.solutions']  = 'Solutions';
$lang['common.sol.book_demo']  = 'Book a free demo';
$lang['common.sol.explore']    = 'Explore Insuraa';
$lang['common.sol.related']    = 'Related solutions and features';
$lang['common.sol.link.add_a_policy_from_its_document'] = 'Add a policy from its document';
$lang['common.sol.link.ask_for_a_walkthrough'] = 'Ask for a walkthrough';
$lang['common.sol.link.explore_insuraa'] = 'Explore Insuraa';
$lang['common.sol.link.explore_all_features'] = 'Explore all features';
$lang['common.sol.link.see_agencies_using_insuraa'] = 'See agencies using Insuraa';
$lang['common.sol.link.insuraa_for_health_insurance'] = 'Insuraa for health insurance';
$lang['common.sol.link.see_the_insuraa_agent_app'] = 'See the Insuraa Agent app';
$lang['common.sol.link.see_leads_and_customers'] = 'See leads and customers';
$lang['common.sol.link.see_the_customer_record'] = 'See the customer record';
$lang['common.sol.link.explore_the_customer_app'] = 'Explore the customer app';
$lang['common.sol.link.see_the_customer_app'] = 'See the customer app';
$lang['common.sol.link.explore_customisation'] = 'Explore customisation';
$lang['common.sol.link.explore_policy_management'] = 'Explore policy management';
$lang['common.sol.link.see_how_renewals_work'] = 'See how renewals work';
$lang['common.sol.link.see_all_insuraa_reports'] = 'See all Insuraa reports';
$lang['common.sol.link.explore_whatsapp_automation'] = 'Explore WhatsApp automation';
$lang['common.sol.link.insuraa_for_motor_insurance'] = 'Insuraa for motor insurance';
