<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Policy.php
 *
 * Single-row Policy module: privacy_policy, termandcondition,
 * refund_and_cancellationpolicy, datasecuritypolicy (all CKEditor HTML).
 */
class Policy extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('policy_model');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Shows the policy form, pre-filled with the existing single row (if any).
    public function index()
    {
        $this->data['title'] = 'Policy Settings';
        $this->data['record'] = $this->policy_model->get_policy();
        $this->render_template('admin/policy/form', $this->data);
    }

    // Saves policy content. Inserts the row on first save, updates it every time after.
    public function save()
    {
        $existing = $this->policy_model->get_policy();
        $id = $existing['id'] ?? null;

        $this->form_validation->set_rules('privacy_policy', 'Privacy Policy', 'required');
        $this->form_validation->set_rules('termandcondition', 'Terms & Conditions', 'required');
        $this->form_validation->set_rules('refund_and_cancellationpolicy', 'Refund & Cancellation Policy', 'required');
        $this->form_validation->set_rules('datasecuritypolicy', 'Data Security Policy', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/policy');
            return;
        }

        // Summernote content — not xss-cleaned via input->post(TRUE) since it's rich HTML.
        // If config->global_xss_filtering is off, consider running through a
        // dedicated HTML purifier before storing, if user input is untrusted.
        $data = [
            'privacy_policy' => $this->input->post('privacy_policy'),
            'termandcondition' => $this->input->post('termandcondition'),
            'refund_and_cancellationpolicy' => $this->input->post('refund_and_cancellationpolicy'),
            'datasecuritypolicy' => $this->input->post('datasecuritypolicy'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id) {
            $this->policy_model->update($id, $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->policy_model->insert($data);
        }

        $this->session->set_flashdata('success', 'Policy updated successfully.');
        redirect('admin/policy');
    }
}