<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Feature.php
 */
class Feature extends Admin_Controller
{
    private $upload_errors = [];

    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('feature_model');
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Listing of all features
    public function index()
    {
        $this->data['title'] = 'Features';
        $this->data['features'] = $this->feature_model->get_all();
        $this->render_template('admin/feature/list', $this->data);
    }

    // Load form for creating a new feature
    public function create()
    {
        $this->data['title'] = 'Add Feature';
        $this->data['record'] = null;
        $this->render_template('admin/feature/form', $this->data);
    }

    // Load form for editing an existing feature
    public function edit($id)
    {
        $record = $this->feature_model->get_by_id($id);
        if (!$record) {
            show_404();
        }
        $this->data['title'] = 'Edit Feature';
        $this->data['record'] = $record;
        $this->render_template('admin/feature/form', $this->data);
    }

    // Save feature data (handles both Insert and Update)
    public function save()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($id ? 'admin/feature/edit/' . $id : 'admin/feature/create');
            return;
        }

        // Fetch existing record if editing (needed to keep old icon if no new file is uploaded)
        $existing = [];
        if ($id) {
            $existing = $this->feature_model->get_by_id($id);
        }

        $data = [
            'title' => $this->input->post('title', TRUE),
            'description' => $this->input->post('description', TRUE),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Icon upload (keep existing icon if nothing new was chosen)
        $data['icon'] = $this->handle_upload('icon', $existing['icon'] ?? '', 'public/image/default_icon.png');

        if (!empty($this->upload_errors)) {
            $this->session->set_flashdata('error', implode('<br>', $this->upload_errors));
            redirect($id ? 'admin/feature/edit/' . $id : 'admin/feature/create');
            return;
        }

        if ($id) {
            $this->feature_model->update($id, $data);
            $this->session->set_flashdata('success', 'Feature updated successfully.');
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->feature_model->insert($data);
            $this->session->set_flashdata('success', 'Feature created successfully.');
        }

        redirect('admin/feature');
    }

    public function delete($id)
    {
        $this->feature_model->delete($id);
        $this->session->set_flashdata('success', 'Feature deleted.');
        redirect('admin/feature');
    }

    // Helper method for single file uploads (icon)
    private function handle_upload($field, $existing_value = '', $default_value = 'public/image/default_icon.png')
    {
        if (!empty($_FILES[$field]['name'])) {
            $config = [
                'upload_path' => './public/uploads/feature/',
                'allowed_types' => 'jpg|jpeg|png|webp|gif|svg',
                'max_size' => 10240, // 10MB
                'encrypt_name' => TRUE,
            ];

            if (!is_dir('./public/uploads/feature/')) {
                mkdir('./public/uploads/feature/', 0777, TRUE);
            }

            $this->upload->initialize($config);
            if ($this->upload->do_upload($field)) {
                return 'public/uploads/feature/' . $this->upload->data('file_name');
            } else {
                $error = $this->upload->display_errors('', '');
                $this->upload_errors[] = "Field '{$field}' upload failed: " . $error;
            }
        }

        return !empty($existing_value) ? $existing_value : $default_value;
    }
}