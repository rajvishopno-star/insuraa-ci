<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Home_slider.php
 */
class Home_slider extends Admin_Controller
{
    private $upload_errors = [];

    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('home_slider_model');
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Listing of all home sliders
    public function index()
    {
        $this->data['title'] = 'Home Sliders';
        $this->data['sliders'] = $this->home_slider_model->get_all();
        $this->render_template('admin/home_slider/list', $this->data);
    }

    // Load form for creating a new slider
    public function create()
    {
        $this->data['title'] = 'Add Home Slider';
        $this->data['record'] = null;
        $this->render_template('admin/home_slider/form', $this->data);
    }

    // Load form for editing an existing slider
    public function edit($id)
    {
        $record = $this->home_slider_model->get_by_id($id);
        if (!$record) {
            show_404();
        }
        $this->data['title'] = 'Edit Home Slider';
        $this->data['record'] = $record;
        $this->render_template('admin/home_slider/form', $this->data);
    }

    // Save slider data (handles both Insert and Update)
    public function save()
    {
        $id = $this->input->post('id');
        //$this->form_validation->set_rules('title', 'Title', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('link', 'Link', 'required|trim|valid_url');
        $this->form_validation->set_rules('appstore', 'App Store Link', 'trim|valid_url');
        $this->form_validation->set_rules('playstore', 'Play Store Link', 'trim|valid_url');
      	$this->form_validation->set_rules('description', 'Description', 'trim');
      	$this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');


        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($id ? 'admin/home-slider/edit/' . $id : 'admin/home-slider/create');
            return;
        }

        // Fetch existing record if editing (needed to keep old logo if no new file is uploaded)
        $existing = [];
        if ($id) {
            $existing = $this->home_slider_model->get_by_id($id);
        }
      	$sort_order = $this->input->post('sort_order');


       $data = [
          'description' => $this->input->post('description', TRUE),
          'link'        => $this->input->post('link', TRUE),
          'appstore'    => $this->input->post('appstore', TRUE),
          'playstore'   => $this->input->post('playstore', TRUE),
          'sort_order'  => ($sort_order !== '' && $sort_order !== null)
                              ? (int)$sort_order
                              : ($id ? (int)($existing['sort_order'] ?? 0) : $this->home_slider_model->get_next_sort_order()),
          'updated_at'  => date('Y-m-d H:i:s'),
      ];

        // Logo upload (keep existing logo if nothing new was chosen)
        $data['logo'] = $this->handle_upload('logo', $existing['logo'] ?? '');

        if (!empty($this->upload_errors)) {
            $this->session->set_flashdata('error', implode('<br>', $this->upload_errors));
            redirect($id ? 'admin/home-slider/edit/' . $id : 'admin/home-slider/create');
            return;
        }

        if ($id) {
            $this->home_slider_model->update($id, $data);
            $this->session->set_flashdata('success', 'Home slider updated successfully.');
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->home_slider_model->insert($data);
            $this->session->set_flashdata('success', 'Home slider created successfully.');
        }

        redirect('admin/home-slider');
    }

    public function delete($id)
    {
        $this->home_slider_model->delete($id);
        $this->session->set_flashdata('success', 'Home slider deleted.');
        redirect('admin/home-slider');
    }

    // Helper method for single file uploads (logo)
    private function handle_upload($field, $existing_value = '')
    {
        if (!empty($_FILES[$field]['name'])) {
            $config = [
                'upload_path' => './public/uploads/home_slider/',
                'allowed_types' => 'jpg|jpeg|png|webp|gif|svg',
                'max_size' => 10240, // 10MB
                'encrypt_name' => TRUE,
            ];

            if (!is_dir('./public/uploads/home_slider/')) {
                mkdir('./public/uploads/home_slider/', 0777, TRUE);
            }

            $this->upload->initialize($config);
            if ($this->upload->do_upload($field)) {
                return 'public/uploads/home_slider/' . $this->upload->data('file_name');
            } else {
                $error = $this->upload->display_errors('', '');
                $this->upload_errors[] = "Field '{$field}' upload failed: " . $error;
            }
        }

        return $existing_value;
    }
  // AJAX: list mathi j sort order update karva
public function update_sort()
{
    if (!$this->input->is_ajax_request()) {
        show_404();
    }

    $id   = (int) $this->input->post('id');
    $sort = $this->input->post('sort_order');

    $response = ['csrf_hash' => $this->security->get_csrf_hash()];

    if (!$id || $sort === null || !preg_match('/^\d+$/', trim($sort))) {
        $response['status']  = 'error';
        $response['message'] = 'Please enter a valid number.';
    } elseif (!$this->home_slider_model->get_by_id($id)) {
        $response['status']  = 'error';
        $response['message'] = 'Record not found.';
    } else {
        $this->home_slider_model->update($id, [
            'sort_order' => (int) $sort,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $response['status']  = 'success';
        $response['message'] = 'Sort order updated.';
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}
}