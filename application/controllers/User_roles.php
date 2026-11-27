<?php 

class User_roles extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();
		
		$this->data['page_title'] = 'Users';		
		$this->load->model('model_users');
		$this->load->model('model_groups');
	}
	
	public function employee()
	{		
		$this->render_template('user_roles/employee_index', $this->data);
	}
	
	public function newemployee()
	{		
		$this->render_template('user_roles/newemployee_index', $this->data);
	}
	
	public function delete($id) {
 
        $this->db->where('id', $id);
        $delete = $this->db->delete('new_agents');

        if ($delete) {
            $this->session->set_flashdata('success', 'Agent deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete agent.');
        }
        
        redirect('user_roles/newemployee');
    }
    
    public function makemyvcard()
	{
        //pr('123');die;
		$check = $this->db->select('email')->where('email',@$_POST['email'])->get('tbl_admin')->row_array();
    
		if(@$check){
			$this->session->set_flashdata('error_email', 'error');
             echo "Email already exist!";
             die;

		}else{

            $idid = $this->generateRandomString();
            $in['idid'] = $idid;
            $in['refer'] = @$_POST['refer'];
			$in['email'] = @$_POST['email'];
			$in['vemail'] = @$_POST['email'];
			$in['vname'] = @$_POST['name'];
			$in['vprofile'] = 'insuraa.png';
            $in['url'] = url_title($_POST['name'], 'dash', true);
        	$pass = mt_rand(100000,1000000);
        	$in['pass'] = $this->mdl_common->ept($pass);
        	$in['vnumber'] = @$_POST['number'];
        	$in['vnumber2'] = '';
        	$in['vdetail'] = '';
        	$in['h1'] = '';
        	$in['xdate'] = date('Y-m-d', strtotime('+1 years'));
        	$in['payment'] = @$_POST['payment'];
			
			$in['vaddress'] = '';
        	$in['wp'] = '';
        	$in['fb'] = '';
        	$in['insta'] = '';
        	$in['google_map'] = '';
        	$in['pi'] = '';
        	$in['tw'] = '';
        	$in['pii'] = '';
        	$in['about_us'] = '';
        	$in['h1'] = '';
        	$in['h2'] = '';
        	$in['h3'] = '';
        	$in['h4'] = '';
        	$in['h5'] = '';
        	$in['p1'] = '';
        	$in['p2'] = '';
        	$in['p3'] = '';
        	$in['p4'] = '';
        	$in['p5'] = '';
        	$in['p6'] = '';
        	$in['p7'] = '';
        	$in['p8'] = '';
        	$in['p9'] = '';
        	$in['p10'] = '';
        	$in['payment_img'] = '';
        	$in['payment_text'] = '';
        	$in['youtube_vdo1'] = '';
        	$in['youtube_vdo2'] = '';
        	$in['color'] = 'color1';
        	$in['pdf'] = '';
        	$in['download_link'] = '';
        	$in['theme'] = @$_POST['theme'];
        	$in['active_plan'] = 'business';
        	$in['payment_text'] = @$_POST['printing'];
        	
        	$this->db->insert('tbl_admin', $in);
            $error = $this->db->error(); // Error check karein
            
            if (!empty($error['message'])) {
                echo "Error: " . $error['message'];
            } else {
                echo "Data inserted successfully!";
            }


			$in['id'] = $this->db->insert_id();
			if (@$in['id']){
			    
			    $this->load->library('email');
			    
			    $this->session->set_userdata('insert_id', $in['id']);
            	$this->session->set_userdata('insert_email', $in['email']);
            	$this->session->set_userdata('insert_number', $in['vnumber']);
            	$this->session->set_userdata('insert_pass', $pass);
            	
            	$in['pass'] = $pass;
            	
            	date_default_timezone_set("Asia/Kolkata");
            	$in['cdate'] = date('Y-m-d');
            	
            	// send mail
            	$subject = 'Welcome to Insuraa - Your Account is Successfully Created!';
    
            	$body = $this->load->view('mail/neworder', $in ,TRUE);

                $config['protocol']    = 'smtp';
                $config['smtp_host']   = 'smtp.hostinger.com';
                $config['smtp_port']   = 465;
                $config['smtp_crypto'] = 'ssl';
            	$config['smtp_timeout'] = 7;
            	$config['smtp_user']    = 'insuraa@shopno.in';
            	$config['smtp_pass']    = 'Insuraa@123#ok';
            	$config['charset']    = 'utf-8';
            	$config['newline']    = "\r\n";
            	$config['mailtype'] = 'html';
            	$config['validation'] = TRUE;   
            
            	$this->email->initialize($config);
            
            	$this->email->from('insuraa@shopno.in', 'Insuraa');
            	$to_mail = array('shopno.in@gmail.com',@$_POST['email']);
            	$this->email->to($to_mail); 
            	$this->email->subject($subject);
            	$this->email->message($body);  
            	if (!$this->email->send()) {
                    echo $this->email->print_debugger();
                } else {
                   // echo "Email sent successfully!";
                }


				$this->session->set_flashdata('success_edit_vcard', 'success');
			}else{
				$this->session->set_flashdata('error', 'error');
			}

		}
        //die;
		redirect(base_url('user_roles/employee'), 'refresh');
        
	}
	
	function generateRandomString($length = 10) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

	public function add_employee($id='')
	{
			
		$data['emp'] = $this->db->select('*')->where('id',$id)->where('is_delete',0)->get('users')->row_array();	
		$data['page_name'] = 'edit_employee';
		$this->render_template('user_roles/add_employee', $data);
	}
	
	public function insert_employee()
	{	
		$id = $this->input->post('id');
      	$password =  $this->mdl_common->ept($this->input->post('password'));
      	$old_photo = $this->input->post('old_photo');      
      	$code = random_int(100000, 999999);
      	$data['user_code'] = $code;
      	$data['image'] = single_image_upload('employee_image','upload/employee/',$old_photo); 
      	$data['username'] = "employee"; 
      	$data['firstname'] = $this->input->post('first_name');
      	$data['lastname'] = $this->input->post('last_name');
      	$data['middle_name'] = $this->input->post('middle_name');
      	$data['email'] = $this->input->post('email_id');
      	$data['password'] = $password;
      	$data['phone'] = $this->input->post('mobile_no');   
      	if($id){
    	$this->db->where("id",$id);
			$this->db->update("users",$data);	
			$this->session->set_flashdata('success', 'Successfully edit employee');
			redirect('user_roles/employee', 'refresh');
  	} else {	    
    		$this->db->insert("users",$data);
    		$this->session->set_flashdata('success', 'Successfully created employee');
    	  redirect('user_roles/add_employee', 'refresh');	  		   
		 } 
	}		
	
	public function remove_manager()
	{		
		$id = $this->input->post('seller_id');
		$response = array();
		if($id) {
			// update
			$up['is_delete'] = 1;
			$this->db->where('id', $id);
			$this->db->update('users',$up);
			
			$response['success'] = true;
			$response['messages'] = "Successfully removed";	
		}else {
			$response['success'] = false;
			$response['messages'] = "Refersh the page again!!";
		}

		echo json_encode($response);
	}
	
	public function fetchData3()
	{
		$result = array('data' => array());
		$data = $this->db->select("*")->order_by("id",'desc')->get("tbl_admin")->result_array();
		foreach ($data as $key => $value)
		{
		    $view = base_url().$value['id'].'/'.url_title($value['vname'], 'dash', true);
		    
			$buttons = '';
			    $buttons .= '<a href="'.$view.'" class="btn btn-primary" target="_blank"><i class="fa fa-eye"></i></a> ';
				$buttons .= '<a href="'.base_url('user_roles/add_employee/').$value['id'].'" class="btn btn-success"><i class="fa fa-pencil"></i></a> ';					
				$buttons .= ' <button type="button" class="btn btn-danger" onclick="removeFunc('.$value['id'].')" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button>';	

			
			$pass = $this->mdl_common->dpt($value['pass']);
			
			$result['data'][$key] = array(
				$value['id'],			
				$value['vname'].'<br>'.$value['vnumber'],
				$value['email'].'<br>'.$pass,
				$buttons
			);
		}
		echo json_encode($result);
	}

}