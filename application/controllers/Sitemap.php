<?php
/*
 ╔══════════════════════════════════════════════════════════════════╗
 ║  Insuraa™  —  Sitemap Controller                                 ║
 ║  File  :  application/controllers/Sitemap.php                    ║
 ║  URL   :  https://insuraa.in/sitemap.xml                         ║
 ╠══════════════════════════════════════════════════════════════════╣
 ║  INSTALL                                                          ║
 ║  1. aa file  →  application/controllers/Sitemap.php  ma save     ║
 ║  2. routes.php ma aa line add karo (upar rakho, dynamic_route_    ║
 ║     fallback ni upar, nahi to fallback aa route ne pn pakdi lese):║
 ║        $route['sitemap.xml'] = 'sitemap/index';                  ║
 ║  3. Browser ma open karo:                                         ║
 ║        https://insuraa.in/sitemap.xml                            ║
 ║  4. Google Search Console → Sitemaps → submit karo               ║
 ╚══════════════════════════════════════════════════════════════════╝
*/

class Sitemap extends CI_Controller
{
    private $base  = 'https://insuraa.in';
    private $today;

    public function __construct()
    {
        parent::__construct();
        $this->today = date('Y-m-d');
        $this->load->database();
    }

    // ─────────────────────────────────────────────────────────────
    public function index()
    {
        $this->output->set_content_type('application/xml; charset=UTF-8');

        // Language alternates (config/i18n.php): only languages set to 'live'.
        // While no language is live the output is exactly as before.
        $this->load->helper(['url', 'i18n']);
        $xhtml = $this->_live_languages() ? ' xmlns:xhtml="http://www.w3.org/1999/xhtml"' : '';

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . $xhtml . '>' . "\n\n";

        $xml .= $this->_static_pages();
        $xml .= $this->_company_pages();
        $xml .= $this->_agent_pages();
        $xml .= $this->_dynamic_pages();

        $xml .= '</urlset>';

        $this->output->set_output($xml);
    }

    // ── 1. Static pages (hard-coded controller routes) ─────────────
    private function _static_pages()
    {
        $pages = [
            ['/',                           '1.0', 'daily'  ],   // Home (trailing slash = canonical URL)
            ['/about-us',                   '0.8', 'monthly'],
            ['/features',                   '0.8', 'monthly'],
            // Pages linked from the homepage that were missing (docs/seo 8.3)
            ['/pricing',                    '0.8', 'monthly'],
            ['/ai-policy-extraction',       '0.8', 'monthly'],
            ['/solutions', '0.8', 'monthly'],
            ['/insurance-agent-software', '0.8', 'monthly'],
            ['/insurance-agency-management-software', '0.8', 'monthly'],
            ['/life-insurance-crm-software', '0.8', 'monthly'],
            ['/health-insurance-crm-software', '0.8', 'monthly'],
            ['/motor-insurance-crm-software', '0.8', 'monthly'],
            ['/general-insurance-agency-software', '0.8', 'monthly'],
            ['/insurance-crm-software', '0.8', 'monthly'],
            ['/insurance-renewal-management-software', '0.8', 'monthly'],
            ['/insurance-commission-management-software', '0.8', 'monthly'],
            ['/insurance-customization',    '0.7', 'monthly'],
            ['/insurance-agent',            '0.7', 'monthly'],
            ['/insurance-customer-app',     '0.7', 'monthly'],
            ['/happy-clients',              '0.7', 'monthly'],
            ['/book-demo',                  '0.7', 'monthly'],
            ['/blog',                       '0.7', 'weekly' ],
            ['/contact-us',                 '0.8', 'monthly'],
            ['/referral-program',           '0.7', 'monthly'],
            ['/privacy-policy',             '0.3', 'yearly' ],
            ['/terms-conditions',           '0.3', 'yearly' ],
            ['/refund-cancellation-policy', '0.3', 'yearly' ],
            ['/data-security-policy',       '0.3', 'yearly' ],
        ];

        $out = "  <!-- Static Pages -->\n";

        foreach ($pages as $page) {
            $loc  = $page[0];
            $pri  = $page[1];
            $freq = $page[2];

            $alternates = $this->_alternates($loc);
            if (empty($alternates)) {
                $out .= $this->_url(
                    rtrim($this->base, '/') . $loc,
                    $this->today,
                    $freq,
                    $pri
                );
                continue;
            }

            // One <url> per language version, each listing every alternate (reciprocal).
            foreach ($alternates as $hreflang => $href) {
                if ($hreflang === 'x-default') {
                    continue;
                }
                $out .= $this->_url($href, $this->today, $freq, $pri, $alternates);
            }
        }

        return $out . "\n";
    }

    /** Language codes whose status is 'live' in config/i18n.php. */
    private function _live_languages()
    {
        $live = [];
        foreach ((array) i18n_config('status') as $code => $state) {
            if ($state === 'live') {
                $live[] = $code;
            }
        }
        return $live;
    }

