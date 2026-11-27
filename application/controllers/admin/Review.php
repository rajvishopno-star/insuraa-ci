<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Review.php
 */
class Review extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('review_model');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Listing of all reviews
    public function index()
    {
        $this->data['title'] = 'Reviews';
        $this->data['reviews'] = $this->review_model->get_all();
        $this->render_template('admin/review/list', $this->data);
    }

    // Load form for creating a new review
    public function create()
    {
        $this->data['title'] = 'Add Review';
        $this->data['record'] = null;
        $this->render_template('admin/review/form', $this->data);
    }

    // Load form for editing an existing review
    public function edit($id)
    {
        $record = $this->review_model->get_by_id($id);
        if (!$record) {
            show_404();
        }
        $this->data['title'] = 'Edit Review';
        $this->data['record'] = $record;
        $this->render_template('admin/review/form', $this->data);
    }

    // Save review data (handles both Insert and Update)
    public function save()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('city', 'City', 'required|trim');
        $this->form_validation->set_rules('rating', 'Rating', 'required|trim|integer|greater_than[0]|less_than[6]');
        $this->form_validation->set_rules('review', 'Review', 'required|trim');
        $this->form_validation->set_rules('review_date', 'Date', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($id ? 'admin/review/edit/' . $id : 'admin/review/create');
            return;
        }

        $data = [
            'name' => $this->input->post('name', TRUE),
            'city' => $this->input->post('city', TRUE),
            'rating' => (int) $this->input->post('rating', TRUE),
            'review' => $this->input->post('review', TRUE),
            'review_date' => $this->input->post('review_date', TRUE),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id) {
            $this->review_model->update($id, $data);
            $this->session->set_flashdata('success', 'Review updated successfully.');
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->review_model->insert($data);
            $this->session->set_flashdata('success', 'Review created successfully.');
        }

        redirect('admin/review');
    }

    public function delete($id)
    {
        $this->review_model->delete($id);
        $this->session->set_flashdata('success', 'Review deleted.');
        redirect('admin/review');
    }
}