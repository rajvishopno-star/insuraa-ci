<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends Admin_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->not_logged_in();
		$this->data['page_title'] = 'Blog Management';
	}

	public function index()
	{
		$this->data['blogs'] = $this->db->select('*')->order_by('id', 'desc')->get('blogs')->result_array();
		$this->render_template('admin/blog/index', $this->data);
	}

	public function create()
	{
		// Only run validation / upload logic on an actual form submission.
		// This is what was causing the upload error to appear on a plain page load.
		if ($this->input->post()) {

			$this->load->library('form_validation');

			$this->form_validation->set_rules('title', 'Title', 'required');
			$this->form_validation->set_rules('category', 'Category', 'required');
			$this->form_validation->set_rules('excerpt', 'Excerpt', 'required');
			$this->form_validation->set_rules('content', 'Content', 'required');

			if ($this->form_validation->run() == FALSE) {
				// Redirect back instead of re-rendering on the same POST request.
				// This is what stops the message / action from repeating on refresh (PRG pattern).
				$this->session->set_flashdata('form_errors', validation_errors());
				$this->session->set_flashdata('old_input', $this->input->post());
				redirect('admin/blog/create');
			}

			// Handle file upload
			$image_path = 'assets/website/imgs/blog/blog-1.png'; // default fallback

			if (!empty($_FILES['image']['name'])) {
				$config['upload_path'] = './upload/blog/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['max_size'] = 2048; // 2MB
				$config['encrypt_name'] = TRUE;

				// Ensure directory exists
				if (!is_dir('./upload/blog/')) {
					mkdir('./upload/blog/', 0777, TRUE);
				}

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$this->session->set_flashdata('error', $this->upload->display_errors());
					$this->session->set_flashdata('old_input', $this->input->post());
					redirect('admin/blog/create');
				}

				$upload_data = $this->upload->data();
				$image_path = 'upload/blog/' . $upload_data['file_name'];
			}

			// Generate slug
			$slug = url_title($this->input->post('title'), 'dash', TRUE);
			// Check if slug is unique
			$check_slug = $this->db->get_where('blogs', ['slug' => $slug])->row_array();
			if ($check_slug) {
				$slug = $slug . '-' . time();
			}

			$data = [
				'title' => $this->input->post('title'),
				'slug' => $slug,
				'category' => $this->input->post('category'),
				'image' => $image_path,
				'date' => date('M d, Y'),
				'year' => date('Y'),
				'author' => $this->input->post('author') ? $this->input->post('author') : 'Insuraa Team',
				'excerpt' => $this->input->post('excerpt'),
				'content' => $this->input->post('content')
			];

			$insert = $this->db->insert('blogs', $data);

			if ($insert) {
				$this->session->set_flashdata('success', 'Blog post created successfully.');
				redirect('admin/blog');
			} else {
				$this->session->set_flashdata('error', 'Database error. Failed to save blog post.');
				$this->session->set_flashdata('old_input', $this->input->post());
				redirect('admin/blog/create');
			}
		}

		// GET request: plain form load, pre-filled from flashdata if we just bounced back from a failed submit
		$this->data['form_errors'] = $this->session->flashdata('form_errors');
		$this->data['old_input'] = $this->session->flashdata('old_input');

		$this->render_template('admin/blog/create', $this->data);
	}

	public function edit($id = null)
	{
		if (!$id) {
			redirect('admin/blog');
		}

		$blog = $this->db->get_where('blogs', ['id' => $id])->row_array();
		if (!$blog) {
			show_404();
		}

		$this->data['blog'] = $blog;

		if ($this->input->post()) {

			$this->load->library('form_validation');

			$this->form_validation->set_rules('title', 'Title', 'required');
			$this->form_validation->set_rules('category', 'Category', 'required');
			$this->form_validation->set_rules('excerpt', 'Excerpt', 'required');
			$this->form_validation->set_rules('content', 'Content', 'required');

			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('form_errors', validation_errors());
				$this->session->set_flashdata('old_input', $this->input->post());
				redirect('admin/blog/edit/' . $id);
			}

			$image_path = $blog['image'];

			if (!empty($_FILES['image']['name'])) {
				$config['upload_path'] = './upload/blog/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['max_size'] = 2048;
				$config['encrypt_name'] = TRUE;

				if (!is_dir('./upload/blog/')) {
					mkdir('./upload/blog/', 0777, TRUE);
				}

				$this->load->library('upload', $config);

				if (!$this->upload->do_upload('image')) {
					$this->session->set_flashdata('error', $this->upload->display_errors());
					$this->session->set_flashdata('old_input', $this->input->post());
					redirect('admin/blog/edit/' . $id);
				}

				$upload_data = $this->upload->data();
				$image_path = 'upload/blog/' . $upload_data['file_name'];
			}

			// Generate slug only if title changes
			$slug = $blog['slug'];
			if ($this->input->post('title') != $blog['title']) {
				$slug = url_title($this->input->post('title'), 'dash', TRUE);
				$check_slug = $this->db->get_where('blogs', ['slug' => $slug, 'id !=' => $id])->row_array();
				if ($check_slug) {
					$slug = $slug . '-' . time();
				}
			}

			$data = [
				'title' => $this->input->post('title'),
				'slug' => $slug,
				'category' => $this->input->post('category'),
				'image' => $image_path,
				'author' => $this->input->post('author') ? $this->input->post('author') : 'Insuraa Team',
				'excerpt' => $this->input->post('excerpt'),
				'content' => $this->input->post('content')
			];

			$this->db->where('id', $id);
			$update = $this->db->update('blogs', $data);

			if ($update) {
				$this->session->set_flashdata('success', 'Blog post updated successfully.');
				redirect('admin/blog');
			} else {
				$this->session->set_flashdata('error', 'Database error. Failed to update blog post.');
				$this->session->set_flashdata('old_input', $this->input->post());
				redirect('admin/blog/edit/' . $id);
			}
		}

		// GET request: plain form load, pre-filled from flashdata if we just bounced back from a failed submit
		$this->data['form_errors'] = $this->session->flashdata('form_errors');
		$this->data['old_input'] = $this->session->flashdata('old_input');

		$this->render_template('admin/blog/edit', $this->data);
	}

	public function delete($id = null)
	{
		if (!$id) {
			redirect('admin/blog');
		}

		$this->db->where('id', $id);
		$delete = $this->db->delete('blogs');

		if ($delete) {
			$this->session->set_flashdata('success', 'Blog post deleted successfully.');
		} else {
			$this->session->set_flashdata('error', 'Failed to delete blog post.');
		}

		redirect('admin/blog');
	}
}