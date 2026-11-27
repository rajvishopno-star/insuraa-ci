<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/controllers/admin/Video_loop.php
 * Admin Controller for Managing Video Loop (Instagram Reels)
 */
class Video_loop extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('video_loop_model');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'form']);
    }

    // Listing of all reels
    public function index()
    {
        $this->data['title'] = 'Manage Video Loop (Reels)';
        $this->data['videos'] = $this->video_loop_model->get_all();
        $this->render_template('admin/video_loop/list', $this->data);
    }

    // Load form for creating a new reel
    public function create()
    {
        $this->data['title'] = 'Add New Video Reel';
        $this->data['record'] = null;
        $this->render_template('admin/video_loop/form', $this->data);
    }

    // Load form for editing an existing reel
    public function edit($id)
    {
        $record = $this->video_loop_model->get_by_id($id);
        if (!$record) {
            $this->session->set_flashdata('error', 'Reel record not found.');
            redirect('admin/video-loop');
            return;
        }

        $this->data['title'] = 'Edit Video Reel';
        $this->data['record'] = $record;
        $this->render_template('admin/video_loop/form', $this->data);
    }

    // Save reel data (handles both Insert and Update)
    public function save()
    {
        $id = $this->input->post('id');

        $this->form_validation->set_rules('instagram_url', 'Instagram URL', 'required|trim|valid_url');
        $this->form_validation->set_rules('title', 'Title / Note', 'trim');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');
        $this->form_validation->set_rules('status', 'Status', 'trim|in_list[0,1]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($id ? 'admin/video-loop/edit/' . $id : 'admin/video-loop/create');
            return;
        }

        $rawUrl = trim($this->input->post('instagram_url', TRUE));

        $data = [
            'instagram_url' => $rawUrl,
            'title'         => $this->input->post('title', TRUE) ?: 'Instagram Reel',
            'sort_order'    => (int) ($this->input->post('sort_order', TRUE) ?: 0),
            'status'        => $this->input->post('status') !== null ? (int) $this->input->post('status', TRUE) : 1,
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        if ($id) {
            $this->video_loop_model->update($id, $data);
            $this->session->set_flashdata('success', 'Instagram Reel updated successfully.');
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->video_loop_model->insert($data);
            $this->session->set_flashdata('success', 'New Instagram Reel added successfully.');
        }

        redirect('admin/video-loop');
    }

    // Delete a reel
    public function delete($id)
    {
        $record = $this->video_loop_model->get_by_id($id);
        if ($record) {
            $this->video_loop_model->delete($id);
            $this->session->set_flashdata('success', 'Video reel deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Reel not found.');
        }

        redirect('admin/video-loop');
    }
}
