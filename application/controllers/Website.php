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
    public function insurance_crm_software()
    {
        if ($this->check_dynamic_route('insurance-crm-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance CRM Software in India | Customer, Lead, Policy, Renewal & Commission Management System for Agents & Brokers – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance CRM software in India helps insurance agents and brokers manage customers, leads, policies, renewals, commissions, follow-ups and reports from one centralized cloud-based CRM platform. Grow your insurance business faster with automation and smart reminders.";
        $this->data['mkeyword'] = "insurance crm software india,insurance crm for agents,insurance broker crm software,insurance customer management software,insurance lead management crm";

        $this->data['page'] = "Insurance CRM Software";
        $this->web_seo_template('website/seo_page/insurance-crm-software', $this->data);
    }
    public function insurance_agent_software()
    {
        if ($this->check_dynamic_route('insurance-agent-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Agent Software in India | Policy, Renewal, Commission, CRM & Customer Management Platform – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance agent software in India helps agents manage customers, insurance policies, renewals, commissions, reminders and daily operations digitally. Increase renewals, reduce manual work and grow your insurance agency with automation.";
        $this->data['mkeyword'] = "insurance agent software india,insurance software for agents,insurance agent crm software,insurance renewal software";

        $this->data['page'] = "Insurance Agent Software";
        $this->web_seo_template('website/seo_page/insurance-agent-software', $this->data);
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
    public function insurance_commission_management_software()
    {
        if ($this->check_dynamic_route('insurance-commission-management-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Commission Management Software in India | Agent & Broker Commission Tracking System – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance commission management software helps track, calculate and manage agent and broker commissions accurately with automated reports and dashboards.";
        $this->data['mkeyword'] = "insurance commission management software,insurance commission tracking system";

        $this->data['page'] = "Insurance Commission Management Software";
        $this->web_seo_template('website/seo_page/insurance-commission-management-software', $this->data);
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
    public function insurance_renewal_management_software()
    {
        if ($this->check_dynamic_route('insurance-renewal-management-software')) {
            return;
        }
        $this->data['mtitle'] = "Insurance Renewal Management Software in India | Automated Policy Renewal Tracking & Reminder System – Insuraa";
        $this->data['mdiscription'] = "Insuraa insurance renewal management software automates policy renewal tracking, reminders, follow-ups and reports for insurance agents and brokers to maximize renewal income and reduce lapses.";
        $this->data['mkeyword'] = "insurance renewal management software india,insurance renewal system,policy renewal tracking software";

        $this->data['page'] = "Insurance Renewal Management Software";
        $this->web_seo_template('website/seo_page/insurance-renewal-management-software', $this->data);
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
        $this->data['mtitle'] =
            "Insurance CRM Software | Agents & Brokers CRM System | Client, Lead & Follow-Up Management | Renewal Reminder CRM | Cloud-Based Insurance CRM Software for Agencies | Insuraa India";

        $this->data['mdiscription'] =
            "Advanced insurance CRM software for agents and brokers to manage leads, customers, follow-ups, renewals, reminders and communication from one dashboard.";

        $this->data['mkeyword'] =
            "insurance crm software india, insurance lead management software, insurance client crm system, insurance renewal crm";

        $this->data['page'] = 'crm';
        $this->web_template('website/crm', $this->data);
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

        $data['mtitle'] = "Insurance Renewal Management - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance renewal management solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance renewal management, Insurance software, Renewal administration";
      
        $this->web_template('website/insurance_renewal_management', $data);

    }
    public function insurance_crm()
    {

        $data['mtitle'] = "Insurance CRM - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance CRM solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance CRM, Insurance software, Customer relationship management";
      
        $this->web_template('website/insurance_crm', $data);

    }
    public function insurance_agent_app()
    {

        $data['mtitle'] = "Insurance Agent App - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance agent app solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance agent app, Insurance software, Mobile app";
      
        $this->web_template('website/insurance_agent_app', $data);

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

        $data['mtitle'] = "Insurance Role Permission - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance role permission solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Insurance role permission, Insurance software, Access control";
        
        $this->web_template('website/insurance_role_permission', $data);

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

        $data['mtitle'] = "Who Is Insuraa For? - Insuraa";
        $data['mdiscription'] = "Learn about our comprehensive insurance solutions and how they can streamline your operations.";
        $data['mkeyword'] = "Who Is Insuraa For, Insurance software, Business solutions";
       
        $this->web_template('website/who_insuraa_for', $data);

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