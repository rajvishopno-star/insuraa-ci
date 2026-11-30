<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'website';
$route['404_override'] = 'website/dynamic_route_fallback';
$route['translate_uri_dashes'] = FALSE;

$route['(:num)/(:any)'] = 'website/card/$1/$2';

// website //
$route['book-demo'] = 'website/bookdemo';
$route['about-us'] = 'website/aboutus';
$route['pricing'] = 'website/pricing';
$route['features'] = 'website/features';
$route['faq'] = 'website/faq';
$route['blog'] = 'website/blog';
$route['blogs'] = 'website/blog';
$route['blog/(:any)'] = 'website/blog_details/$1';
$route['agents'] = 'website/agents';
$route['ai-policy-extraction'] = 'website/ai_policy_extraction';
$route['insurance-policy-management'] = 'website/insurance_policy_management';
$route['insurance-renewal-management-software'] = 'website/insurance_renewal_management_software';
// Old renewal URLs: 301 to the page above (see Website::renewals_redirect).
$route['insurance-renewal-management'] = 'website/renewals_redirect';
$route['insurance-renewal-reminder-software'] = 'website/renewals_redirect';

// Solutions pages. Old CRM, team and role URLs 301 from their own controller methods.
$route['insurance-crm-software'] = 'website/insurance_crm_software';
$route['insurance-agent-software'] = 'website/insurance_agent_software';
$route['insurance-agency-management-software'] = 'website/insurance_agency_management_software';
$route['insurance-commission-management-software'] = 'website/insurance_commission_management_software';
$route['life-insurance-crm-software'] = 'website/life_insurance_crm_software';
$route['health-insurance-crm-software'] = 'website/health_insurance_crm_software';
$route['motor-insurance-crm-software'] = 'website/motor_insurance_crm_software';
$route['general-insurance-agency-software'] = 'website/general_insurance_agency_software';
$route['solutions'] = 'website/solutions';
// Near-identical city/state copies of Solutions pages: 301 to the page itself (docs/seo URL action map).
$sol_cities = 'ahmedabad|andhra-pradesh|assam|bangalore|bihar|chhattisgarh|delhi|goa|gujarat|haryana|himachal-pradesh|indore|jaipur|jharkhand|karnataka|kerala|madhya-pradesh|maharashtra|mumbai|odisha|pune|punjab|rajasthan|rajkot|surat|tamil-nadu|telangana|uttar-pradesh|uttarakhand|vadodara|west-bengal';
$route['(insurance-agent-software|insurance-agency-management-software|life-insurance-crm-software|health-insurance-crm-software|motor-insurance-crm-software|general-insurance-agency-software|insurance-crm-software|insurance-renewal-management-software|insurance-commission-management-software|insurance-posp-software|insurance-broker-software)-(' . $sol_cities . ')'] = 'website/solution_variant/$1';
$route['(insurance-posp-software|insurance-broker-software)'] = 'website/solution_variant/$1';
unset($sol_cities);

$route['insurance-crm'] = 'website/insurance_crm';
$route['insurance-agent-app'] = 'website/insurance_agent_app';
$route['insurance-whatsapp-automation'] = 'website/insurance_whatsapp_automation';
$route['insurance-reports'] = 'website/insurance_reports';
$route['insurance-customization'] = 'website/insurance_customization';
$route['insurance-dashboard'] = 'website/insurance_dashboard';
$route['insurance-agent'] = 'website/insurance_agent';
$route['insurance-customer-app'] = 'website/insurance_customer_app';
$route['insurance-role-permission'] = 'website/insurance_role_permission';
$route['why-insuraa'] = 'website/why_insuraa';
$route['who-is-insuraa-for'] = 'website/who_insuraa_for';


$route['companies'] = 'website/companies';
$route['companies/(:any)'] = 'website/companies/$1';
$route['companies/(:any)/(:any)'] = 'website/companies/$1/$2';

$route['agents'] = 'website/agents';
$route['agents/(:any)'] = 'website/agents/$1';
$route['agents/(:any)/(:any)'] = 'website/agents/$1/$2';

$route['contact-us'] = 'website/contactus';

$route['insurance-software'] = 'website/insurance';
$route['investment-software'] = 'website/investment';
$route['loan-software'] = 'website/loan';
$route['crm-software'] = 'website/crm';

$route['privacy-policy'] = 'website/privacy_policy';
$route['terms-conditions'] = 'website/terms_and_condition';
$route['refund-cancellation-policy'] = 'website/refund_and_cancellation_policy';
$route['data-security-policy'] = 'website/data_security_policy';
$route['referral-program'] = 'website/referral_program';

