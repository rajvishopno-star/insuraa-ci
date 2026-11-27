<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Customer_mobile_app.php
 *
 * Single-row Customer Mobile App section: multiple images (gallery),
 * title, subtitle, description (rich text / Summernote), App Store link,
 * Play Store link.
 */
class Customer_mobile_app extends Admin_Controller
{
    private $upload_errors = [];

    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('customer_mobile_app_model');
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Shows the form, pre-filled with the existing single row (if any).
    public function index()
    {
        $this->data['title'] = 'Customer Mobile App';
        $this->data['record'] = $this->customer_mobile_app_model->get_record();
        $this->render_template('admin/customer_mobile_app/form', $this->data);
    }

    // Saves the section. Inserts on first save, updates every time after.
    public function save()
    {
        $existing = $this->customer_mobile_app_model->get_record();
        $id = $existing['id'] ?? null;

        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('subtitle', 'Subtitle', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('appstore', 'App Store Link', 'required|trim');
        $this->form_validation->set_rules('playstore', 'Play Store Link', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/customer-mobile-app');
            return;
        }

        // Start from existing images, drop any the admin checked for removal.
        $existing_images = [];
        if (!empty($existing['images'])) {
            $decoded = json_decode($existing['images'], true);
            if (is_array($decoded))
                $existing_images = $decoded;
        }

        $remove_images = $this->input->post('remove_images');
        if (is_array($remove_images) && !empty($remove_images)) {
            $existing_images = array_values(array_diff($existing_images, $remove_images));
        }

        // Append any newly uploaded images to what's left.
        $all_images = $this->handle_multiple_upload('images', $existing_images);

        if (!empty($this->upload_errors)) {
            $this->session->set_flashdata('error', implode('<br>', $this->upload_errors));
            redirect('admin/customer-mobile-app');
            return;
        }

        if (empty($all_images)) {
            $this->session->set_flashdata('error', 'Please add at least one image.');
            redirect('admin/customer-mobile-app');
            return;
        }

        $data = [
            'images' => json_encode($all_images),
            'title' => $this->input->post('title', TRUE),
            'subtitle' => $this->input->post('subtitle', TRUE),
            'description' => $this->input->post('description'), // raw HTML from Summernote, not xss-cleaned
            'appstore' => $this->input->post('appstore', TRUE),
            'playstore' => $this->input->post('playstore', TRUE),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id) {
            $this->customer_mobile_app_model->update($id, $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->customer_mobile_app_model->insert($data);
        }

        $this->session->set_flashdata('success', 'Customer mobile app section updated successfully.');
        redirect('admin/customer-mobile-app');
    }

    // Handles a <input type="file" name="images[]" multiple> field.
    // Uploads every selected file and returns existing images + newly
    // uploaded ones merged into a single flat array of paths.
    private function handle_multiple_upload($field, $existing_images = [])
    {
        $uploaded = [];

        if (!empty($_FILES[$field]['name'][0])) {
            $config = [
                'upload_path' => './public/uploads/customer_app/',
                'allowed_types' => 'jpg|jpeg|png|webp|gif|svg',
                'max_size' => 10240, // 10MB per file
                'encrypt_name' => TRUE,
            ];

            if (!is_dir('./public/uploads/customer_app/')) {
                mkdir('./public/uploads/customer_app/', 0777, TRUE);
            }

            $file_count = count($_FILES[$field]['name']);

            for ($i = 0; $i < $file_count; $i++) {
                if (empty($_FILES[$field]['name'][$i]))
                    continue;

                // CI's upload library only reads from $_FILES[<field>], so we
                // temporarily stage each file under a single-file key.
                $_FILES['dr_single_upload']['name'] = $_FILES[$field]['name'][$i];
                $_FILES['dr_single_upload']['type'] = $_FILES[$field]['type'][$i];
                $_FILES['dr_single_upload']['tmp_name'] = $_FILES[$field]['tmp_name'][$i];
                $_FILES['dr_single_upload']['error'] = $_FILES[$field]['error'][$i];
                $_FILES['dr_single_upload']['size'] = $_FILES[$field]['size'][$i];

                $this->upload->initialize($config);
                if ($this->upload->do_upload('dr_single_upload')) {
                    $uploaded[] = 'public/uploads/customer_app/' . $this->upload->data('file_name');
                } else {
                    $error = $this->upload->display_errors('', '');
                    $this->upload_errors[] = "Image #" . ($i + 1) . " upload failed: " . $error;
                }
            }
        }

        return array_merge($existing_images, $uploaded);
    }
}