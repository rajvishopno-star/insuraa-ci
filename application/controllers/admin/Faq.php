<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Faq.php
 */
class Faq extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('faq_model');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Single combined page: listing + add/edit modal form
    public function index()
    {
        $this->data['title'] = 'FAQs';
        $this->data['faqs'] = $this->faq_model->get_all();
        $this->data['record'] = null; // Add mode
        $this->render_template('admin/faq/index', $this->data);
    }
    public function edit($id)
    {
        $record = $this->faq_model->get_by_id($id);
        if (!$record) {
            show_404();
        }
        $this->data['title'] = 'Edit FAQ';
        $this->data['faqs'] = $this->faq_model->get_all();
        $this->data['record'] = $record; // Edit mode
        $this->render_template('admin/faq/index', $this->data);
    }

    // Save FAQ data (handles both Insert and Update)
    public function save()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('question', 'Question', 'required|trim');
        $this->form_validation->set_rules('answer', 'Answer', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('admin/faq');
            return;
        }

        $data = [
            'question' => $this->input->post('question', TRUE),
            'answer' => $this->input->post('answer', TRUE),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id) {
            $this->faq_model->update($id, $data);
            $this->session->set_flashdata('success', 'FAQ updated successfully.');
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->faq_model->insert($data);
            $this->session->set_flashdata('success', 'FAQ created successfully.');
        }

        redirect('admin/faq');
    }

    public function delete($id)
    {
        $this->faq_model->delete($id);
        $this->session->set_flashdata('success', 'FAQ deleted.');
        redirect('admin/faq');
    }

    // AJAX: Get single FAQ data to populate edit modal
    public function get($id)
    {
        $record = $this->faq_model->get_by_id($id);
        echo json_encode($record ?: []);
    }
}