// $route['insurance-management-software'] = 'website/insurance_management_software';
// $route['insurance-policy-management-software'] = 'website/insurance_policy_management_software';
// $route['insurance-broker-management-software'] = 'website/insurance_broker_management_software';
// $route['insurance-crm-for-agents'] = 'website/insurance_crm_for_agents';
// $route['insurance-software-for-brokers'] = 'website/insurance_software_for_brokers';
// $route['cloud-based-insurance-software'] = 'website/cloud_based_insurance_software';
// $route['insurance-agency-management-system'] = 'website/insurance_agency_management_system';
// $route['insurance-policy-tracking-software'] = 'website/insurance_policy_tracking_software';
// $route['insurance-software-india'] = 'website/insurance_software_india';
// $route['insurance-crm-india'] = 'website/insurance_crm_india';

// admin
$route['vcf/(:any)'] = 'website/vcf/$1';

$route['login'] = 'auth/login';
$route['register'] = 'auth/register';

$route['admin/dashboard'] = 'admin/dashboard';
$route['admin/dashboard/theme'] = 'admin/dashboard/theme';

// Admin Blog Module Routes
$route['admin/blog'] = 'admin/blog/index';
$route['admin/blog/create'] = 'admin/blog/create';
$route['admin/blog/edit/(:num)'] = 'admin/blog/edit/$1';
$route['admin/blog/delete/(:num)'] = 'admin/blog/delete/$1';

$route['agent/dashboard'] = 'agent/dashboard';
$route['agent/enquiry'] = 'agent/enquiry';
$route['agent/card'] = 'agent/card';


$route['admin/dynamic-route'] = 'admin/dynamic_route/index';
$route['admin/dynamic-route/create'] = 'admin/dynamic_route/create';
$route['admin/dynamic-route/edit/(:num)'] = 'admin/dynamic_route/edit/$1';
$route['admin/dynamic-route/save'] = 'admin/dynamic_route/save';
$route['admin/dynamic-route/delete/(:num)'] = 'admin/dynamic_route/delete/$1';
$route['admin/dynamic-route/copy/(:num)'] = 'admin/dynamic_route/copy/$1';


$route['admin/setting'] = 'admin/setting/index';
$route['admin/setting/save'] = 'admin/setting/save';

$route['admin/policy'] = 'admin/policy/index';
$route['admin/policy/save'] = 'admin/policy/save';

$route['admin/home-slider'] = 'admin/home_slider/index';
$route['admin/home-slider/create'] = 'admin/home_slider/create';
$route['admin/home-slider/edit/(:num)'] = 'admin/home_slider/edit/$1';
$route['admin/home-slider/save'] = 'admin/home_slider/save';
$route['admin/home-slider/delete/(:num)'] = 'admin/home_slider/delete/$1';

$route['admin/customer-mobile-app'] = 'admin/customer_mobile_app/index';
$route['admin/customer-mobile-app/save'] = 'admin/customer_mobile_app/save';

$route['admin/agent-mobile-app'] = 'admin/agent_mobile_app/index';
$route['admin/agent-mobile-app/save'] = 'admin/agent_mobile_app/save';



$route['admin/feature'] = 'admin/feature/index';
$route['admin/feature/create'] = 'admin/feature/create';
$route['admin/feature/edit/(:num)'] = 'admin/feature/edit/$1';
$route['admin/feature/save'] = 'admin/feature/save';
$route['admin/feature/delete/(:num)'] = 'admin/feature/delete/$1';

$route['admin/review'] = 'admin/review/index';
$route['admin/review/create'] = 'admin/review/create';
$route['admin/review/edit/(:num)'] = 'admin/review/edit/$1';
$route['admin/review/save'] = 'admin/review/save';
$route['admin/review/delete/(:num)'] = 'admin/review/delete/$1';
$route['distribution-partner'] = 'website/distribution_partner';

$route['admin/faq'] = 'admin/faq/index';
$route['admin/faq/edit/(:num)'] = 'admin/faq/edit/$1';
$route['admin/faq/save'] = 'admin/faq/save';
$route['admin/faq/delete/(:num)'] = 'admin/faq/delete/$1';
$route['sitemap.xml'] = 'sitemap/index';
$route['happy-clients'] = 'website/happy_clients';
$route['admin/home-slider/update-sort'] = 'admin/home_slider/update_sort';

$route['admin/video-loop'] = 'admin/video_loop/index';
$route['admin/video-loop/create'] = 'admin/video_loop/create';
$route['admin/video-loop/edit/(:num)'] = 'admin/video_loop/edit/$1';
$route['admin/video-loop/save'] = 'admin/video_loop/save';
$route['admin/video-loop/delete/(:num)'] = 'admin/video_loop/delete/$1';