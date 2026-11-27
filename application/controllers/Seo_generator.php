<?php
/*
 ╔══════════════════════════════════════════════════════════════════╗
 ║  Insuraa™  —  Dynamic Route SEO Schema Generator                 ║
 ║  File  :  application/controllers/Seo_generator.php              ║
 ╠══════════════════════════════════════════════════════════════════╣
 ║  KAM SHU KARE:                                                    ║
 ║  `dynamic_routes` table ni HAR row mate (Indore, Mumbai, Surat,   ║
 ║  aa dari service-city combo mate) automatically SoftwareApplication║
 ║  + BreadcrumbList JSON-LD schema banavi ne `header_script` column ║
 ║  ma save kari de che — manually 1-1 row type nathi karvu padtu.  ║
 ╠══════════════════════════════════════════════════════════════════╣
 ║  INSTALL / USE                                                    ║
 ║  1. aa file → application/controllers/Seo_generator.php ma save  ║
 ║  2. Browser ma EK VAAR open karo:                                 ║
 ║        https://insuraa.in/seo_generator/run                      ║
 ║  3. Result confirm thaya pachi AA FILE DELETE/RESTRICT KARI DO —  ║
 ║     nahi to koi pn is URL ne hit kari database update kari sake. ║
 ║  4. Have thi navo route add thay tyare pn aaj function          ║
 ║     `build_schema()` call kari ne header_script auto-fill        ║
 ║     karvano rakho (niche note ma samjavelu che).                 ║
 ╚══════════════════════════════════════════════════════════════════╝
*/

class Seo_generator extends CI_Controller
{
    private $base = 'https://insuraa.in';
    private $logo = 'https://insuraa.in/public/uploads/settings/fcb367a5e42f53efaef6811af9b4b6ae.png';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();

        // ── SURAKSHA: aa controller ne sirf admin j chalavi sake ──
        // Jo tamara admin session/auth library hoy to ahi check add karo:
        // if (!$this->session->userdata('admin_id')) { show_404(); return; }
    }

    // ─────────────────────────────────────────────────────────────
    // MAIN: badha dynamic_routes rows mate header_script generate/update
    // URL: https://insuraa.in/seo_generator/run
    public function run()
    {
        $rows = $this->db
            ->select('id, route_name, meta_title, meta_description, title1')
            ->get('dynamic_routes')
            ->result_array();

        if (empty($rows)) {
            echo "dynamic_routes table ma koi row nathi.";
            return;
        }

        $updated = 0;
        $log = [];

        foreach ($rows as $row) {
            $schema = $this->build_schema($row);

            $this->db->where('id', $row['id'])
                      ->update('dynamic_routes', ['header_script' => $schema]);

            $updated++;
            $log[] = "#{$row['id']} → /{$row['route_name']}";
        }

        echo "<h3>Done — {$updated} dynamic route(s) updated with SEO schema.</h3>";
        echo "<pre>" . implode("\n", $log) . "</pre>";
    }

    // ─────────────────────────────────────────────────────────────
    // Ek j route mate schema preview karva mate (kai DB update nathi karto)
    // URL: https://insuraa.in/seo_generator/preview/insurance-management-software-indore
    public function preview($route_name = '')
    {
        if (empty($route_name)) {
            echo "route_name aapo. Example: /seo_generator/preview/insurance-management-software-indore";
            return;
        }

        $row = $this->db->select('id, route_name, meta_title, meta_description, title1')
                         ->where('route_name', $route_name)
                         ->get('dynamic_routes')
                         ->row_array();

        if (!$row) {
            echo "'{$route_name}' navu route DB ma nathi malyu.";
            return;
        }

        echo "<pre>" . htmlspecialchars($this->build_schema($row)) . "</pre>";
    }

    // ─────────────────────────────────────────────────────────────
    // CORE: ek route record leine SoftwareApplication + Breadcrumb
    // JSON-LD schema string banave che (exactly j format jem
    // Indore example ma aapyu hatu).
    //
    // NOTE: Aa function public rakhyu che jethi bija controllers thi pn
    // call thai sake — jem admin_route/create ane admin_route/edit ma
    // navi/update thati row mate direct header_script auto-fill mate
    // vaparva.
    public function build_schema($row)
    {
        // Title priority: title1 (menu ma vapratu naam) > meta_title > route_name
        $name = !empty($row['title1'])
            ? $row['title1']
            : (!empty($row['meta_title']) ? $row['meta_title'] : ucwords(str_replace('-', ' ', $row['route_name'])));

        // Description priority: meta_description, nahi to auto-generate
        $description = !empty($row['meta_description'])
            ? $row['meta_description']
            : "Insuraa offers comprehensive insurance management software tailored for agents and brokers, enhancing policy management and client interactions.";

        $url = rtrim($this->base, '/') . '/' . trim($row['route_name'], '/');

        $software = [
            "@context"           => "https://schema.org",
            "@type"              => "SoftwareApplication",
            "name"               => "{$name} - Insuraa",
            "operatingSystem"    => "Windows, MacOS, Android, iOS, Web",
            "applicationCategory" => "BusinessApplication",
            "description"        => $description,
            "softwareVersion"    => "v1.0",
            "publisher" => [
                "@type" => "Organization",
                "name"  => "Insuraa",
                "url"   => $this->base,
                "logo"  => $this->logo
            ]
        ];

        $breadcrumb = [
            "@context" => "https://schema.org",
            "@type"    => "BreadcrumbList",
            "itemListElement" => [
                [
                    "@type"    => "ListItem",
                    "position" => 1,
                    "name"     => "Home",
                    "item"     => rtrim($this->base, '/') . '/'
                ],
                [
                    "@type"    => "ListItem",
                    "position" => 2,
                    "name"     => $name,
                    "item"     => $url
                ]
            ]
        ];

        $json_flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;

        $out  = "<!-- Software Application Schema -->\n";
        $out .= "<script type=\"application/ld+json\">\n";
        $out .= json_encode($software, $json_flags);
        $out .= "\n</script>\n\n";
        $out .= "<!-- Breadcrumb Schema -->\n";
        $out .= "<script type=\"application/ld+json\">\n";
        $out .= json_encode($breadcrumb, $json_flags);
        $out .= "\n</script>";

        return $out;
    }
}
