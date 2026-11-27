<?php 

class Agent extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->not_logged_in();
		$this->data['page_title'] = 'Insuraa Agent Dashboard';
		
		$this->load->model('model_users');
		$this->load->model('model_groups');
	}
	
	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login', 'refresh');
	}
	
	public function card()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
		    $id = $this->session->userdata('id');
		    $data['card'] = $this->db->select('*')->where('id',@$id)->where('is_active',1)->get('tbl_admin')->row_array();
	        $this->agent_template('agent/card', $data);
		}
	}
	
	// business card
    public function edit_myvcard()
	{
		$up['url'] = url_title(@$_POST['vname'], 'dash', true);
		$up['vname'] = @$_POST['vname'];
		$up['vemail'] = @$_POST['vemail'];
		$up['vnumber'] = @$_POST['vnumber'];
		$up['vnumber2'] = @$_POST['vnumber2'];
		$up['vdetail'] = @$_POST['vdetail'];
		$up['wp'] = @$_POST['wp'];
		$up['fb'] = @$_POST['fb'];
		$up['insta'] = @$_POST['insta'];
		$up['tw'] = @$_POST['tw'];
		$up['pi'] = @$_POST['pi'];
		$up['yo'] = @$_POST['yo'];
		$up['pi'] = @$_POST['pi'];
		$up['li'] = @$_POST['li'];
		$up['pii'] = @$_POST['pii'];
		$up['gst'] = @$_POST['gst'];

		$up['vaddress'] = @$_POST['vaddress'];
		$up['vaddress2'] = @$_POST['vaddress2'];
		$up['gmaplink'] = @$_POST['gmaplink'];
		$up['gmaplink2'] = @$_POST['gmaplink2'];
		
		$up['google_map'] = @$_POST['google_map'];
		$up['buy_now'] = (@$_POST['inform'] == 1)?1:0;
		$up['vdate'] = @$_POST['vdate'];
		$up['download_link'] = @$_POST['download_link'];
		$up['view_card'] = @$_POST['view_card'];
      
		if(@$_FILES['vprofile']['size'] > 0){
			$img = $this->file_upload($_FILES['vprofile'], 'vprofile');
	       	$up['vprofile'] = $img;
	       	unlink('upload/'.@$this->input->post('rhd_pro'));
	    }elseif(empty(@$this->input->post('hd_pro'))){
	        unlink('upload/'.@$this->input->post('rhd_pro'));
	        $up['vprofile'] = '';
	    }
	    
	    if(@$_FILES['logo_type']['size'] > 0){
			$img = $this->file_upload($_FILES['logo_type'], 'logo_type');
	       	$up['logo_type'] = $img;
	       	unlink('upload/'.@$this->input->post('rhd_pro'));
	    }elseif(empty(@$this->input->post('hd_pro'))){
	        unlink('upload/'.@$this->input->post('rhd_pro'));
	        $up['logo_type'] = '';
	    }

	    $up['font'] = '';
	    $up['color'] = @$_POST['color'];
	    
	    //
        // 	$up2['email_type'] = @$_POST['email_type'];
        // 	$up2['number1_type'] = @$_POST['number1_type'];
        // 	$up2['number2_type'] = @$_POST['number2_type'];
        // 	$up2['wp_type'] = @$_POST['wp_type'];
        // 	$up2['address_type'] = @$_POST['address_type'];
        // 	$up2['date_type'] = @$_POST['date_type'];
		
		if(@$_POST['email_type2']){
		    $up2['email_type'] = @$_POST['email_type2'];
		}else{
		    $up2['email_type'] = @$_POST['email_type'];
		}
		
		if(@$_POST['number1_type2']){
		    $up2['number1_type'] = @$_POST['number1_type2'];
		}else{
		    $up2['number1_type'] = @$_POST['number1_type'];
		}
		
		if(@$_POST['number2_type2']){
		    $up2['number2_type'] = @$_POST['number2_type2'];
		}else{
		    $up2['number2_type'] = @$_POST['number2_type'];
		}
		
		if(@$_POST['wp_type2']){
		    $up2['wp_type'] = @$_POST['wp_type2'];
		}else{
		    $up2['wp_type'] = @$_POST['wp_type'];
		}
		
		if(@$_POST['address_type2']){
		    $up2['address_type'] = @$_POST['address_type2'];
		}else{
		    $up2['address_type'] = @$_POST['address_type'];
		}
		
		if(@$_POST['address_typee2']){
		    $up2['address_typee'] = @$_POST['address_typee2'];
		}else{
		    $up2['address_typee'] = @$_POST['address_typee'];
		}
		
		if(@$_POST['date_type2']){
		    $up2['date_type'] = @$_POST['date_type2'];
		}else{
		    $up2['date_type'] = @$_POST['date_type'];
		}
		
		$up2['extra_op'] = @$_POST['extra_op'];
		$up2['extra_type'] = @$_POST['extra_type'];
		$up2['extra_text'] = @$_POST['extra_text'];
		$up2['extra_link'] = @$_POST['extra_link'];
		
		if(@$_POST['dlink_type2']){
		    $up2['dlink_type'] = @$_POST['dlink_type2'];
		}else{
		    $up2['dlink_type'] = @$_POST['dlink_type'];
		}

		$ckt = $this->db->select("*")->where("uid",@$this->session->userdata('dcard_id'))->get("tbl_types")->row_array();
		if(@$ckt){
    		$this->db->where('uid', @$this->session->userdata('dcard_id'));
    		$this->db->update('tbl_types',$up2);
		}else{
		    $up2['uid'] = @$this->session->userdata('dcard_id');
    		$this->db->insert('tbl_types',$up2);
		}
		
		//
	    $up3['msg'] = @$_POST['wp_msg'];
		$ck3 = $this->db->select("*")->where("cid",@$this->session->userdata('dcard_id'))->get("tbl_wpmsg")->row_array();
		if(@$ck3){
    		$this->db->where('cid', @$this->session->userdata('dcard_id'));
    		$this->db->update('tbl_wpmsg',$up3);
		}else{
		    $up3['cid'] = @$this->session->userdata('dcard_id');
    		$this->db->insert('tbl_wpmsg',$up3);
		}
		
		//
	    $up4['proser'] = json_encode(@$_POST['proser']);
		$ck4 = $this->db->select("*")->where("cid",@$this->session->userdata('dcard_id'))->get("tbl_proser")->row_array();
		if(@$ck4){
    		$this->db->where('cid', @$this->session->userdata('dcard_id'));
    		$this->db->update('tbl_proser',$up4);
		}else{
		    $up4['cid'] = @$this->session->userdata('dcard_id');
    		$this->db->insert('tbl_proser',$up4);
		}

     	$this->db->where('id', @$this->session->userdata('dcard_id'));
		$this->db->update('tbl_admin',$up);

		$this->session->set_flashdata('success_edit_vcard', 'success');
		redirect(base_url('agent/card'), 'refresh');
		
	}
	
	private function file_upload($file,$filename)
	{
        $config['upload_path'] = './upload/agent/';  
        $config['allowed_types'] = '*';
        $config['max_size'] = 2000;
        $new_name = rand(100000,1000000000000000).'.'.pathinfo($file['name'], PATHINFO_EXTENSION);
        $config['file_name'] = $new_name;
        $this->load->library('upload', $config);
        if(!$this->upload->do_upload($filename))  
        {  
            echo $this->upload->display_errors();  
        }  
        else  
        {  
            $data = $this->upload->data();
            return $data['file_name'];
        }   	
	}
	
	function to_unicode($text) {
        $str = preg_replace_callback(
            "%(?:\xF0[\x90-\xBF][\x80-\xBF]{2} | [\xF1-\xF3][\x80-\xBF]{3} | \xF4[\x80-\x8F][\x80-\xBF]{2})%xs",
            function($emoji){
                $emojiStr = mb_convert_encoding($emoji[0], 'UTF-32', 'UTF-8');
                return strtoupper(preg_replace("/^[0]+/","U+",bin2hex($emojiStr)));
            },
            $text
        );
        return $str;
    }
	
	public function edit_theme()
	{
	    if(@$_POST['theme'] == 1){
	        $theme = 'card1';
	    }elseif(@$_POST['theme'] == 2){
	        $theme = 'card2'; 
	    }
	    $up['theme'] = $theme;
     	$this->db->where('id', @$this->session->userdata('dcard_id'));
		$this->db->update('tbl_admin',$up);
		echo "success";
	}
	
	public function edit_color()
	{
	    $up['color'] = $_POST['color'];
     	$this->db->where('id', @$this->session->userdata('dcard_id'));
		$this->db->update('tbl_admin',$up);
		echo "success";
	}
	
	public function plans()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/plans', $this->data);
		}
	}
	
	public function referral()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/referral', $this->data);
		}
	}
	
	public function enquiry()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/enquiry', $this->data);
		}
	}
	
	public function analytics()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/analytics', $this->data);
		}
	}
	
	public function directory()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/directory', $this->data);
		}
	}
	
	public function searchagent() {
        $search = $this->input->get('search', true);
        
        $data['searchdata'] = $this->db->select("id, url, vname, vprofile, vnumber, vdetail")
                        ->or_like("vname", $search)
                        ->or_like("vnumber", $search)
                        ->or_like("vaddress", $search)
                        ->get("tbl_admin")
                        ->result_array();
                        
        $this->load->view('agent/agent_search_results', $data);
    }
	
	public function downloads()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/downloads', $this->data);
		}
	}
	
	public function searchdownloads() {
        $search = $this->input->get('search', true);
        $data['searchdata'] = $this->db->select("*")
                            ->or_like("file_name",$search)
                            ->or_like("description",$search)
                            ->get("free_downloads")
                            ->result_array();
                        
        $this->load->view('agent/downloads_search_results', $data);
    }
	
	public function customer()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/customer', $this->data);
		}
	}
	
	public function add_customer()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
		    
		    if(@$_POST){

		        $data = array(
                    'agent_id'    => $this->session->userdata('dcard_id'),
                    'name'        => $this->input->post('name'),
                    'number'      => $this->input->post('number'),
                    'email'       => $this->input->post('email'),
                    'password'    => $this->input->post('password'),
                    'birthday'    => $this->input->post('birthday'),
                    'anniversary' => $this->input->post('anniversary'),
                    'status'      => 1,
                    'date'        => date('Y-m-d')
                );
                if($_POST['edit_id']){
                    $this->db->where('id', $_POST['edit_id']);
                    $this->db->where('agent_id', $_SESSION['dcard_id']);
                    $this->db->update('agent_customers', $data);
                }else{
                    $this->db->insert('agent_customers', $data);
                }
        
                if ($this->db->affected_rows() > 0) {
                    if($_POST['edit_id']){
                        $this->session->set_flashdata('success', 'Customer detail update successfully!');
                    }else{
                        $this->session->set_flashdata('success', 'Customer detail added successfully!');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Failed to add customer. Try again.');
                }
        
                // Redirect back to form
                redirect('agent/customer');
        
		    }
		    
	        $this->agent_template('agent/add_customer', $this->data);
		}
	}
	
	public function delete_customer()
	{		
		$id = $this->input->post('id');
		$response = array();
		if($id) {
		
			$this->db->where('agent_id', $_SESSION['dcard_id']);
			$this->db->where('id', $id);
			$this->db->delete('agent_customers');
			
			$response['success'] = true;
			$response['messages'] = "Successfully removed";	
		}else {
			$response['success'] = false;
			$response['messages'] = "Refersh the page again!!";
		}

		echo json_encode($response);
	}

	
	public function edit_customer($id='')
	{
	    if (is_numeric($id)) {
	        $ck = $this->db->select("*")->where("id",$id)->where("agent_id",$_SESSION['dcard_id'])->get("agent_customers")->row_array();
	        if($ck){
	            $this->data['customer'] = $ck;
    	        $this->agent_template('agent/add_customer', $this->data);
    	    }else{
    	        $this->data['error'] = "The details are incorrect. Please send the correct details.";
    	        $this->agent_template('agent/error_page', $this->data);
    	    }
	    }else{
            $this->data['error'] = "We are unable to find the data. It seems there is an error in the details provided.";
            $this->agent_template('agent/error_page', $this->data);
        }
	}
	
	public function add_documents($id='')
	{
	    if (is_numeric($id)) {
	        $ck = $this->db->select("*")->where("id",$id)->where("agent_id",$_SESSION['dcard_id'])->get("agent_customers")->row_array();
	        if($ck){
	            $this->data['customer'] = $ck;
    	        $this->agent_template('agent/add_documents', $this->data);
    	    }else{
    	        $this->data['error'] = "The details are incorrect. Please send the correct details.";
    	        $this->agent_template('agent/error_page', $this->data);
    	    }
	    }else{
            $this->data['error'] = "We are unable to find the data. It seems there is an error in the details provided.";
            $this->agent_template('agent/error_page', $this->data);
        }
	}
	
	public function add_customer_document() {
	    
        $this->load->library('upload');

        $agent_id = $_SESSION['dcard_id'];
        $customer_id = $this->input->post('customer_id');
        $name = $this->input->post('name');
        $upload_type = $this->input->post('upload_type');
        $link = ($upload_type == 1) ? $this->input->post('link') : '';
        $password = $this->input->post('password');
        $date = date('Y-m-d');

        // Define upload folder path
        $upload_path = "upload/securedata/$agent_id/$customer_id/";
       
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $file_name = '';
        if ($upload_type == 2 && !empty($_FILES['file']['name'])) {
            
            $random_number = random_int(1000000000, 9999999999); 
            $file_extension = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $new_file_name = $random_number . '.' . $file_extension;
            
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = $new_file_name;

            $this->upload->initialize($config);
            if ($this->upload->do_upload('file')) {
                $file_data = $this->upload->data();
                $file_name = $file_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('agent/add_customer_document');
            }
        }

        // Save document details in database
        $indata = [
            'customer_id' => $customer_id,
            'agent_id' => $agent_id,
            'name' => $name,
            'upload_type' => $upload_type,
            'link' => ($upload_type == 1) ? $link : $upload_path . $file_name,
            'password' => $password,
            'date' => $date
        ];

        $this->db->insert("customer_document",$indata);
        $this->session->set_flashdata('success', 'Document uploaded successfully.');
        redirect('agent/add_documents/'.$customer_id);
    }
    
    public function get_document() {
        $id = $this->input->post('id');
        if (!is_numeric($id)) {
            echo json_encode(['status' => false]);
            return;
        }

        $document = $this->get_document_by_id($id);
    
        if (!empty($document)) {
            if ($document['upload_type'] == 2) {
                $document['encrypted_id'] = base64_encode($document['id']);
                $document['extension'] = pathinfo($document['link'], PATHINFO_EXTENSION);
            }
            echo json_encode(['status' => true, 'data' => $document]);
        } else {
            echo json_encode(['status' => false]);
        }
    }
    
    public function view_file($encrypted_id) {
        $id = base64_decode($encrypted_id);
        $document = $this->get_document_by_id($id);
    
        if ($document && $document['upload_type'] == 2) {
            $file_path = FCPATH . $document['link'];
            if (file_exists($file_path)) {
                header("Content-Type: " . mime_content_type($file_path));
                readfile($file_path);
                exit;
            }
        }
        show_404();
    }
    
    public function get_document_by_id($id) {
        $this->db->where('agent_id', $_SESSION['dcard_id']);
        $this->db->where('id', $id);
        return $this->db->get('customer_document')->row_array();
    }
    
    public function website()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
		    $ck = $this->db->select("*")->where("id",$_SESSION['dcard_id'])->get("tbl_admin")->row_array();
		    //if($ck['website'] == 1){
		    //   $this->agent_template('agent/website_done', $this->data);
		    //}else{
		        $this->agent_template('agent/website', $this->data);
		    //}
		}
	}
	
	public function links()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/links', $this->data);
		}
	}
	
	public function videos()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/videos', $this->data);
		}
	}
	
	public function filemanager()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/filemanager', $this->data);
		}
	}
	
	public function insuraa()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/insuraa', $this->data);
		}
	}
	
	public function jobs()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/jobs', $this->data);
		}
	}
	
	public function qanda()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
	        $this->agent_template('agent/qanda', $this->data);
		}
	}

	public function contact()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
		    $this->data['messages'] = $this->getChatMessages(1, 1);
	        $this->agent_template('agent/contact', $this->data);
		}
	}
	
	public function sendMessage() {
        $this->load->model('ChatModel');
        $message = $this->input->post('message');
        $sender = $this->input->post('sender'); // 'agent' or 'insuraa'

        $data = [
            'agent_id' => 1,
            'insuraa_id' => 1,
            'message' => $message,
            'sender_type' => $sender
        ];

        $this->insertMessage($data);
        redirect('chat');
    }
    
    public function getChatMessages($agent_id, $insuraa_id) {
        $this->db->where('agent_id', $agent_id);
        $this->db->where('insuraa_id', $insuraa_id);
        $this->db->order_by('created_at', 'ASC');
        return $this->db->get('chat_messages')->result();
    }

    public function insertMessage($data) {
        return $this->db->insert('chat_messages', $data);
    }
	
	public function searchlinks() {
        $search = $this->input->get('search', true);
        $data['searchdata'] = $this->db->select("*")
                    ->or_like("title",$search)
                    ->or_like("description",$search)
                    ->get("useful_links")
                    ->result_array();
                        
        $this->load->view('agent/links_search_results', $data);
    }
	
	public function copylink()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
		    $id = $this->session->userdata('id');
		    $data['card'] = $this->db->select('*')->where('id',@$id)->where('is_active',1)->get('tbl_admin')->row_array();
	        $this->agent_template('agent/copylink', $data);
		}
	}

	public function download()
	{ 
	    $this->load->helper('download');
	    $img = $_GET['img'].'&cht='.$_GET['cht'].'&chl='.$_GET['chl'].'&choe='.$_GET['choe'];
        $data = file_get_contents($img);
        $name = 'qrcode.jpg';
        force_download($name, $data);
	}
	
	public function get_views_data() {
        $query = $this->db->select("DATE(date) as date, COUNT(*) as total")
                          ->from("card_hit")
                          ->group_by("DATE(date)")
                          ->order_by("DATE(date)", "ASC")
                          ->get();
        echo json_encode($query->result());
    }

    public function get_city_data() {
        $query = $this->db->select("location, COUNT(*) as total")
                          ->from("card_hit")
                          ->group_by("location")
                          ->get();
        echo json_encode($query->result());
    }

    public function get_device_data() {
        $query = $this->db->select("device, COUNT(*) as total")
                          ->from("card_hit")
                          ->group_by("device")
                          ->get();
        echo json_encode($query->result());
    }

    public function get_browser_data() {
        $query = $this->db->select("browser, COUNT(*) as total")
                          ->from("card_hit")
                          ->group_by("browser")
                          ->get();
        echo json_encode($query->result());
    }
    
    public function get_analytics_data() {
        $query = $this->db->select("date, COUNT(*) as total_hits")
                          ->from("card_hit")
                          ->where("date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")
                          ->group_by("date")
                          ->order_by("date", "ASC")
                          ->get();
                          
        echo json_encode($query->result());
    }
    
    public function remove_enquiry()
	{		
		$id = $this->input->post('id');
		$response = array();
		if($id) {
		
			$this->db->where('cid', $_SESSION['id']);
			$this->db->where('id', $id);
			$this->db->delete('tbl_enquiry');
			
			$response['success'] = true;
			$response['messages'] = "Successfully removed";	
		}else {
			$response['success'] = false;
			$response['messages'] = "Refersh the page again!!";
		}

		echo json_encode($response);
	}
    
    public function profile()
	{
		$username = $this->session->userdata('username');
		if($username == 'agent'){
			$user_id = $this->session->userdata('id');
			$user_data = $this->model_users->getUserData($user_id);
			$this->data['user_data'] = $user_data;

	        $this->agent_template('agent/profile', $this->data);
		}
	}
	
	public function edit($id = null)
	{
		if(!in_array('updateUser', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		if($id) {

			$this->form_validation->set_rules('fname', 'First name', 'trim|required');


			if ($this->form_validation->run() == TRUE) {
	            // true case
		        if($this->input->post('password') == '') {
		        	$data = array(
		        		'firstname' => $this->input->post('fname'),
		        		'lastname' => $this->input->post('lname'),
		        		'phone' => $this->input->post('phone'),
		        	);

		        	$update = $this->model_users->edit($data, $id);
		        	if($update == true) {
		        		$this->session->set_flashdata('success', 'Successfully updated');
		        		redirect('users/', 'refresh');
		        	}else {
		        		$this->session->set_flashdata('errors', 'Error occurred!!');
		        		redirect('users/edit/'.$id, 'refresh');
		        	}
		        	
		        }else {
		            
		        	$this->form_validation->set_rules('password', 'Password', 'trim|required');
					$this->form_validation->set_rules('cpassword', 'Confirm password', 'trim|required|matches[password]');

					if($this->form_validation->run() == TRUE) {

						$password = $this->mdl_common->ept($this->input->post('password'));

						$data = array(
			        		'password' => $password,
			        		'email' => $this->input->post('email'),
			        		'firstname' => $this->input->post('fname'),
			        		'lastname' => $this->input->post('lname'),
			        		'phone' => $this->input->post('phone'),
			        	);

			        	$update = $this->model_users->edit($data, $id, $this->input->post('groups'));
			        	if($update == true) {
			        		$this->session->set_flashdata('success', 'Successfully updated');
			        		redirect('users/', 'refresh');
			        	}
			        	else {
			        		$this->session->set_flashdata('errors', 'Error occurred!!');
			        		redirect('users/edit/'.$id, 'refresh');
			        	}
					}
			        else {
			            // false case
			        	$user_data = $this->model_users->getUserData($id);

			        	$this->data['user_data'] = $user_data;
						$this->render_template('users/edit', $this->data);	
			        }	

		        }
	        }
	        else {
	            // false case
	        	$user_data = $this->model_users->getUserData($id);
	        	// pr($user_data);die;

	        	$this->data['user_data'] = $user_data;
				$this->render_template('users/edit', $this->data);
	        }	
		}	
	}
	
}