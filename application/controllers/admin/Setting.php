<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Setting.php
 *
 * Single-row Settings module: header/footer logo, favicon, socials,
 * address, multiple mobile numbers (JSON), multiple emails (JSON),
 * map iframe, book-demo number, whatsapp number.
 */
class Setting extends Admin_Controller
{
    private $upload_errors = [];

    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('settings_model');
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Shows the settings form, pre-filled with the existing single row (if any).
    public function index()
    {
        $this->data['title'] = 'Site Settings';
        $this->data['record'] = $this->settings_model->get_settings();
        $this->render_template('admin/setting/form', $this->data);
    }

    // Saves settings. Inserts the row on first save, updates it every time after.
    public function save()
    {
        $existing = $this->settings_model->get_settings();
        $id = $existing['id'] ?? null;

        $this->form_validation->set_rules('address', 'Address', 'required|trim');
        $this->form_validation->set_rules('bookdemonumber', 'Book Demo Number', 'required|trim');
        $this->form_validation->set_rules('whatsapp', 'Whatsapp Number', 'required|trim');
        $this->form_validation->set_rules('facebook', 'Facebook Link', 'trim');
        $this->form_validation->set_rules('youtube', 'Youtube Link', 'trim');
        $this->form_validation->set_rules('instagram', 'Instagram Link', 'trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/setting');
            return;
        }

        // Mobile numbers: posted as mobile[] (multiple inputs via + / - rows) -> stored as JSON.
        $mobiles = $this->input->post('mobile');
        $mobiles = is_array($mobiles) ? array_values(array_filter(array_map('trim', $mobiles), 'strlen')) : [];

        // Emails: posted as email[] (multiple inputs via + / - rows) -> stored as JSON.
        $emails = $this->input->post('email');
        $emails = is_array($emails) ? array_values(array_filter(array_map('trim', $emails), 'strlen')) : [];

        if (empty($mobiles)) {
            $this->session->set_flashdata('error', 'Please add at least one mobile number.');
            redirect('admin/setting');
            return;
        }

        if (empty($emails)) {
            $this->session->set_flashdata('error', 'Please add at least one email.');
            redirect('admin/setting');
            return;
        }

        $data = [
            'facebook' => $this->input->post('facebook', TRUE),
            'youtube' => $this->input->post('youtube', TRUE),
            'instagram' => $this->input->post('instagram', TRUE),
            'address' => $this->input->post('address', TRUE),
            'mobile' => json_encode($mobiles),
            'email' => json_encode($emails),
            'maplink' => $this->input->post('maplink'), // raw iframe embed code, not xss-cleaned
            'bookdemonumber' => $this->input->post('bookdemonumber', TRUE),
            'whatsapp' => $this->input->post('whatsapp', TRUE),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // File uploads — keep the existing file if nothing new was chosen.
        $data['header_logo'] = $this->handle_upload('header_logo', $existing['header_logo'] ?? '');
        $data['footer_logo'] = $this->handle_upload('footer_logo', $existing['footer_logo'] ?? '');
        $data['favicon'] = $this->handle_upload('favicon', $existing['favicon'] ?? '');

        if (!empty($this->upload_errors)) {
            $this->session->set_flashdata('error', implode('<br>', $this->upload_errors));
            redirect('admin/setting');
            return;
        }

        if ($id) {
            $this->settings_model->update($id, $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->settings_model->insert($data);
        }

        $this->session->set_flashdata('success', 'Settings updated successfully.');
        redirect('admin/setting');
    }

    // Helper for single file uploads (logos / favicon). Returns the existing
    // path untouched when no new file was chosen for that field.
    private function handle_upload($field, $existing_value = '')
    {
        if (!empty($_FILES[$field]['name'])) {
            $config = [
                'upload_path' => './public/uploads/settings/',
                'allowed_types' => 'jpg|jpeg|png|webp|gif|svg|ico',
                'max_size' => 5120, // 5MB
                'encrypt_name' => TRUE,
            ];

            if (!is_dir('./public/uploads/settings/')) {
                mkdir('./public/uploads/settings/', 0777, TRUE);
            }

            $this->upload->initialize($config);
            if ($this->upload->do_upload($field)) {
                return 'public/uploads/settings/' . $this->upload->data('file_name');
            } else {
                $error = $this->upload->display_errors('', '');
                $this->upload_errors[] = "Field '{$field}' upload failed: " . $error;
            }
        }

        return $existing_value;
    }
}