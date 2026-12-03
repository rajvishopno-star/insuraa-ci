<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| Website languages (English, Gujarati, Hindi)
| -------------------------------------------------------------------------
| Plan: docs/INSURAA_HOMEPAGE_REDESIGN_PLAN.md, section 4.
|
| English is the default and keeps every URL exactly as it is (no /en/).
| Gujarati pages live at /gu/..., Hindi pages at /hi/..., using the same
| English slugs (/gu/book-demo, /hi/features).
|
| Read by application/core/MY_URI.php (before routing) and by
| application/helpers/i18n_helper.php (links, canonical, hreflang, switcher).
*/

$config['default'] = 'en';

$config['languages'] = array(
	'en' => array(
		'label'     => 'English',     // shown in the switcher, in its own script
		'hreflang'  => 'en-IN',
		'html_lang' => 'en-IN',
		'og_locale' => 'en_IN',
		'idiom'     => 'english',     // folder in application/language/
	),
	'gu' => array(
		'label'     => 'ગુજરાતી',
		'hreflang'  => 'gu-IN',
		'html_lang' => 'gu-IN',
		'og_locale' => 'gu_IN',
		'idiom'     => 'gujarati',
	),
	'hi' => array(
		'label'     => 'हिंदी',
		'hreflang'  => 'hi-IN',
		'html_lang' => 'hi-IN',
		'og_locale' => 'hi_IN',
		'idiom'     => 'hindi',
	),
);

/*
| -------------------------------------------------------------------------
| ONE SWITCH PER LANGUAGE
| -------------------------------------------------------------------------
| 'off'     Default. /gu/... and /hi/... behave exactly as they did before
|           languages were added (they reach the normal 404 handling).
|           Nothing in Gujarati or Hindi is reachable or linked.
|
| 'preview' For native-speaker review. Pages listed below open at /gu/...
|           or /hi/..., but every one sends "noindex, nofollow" (meta tag
|           and X-Robots-Tag header), is left out of the sitemap and of
|           hreflang, and is not linked from any English page. The language
|           switcher appears only on the preview pages themselves.
|
| 'live'    Public. The listed pages are indexable, get hreflang alternates
|           and sitemap entries, and appear in the language switcher on
|           every page.
|
| Switch a language to 'live' only after native-speaker review is done.
*/
$config['status'] = array(
	'gu' => 'preview',
	'hi' => 'preview',
);

/*
| -------------------------------------------------------------------------
| Pages that are fully translated, per language
| -------------------------------------------------------------------------
| CodeIgniter URI strings without the language prefix ('' = homepage,
| 'book-demo', 'pricing' ...). A page is added here only when every visible
| string on it, including shared header, footer, forms and schema, exists
| in that language. Any other /gu/... or /hi/... URL is sent (302) to its
| English page, so visitors never see a half-translated page.
|
| Listing a page here does not publish it: the status switch above decides
| whether the language is reachable at all, and whether it is public.
*/
$config['pages'] = array(
	'gu' => array('', 'book-demo', 'contact-us',
		'solutions', 'insurance-agent-software', 'insurance-agency-management-software',
		'life-insurance-crm-software', 'health-insurance-crm-software', 'motor-insurance-crm-software',
		'general-insurance-agency-software', 'insurance-crm-software', 'insurance-renewal-management-software',
		'insurance-commission-management-software', 'ai-policy-extraction', 'insurance-policy-management',
		'insurance-whatsapp-automation', 'insurance-reports', 'insurance-dashboard', 'insurance-customization',
		'insurance-agent', 'insurance-customer-app', 'referral-program', 'distribution-partner'),
	'hi' => array('', 'book-demo', 'contact-us',
		'solutions', 'insurance-agent-software', 'insurance-agency-management-software',
		'life-insurance-crm-software', 'health-insurance-crm-software', 'motor-insurance-crm-software',
		'general-insurance-agency-software', 'insurance-crm-software', 'insurance-renewal-management-software',
		'insurance-commission-management-software', 'ai-policy-extraction', 'insurance-policy-management',
		'insurance-whatsapp-automation', 'insurance-reports', 'insurance-dashboard', 'insurance-customization',
		'insurance-agent', 'insurance-customer-app', 'referral-program', 'distribution-partner'),
);
