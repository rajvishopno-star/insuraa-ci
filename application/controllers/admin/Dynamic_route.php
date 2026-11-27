<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dynamic_route extends Admin_Controller
{
    private $upload_errors = [];
    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('dynamic_route_model');
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Listing of all dynamic routes/pages
    public function index()
    {
        $this->data['title'] = 'Dynamic Routes';
        $this->data['routes'] = $this->dynamic_route_model->get_all();
        $this->render_template('admin/dynamic_route/list', $this->data);
    }

    // Load form for creating a new page
    public function create()
    {
        $this->data['title'] = 'Add Dynamic Page';
        $this->data['record'] = null; // No existing record
        $this->render_template('admin/dynamic_route/form', $this->data);
    }

    // Load form for editing an existing page
    public function edit($id)
    {
        $record = $this->dynamic_route_model->get_by_id($id);
        if (!$record) {
            show_404();
        }
        $this->data['title'] = 'Edit Dynamic Page';
        $this->data['record'] = $record;
        $this->render_template('admin/dynamic_route/form', $this->data);
    }

    public function save()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('route_name', 'Route Name', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($id ? 'admin/dynamic-route/edit/' . $id : 'admin/dynamic-route/create');
            return;
        }

        // Normalize route_name: collapse any whitespace (spaces, tabs, etc.)
        // into a single hyphen. This is a safety net for the client-side
        // oninput replace — someone could still paste/bypass JS.
        $route_name = trim($this->input->post('route_name', TRUE));
        $route_name = preg_replace('/\s+/', '-', $route_name);
        $route_name = strtolower($route_name);
        // Uniqueness check for route_name
        if (!$this->dynamic_route_model->is_route_unique($route_name, $id)) {
            $this->session->set_flashdata('error', 'This Route Name is already in use.');
            redirect($id ? 'admin/dynamic-route/edit/' . $id : 'admin/dynamic-route/create');
            return;
        }

        $title1 = trim($this->input->post('title1', TRUE));

        if (!$this->dynamic_route_model->is_title1_unique($title1, $id)) {
            $this->session->set_flashdata('error', 'Title already exists.');
            redirect($id ? 'admin/dynamic-route/edit/' . $id : 'admin/dynamic-route/create');
            return;
        }

        // Fetch existing record if editing
        $existing = [];
        if ($id) {
            $existing = $this->dynamic_route_model->get_by_id($id);
        }

        // Build data array - ONLY fields present in the database table
        $data = [
            // Meta Data & Header Script
            'header_script'       => $this->input->post('header_script'),
            'page_type'       => $this->input->post('page_type'),
            'meta_title'          => trim((string)$this->input->post('meta_title', TRUE)),
            'meta_description'    => trim((string)$this->input->post('meta_description', TRUE)),
            'meta_keywords'       => trim((string)$this->input->post('meta_keywords', TRUE)),
            'og_title'            => trim((string)$this->input->post('og_title', TRUE)),
            'og_description'      => trim((string)$this->input->post('og_description', TRUE)),
            'twitter_title'       => trim((string)$this->input->post('twitter_title', TRUE)),
            'twitter_description' => trim((string)$this->input->post('twitter_description', TRUE)),

            // Demo section
            'title1'              => $title1,
            'sub_title1'          => trim((string)$this->input->post('sub_title1', TRUE)),
            'description1'        => trim((string)$this->input->post('description1', TRUE)),
            'btn1'                => trim((string)$this->input->post('btn1', TRUE)),

            // About Section
            'sub_title2'          => trim((string)$this->input->post('sub_title2', TRUE)),
            'description2'        => trim((string)$this->input->post('description2', TRUE)),
            'btn2'                => trim((string)$this->input->post('btn2', TRUE)),

            // Route & Tags
            'route_name'          => $route_name,
            'tags'                => $this->build_tags_string(),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        // File upload handling for About Section (img1)
        $img1 = $this->handle_upload('img1', $existing['img1'] ?? '', 'public/image/about_image.png');
        $data['img1'] = !empty($img1) ? $img1 : 'public/image/about_image.png';

        if (!empty($this->upload_errors)) {
            $this->session->set_flashdata('error', implode('<br>', $this->upload_errors));
            redirect($id ? 'admin/dynamic-route/edit/' . $id : 'admin/dynamic-route/create');
            return;
        }

        if ($id) {
            $this->dynamic_route_model->update($id, $data);
            $this->session->set_flashdata('success', 'Dynamic page updated successfully.');
            redirect('admin/dynamic-route');
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $new_id = $this->dynamic_route_model->insert($data);
            $this->session->set_flashdata('success', 'Dynamic page created successfully.');
            redirect('admin/dynamic-route');
        }
    }


    private function build_tags_string()
    {
        $tags = $this->input->post('tags');

        if (empty($tags)) {
            return '';
        }

        // Agar single string aave (old form / fallback) to array banavi lo
        if (!is_array($tags)) {
            $tags = [$tags];
        }

        $tags = array_map(function ($tag) {
            return trim($tag);
        }, $tags);

        // Empty values remove karo
        $tags = array_filter($tags, function ($tag) {
            return $tag !== '';
        });

        // Duplicate tags hoy to unique kari lo (optional)
        $tags = array_unique($tags);

        return implode(', ', $tags);
    }

    public function copy($id)
    {
        $existing = $this->dynamic_route_model->get_by_id($id);
        if (!$existing) {
            show_404();
        }

        $new_title = trim($this->input->post('new_title'));
        if ($new_title === '') {
            $new_title = trim(($existing['title1'] ?? 'Untitled Page') . ' (Copy)');
        }

        // Check if title1 is unique
        if (!$this->dynamic_route_model->is_title1_unique($new_title, null)) {
            $this->session->set_flashdata('error', 'Title already exists.');
            redirect('admin/dynamic-route');
            return;
        }

        // Build a unique route_name from the new title.
        $base_slug = url_title(strtolower($new_title), '-', TRUE);
        if ($base_slug === '') {
            $base_slug = 'page';
        }
        $route_name = $base_slug;

        // Check if route_name is unique
        if (!$this->dynamic_route_model->is_route_unique($route_name, null)) {
            $this->session->set_flashdata('error', 'This Route Name is already in use.');
            redirect('admin/dynamic-route');
            return;
        }

        // Clone every field from the original record, then override the
        // few that must be unique / updated for the new copy.
        $data = $existing;
        unset($data['id']);
        $data['title1'] = $new_title;
        $data['route_name'] = $route_name;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->dynamic_route_model->insert($data);

        $this->session->set_flashdata('success', 'Dynamic page duplicated successfully.');
        redirect('admin/dynamic-route');
    }

    public function delete($id)
    {
        $this->dynamic_route_model->delete($id);
        $this->session->set_flashdata('success', 'Dynamic page deleted.');
        redirect('admin/dynamic-route');
    }

    // AJAX: Check if title1 is unique (called before form submit)
    public function check_title_unique()
    {
        $title1 = trim($this->input->post('title1', TRUE));
        $id = $this->input->post('id');

        $is_unique = $this->dynamic_route_model->is_title1_unique($title1, $id);

        echo json_encode([
            'unique' => $is_unique ? true : false
        ]);
    }

    // Helper method for single file uploads
    private function handle_upload($field, $existing_value = '', $default_value = 'public/image/default_icon.png')
    {
        if (!empty($_FILES[$field]['name'])) {
            $config = [
                'upload_path' => './public/uploads/dynamic_page/',
                'allowed_types' => 'jpg|jpeg|png|webp|gif|svg',
                'max_size' => 10240, // 10MB
                'encrypt_name' => TRUE,
            ];

            if (!is_dir('./public/uploads/dynamic_page/')) {
                mkdir('./public/uploads/dynamic_page/', 0777, TRUE);
            }

            $this->upload->initialize($config);
            if ($this->upload->do_upload($field)) {
                return 'public/uploads/dynamic_page/' . $this->upload->data('file_name');
            } else {
                $error = $this->upload->display_errors('', '');
                $this->upload_errors[] = "Field '{$field}' upload failed: " . $error;
            }
        }

        return !empty($existing_value) ? $existing_value : $default_value;
    }
    // AJAX: Proxy call to chatgpt.insuraa.in to generate SEO meta via AI
// (avoids browser-side CORS since this request happens server-to-server)
public function generate_seo()
{
    $title1 = trim($this->input->post('title1', TRUE));

    if (empty($title1)) {
        header('Content-Type: application/json');
        echo json_encode(['status' => false, 'message' => 'title1 is required', 'data' => []]);
        return;
    }

    $api_url = 'https://chatgpt.insuraa.in/api/generate_insuraa_seo_meta';

    $postFields = http_build_query([
        'title1' => $title1
    ]);

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $api_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $postFields,
        CURLOPT_HTTPHEADER     => [
            'Content-Type: application/x-www-form-urlencoded'
        ],
        CURLOPT_TIMEOUT        => 90,
        CURLOPT_CONNECTTIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    header('Content-Type: application/json');

    if ($response === false) {
        echo json_encode([
            'status'  => false,
            'message' => 'Failed to reach SEO generation service: ' . $curlError,
            'data'    => []
        ]);
        return;
    }

    // Pass through the upstream response as-is (already valid JSON from chatgpt.insuraa.in)
    $decoded = json_decode($response, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode([
            'status'  => false,
            'message' => 'Invalid response from SEO generation service (HTTP ' . $httpCode . ')',
            'data'    => ['raw' => $response]
        ]);
        return;
    }

    echo json_encode($decoded);
}
  
// ============================================================
// AUTO STATE-WISE SEO PAGE GENERATOR
// Loops: states[] x (page_type = 1 base titles)
// For each combo -> builds "title1 + state" -> calls chatgpt API
// -> inserts new dynamic_route row automatically.
// ============================================================
public function auto_generate_state_pages()
{
    // No time limit - this runs many curl calls, could take a while
    set_time_limit(0);
    ignore_user_abort(false); // stop if browser tab is closed

    // Live progress output settings
    ob_implicit_flush(true);
    if (ob_get_level() == 0) ob_start();
    header('Content-Type: text/plain; charset=utf-8');

    // ------------------------------------------------------------
    // 1) STATES ARRAY - edit/add states here
    // ------------------------------------------------------------
    $states = [
        'Gujarat', 'Maharashtra', 'Rajasthan', 'Delhi', 'Uttar Pradesh',
        'Madhya Pradesh', 'Karnataka', 'Tamil Nadu', 'Telangana', 'West Bengal',
        'Punjab', 'Haryana', 'Kerala', 'Andhra Pradesh', 'Bihar',
        'Odisha', 'Chhattisgarh', 'Assam', 'Jharkhand', 'Uttarakhand',
        'Himachal Pradesh', 'Goa'
    ];

    // ------------------------------------------------------------
    // 2) BASE TITLES - only page_type = 1 records
    // ------------------------------------------------------------
    $all_routes = $this->dynamic_route_model->get_all();
    $base_titles = array_filter($all_routes, function ($row) {
        return isset($row['page_type']) && (int)$row['page_type'] === 1;
    });

    if (empty($base_titles)) {
        echo "No page_type = 1 base records found. Stopping.\n";
        return;
    }

    $total   = count($states) * count($base_titles);
    $done    = 0;
    $created = 0;
    $skipped = 0;
    $failed  = 0;

    echo "Starting auto generation... Total combinations: {$total}\n";
    echo str_repeat('-', 60) . "\n";
    flush();

    // ------------------------------------------------------------
    // 3) MAIN LOOP: for each state -> for each base title
    // ------------------------------------------------------------
    foreach ($states as $state) {
        foreach ($base_titles as $base) {

            $done++;
            $base_title1 = trim($base['title1']);
            $new_title1  = $base_title1 . ' ' . $state; // e.g. "Insurance Management Software Gujarat"

            echo "[{$done}/{$total}] {$new_title1} ... ";
            flush();

            // Skip if title already exists
            if (!$this->dynamic_route_model->is_title1_unique($new_title1, null)) {
                echo "SKIPPED (already exists)\n";
                $skipped++;
                flush();
                continue;
            }

            // ---- Call chatgpt.insuraa.in via curl (same as generate_seo) ----
            $api_url = 'https://chatgpt.insuraa.in/api/generate_insuraa_seo_meta';
            $postFields = http_build_query(['title1' => $new_title1]);

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $api_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $postFields,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
                CURLOPT_TIMEOUT        => 90,
                CURLOPT_CONNECTTIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            $response  = curl_exec($ch);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($response === false) {
                echo "FAILED (curl error: {$curlError})\n";
                $failed++;
                flush();
                continue;
            }

            $decoded = json_decode($response, true);

            if (json_last_error() !== JSON_ERROR_NONE || empty($decoded['status']) || empty($decoded['data'])) {
                $msg = !empty($decoded['message']) ? $decoded['message'] : 'Invalid AI response';
                echo "FAILED ({$msg})\n";
                $failed++;
                flush();
                continue;
            }

            $d = $decoded['data'];

            // Route name uniqueness - append -2, -3... if collision
            $route_name = !empty($d['route_name']) ? $d['route_name'] : url_title(strtolower($new_title1), '-', TRUE);
            $original_route = $route_name;
            $suffix = 2;
            while (!$this->dynamic_route_model->is_route_unique($route_name, null)) {
                $route_name = $original_route . '-' . $suffix;
                $suffix++;
                if ($suffix > 20) break;
            }

            // ---- Build insert data (reuse base's About/Image/Buttons) ----
            $data = [
                'page_type'           => 2, // generated variant, not main page
                'header_script'       => $d['schema_code'] ?? '',
                'meta_title'          => $d['meta_title'] ?? '',
                'meta_description'    => $d['meta_description'] ?? '',
                'meta_keywords'       => $d['meta_keywords'] ?? '',
                'og_title'            => $d['og_title'] ?? '',
                'og_description'      => $d['og_description'] ?? '',
                'twitter_title'       => $d['twitter_title'] ?? '',
                'twitter_description' => $d['twitter_description'] ?? '',

                'title1'              => $new_title1,
                'sub_title1'          => $d['sub_title1'] ?? ($base['sub_title1'] ?? ''),
                'description1'        => $d['description1'] ?? ($base['description1'] ?? ''),
                'btn1'                => $base['btn1'] ?? '',
                'img1'                => '',

                'sub_title2'          => $base['sub_title2'] ?? '',
                'description2'        => $base['description2'] ?? '',
                'btn2'                => $base['btn2'] ?? '',

                'route_name'          => $route_name,
                'tags'                => $d['tags'] ?? '',
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ];
pr($data);die;
            $this->dynamic_route_model->insert($data);

            echo "CREATED (route: {$route_name})\n";
            $created++;
            flush();

            // Small delay so we don't hammer the AI server
            usleep(500000); // 0.5 sec
        }
    }

    echo str_repeat('-', 60) . "\n";
    echo "DONE. Total: {$total} | Created: {$created} | Skipped: {$skipped} | Failed: {$failed}\n";
} 
  
  // ============================================================
// MANUAL PAGE-WISE STATE GENERATOR (flattened - offset/limit only)
// Usage in Chrome:
//   admin/Dynamic_route/state_gen?offset=0&limit=10
//   admin/Dynamic_route/state_gen?offset=10&limit=10   (next chunk)
//   admin/Dynamic_route/state_gen?offset=20&limit=10   ...and so on
// Loops through ALL states x ALL base titles as ONE flat list,
// processes only `limit` items starting at `offset`, then shows
// a "Next" link with the new offset - no state selection needed.
// ============================================================
public function state_gen()
{
    header('Content-Type: text/html; charset=utf-8');

    // Master state list - edit/add here
   // $states = [
  //      'Gujarat', 'Maharashtra', 'Rajasthan', 'Delhi', 'Uttar Pradesh',
   //     'Madhya Pradesh', 'Karnataka', 'Tamil Nadu', 'Telangana', 'West Bengal',
  //      'Punjab', 'Haryana', 'Kerala', 'Andhra Pradesh', 'Bihar',
  //      'Odisha', 'Chhattisgarh', 'Assam', 'Jharkhand', 'Uttarakhand',
  //      'Himachal Pradesh', 'Goa'
  //  ];
  
    $states = [
        'Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Mumbai',
        'Pune', 'Delhi', 'Bangalore', 'Jaipur', 'Indore'
    ];

    $offset = (int)$this->input->get('offset');
    $limit  = (int)$this->input->get('limit');
    if ($limit <= 0) $limit = 10;
    if ($offset < 0) $offset = 0;

    $base_url_path = base_url('admin/Dynamic_route/state_gen');

    // ------------------------------------------------------------
    // Base titles (page_type = 1), excluding ones that already
    // have a location word in them
    // ------------------------------------------------------------
    //$location_words = ['india', 'gujarat', 'maharashtra', 'surat', 'ahmedabad', 'delhi'];
    $location_words = ['india', 'gujarat', 'maharashtra', 'surat', 'ahmedabad', 'delhi', 'vadodara', 'rajkot', 'mumbai', 'pune', 'bangalore', 'jaipur', 'indore'];

    $all_routes = $this->dynamic_route_model->get_all();
    $base_titles = array_values(array_filter($all_routes, function ($row) use ($location_words) {
        if (!isset($row['page_type']) || (int)$row['page_type'] !== 1) return false;
        $t = strtolower($row['title1']);
        foreach ($location_words as $w) {
            if (strpos($t, $w) !== false) return false;
        }
        return true;
    }));

    if (empty($base_titles)) {
        echo "No eligible page_type = 1 base records found.";
        return;
    }

    // ------------------------------------------------------------
    // Flatten states x base_titles into ONE list
    // ------------------------------------------------------------
    $flat = [];
    foreach ($states as $state) {
        foreach ($base_titles as $base) {
            $flat[] = ['state' => $state, 'base' => $base];
        }
    }

    $total = count($flat);
    $chunk = array_slice($flat, $offset, $limit);

    echo "<h2>State-wise Page Generator</h2>";
    echo "<p>Processing items " . ($offset + 1) . " to " . min($offset + $limit, $total) . " of {$total}</p>";
    echo "<pre style='background:#111;color:#0f0;padding:15px;'>";

    if (empty($chunk)) {
        echo "Nothing left to process. All {$total} combinations are done!\n";
        echo "</pre>";
        return;
    }

    $created = 0; $skipped = 0; $failed = 0;

    foreach ($chunk as $i => $item) {
        $index      = $offset + $i + 1;
        $state      = $item['state'];
        $base       = $item['base'];
        $new_title1 = trim($base['title1']) . ' ' . $state;

        echo "[{$index}/{$total}] {$new_title1} ... ";

        if (!$this->dynamic_route_model->is_title1_unique($new_title1, null)) {
            echo "SKIPPED (already exists)\n";
            $skipped++;
            continue;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => 'https://chatgpt.insuraa.in/api/generate_insuraa_seo_meta',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query(['title1' => $new_title1]),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_TIMEOUT        => 90,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $response  = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            echo "FAILED (curl: {$curlError})\n";
            $failed++;
            continue;
        }

        $decoded = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE || empty($decoded['status']) || empty($decoded['data'])) {
            $msg = !empty($decoded['message']) ? $decoded['message'] : 'Invalid AI response';
            echo "FAILED ({$msg})\n";
            $failed++;
            continue;
        }

        $d = $decoded['data'];

        $route_name = !empty($d['route_name']) ? $d['route_name'] : url_title(strtolower($new_title1), '-', TRUE);
        $original_route = $route_name;
        $suffix = 2;
        while (!$this->dynamic_route_model->is_route_unique($route_name, null)) {
            $route_name = $original_route . '-' . $suffix;
            $suffix++;
            if ($suffix > 20) break;
        }

        $data = [
            'page_type'           => 2,
            'header_script'       => $d['schema_code'] ?? '',
            'meta_title'          => $d['meta_title'] ?? '',
            'meta_description'    => $d['meta_description'] ?? '',
            'meta_keywords'       => $d['meta_keywords'] ?? '',
            'og_title'            => $d['og_title'] ?? '',
            'og_description'      => $d['og_description'] ?? '',
            'twitter_title'       => $d['twitter_title'] ?? '',
            'twitter_description' => $d['twitter_description'] ?? '',
            'title1'              => $new_title1,
            'sub_title1'          => $d['sub_title1'] ?? ($base['sub_title1'] ?? ''),
            'description1'        => $d['description1'] ?? ($base['description1'] ?? ''),
            'btn1'                => $base['btn1'] ?? '',
            'img1'                => '',
            'sub_title2'          => $base['sub_title2'] ?? '',
            'description2'        => $base['description2'] ?? '',
            'btn2'                => $base['btn2'] ?? '',
            'route_name'          => $route_name,
            'tags'                => $d['tags'] ?? '',
            'created_at'          => date('Y-m-d H:i:s'),
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        $this->dynamic_route_model->insert($data);

        echo "CREATED (route: {$route_name})\n";
        $created++;
    }

    echo "\n--- Chunk done: Created {$created} | Skipped {$skipped} | Failed {$failed} ---\n";
    echo "</pre>";

    // ------------------------------------------------------------
    // "Next" link - just increments offset, keeps same limit
    // ------------------------------------------------------------
    $next_offset = $offset + $limit;

    echo "<p>";
    if ($next_offset < $total) {
        $next_url = $base_url_path . '?offset=' . $next_offset . '&limit=' . $limit;
        echo "<a href='{$next_url}' style='font-weight:bold;font-size:18px;'>Next {$limit} &raquo;</a>";
    } else {
        echo "<strong>All {$total} combinations are done!</strong>";
    }
    echo "</p>";
}
  
}