    /**
     * hreflang => absolute URL for a static page ($loc like '/' or '/book-demo'),
     * plus 'x-default' (English). Empty when the page exists only in English.
     */
    private function _alternates($loc)
    {
        $uri = trim($loc, '/');
        $base = rtrim($this->base, '/');
        $languages = (array) i18n_config('languages');
        $default = i18n_config('default');
        $out = [$languages[$default]['hreflang'] => $base . $loc];

        foreach ($this->_live_languages() as $code) {
            if (isset($languages[$code]) && i18n_has_page($code, $uri)) {
                $out[$languages[$code]['hreflang']] = $base . '/' . $code . '/' . $uri;
            }
        }

        if (count($out) < 2) {
            return [];
        }
        $out['x-default'] = $base . $loc;
        return $out;
    }

    // ── 2. Company pages (from tbl companies) ───────────────────────
    // URL pattern: https://insuraa.in/companies/{id}/{slug}
    private function _company_pages()
    {
        $this->db->select('id, company_name');

        $rows = $this->db->get('companies')->result_array();

        if (empty($rows)) return '';

        $out = "  <!-- Company Pages (tbl companies) -->\n";

        foreach ($rows as $c) {
            if (empty($c['company_name'])) continue;

            $slug = $this->_make_slug($c['company_name']);

            $out .= $this->_url(
                "{$this->base}/companies/{$c['id']}/{$slug}",
                $this->today,
                'monthly',
                '0.7'
            );
        }

        return $out . "\n";
    }

    // ── 3. Agent pages (from tbl agents) ─────────────────────────────
    // URL pattern: https://insuraa.in/{id}/{slug}
    private function _agent_pages()
    {
        $this->db->select('id, name');

        // Jo table ma status/is_active column hoy to enable karo:
        // $this->db->where('status', 1);

        $rows = $this->db->get('agents')->result_array();

        if (empty($rows)) return '';

        $out = "  <!-- Agent Pages (tbl agents) -->\n";

        foreach ($rows as $a) {
            if (empty($a['name'])) continue;

            $slug = $this->_make_slug($a['name']);

            $out .= $this->_url(
                "{$this->base}/{$a['id']}/{$slug}",
                $this->today,
                'weekly',
                '0.6'
            );
        }

        return $out . "\n";
    }

    // ── 4. Dynamic pages (from tbl dynamic_routes) ──────────────────
    // dynamic_route_fallback() ma je route_name lookup thay che,
    // ae j table mathi ahi tamam route_name pull kari sitemap ma nakhiye.
    private function _dynamic_pages()
    {
        // Adjust column names below if your table differs
        // (e.g. status / is_active / updated_date / created_date).
        $this->db->select('route_name');

        // Jo table ma status column hoy to enable karo:
        // $this->db->where('status', 1);

        $rows = $this->db->get('dynamic_routes')->result_array();

        if (empty($rows)) return '';

        $out = "  <!-- Dynamic Pages (dynamic_routes.route_name) -->\n";

        foreach ($rows as $r) {
            if (empty($r['route_name'])) continue;

            $slug = trim($r['route_name'], '/');

            // Solutions pages are listed under static pages; their city, POSP and broker copies redirect.
            if (preg_match('~^(insurance-agent-software|insurance-agency-management-software|life-insurance-crm-software|health-insurance-crm-software|motor-insurance-crm-software|general-insurance-agency-software|insurance-crm-software|insurance-renewal-management-software|insurance-commission-management-software|insurance-posp-software|insurance-broker-software)(-(ahmedabad|andhra-pradesh|assam|bangalore|bihar|chhattisgarh|delhi|goa|gujarat|haryana|himachal-pradesh|indore|jaipur|jharkhand|karnataka|kerala|madhya-pradesh|maharashtra|mumbai|odisha|pune|punjab|rajasthan|rajkot|surat|tamil-nadu|telangana|uttar-pradesh|uttarakhand|vadodara|west-bengal))?$~i', $slug)) continue;

            // lastmod: agar table ma updated_date/created_date hoy to use karo,
            // baki $this->today fallback rahese.
            $lastmod = !empty($r['updated_date'])
                ? date('Y-m-d', strtotime($r['updated_date']))
                : (!empty($r['created_date'])
                    ? date('Y-m-d', strtotime($r['created_date']))
                    : $this->today);

            $out .= $this->_url(
                rtrim($this->base, '/') . '/' . $slug,
                $lastmod,
                'weekly',
                '0.6'
            );
        }

        return $out . "\n";
    }

    // ── Helper: text ko URL-safe slug ma convert kare ───────────────
    private function _make_slug($string)
    {
        $string = strtolower(trim($string));
        $string = str_replace(['&', "'", '"'], ['and', '', ''], $string);
        $string = preg_replace('/[^a-z0-9-]/', '-', $string);
        $string = preg_replace('/-+/', '-', $string);
        return trim($string, '-');
    }

    // ── Helper: single <url> block ────────────────────────────────
    private function _url($loc, $lastmod, $changefreq, $priority, $alternates = [])
    {
        $links = '';
        foreach ($alternates as $hreflang => $href) {
            $links .= '    <xhtml:link rel="alternate" hreflang="' . $hreflang . '" href="' . htmlspecialchars($href, ENT_QUOTES | ENT_XML1, 'UTF-8') . '"/>' . "\n";
        }

        return "  <url>\n"
            . "    <loc>{$loc}</loc>\n"
            . "    <lastmod>{$lastmod}</lastmod>\n"
            . "    <changefreq>{$changefreq}</changefreq>\n"
            . "    <priority>{$priority}</priority>\n"
            . $links
            . "  </url>\n";
    }
}
