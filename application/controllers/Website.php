<?php

class Website extends Web_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Parsedata_lib');
        $this->load->model('settings_model');
        $this->load->model('policy_model');
        $this->load->model('home_slider_model');

        $this->data['sliders'] = $this->home_slider_model->get_all();
        $this->data['setting'] = $this->settings_model->get_settings();
    }
    public function web_template($page = null, $data = [])
    {
        $data = array_merge($this->data, $data);

        $this->load->view('website/header', $data);
        $this->load->view($page, $data);
        $this->load->view('website/footer', $data);
    }

    /**
     * Render the 404 page with an explicit HTTP 404 Not Found status code.
     */
    private function render_404()
    {
        $this->output->set_status_header(404);
        $data = $this->data;
        $data['title'] = '404';
        $data['mtitle'] = 'Page not found | Insuraa';
        $this->load->view('404', $data);
    }

    public function privacy_policy()
    {
        $data['mtitle'] = "Privacy Policy - Insuraa";
        $data['mdiscription'] = "Read Insuraa’s privacy policy to understand how we protect your data and privacy.";
        $data['mkeyword'] = "Privacy policy, Data protection, Insurance software privacy";
        $data['policy'] = $this->policy_model->get_policy();
        $this->web_template('website/privacy_policy', $data);
    }

    // GET /terms-and-conditions
    public function terms_and_condition()
    {
        $data['mtitle'] = "Terms & Conditions - Insuraa";
        $data['mdiscription'] = "Understand the terms and conditions of using Insuraa.";
        $data['mkeyword'] = "Terms and conditions, Insurance software terms, User agreement";
        $data['policy'] = $this->policy_model->get_policy();
        $this->web_template('website/terms_conditions', $data);
    }

    // GET /refund-and-cancellation-policy
    public function refund_and_cancellation_policy()
    {
        $data['mtitle'] = "Refund & Cancellation Policy - Insuraa";
        $data['mdiscription'] = "Learn about Insuraa’s refund and cancellation policy.";
        $data['mkeyword'] = "Refund policy, Cancellation policy, Insurance software refund rules";
        $data['policy'] = $this->policy_model->get_policy();
        $this->web_template('website/refund_cancellation', $data);
    }

    // GET /data-security-policy
    public function data_security_policy()
    {
        $data['mtitle'] = "Data Security Policy - Insuraa";
        $data['mdiscription'] = "Insuraa ensures top-notch data security for all users. Read about our security measures.";
        $data['mkeyword'] = "Data security, Information protection, Secure insurance software";
        $data['policy'] = $this->policy_model->get_policy();
        $this->web_template('website/data_security', $data);
    }

    public function extractpdf()
    {
        $pdfUrl = 'https://insuraa.in/Policy-117 (1).PDF';

        // 1. PDF parse
        $result = $this->parsedata_lib->extract_pdf_from_url($pdfUrl);

        if (empty($result['original_content'])) {
            echo json_encode(['error' => 'PDF text not found']);
            return;
        }

        $apiKey = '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'; // .env me rakho

        $prompt = "
        You are an insurance document parser.

        Extract the following fields from the text below and return ONLY valid JSON.
        If any field is missing, return null.
		date formate always YYYY-MM-DD formate

        Fields:
        - policy_holder_name
        - policy_holder_number
        - policy_holder_address
        - policy_holder_email
        - policy_number
        - date_of_birth
        - policy_type
        - policy_start_date
        - policy_end_date
        - total_amount
        - insurer_name

        TEXT:
        \"\"\"{$result['original_content']}\"\"\"
        ";

        $data = [
            "model" => "gpt-4o-mini",
            "messages" => [
                [
                    "role" => "user",
                    "content" => $prompt
                ]
            ],
            "temperature" => 0
        ];

        $ch = curl_init("https://api.openai.com/v1/chat/completions");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: Bearer {$apiKey}"
            ],
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_TIMEOUT => 60
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($response, true);

        if (!isset($json['choices'][0]['message']['content'])) {
            return ['error' => 'OpenAI response invalid'];
        }

        $datareturn = $json['choices'][0]['message']['content'];

        pr($datareturn);
    }




    public function index()
    {
        // The homepage has exactly one URL: "/". Requests that reach this
        // method through /website, /website/index or /index.php/... are
        // permanent duplicates, so send them to the canonical homepage.
        if ($this->uri->uri_string() !== '') {
            redirect(base_url(), 'location', 301);
            return;
        }

        // Title, description and H1 follow docs/seo (Blueprint 7.1 / 10.5).
        $this->data['mtitle'] = "Insurance Management Software for Indian Agents & Agencies | Insuraa";
        $this->data['mdiscription'] = "Manage Life and General insurance policies, renewals, customers, sub-agents and commissions in one place. AI policy extraction and WhatsApp reminders. Book a free demo.";
        $this->data['og_image'] = base_url('assets/website/imgs/insuraa-og-1200x630.jpg');
        $this->data['og_image_width'] = 1200;
        $this->data['og_image_height'] = 630;

        $this->load->model('customer_mobile_app_model');
        $this->load->model('agent_mobile_app_model');
        $this->load->model('video_loop_model');

        $this->data['sliders'] = $this->home_slider_model->get_all();
        $this->data['customer_mobile_app'] = $this->customer_mobile_app_model->get_record();
        $this->data['agent_mobile_app'] = $this->agent_mobile_app_model->get_record();
        $this->data['video_loops'] = $this->video_loop_model->get_active();

        // One source for the homepage FAQs: the visible FAQ (footer.php) and
        // the FAQPage JSON-LD (header.php) both render from this array, so
        // they cannot drift apart. Answers describe shipped features only.
        $this->data['faqs'] = $this->home_faqs();

        $this->data['page'] = 'Home';
        $this->web_template('website/index', $this->data);
    }

    /**
     * Homepage FAQs (docs/seo Blueprint 7.1). Plain text only: the same
     * strings are used for the visible answers and for FAQPage JSON-LD.
     */
    private function home_faqs()
    {
        return [
            [
                'question' => 'What is Insuraa?',
                'answer'   => 'Insuraa is insurance management software for insurance agents, sub-agents and agencies in India. It keeps policies, customers, renewals, commissions and reports in one web platform, with Android and iOS apps for agents and a mobile app for their customers. Insuraa is built by Digitalks Techno LLP in Surat.',
            ],
            [
                'question' => 'Which insurance types does Insuraa support?',
                'answer'   => 'Life insurance and General insurance, including Health, Motor, Fire, Marine and Travel policies. Each policy is stored with its documents, premium, installments and renewal history.',
            ],
            [
                'question' => 'How does AI policy extraction work?',
                'answer'   => 'Upload a policy document as a PDF or image. Insuraa reads it and fills in details such as the policy holder, policy number, policy type, insurer, start and end dates and premium amount, so you do not have to type them. You review the details and save.',
            ],
            [
                'question' => 'Can Insuraa remind customers about renewals?',
                'answer'   => 'Yes. Renewals are grouped into 0 to 7 days, 8 to 15 days, 16 days and more, and expired policies. When you connect the WhatsApp API, Insuraa can send renewal reminders, birthday and anniversary wishes and policy updates to your customers.',
            ],
            [
                'question' => 'Can I manage sub-agents and control what they see?',
                'answer'   => 'Yes. Admins create agents and sub-agents and set role-based permissions that decide what each person can view, create, edit or delete.',
            ],
            [
                'question' => 'Does Insuraa track commissions?',
                'answer'   => 'Yes. Commission reports show the commission earned by the agency and by each agent or sub-agent.',
            ],
            [
                'question' => 'How much does Insuraa cost?',
                'answer'   => 'The Basic plan costs ₹4,999 and covers up to 100 customers. The Business plan costs ₹9,999 and covers up to 1,000 customers. The Advanced plan is priced to your requirements. The pricing page lists what each plan includes.',
            ],
            [
                'question' => 'Can Insuraa be customised for my agency?',
                'answer'   => 'Yes. On top of the standard platform, Insuraa builds custom workflows, report formats, integrations with your existing tools, dedicated modules and agent app features.',
            ],
        ];
    }

    // private function check_dynamic_route($slug)
    // {
    //     $this->load->model('dynamic_route_model');
    //     $record = $this->dynamic_route_model->get_by_route($slug);
    //     if ($record) {
    //         $this->data['mtitle'] = $record['meta_title'];
    //         $this->data['mdiscription'] = $record['meta_description'];
    //         $this->data['mkeyword'] = $record['meta_keywords'];
    //         $this->data['header_script'] = $record['header_script'];
    //         $this->data['record'] = $record;
    //         $this->web_seo_template('website/dynamic_landing', $this->data);
    //         return TRUE;
    //     }
    //     return FALSE;
    // }

    private function check_dynamic_route($slug)
    {
        $this->load->model('dynamic_route_model');
        $this->load->model('feature_model');
        $this->data['features'] = $this->feature_model->get_random(9);
        $record = $this->dynamic_route_model->get_by_route($slug);
        if ($record) {
            $this->data['mtitle'] = $record['meta_title'];
            $this->data['mdiscription'] = $record['meta_description'];
            $this->data['mkeyword'] = $record['meta_keywords'];
            $this->data['header_script'] = $record['header_script'];
            $this->data['record'] = $record;

            // Load Home Slider data for Clients Logos section
            $this->load->model('home_slider_model');
            $this->data['home_sliders'] = $this->home_slider_model->get_all();

            $this->web_seo_template('website/dynamic_landing', $this->data);
            return TRUE;
        }
        return FALSE;
    }

    public function insurance_management_software()
    {
        if ($this->check_dynamic_route('insurance-management-software')) {
            return;
        }
        $this->data['mtitle'] = "Best Insurance Management Software in India | Insurance CRM, Policy, Renewal, Commission, Investment & Loan Management System for Agents, Brokers & Agencies – Insuraa";
        $this->data['mdiscription'] = "Insuraa is the best cloud-based insurance management software in India for insurance agents, brokers and agencies. Manage insurance CRM, policy tracking, renewals, commissions, investments, loans, customer records, automated reminders, reports and analytics in one secure digital insurance platform designed for Indian insurance professionals.";
        $this->data['mkeyword'] = "insurance management software india,best insurance management software,insurance crm software india,insurance policy management system,insurance renewal reminder software,insurance commission management software,cloud based insurance software india,insurance agency management system";

        $this->data['page'] = "Insurance Management Software";
        $this->web_seo_template('website/seo_page/insurance-management-software', $this->data);
    }
    /** Solutions > Leads & customers */
    public function insurance_crm_software()
    {
        $this->solution_page('insurance-crm-software', 'crm', [
            'mtitle' => "Insurance CRM Software for Agents & Agencies in India | Insuraa",
            'mdiscription' => "Manage insurance leads, customers, families, policies and follow-ups in one place. Insuraa is an insurance CRM for agents, sub-agents and agencies in India.",
            'crumb' => "Leads & customers",
            'faqs' => $this->faq_rows([
                ["Who is Insuraa’s CRM for?", "It is for insurance agents, sub-agents and agencies in India that want enquiries, customers, family details, policies, documents and follow-ups in one place, across Life and General insurance."],
                ["How is an insurance CRM different from a sales CRM?", "A general sales CRM is usually organised around closing a deal. An insurance CRM continues after the sale, with policies, renewal dates, premium due dates and documents linked to the customer."],
                ["Do I need a CRM if I already use Excel?", "Excel can be enough for a small list that one person maintains. A CRM helps when several people share customers, when due dates need daily attention or when documents are hard to find."],
                ["Which lead stages does Insuraa use?", "The lead board has five stages: Pending, Call Later, Schedule Meeting, Hold and Done."],
                ["Can I import leads from Excel?", "Yes. Leads can be imported and exported, and the Excel Manager works with lead, customer and policy data."],
                ["Can I create quotations in Insuraa?", "Yes, for Health and Motor insurance. Other policy types can be recorded and tracked, but quotations are described only for these two."],
            ]),
            'faq_heading' => "Insurance CRM, <b>answered.</b>",
            'faq_intro' => "Short answers about leads, customers and follow-ups in Insuraa.",
            'cta_heading' => "See your leads and customers in one place.",
            'cta_text' => "Book a free demo and walk through the lead board, the customer record and follow-ups.",
        ]);
    }
    /** Solutions > Independent agents */
    public function insurance_agent_software()
    {
        $this->solution_page('insurance-agent-software', 'agents', [
            'mtitle' => "Insurance Agent Software: Policies, Renewals & Clients | Insuraa",
            'mdiscription' => "Software for independent insurance agents and advisors in India. Keep clients, policies, documents, renewal dates and follow-ups together on web and mobile.",
            'crumb' => "Independent agents",
            'faqs' => $this->faq_rows([
                ["What software do insurance agents use?", "Agents often start with a diary, spreadsheets and messaging apps. Insurance agent software such as Insuraa replaces these with one place for clients, policies, documents, renewal dates and follow-ups."],
                ["Can I move my records from Excel?", "Yes. Insuraa has an Excel Manager for importing and exporting customer, policy and report data. You can also add policies from their documents with AI policy extraction."],
                ["Is there a mobile app for agents?", "Yes. The Insuraa Agent app is available for Android and iOS. It shows clients, policies, renewals, leads, commission and reports."],
                ["Can my clients see their own policies?", "Yes. The customer app lets clients view policies, open documents, check renewal dates and contact you."],
                ["Can LIC agents and POSPs use Insuraa?", "Yes. Independent agents, advisors and POSPs can use it to organise clients, policies and renewals. Insuraa is not affiliated with LIC or any other insurer. POSP training and certification are not part of the features described here."],
                ["Does AI policy extraction save details without checking?", "No. It fills in the form from the policy document, and you review the details before saving."],
            ]),
            'faq_heading' => "For independent agents, <b>answered.</b>",
            'faq_intro' => "Short answers for agents and advisors who run their own book.",
            'cta_heading' => "See your book of business in Insuraa.",
            'cta_text' => "Book a free demo and walk through a working day: renewals, customers, documents and the agent app.",
        ]);
    }

    /** Solutions > Agencies & sub-agents */
    public function insurance_agency_management_software()
    {
        $this->solution_page('insurance-agency-management-software', 'agencies', [
            'mtitle' => "Insurance Agency Management Software with Sub-Agent Control | Insuraa",
            'mdiscription' => "Manage an insurance agency’s customers, policies, staff, agents and sub-agents in one place, with role permissions, tasks, renewals and commission reports.",
            'crumb' => "Agencies & sub-agents",
            'faqs' => $this->faq_rows([
                ["How do I manage insurance sub-agents?", "Add sub-agents under your agents, link them to customer and policy records, choose their permissions and review their commission in the sub-agent commission report."],
                ["Can I control what each person can do?", "Yes. Role-based permissions control access to areas of the software and actions such as viewing, creating, editing and managing information."],
                ["Can a sub-agent see other people’s customers?", "Access depends on the permissions you give the role. Ask to see your exact structure in a demo before you decide how to set it up."],
                ["Can the owner see the whole agency?", "Yes. The dashboard shows policies, customers, renewals and leads, and reports cover insurers, new and renewal business, and agent commission."],
                ["Is Insuraa suitable for IMFs and broking firms?", "They can use it to organise customers, policies, renewals, teams and commission. Regulatory filing and broker compliance are not part of the features described here, so ask our team about specific needs."],
                ["Can Insuraa be customised for our agency?", "Yes. Workflows, reports, modules, permissions and integrations can be customised on request."],
            ]),
            'faq_heading' => "Running an agency, <b>answered.</b>",
            'faq_intro' => "Short answers about teams, access and reporting in Insuraa.",
            'cta_heading' => "See how your team would work in Insuraa.",
            'cta_text' => "Book a free demo and walk through roles, sub-agents, tasks and the reports an owner needs.",
        ]);
    }
    public function insurance_policy_management_software()
    {
        if ($this->check_dynamic_route('insurance-policy-management-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Policy Management Software in India | Policy Tracking, Renewal & Document Management System – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance policy management software enables agents and brokers to manage insurance policies, documents, premium details, renewal dates and customer records securely in one cloud-based system.";
        $this->data['mkeyword'] = "insurance policy management software india,policy tracking software insurance,insurance policy system";

        $this->data['page'] = "Insurance Policy Management Software";
        $this->web_seo_template('website/seo_page/insurance-policy-management-software', $this->data);
    }
    public function insurance_broker_management_software()
    {
        if ($this->check_dynamic_route('insurance-broker-management-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Broker Management Software in India | CRM, Policy, Renewal & Commission Platform – Insuraa";
        $this->data['mdiscription'] = "Complete insurance broker management software in India to manage multi-company policies, clients, renewals, commissions, agent performance and business reports from a single dashboard.";
        $this->data['mkeyword'] = "insurance broker management software india,broker insurance crm software,insurance software for brokers";

        $this->data['page'] = "Insurance Broker Management Software";
        $this->web_seo_template('website/seo_page/insurance-broker-management-software', $this->data);
    }
    public function insurance_renewal_reminder_software()
    {
        if ($this->check_dynamic_route('insurance-renewal-reminder-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Renewal Reminder Software | Automated Policy Renewal Alerts via SMS, WhatsApp & Email – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance renewal reminder software helps agents and brokers send automated policy renewal alerts via SMS, WhatsApp and email to reduce policy lapses and increase renewal income.";
        $this->data['mkeyword'] = "insurance renewal reminder software,policy renewal reminder system,insurance renewal alerts";

        $this->data['page'] = "Insurance Renewal Reminder Software";
        $this->web_seo_template('website/seo_page/insurance-renewal-reminder-software', $this->data);
    }
    /** Solutions > Commission tracking */
    public function insurance_commission_management_software()
    {
        $this->solution_page('insurance-commission-management-software', 'commission', [
            'mtitle' => "Insurance Commission Tracking Software for Agencies | Insuraa",
            'mdiscription' => "Record and track insurance commission by policy, agent and sub-agent. Compare expected and received income and share commission reports as PDF.",
            'crumb' => "Commission tracking",
            'faqs' => $this->faq_rows([
                ["How do I track insurance commission in Insuraa?", "Commission is recorded against policies and shown in the commission, agent commission and sub-agent commission reports. Insurance income can be recorded with expected and received amounts."],
                ["How is sub-agent commission calculated?", "It depends on your agreement. For example, if a policy earns ₹6,000 and the agreed share is 40%, the share is ₹2,400 and ₹3,600 stays with the agency. Confirm how your own rates are set up during a demo."],
                ["Can I compare expected and received income?", "Yes. The insurance income list shows the expected amount, the received amount and the difference, along with the bank and date."],
                ["Can agents see their own commission?", "Yes. The Insuraa Agent app includes commission, and the agency can control access through role permissions."],
                ["Can I share a commission report?", "Yes. The agent commission report can be filtered by insurance type, agent and status, and generated as a PDF."],
                ["How should I handle payments and TDS?", "Use your own payment and tax process. The commission features described here record and report amounts, and they are not tax advice."],
            ]),
            'faq_heading' => "Commission tracking, <b>answered.</b>",
            'faq_intro' => "Short answers about recording, comparing and reporting commission in Insuraa.",
            'cta_heading' => "See your commission reports in Insuraa.",
            'cta_text' => "Book a free demo and walk through commission records, agent reports and expected against received income.",
        ]);
    }
    public function insurance_crm_for_agents()
    {
        if ($this->check_dynamic_route('insurance-crm-for-agents')) {
            return;
        }
        $this->data['mtitle'] = "Insurance CRM for Agents in India | Lead, Customer, Policy, Renewal & Commission Management Software – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance CRM for agents in India helps manage leads, customers, insurance policies, renewals, commissions, follow-ups and daily tasks from one cloud-based CRM platform. Designed to help insurance agents grow renewals and improve productivity.";
        $this->data['mkeyword'] = "insurance crm for agents,insurance agent crm software india,crm software for insurance agents,insurance lead management crm";

        $this->data['page'] = "Insurance CRM for Agents";
        $this->web_seo_template('website/seo_page/insurance-crm-for-agents', $this->data);
    }
    public function insurance_software_for_brokers()
    {
        if ($this->check_dynamic_route('insurance-software-for-brokers')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Software for Brokers in India | Multi-Company Policy, CRM, Renewal & Commission Management Platform – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance software for brokers in India enables easy management of multi-company insurance policies, clients, renewals, commissions, agents and reports from one centralized cloud system.";
        $this->data['mkeyword'] = "insurance software for brokers india,broker insurance software,insurance broker crm system";

        $this->data['page'] = "Insurance Software for Brokers";
        $this->web_seo_template('website/seo_page/insurance-software-for-brokers', $this->data);
    }
    public function cloud_based_insurance_software()
    {
        if ($this->check_dynamic_route('cloud-based-insurance-software')) {
            return;
        }
        $this->data['mtitle'] = "Cloud Based Insurance Software in India | Online Insurance CRM, Policy, Renewal & Commission System – Insuraa";
        $this->data['mdiscription'] = "Insuraa cloud based insurance software in India provides secure online access to insurance CRM, policies, renewals, commissions, investments, loans and reports anytime, anywhere with bank-grade data security.";
        $this->data['mkeyword'] = "cloud based insurance software india,online insurance management system,cloud insurance crm software";

        $this->data['page'] = "Cloud Based Insurance Software";
        $this->web_seo_template('website/seo_page/cloud-based-insurance-software', $this->data);
    }
    public function insurance_agency_management_system()
    {
        if ($this->check_dynamic_route('insurance-agency-management-system')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Agency Management System in India | Agent, Policy, Renewal, Commission & CRM Software – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance agency management system helps insurance agencies manage agents, customers, policies, renewals, commissions, performance reports and operations from a single digital platform.";
        $this->data['mkeyword'] = "insurance agency management system india,insurance agency software,insurance agency crm";

        $this->data['page'] = "Insurance Agency Management System";
        $this->web_seo_template('website/seo_page/insurance-agency-management-system', $this->data);
    }
    public function insurance_policy_tracking_software()
    {
        if ($this->check_dynamic_route('insurance-policy-tracking-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Policy Tracking Software in India | Policy, Premium & Renewal Tracking System – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance policy tracking software helps agents and brokers track all insurance policies, premium details, renewal dates, documents and customer information digitally in one system.";
        $this->data['mkeyword'] = "insurance policy tracking software india,policy tracking system insurance,insurance policy tracking crm";

        $this->data['page'] = "Insurance Policy Tracking Software";
        $this->web_seo_template('website/seo_page/insurance-policy-tracking-software', $this->data);
    }
    public function insurance_software_india()
    {
        if ($this->check_dynamic_route('insurance-software-india')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Software in India | Complete Insurance CRM, Policy, Renewal, Commission & Agency Management Platform – Insuraa";
        $this->data['mdiscription'] = "Insuraa is an all-in-one insurance software in India designed for agents, brokers and agencies to manage complete insurance operations digitally with automation, reminders and analytics.";
        $this->data['mkeyword'] = "insurance software india,insurance management system india,insurance crm india,insurance digital platform";

        $this->data['page'] = "Insurance Software India";
        $this->web_seo_template('website/seo_page/insurance-software-india', $this->data);
    }
    public function insurance_crm_india()
    {
        if ($this->check_dynamic_route('insurance-crm-india')) {
            return;
        }
        $this->data['mtitle'] = "Insurance CRM in India | Customer, Policy, Renewal & Lead Management Software for Agents & Brokers – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance CRM in India helps insurance professionals manage customers, leads, policies, renewals, commissions and follow-ups efficiently using one powerful cloud-based CRM system.";
        $this->data['mkeyword'] = "insurance crm india,insurance customer management software,insurance lead management crm";

        $this->data['page'] = "Insurance CRM India";
        $this->web_seo_template('website/seo_page/insurance-crm-india', $this->data);
    }
    /** Solutions > Renewals & retention */
    public function insurance_renewal_management_software()
    {
        $this->solution_page('insurance-renewal-management-software', 'renewals', [
            'mtitle' => "Insurance Renewal Management & Reminder Software | Insuraa",
            'mdiscription' => "Track upcoming and expired insurance policies, premium due dates and follow-ups in one place. WhatsApp renewal reminders for agents and agencies in India.",
            'crumb' => 'Renewal management',
            'faqs' => $this->renewals_faqs(),
            'faq_heading' => 'Renewal management, <b>answered.</b>',
            'faq_intro' => 'Short answers about tracking and following up on renewals in Insuraa. Our team can show you the rest on your own workflow.',
            'cta_heading' => 'See your renewal list in Insuraa.',
            'cta_text' => 'Book a free demo and walk through upcoming renewals, expired policies, the premium calendar and WhatsApp reminders.',
        ]);
    }

    /** Solutions > Life & LIC agents */
    public function life_insurance_crm_software()
    {
        $this->solution_page('life-insurance-crm-software', 'life', [
            'mtitle' => "Life Insurance CRM for LIC & Life Insurance Agents | Insuraa",
            'mdiscription' => "Track life insurance policies, installments, riders, due dates and documents for every customer. For LIC and private life insurance agents in India.",
            'crumb' => "Life & LIC agents",
            'faqs' => $this->faq_rows([
                ["How can an LIC agent track premium due dates?", "Record each life policy with its installments. Insuraa shows paid and unpaid installments on the policy, pending life payments on the dashboard and upcoming installments in a report."],
                ["Does Insuraa connect to LIC?", "This page does not describe any connection to LIC systems. Insuraa is independent software and is not affiliated with LIC or any other insurer."],
                ["Can I record riders?", "Yes. A life policy shows its riders and additional benefits, along with the number of active riders."],
                ["Can customers be reminded about installments?", "Yes. There is an editable WhatsApp template for life insurance installments, which works once the WhatsApp API is connected."],
                ["Can I manage life and general policies together?", "Yes. Life, Health, Motor, Fire, Marine, Travel and Home policies can be kept under the same customer."],
                ["Can my customers see their life policies?", "Yes. The customer app shows policies, documents and upcoming installments."],
            ]),
            'faq_heading' => "Life insurance, <b>answered.</b>",
            'faq_intro' => "Short answers for agents who manage life policies.",
            'cta_heading' => "See your life policies in Insuraa.",
            'cta_text' => "Book a free demo and walk through installments, riders, reminders and the customer record.",
        ]);
    }

    /** Solutions > Health insurance */
    public function health_insurance_crm_software()
    {
        $this->solution_page('health-insurance-crm-software', 'health', [
            'mtitle' => "Health Insurance CRM for Agents & Agencies | Insuraa",
            'mdiscription' => "Manage health policies, family members, documents, quotations, renewals and claim status in one place. Built for health insurance agents and agencies in India.",
            'crumb' => "Health insurance",
            'faqs' => $this->faq_rows([
                ["How do agents manage family floater renewals?", "Keep the policy and the family details under one customer, then work from the renewal lists as the end date approaches."],
                ["Can I track a client’s claim?", "Yes. You can record a claim’s amount, date, status and documents. The insurer decides and settles the claim."],
                ["Can I create health quotations?", "Yes. Health quotations can be created and shared, including for a family floater."],
                ["Can I see whether a policy was ported?", "Yes. The health policy list shows the plan type, for example fresh, port or renewal."],
                ["Can families open their own documents?", "Yes. In the customer app they can see policies, documents and renewal dates."],
                ["Does Insuraa recommend a health plan?", "This page does not describe plan recommendations. Choosing cover remains a conversation between the customer and a licensed insurance professional."],
            ]),
            'faq_heading' => "Health insurance, <b>answered.</b>",
            'faq_intro' => "Short answers about families, quotations, renewals and claims.",
            'cta_heading' => "See a health customer in Insuraa.",
            'cta_text' => "Book a free demo and walk through family details, quotations, documents and renewals.",
        ]);
    }

    /** Solutions > Motor insurance */
    public function motor_insurance_crm_software()
    {
        $this->solution_page('motor-insurance-crm-software', 'motor', [
            'mtitle' => "Motor Insurance CRM & Renewal Software for Agents | Insuraa",
            'mdiscription' => "Track vehicles, motor policies, expiry dates, NCB and vehicle document validity. Follow up before renewal with a motor insurance CRM for agents in India.",
            'crumb' => "Motor insurance",
            'faqs' => $this->faq_rows([
                ["How do agents track motor policy expiry?", "Each motor policy has an end date. Insuraa sorts policies into 0–7 days, 8–15 days, 16 or more days and expired, so agents can follow up in order."],
                ["Which vehicle dates can I track?", "The policy end date and vehicle PUC events, along with a vehicle document validity report."],
                ["Which motor details are stored?", "Vehicle details, manufacture year, NCB, OD, TP and total premium, insurer, plan, policy number and dates."],
                ["Can I create motor quotations?", "Yes. Motor quotations can be created and shared with the customer."],
                ["Does Insuraa look up RC or challan details?", "RC and challan lookups are not part of the features described here. Vehicle details are entered or filled in from the policy document for you to check."],
                ["Can I manage two-wheelers and cars?", "Yes. Motor records can include private cars, two-wheelers and other vehicle types."],
            ]),
            'faq_heading' => "Motor insurance, <b>answered.</b>",
            'faq_intro' => "Short answers about vehicles, dates and renewals.",
            'cta_heading' => "See your motor renewals in Insuraa.",
            'cta_text' => "Book a free demo and walk through vehicle records, expiry lists and motor quotations.",
        ]);
    }

    /** Solutions > General & commercial */
    public function general_insurance_agency_software()
    {
        $this->solution_page('general-insurance-agency-software', 'general', [
            'mtitle' => "General Insurance Agency Software: Fire, Marine & More | Insuraa",
            'mdiscription' => "Manage Fire, Marine, Travel and Home insurance policies for individual and corporate clients, with documents, end dates and insurer-wise business reports.",
            'crumb' => "General & commercial",
            'faqs' => $this->faq_rows([
                ["Which general insurance lines can I manage?", "Health, Motor, Fire, Marine, Travel and Home policies, alongside Life insurance."],
                ["Can one client hold several policies?", "Yes. Policies of different types are kept under the same customer, with a portfolio, history and premium calendar."],
                ["Can I separate corporate and individual clients?", "Yes. A customer can be marked as individual or corporate."],
                ["Can I see business by insurance company?", "Yes. The business summary register shows policies and premium by insurer, for new and renewal business, with Excel export."],
                ["Can I create Fire or Marine quotations?", "Quotations are described only for Health and Motor. Fire and Marine policies can be recorded and tracked."],
                ["Is this page for Health and Motor too?", "Those lines have their own pages, because families and vehicles need different details. All of them work in the same system."],
            ]),
            'faq_heading' => "General insurance, <b>answered.</b>",
            'faq_intro' => "Short answers about lines of business, clients and reports.",
            'cta_heading' => "See your business clients in Insuraa.",
            'cta_text' => "Book a free demo and walk through a client with several policies, and the insurer-wise summary.",
        ]);
    }

    /** Solutions > Solutions */
    public function solutions()
    {
        $this->solution_page('solutions', 'hub', [
            'mtitle' => "Insurance Software Solutions for Agents & Agencies | Insuraa",
            'mdiscription' => "Find the right Insuraa setup by business, insurance line or goal: agents, agencies, life, health, motor, general, leads, renewals and commission.",
            'crumb' => "Solutions",
            'faqs' => $this->faq_rows([
                ["What is the difference between Solutions and Features?", "Solutions are organised around who you are or what you want to achieve. Features describe individual capabilities, such as AI policy extraction or the agent app."],
                ["Do I have to choose only one solution?", "No. The pages describe different ways of using one platform, so an agency can sell several lines and work on several goals."],
                ["Is Insuraa for individual agents or for agencies?", "Both. Independent agents can run their own book, and agencies can add staff, agents and sub-agents with role permissions."],
                ["Which types of insurance does Insuraa cover?", "Life, Health, Motor, Fire, Marine, Travel and Home."],
                ["Can customers buy insurance on Insuraa?", "Insuraa is software for insurance agents and agencies to manage customers and policies. Insurers issue the policies."],
            ]),
            'faq_heading' => "Choosing a solution, <b>answered.</b>",
            'faq_intro' => "Short answers to help you find the right starting point.",
            'cta_heading' => "Not sure where you fit?",
            'cta_text' => "Book a free demo, describe how you work and see the parts of Insuraa that match.",
        ]);
    }

    /** City/state, POSP and broker variants: 301 to the matching Solutions page. */
    public function solution_variant($slug = '')
    {
        $to = [
            'insurance-posp-software' => 'insurance-agent-software',
            'insurance-broker-software' => 'insurance-agency-management-software',
        ];
        $pages = [
            'insurance-agent-software',
            'insurance-agency-management-software',
            'life-insurance-crm-software',
            'health-insurance-crm-software',
            'motor-insurance-crm-software',
            'general-insurance-agency-software',
            'insurance-crm-software',
            'insurance-renewal-management-software',
            'insurance-commission-management-software',
        ];
        $slug = $to[$slug] ?? $slug;
        if (!in_array($slug, $pages, true)) {
            $this->render_404();
            return;
        }
        $this->solution_redirect($slug);
    }

    /**
     * Renders one Solutions page. Each page has exactly one URL: direct
     * controller paths (/website/...) are permanently redirected to it.
     */
    private function solution_page($slug, $view, $meta)
    {
        if ($this->uri->uri_string() !== $slug) {
            $this->solution_redirect($slug);
            return;
        }

        $this->data = array_merge($this->data, $meta);
        $this->data['og_image'] = base_url('assets/website/imgs/insuraa-og-1200x630.jpg');
        $this->data['og_image_width'] = 1200;
        $this->data['og_image_height'] = 630;
        $this->data['solution_page'] = true;
        $this->data['header_script'] = $this->solution_schema($slug, $meta['mtitle'], $meta['mdiscription'], $meta['crumb']);
        $this->data['page'] = 'Solution';
        // $faqs feeds both the visible FAQ (footer.php) and FAQPage JSON-LD (header.php).
        $this->web_template('website/solutions/' . $view, $this->data);
    }

    /** 301 to a Solutions page; keeps campaign parameters. */
    private function solution_redirect($slug)
    {
        $query = (string) $this->input->server('QUERY_STRING');
        // .htaccess passes the path itself as the first query key ("?/path").
        $query = ltrim(preg_replace('~^/[^&]*&?~', '', $query), '&');
        redirect(base_url($slug) . ($query !== '' ? '?' . $query : ''), 'location', 301);
    }

    /** [question, answer] pairs to the FAQ row format used by header.php and footer.php. */
    private function faq_rows($pairs)
    {
        return array_map(function ($p) {
            return ['question' => $p[0], 'answer' => $p[1]];
        }, $pairs);
    }

    /** 301 for retired renewal URLs. */
    public function renewals_redirect()
    {
        $this->solution_redirect('insurance-renewal-management-software');
    }

    /** Plain text only. Every answer describes a capability listed in docs/solutions 7.1. */
    private function renewals_faqs()
    {
        return [
            [
                'question' => 'How do I track insurance renewals in Insuraa?',
                'answer'   => 'Add each policy with its end date, by hand or with AI policy extraction. Insuraa groups policies that are due in 0–7 days, 8–15 days and 16 or more days, and keeps expired policies in a separate list.',
            ],
            [
                'question' => 'Does Insuraa send renewal reminders automatically?',
                'answer'   => 'Yes, once the WhatsApp API is connected. Insuraa has editable WhatsApp templates for policy renewal, policy expiry and life insurance installments, and each one can be switched on or off.',
            ],
            [
                'question' => 'What happens when a policy expires?',
                'answer'   => 'It appears as expired, separate from upcoming renewals, so your team can still follow up. You can then update the policy status to reflect the outcome.',
            ],
            [
                'question' => 'When should I remind a customer about a renewal?',
                'answer'   => 'A simple routine is to make first contact when a policy is 16 or more days away, confirm details at 8–15 days and call within the last 7 days. This is general guidance; adjust it to your insurers and customers.',
            ],
            [
                'question' => 'Which types of insurance can I track?',
                'answer'   => 'Insuraa manages Life, Health, Motor, Fire, Marine, Travel and Home insurance policies.',
            ],
            [
                'question' => 'Can my agents and sub-agents follow up on renewals?',
                'answer'   => 'Yes. You can add agents and sub-agents, give each role its own permissions and assign tasks. The Insuraa Agent app shows customers, policies and upcoming renewals on Android and iOS.',
            ],
            [
                'question' => 'Does Insuraa issue the renewed policy?',
                'answer'   => 'No. Insuraa helps you track and follow up on renewals. The insurer issues the policy. Insuraa is independent software and is not affiliated with LIC or any other insurer.',
            ],
        ];
    }

    /** WebPage + BreadcrumbList JSON-LD for a Solutions page (no offers, ratings or reviews). */
    private function solution_schema($slug, $title, $description, $crumb)
    {
        $url = base_url($slug);
        $home = base_url();
        $graph = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => $slug === 'solutions' ? 'CollectionPage' : 'WebPage',
                    '@id' => $url . '#webpage',
                    'url' => $url,
                    'name' => $title,
                    'description' => $description,
                    'inLanguage' => 'en-IN',
                    'isPartOf' => ['@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => 'Insuraa'],
                    'breadcrumb' => ['@id' => $url . '#breadcrumb'],
                    'about' => ['@type' => 'Thing', 'name' => trim(explode('|', $title)[0])],
                    'publisher' => ['@type' => 'Organization', '@id' => $home . '#organization', 'name' => 'Insuraa', 'legalName' => 'Digitalks Techno LLP', 'url' => $home],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $url . '#breadcrumb',
                    'itemListElement' => $slug === 'solutions' ? [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => $crumb, 'item' => $url],
                    ] : [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $home],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Solutions', 'item' => base_url('solutions')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $crumb, 'item' => $url],
                    ],
                ],
            ],
        ];
        return '<script type="application/ld+json">' . json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';
    }


    public function companies($id = '')
    {
        if (empty($id)) {
            $this->render_404();
            return;
        }

        $this->data['companies'] = $this->db->select('*')->where('id', $id)->get('companies')->row_array();
        if (empty($this->data['companies'])) {
            $this->render_404();
            return;
        }

        $company_name = $this->data['companies']['company_name'];
        $short_desc = $this->data['companies']['sort_des'];
        $long_desc = $this->data['companies']['full_des'];

        $this->data['mtitle'] = $company_name . " | Insurance Agent Software";
        $this->data['mdiscription'] = $long_desc . " | Insurance Agent Software";
        $this->data['mkeyword'] = "$company_name, Insurance services, $short_desc, $long_desc, Best insurance software, Policy management, Client management";

        $this->web_template('website/companies', $this->data);
    }

    public function card($id = '')
    {
        $data['card'] = $this->db->select('*')->where('id', @$id)->where('is_active', 1)->get('tbl_admin')->row_array();

        if ($data['card']) {
            $in['cid'] = $id;
            $in['date'] = date("Y-m-d");
            $in['location'] = $this->getLocation();
            $in['device'] = $this->getDevice();
            $in['browser'] = $this->getBrowser();
            $this->db->insert("card_hit", $in);
        }

        if (@$data['card']) {
            if (@$data['card']['theme'] == 'card2') {
                $this->load->view('website/card2', $data);
            } else {
                $this->load->view('website/card1', $data);
            }
        } else {
            $this->render_404();
            return;
        }
    }

    // Function to get user IP
    function getUserIP()
    {
        $ip = '';
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    // Get location using IP
    function getLocation()
    {
        $ip = $this->getUserIP();
        $json = @file_get_contents("http://ip-api.com/json/$ip");
        $data = json_decode($json, true);

        if ($data && $data['status'] === 'success') {
            return $data['city']; // Return city name
        }
        return "Unknown";
    }

    // Get device type
    function getDevice()
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];

        if (preg_match('/mobile/i', $userAgent)) {
            return "Mobile";
        } elseif (preg_match('/tablet/i', $userAgent)) {
            return "Tablet";
        } else {
            return "Desktop";
        }
    }

    // Get browser name
    function getBrowser()
    {
        $userAgent = $_SERVER['HTTP_USER_AGENT'];

        if (strpos($userAgent, 'Chrome') !== false)
            return "Chrome";
        if (strpos($userAgent, 'Firefox') !== false)
            return "Firefox";
        if (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false)
            return "Internet Explorer";
        if (strpos($userAgent, 'Edge') !== false)
            return "Edge";
        if (strpos($userAgent, 'Safari') !== false)
            return "Safari";
        if (strpos($userAgent, 'Opera') !== false || strpos($userAgent, 'OPR') !== false)
            return "Opera";

        return "Unknown";
    }

    public function welcome_whatsappshare()
    {
        date_default_timezone_set('Asia/Kolkata');
        $cc = @$_POST['cc'];

        $msg = $this->db->select("*")->where("cid", @$_POST['cid'])->get("tbl_wpmsg")->row_array();

        if (@$msg['msg']) {
            $ttx = $msg['msg'];
        } else {
            $ttx = @$_POST['url'];
        }

        $url = 'https://api.whatsapp.com/send?phone=' . $cc . '&text=' . $ttx;

        echo $url;
    }

    public function post_fillform()
    {
        date_default_timezone_set('Asia/Kolkata');

        // Check if the user has already submitted an inquiry
        //if (isset($_SESSION['enquiry_done']) && $_SESSION['enquiry_done'] === true) {
        //    echo json_encode(["status" => "error", "message" => "You have already submitted an inquiry."]);
        //    exit;
        //}

        $cid = isset($_POST['cid']) ? intval($_POST['cid']) : 0;
        $name = isset($_POST['name']) ? htmlspecialchars(strip_tags(trim($_POST['name']))) : "";
        $number = isset($_POST['number']) ? preg_replace("/[^0-9]/", "", $_POST['number']) : "";
        $service = isset($_POST['service']) ? htmlspecialchars(strip_tags(trim($_POST['service']))) : "";
        $message = isset($_POST['message']) ? htmlspecialchars(strip_tags(trim($_POST['message']))) : "";

        $in = [
            'cid' => $cid,
            'name' => $name,
            'number' => $number,
            'service' => $service,
            'message' => $message,
            'date' => date("Y-m-d"),
        ];

        if ($this->db->insert("tbl_enquiry", $in)) {

            // send whatsapp

            // send mail

            $_SESSION['enquiry_done'] = true;
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to submit. Try again."]);
        }
    }

    public function bookdemo()
    {
        $this->data['mtitle'] = "Book a Free Demo | Insurance Management Software – Insuraa";
        $this->data['mdiscription'] = "Book a free 20-minute live walkthrough of Insuraa Insurance Management Software. See AI policy extraction, WhatsApp renewal reminders, and agency CRM.";
        $this->data['mkeyword'] = "Book demo Insuraa, Insurance management software demo, Insurance CRM demo, Insurance agent software India";

        $this->data['page'] = 'bookdemo';
        $this->web_template('website/bookdemo', $this->data);
    }

    public function builderscrm()
    {
        $this->load->view('website/builderscrm');
    }

    public function aboutus()
    {
        $this->data['mtitle'] = "About Us - Insuraa";
        $this->data['mdiscription'] = "Learn more about Insuraa, the best insurance agent software in India. Our mission is to simplify insurance management.";
        $this->data['mkeyword'] = "About Insuraa, Insurance software company, Insurance management platform";

        $this->data['page'] = 'About';
        $this->web_template('website/aboutus', $this->data);
    }

    public function faq()
    {
        $this->load->model('faq_model');
        $this->data['mtitle'] = "FAQ - Frequently Asked Questions | Insuraa";
        $this->data['mdiscription'] = "Find answers to common questions about Insuraa insurance management software, AI policy extraction, renewals, WhatsApp reminders, apps, and pricing.";
        $this->data['mkeyword'] = "Insuraa FAQ, Insurance software questions, Insurance CRM help, AI policy extraction FAQ";
        $this->data['db_faqs'] = $this->faq_model->get_all_ordered();

        $this->data['page'] = 'FAQ';
        $this->web_template('website/faq', $this->data);
    }

    public function pricing()
    {
        return $this->pricing_bkp();
    }

    public function pricing_bkp()
    {
        $this->data['mtitle'] = "Pricing - Insuraa";
        $this->data['mdiscription'] = "Check out Insuraa’s flexible pricing plans. Choose the best insurance agent software plan that suits your needs.";
        $this->data['mkeyword'] = "Insuraa pricing, Insurance software cost, Best insurance agent software plans";

        $this->data['faqs'] = [
            [
                'question' => 'Which plan should I start with as a solo insurance agent?',
                'answer'   => 'Start with the Basic plan at ₹4,999 if you manage up to 100 customers and want structured customer profiles, policy documents, data export, and a clean dashboard. If you actively manage leads, sub-agents, or up to 1,000 customers, Business at ₹9,999 gives you team collaboration, WhatsApp reminders, and automated follow-ups.',
            ],
            [
                'question' => 'Can I upgrade from Basic to Business as my agency grows?',
                'answer'   => 'Yes. All your customer records, uploaded policy documents, and renewal history stay intact when moving from Basic to Business or Advanced — no re-entry is required.',
            ],
            [
                'question' => 'What is included in the Advanced custom plan?',
                'answer'   => 'Advanced is tailored for established agencies and networks needing multi-user role permissions, AI-powered insights, custom API integrations, personalized reports, custom branding or their own mobile app, and a dedicated account manager.',
            ],
            [
                'question' => 'Is my customer and policy data safe and exportable?',
                'answer'   => 'Yes. Secure cloud storage, role-based access control, and full data export are supported starting from the Basic plan so your customer book always belongs to you.',
            ],
            [
                'question' => 'Can I see a live demo before picking a plan?',
                'answer'   => 'Yes. Book a free live demo and our team will walk you through AI policy extraction, renewal management, and WhatsApp automation while recommending the right tier for your customer volume.',
            ],
        ];

        $this->data['page'] = 'Pricing';
        $this->web_template('website/pricing', $this->data);
    }

    public function features()
    {
        $this->data['mtitle'] = "Insurance Software Features | CRM, Policies & Renewals – Insuraa";
        $this->data['mdiscription'] = "Explore Insuraa’s insurance software features including CRM, policy management, renewals, reports and automation tools.";
        $this->data['mkeyword'] = "Insurance software features, Insuraa tools, Policy management features, Best insurance CRM";

        $this->data['page'] = 'features';
        $this->web_template('website/features', $this->data);
    }
    public function blog()
    {
        $this->data['mtitle'] = "Insurance Software blog | CRM, Policies & Renewals – Insuraa";
        $this->data['mdiscription'] = "Explore Insuraa’s insurance software blog including CRM, policy management, renewals, reports and automation tools.";
        $this->data['mkeyword'] = "Insurance software blog, Insuraa tools, Policy management blog, Best insurance CRM";

        // Load blogs from database
        $this->data['blogs'] = $this->db->select('*')->order_by('id', 'desc')->get('blogs')->result_array();

        $this->data['page'] = 'blog';
        $this->web_template('website/blog', $this->data);
    }
    public function blog_details($slug = '')
    {
        $blog = $this->db->select('*')->where('slug', $slug)->get('blogs')->row_array();
        if (!$blog) {
            $this->render_404();
            return;
        }

        $this->data['blog'] = $blog;
        $this->data['mtitle'] = $blog['title'] . " – Insuraa";
        $this->data['mdiscription'] = $blog['excerpt'];
        $this->data['mkeyword'] = $blog['category'] . ", Insurance software blog";

        // Load recent blogs for sidebar (excluding current one)
        $this->data['recent_blogs'] = $this->db->select('*')
            ->where('id !=', $blog['id'])
            ->order_by('id', 'desc')
            ->limit(3)
            ->get('blogs')
            ->result_array();

        // Load related blogs (same category, excluding current one)
        $this->data['related_blogs'] = $this->db->select('*')
            ->where('category', $blog['category'])
            ->where('id !=', $blog['id'])
            ->order_by('id', 'desc')
            ->limit(3)
            ->get('blogs')
            ->result_array();

        // If not enough related, backfill with recent ones
        if (count($this->data['related_blogs']) < 3) {
            $exclude_ids = array_merge([$blog['id']], array_column($this->data['related_blogs'], 'id'));
            $this->db->select('*');
            $this->db->where_not_in('id', $exclude_ids);
            $this->db->order_by('id', 'desc');
            $this->db->limit(3 - count($this->data['related_blogs']));
            $extra_blogs = $this->db->get('blogs')->result_array();
            $this->data['related_blogs'] = array_merge($this->data['related_blogs'], $extra_blogs);
        }

        $this->data['page'] = 'blog-details';
        $this->web_template('website/blog-details', $this->data);
    }

    public function agents_bkp()
    {
        // Load the pagination library
        $this->load->library('pagination');


        // Define the total number of records
        $total_agents = $this->db->count_all('tbl_admin');

        // Configure pagination
        $config['base_url'] = base_url('agents');
        $config['total_rows'] = $total_agents;
        $config['per_page'] = 51;
        $config['uri_segment'] = 2;

        // Initialize pagination
        $this->pagination->initialize($config);

        // Customize pagination links output
        $pagination = $this->pagination->create_links();

        // Pass the modified pagination links to the view
        $data['links'] = $pagination;


        // Get the current page from the URL
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
        //pr($page);die;

        // Fetch the agents with pagination
        $agents = $this->db->select('id, vname, vprofile, vnumber, vdetail, vaddress')
            ->order_by('id', 'desc')
            ->limit($config['per_page'], $page)
            ->get('tbl_admin')
            ->result_array();

        $data['agents'] = $agents;
        $data['links'] = $this->pagination->create_links();


        $data['mtitle'] = "Insurance Agents - Insuraa";
        $data['mdiscription'] = "Join Insuraa as an insurance agent and grow your business with our powerful tools and automation.";
        $data['mkeyword'] = "Insurance agents, Join Insuraa, Best software for insurance agents, Insurance business growth";

        $this->data['page'] = 'agents';
        $this->web_template('website/agents', $data);
    }

    public function contactus()
    {
        $this->load->model('settings_model');

        $this->data['setting'] = $this->settings_model->get_settings();

        $this->data['mtitle'] = "Contact Us - Insuraa";
        $this->data['mdiscription'] = "Get in touch with Insuraa for inquiries, support, and partnership opportunities.";
        $this->data['mkeyword'] = "Contact Insuraa, Insurance software support, Get help, Insurance CRM assistance";

        $this->data['page'] = 'contactus';
        $this->web_template('website/contactus', $this->data);
    }


    // 4 Page //

    public function insurance()
    {
        $this->data['mtitle'] =
            "Insurance Policy Management Software | Agents CRM System | Best Client Policy Tracking Reminder Solutions | Independent Agency Administration Tracker | Life, Health, Vehicle & Car Insurance Management Software | Top Data Broking Policy Management System | Cloud-Based Insurance Agents Management Software for Small Agencies & Brokers | Insuraa India";

        $this->data['mdiscription'] =
            "Insurance policy management software for agents, brokers & agencies to manage life, health, motor insurance policies, renewals, reminders, CRM, commissions & reports from one cloud-based system in India.";

        $this->data['mkeyword'] =
            "insurance policy management software, insurance agent software india, insurance crm system, insurance renewal reminder software, life health motor insurance software, insurance broker management system";

        $this->data['page'] = 'insurance';
        $this->web_template('website/insurance', $this->data);
    }
    public function crm()
    {
        // Merged into a Solutions page (301). The old view file is kept but unused.
        $this->solution_redirect('insurance-crm-software');
    }
    public function investment()
    {
        $this->data['mtitle'] =
            "Investment Management Software | Portfolio Tracking System | Client Investment & Return Management | Financial Advisor & Wealth Management Software | Cloud-Based Investment Management Platform | Insuraa India";

        $this->data['mdiscription'] =
            "Investment management software to track client portfolios, returns, investments, performance reports and advisor commissions in one secure cloud-based system.";

        $this->data['mkeyword'] =
            "investment management software india, portfolio management software, investment tracking system, financial advisor software";

        $this->data['page'] = 'investment';
        $this->web_template('website/investment', $this->data);
    }
    public function loan()
    {
        $this->data['mtitle'] =
            "Loan Management Software | Customer & Application Management System | EMI Tracking & Payment Management | Finance & NBFC Loan Management Software | Cloud-Based Loan Management Platform | Insuraa India";

        $this->data['mdiscription'] =
            "Loan management software to manage applications, approvals, EMI schedules, payments, customer records and loan reports for finance companies & agents.";

        $this->data['mkeyword'] =
            "loan management software india, emi management system, loan tracking software, finance loan management software";

        $this->data['page'] = 'loan';
        $this->web_template('website/loan', $this->data);
    }




    public function referral_program()
    {
        $this->data['mtitle'] = "Join & Earn with Insuraa's Referral Program";
        $this->data['mdiscription'] = "Refer friends to Insuraa and earn exciting rewards! Join our referral program today and enjoy exclusive benefits.";
        $this->data['mkeyword'] = "Referral program, Earn rewards, Invite & earn, Insuraa referral benefits";

        $this->data['page'] = 'referral_program';
        $this->web_template('website/referral_program', $this->data);
    }


    // other //

    public function waenquiry()
    {
        $name = $this->input->post('name');
        $number = $this->input->post('number');
        $company = $this->input->post('company');
        $user_message = $this->input->post('message');

        //if (!empty($user_message)) {

        $whatsapp_number = "918866779008";
        $message = "New Demo Request for Insuraa\n";
        $message .= "User Name: " . $name . "\n";
        $message .= "Contact: " . $number . "\n";
        $message .= "Company: " . $company . "\n";
        $message .= "Message: " . $user_message;

        $url = "https://api.whatsapp.com/send?phone=$whatsapp_number&text=" . urlencode($message);

        redirect($url);

        //}if (!empty($number)) {
        //    $whatsapp_number = "918866779008";
        //    $message = "New Demo Request for Insuraa\nUser Contact: " . $number;

        //    $url = "https://api.whatsapp.com/send?phone=$whatsapp_number&text=" . urlencode($message);

        //    redirect($url);
        //} else {
        //    redirect(base_url());
        //}
    }

    public function submit()
    {

        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('full_name', 'Full Name', 'required|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|min_length[10]|max_length[15]');
        $this->form_validation->set_rules('selected_date', 'Date', 'required');
        $this->form_validation->set_rules('selected_time', 'Time', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'message' => strip_tags(validation_errors())
            ]);
            return;
        }

        /* ===== DATE & TIME FORMAT ===== */
        $dateObj = DateTime::createFromFormat('l, F d, Y', $this->input->post('selected_date'));
        $timeObj = DateTime::createFromFormat('g:ia', strtolower($this->input->post('selected_time')));

        if (!$dateObj || !$timeObj) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid date/time'
            ]);
            return;
        }

        $postData = [
            'full_name' => $this->input->post('full_name'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'selected_date' => $dateObj->format('Y-m-d'),
            'selected_time' => $timeObj->format('H:i')
        ];

        /* ===== CURL CALL ONLY ===== */
        $crmResponse = $this->send_to_crm($postData);

        $crmResponseArr = json_decode($crmResponse, true);

        if (isset($crmResponseArr['status']) && $crmResponseArr['status'] == 'success') {
            echo json_encode([
                'status' => 'success',
                'message' => 'Demo booked successfully'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'CRM error, booking not saved'
            ]);
        }
    }
    private function send_to_crm($data)
    {
        $url = 'https://crm.insuraa.in/Sync_book_demo/book_demo';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $response = json_encode([
                'status' => 'error',
                'message' => curl_error($ch)
            ]);
        }

        curl_close($ch);
        return $response;
    }

    public function dynamic_route_fallback()
    {
        $slug = $this->uri->uri_string();

        if (empty($slug)) {
            $this->index();
            return;
        }

        $this->load->model('dynamic_route_model');
        $record = $this->dynamic_route_model->get_by_route($slug);

        // MySQL matches route_name case-insensitively, so /Insurance-CRM-Software
        // used to render a 200 duplicate of /insurance-crm-software. Send any
        // mixed-case request to the stored lowercase URL in one 301.
        if ($record && !empty($record['route_name']) && $slug !== $record['route_name']
            && strtolower($slug) === strtolower($record['route_name'])) {
            redirect(base_url($record['route_name']), 'location', 301);
            return;
        }

        if ($record) {
            // Set metadata variables expected by seo_header
            $this->data['mtitle'] = $record['meta_title'];
            $this->data['mdiscription'] = $record['meta_description'];
            $this->data['mkeyword'] = $record['meta_keywords'];
            $this->data['header_script'] = $record['header_script'];

            // Pass all table record fields to the view
            $this->data['record'] = $record;

            // Load Home Slider data for Clients Logos section
            $this->load->model('home_slider_model');
            // $this->data['home_sliders'] = $this->home_slider_model->get_all();
            $this->data['home_sliders_c'] = $this->home_slider_model->get_random(5);

            //  $this->data['sliders'] = $this->data['home_sliders'];
// pr($this->data);die;
            // Load Features data
            $this->load->model('feature_model');
            $this->data['features'] = $this->feature_model->get_random(9);
            $this->load->model('review_model');
            $this->data['reviews'] = $this->review_model->get_random(5);
            $this->load->model('faq_model');
            $this->data['faqs'] = $this->faq_model->get_random(10);

            $this->data['routes'] = $this->dynamic_route_model->get_all();
            $this->data['header_script'] = $record['header_script'];
            $this->web_template('website/dynamic_landing', $this->data);
        } else {
            $this->render_404();
            return;
        }
    }

    public function ai_policy_extraction()
    {

        $data['mtitle'] = "AI Policy Extraction - Insuraa";
        $data['mdiscription'] = "Read about our AI policy extraction capabilities and how they can benefit your insurance operations.";
        $data['mkeyword'] = "AI policy extraction, Insurance software, Data analysis";
      
        $this->web_template('website/ai_policy_extraction', $data);

    }
    public function insurance_policy_management()
    {

        $data['mtitle'] = "Insurance Policy Management - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance policy management solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance policy management, Insurance software, Policy administration";
      
        $this->web_template('website/insurance_policy_management', $data);

    }
    public function insurance_renewal_management()
    {
        // Merged into the Solutions page; the old view file is kept but unused.
        $this->renewals_redirect();
    }

    public function insurance_crm()
    {
        // Merged into a Solutions page (301). The old view file is kept but unused.
        $this->solution_redirect('insurance-crm-software');
    }
    public function insurance_agent_app()
    {
        // Merged into a Solutions page (301). The old view file is kept but unused.
        $this->solution_redirect('insurance-agency-management-software');
    }
    public function insurance_whatsapp_automation()
    {

        $data['mtitle'] = "Insurance WhatsApp Automation - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance WhatsApp automation solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance WhatsApp automation, Insurance software, Customer communication";
      
        $this->web_template('website/insurance_whatsapp_automation', $data);

    }
    public function insurance_reports()
    {

        $data['mtitle'] = "Insurance Reports - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance reports solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance reports, Insurance software, Business intelligence";
      
        $this->web_template('website/insurance_reports', $data);

    }
    public function insurance_customization()
    {

        $data['mtitle'] = "Insurance Customization - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance customization solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance customization, Insurance software, Tailored solutions";
      
        $this->web_template('website/insurance_customization', $data);

    }
    public function insurance_dashboard()
    {

        $data['mtitle'] = "Insurance Dashboard - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance dashboard solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance dashboard, Insurance software, Business intelligence";
      
        $this->web_template('website/insurance_dashboard', $data);

    }
    public function insurance_agent()
    {

        $data['mtitle'] = "Insurance Agent - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance agent solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance agent, Insurance software, Agent management";
      
        $this->web_template('website/insurance_agent', $data);

    }
    public function insurance_customer_app()
    {

        $data['mtitle'] = "Insurance Customer App - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance customer app solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance customer app, Insurance software, Customer management";
      
        $this->web_template('website/insurance_customer_app', $data);

    }
    public function insurance_role_permission()
    {
        // Merged into a Solutions page (301). The old view file is kept but unused.
        $this->solution_redirect('insurance-agency-management-software');
    }
    public function why_insuraa()
    {

        $data['mtitle'] = "Why Insuraa - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Why Insuraa, Insurance software, Business solutions";
       
        $this->web_template('website/why_insuraa', $data);

    }
    public function who_insuraa_for()
    {
        // Merged into the Solutions hub (301). The old view file is kept but unused.
        $this->solution_redirect('solutions');
    }
    public function happy_clients()
    {
        $data['mtitle'] = "Customer Management & Happy Clients | Insuraa";
        $data['mdiscription'] = "Manage your insurance customer database, family policy portfolios, KYC documents, renewal reminders, and customer mobile app in one Insuraa workspace.";
        $data['mkeyword'] = "Insuraa customer management, Insurance customer CRM, Policyholder app, Happy clients Insuraa";

        $this->load->model('home_slider_model');
        $this->load->model('customer_mobile_app_model');
        $data['clients'] = $this->home_slider_model->get_all();
        $data['customer_mobile_app'] = $this->customer_mobile_app_model->get_record();
        $data['page'] = 'Customer';

        $this->web_template('website/happy_clients', $data);
    }
    public function distribution_partner()
    {
        $data['mtitle'] = "Insuraa Distribution Partner Program | Build Your Insurance-Tech Business";
        $data['mdiscription'] = "Become an Insuraa Distribution Partner. Introduce AI-powered insurance management software to insurance agents and agencies and build a recurring revenue business.";
        $data['mkeyword'] = "Insuraa distribution partner, insurance software partner program, insurance software reseller, insurance software distributor India";
        $data['page'] = 'distribution_partner';

        $this->web_template('website/distribution_partner', $data);
    }
}