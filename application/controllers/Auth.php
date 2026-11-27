<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends Admin_Controller 
{

	public function __construct()
	{
		parent::__construct();

		$this->load->model('model_auth');
        $this->load->model('mdl_common');
	}

	public function login()
	{
    
		$this->logged_in();

		$this->form_validation->set_rules('email', 'Email', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == TRUE) {
            // true case


           	if($this->input->post('email') == 'admin@gmail.com') {

                $pass = $this->mdl_common->ept($this->input->post('password'));              
           		$login = $this->model_auth->login($this->input->post('email'), $pass);
           		
           		if($login) {               
           			$logged_in_sess = array(
                 			'id' => $login['id'],
      				        'username' => $login['username'],
      				        'email' => $login['email'],
      				        'logged_shopper_in' => TRUE
      					);
                
					$this->session->set_userdata($logged_in_sess);                   
           			redirect('dashboard', 'refresh');
           		} else {
           		    
           		    $this->data['mtitle'] = "Login - Insuraa";
                    $this->data['mdiscription'] = "Login to Insuraa and manage your insurance policies, clients, and renewals effortlessly.";
                    $this->data['mkeyword'] = "Insurance agent login, Insuraa login, Policy management login, CRM login";
            
           			$this->data['errors'] = 'Incorrect email/password. Please check your credentials and try again.';
           			$this->load->view('login', $this->data);
           		}
           		
           	}else {
           	    // agent login
           	    
           	    $email = $this->input->post('email');
           	    $password = $this->input->post('password');
        		$pass = $this->mdl_common->ept($password);
        
        		$this->db->select("*");
        		$this->db->from("tbl_admin");
        		$this->db->where("email", $email);
        		$this->db->where("pass", $pass);
        		$val = $this->db->get()->row_array();
        		//pr($_POST);die;
        		
        	    if(@$val)
        	    {
        	    	// active
        	    	if($val['is_active'] == 1){
        
        			    $session_data = array(
        	    			'id' => $val['id'],
        	    			'dcard_id' => $val['id'],
        				    'dcard_email' => $val['email'],
        				    'dcard_number' => $val['vnumber'],
        				    'username' => 'agent',
        				    'dcard_admin_login' => true,
        				    'logged_shopper_in' => true
        				);
        				$this->session->set_userdata($session_data);
        				
        				redirect('dashboard', 'refresh');
        	    	}else{
        	    	    
        	    	    $this->data['mtitle'] = "Login - Insuraa";
                        $this->data['mdiscription'] = "Login to Insuraa and manage your insurance policies, clients, and renewals effortlessly.";
                        $this->data['mkeyword'] = "Insurance agent login, Insuraa login, Policy management login, CRM login";
                    
                   		$this->data['errors'] = 'Inactive your profile, Please contact Insuraa';
                   		$this->load->view('login', $this->data);
        	    	    
        	    	}
        	    }else{
           	    
               	    $this->data['mtitle'] = "Login - Insuraa";
                    $this->data['mdiscription'] = "Login to Insuraa and manage your insurance policies, clients, and renewals effortlessly.";
                    $this->data['mkeyword'] = "Insurance agent login, Insuraa login, Policy management login, CRM login";
                
               		$this->data['errors'] = 'Email does not exists';
               		$this->load->view('login', $this->data);
           		
        	    }
           	}	
           	
        }else {

            $this->data['mtitle'] = "Login - Insuraa";
            $this->data['mdiscription'] = "Login to Insuraa and manage your insurance policies, clients, and renewals effortlessly.";
            $this->data['mkeyword'] = "Insurance agent login, Insuraa login, Policy management login, CRM login";

            $this->load->view('login', $this->data);
        }	
	}
	
	public function check_user_exists() {
        $number = $this->input->post('number');
        $email = $this->input->post('email');
    
        $this->db->where('number', $number);
        $this->db->or_where('email', $email);
        $query = $this->db->get('new_agents');
    
        if ($query->num_rows() > 0) {
            echo json_encode(['exists' => true]);
        } else {
            echo json_encode(['exists' => false]);
        }
    }
	
	public function register()
	{

        $this->form_validation->set_rules('name', 'Name', 'required');
        
        
        if ($this->form_validation->run() == TRUE) {
            
            if($_SESSION['attempt'] < 4){
                
                
                $name = $this->input->post('name');
                $number = $this->input->post('number');
                $email = $this->input->post('email');
            
                $this->db->select('*');
                $this->db->where('vnumber', $number);
                $query = $this->db->get('tbl_admin');
                if ($query->num_rows() > 0) {
                    $isnumber = 1;
                } 
                
                $this->db->select('*');
                $this->db->where('email', $email);
                $query = $this->db->get('tbl_admin');
                if ($query->num_rows() > 0) {
                    $isemail = 1;
                } 
                
                if($isemail){
                    $this->data['errors'] = 'Email already exists. Please use another email or use the forgot password option.';
                }elseif($isnumber){
                    $this->data['errors'] = 'Mobile number already exists. Please use another number or use the forgot password option.';
                }else{
                    
                    $otp1 = rand(100000, 999999);
                    $otp2 = rand(100000, 999999);
                    
                    $this->session->set_userdata('otp1', $otp1);
                    $this->session->set_userdata('otp2', $otp2);
                    
                    $new_agent = array(
                        'name' => $this->input->post('name'),
                        'number' => $this->input->post('number'),
                        'email' => $this->input->post('email'),
                        'reffer_user' => $this->input->post('reffer_user'),
                    );
                    
                    $this->session->set_userdata('new_agent', $new_agent);
                
                    // send whatsapp
                    $url = "http://whatsapp.mworldvision.com/wapp/v2/api/send";
                    
                    $msg = "📲 *WhatsApp OTP Verification - Insuraa*\n\n🚀 *Insuraa - Best Insurance Agent Software!*\n🌐 *Website: https://insuraa.in/*\n📞 *Support: 95868 90010*\n👨🏻‍💼 *Dear $name,*\n🔹 *Your OTP for verification is: ".$otp1."*\n\n⚠️This OTP is valid for 10 minutes. Please do not share it with anyone.";
                    
            
                    $wpdata = array(
                        "apikey" => "dd175449e1d5475da490d496a85e826f",
                        "mobile" => $number,
                        "msg" => $msg
                    );
                    
                    $query_string = http_build_query($wpdata);
                
                    $ch = curl_init($url . '?' . $query_string);
                    
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPGET, true);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                    
                    // send mail
                    $this->load->library('email');
    
                    $send_email = 'bhavik@shopnoecommerce.com';
    	            $email_pass = 'Bhavik#@123';
    	            
    	            // send mail
    	            $config = Array(
            		    'protocol' => 'smtp',
            		    'smtp_host' => 'smtp.hostinger.com',
            		    'smtp_port' => 587,
            		    'smtp_user' => SMTP_USER,
            		    'smtp_pass' => SMTP_PASS,
            		    'mailtype' => 'html',
                		'charset' => 'iso-8859-1',
                		'wordwrap' => TRUE
            		);
    
            		$data['site_name'] = 'Insuraa';
            		$data['agent_name'] = $name;
            		$data['otp'] = $otp2;
            		$pdf_path = base_url('assets/pdf/shopnoecommerce.pdf');
            
            		$body = $this->load->view('mail/verify_email', $data ,TRUE);
            		
            		
            	    $this->email->initialize($config);
            	    
            	    $this->email->set_mailtype("html");
                    $this->email->set_newline("\r\n");
                    $this->email->set_crlf("\r\n");
            	    $this->email->from(FROM_MAIL, FROM_NAME);
            	    $this->email->to($email);
            	    $this->email->subject('Verify Your Email - Insuraa Best Insurance Agent Software!');
            	    $this->email->message($body);
            	    
            	    // PDF attach karna
                    $this->email->attach($pdf_path);
                    $this->email->send();
                    
                    $this->data['page'] = "verify";
                    
                    $ck_at = $_SESSION['attempt'];
                    if($ck_at){
                        $new_at = (int)$ck_at+1;
                        $this->session->set_userdata('attempt', $new_at);
                    }else{
                        $attempt = 1;
                        $this->session->set_userdata('attempt', $attempt);
                    }
                    
                }
                
            }else{
                $this->data['error_big'] = 1;
            }
            
            $this->load->view('register', $this->data);
    
        }else {
            $tbl_admin = $this->db->select("id, refer, vname, vnumber")
                      ->where("is_active", 1)
                      ->get("tbl_admin")
                      ->result_array();

            $this->data['tbl_admin'] = array_map(function ($admin) {
                $admin['vnumber'] = $this->format_mobile_number($admin['vnumber']);
                return $admin;
            }, $tbl_admin);

        
    	    $this->data['mtitle'] = "New Agent Register - Insuraa";
            $this->data['mdiscription'] = "Create an Insuraa account and manage your insurance policies, clients, and renewals effortlessly.";
            $this->data['mkeyword'] = "Insurance registration, Insuraa signup, Policy management register, CRM register";
    
       		$this->load->view('register', $this->data);
       	
        }
        
	}
	
	function format_mobile_number($number) {

        $number = preg_replace('/^\+91/', '', $number);
    
        if (preg_match('/^\d{10}$/', $number)) {
            return substr($number, 0, 3) . '****' . substr($number, -3);
        } else {
            return "-";
        }
    }
	
	public function verify_otp() {
        $input_otp1 = $this->input->post('otp1');
        $input_otp2 = $this->input->post('otp2');

        $session_otp1 = $this->session->userdata('otp1');
        $session_otp2 = $this->session->userdata('otp2');
    
        if ($input_otp1 == $session_otp1 && $input_otp2 == $session_otp2) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }
    }
	
	public function add_agent()
	{
	        $data = array(
                'name' => $this->input->post('name'),
                'number' => $this->input->post('number'),
                'email' => $this->input->post('email'),
                'company_name' => $this->input->post('cname'),
                'address' => $this->input->post('address')
            );
            
            $this->db->insert('new_agents', $data);
            $insertid = $this->db->insert_id();
            if ($insertid) {
                
                $this->session->set_userdata('success', 'Registration successful!');
                
                $this->data['meta_title'] = "New Agent Register - Insuraa";
                $this->data['meta_description'] = "Create an Insuraa account and manage your insurance policies, clients, and renewals effortlessly.";
                $this->data['meta_keywords'] = "Insurance registration, Insuraa signup, Policy management register, CRM register";
        
           		$this->load->view('register', $this->data);
       		
            } else {
                $this->data['errors'] = 'Something went wrong. Try again.';
               	$this->load->view('register', $this->data);
            }
	}


	public function logout()
	{
		$this->session->sess_destroy();
		redirect('login', 'refresh');
	}

	public function forgotpass()
	{
	    $this->data['mtitle'] = "Forgot Password - Insuraa";
        $this->data['mdiscription'] = "Reset your Insuraa account password securely. Follow the steps to recover access to your insurance management account.";
        $this->data['mkeyword'] = "Forgot password, Reset password, Insuraa account recovery, Insurance CRM password reset";
           

		$this->form_validation->set_rules('email', 'Email', 'required');

        if ($this->form_validation->run() == TRUE) {

        	$email_exists = $this->model_auth->check_email($this->input->post('email'));
        	if($email_exists == 1) {

                if($_SESSION['attempt_fp'] < 4){
                    
        		    $formail = $this->model_auth->sendmail($this->input->post('email'));

            		if($formail == true){
            		    
            		    $ck_at = $_SESSION['attempt_fp'];
                        if($ck_at){
                            $new_at = (int)$ck_at+1;
                            $this->session->set_userdata('attempt_fp', $new_at);
                        }else{
                            $attempt = 1;
                            $this->session->set_userdata('attempt_fp', $attempt);
                        }
            		    
            			$this->data['success'] = 'send';
                    	$this->data['messages'] = 'Successfully Send Email.';
               			$this->load->view('forgotpassword', $this->data);
               			
            		}else{
            			
            			$this->data['errors'] = 'Email does not send. Please try again';
               			$this->load->view('forgotpassword', $this->data);
    
            		}
        		
                }else{
                    
                    $this->data['error_big'] = 1;
                    $this->data['errors'] = 'Email does not send. Please try again';
           			$this->load->view('forgotpassword', $this->data);
           			
                }

        	}else{
        		$this->data['errors'] = 'Email does not exists';
           		$this->load->view('forgotpassword', $this->data);
        	}	
			
		}else{
			$this->load->view('forgotpassword' ,$this->data);
		}
	}

	public function changepass()
	{	
	    
	    $this->data['mtitle'] = "Change Password - Insuraa";
        $this->data['mdiscription'] = "Securely update your Insuraa account password. Follow the steps to change and protect your insurance management account.";
        $this->data['mkeyword'] = "Change password, Update password, Insuraa account security, Insurance CRM password update";

		$this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == TRUE) {

  	        $token = $this->uri->segment(3);

  	        $password = $this->mdl_common->ept($this->input->post('password'));
  	        $data = array('pass'=> $password,'token'=> '');

      	        		  $this->db->where('token',$token);	
      			$insert = $this->db->update('tbl_admin', $data);
      			if($this->db->affected_rows() > 0){
      		
      	        	redirect('auth/login', 'refresh');	

      			}else{

      				$this->data['errors'] = 'Password does not Change';
      	            $this->load->view('changepassword', $this->data);

      			}

        }else{

          	$this->data['token'] = $this->uri->segment(3);
            
          			 $this->db->select('token');
          			 $this->db->where('token', $this->data['token']);
          	$query = $this->db->get('tbl_admin');
          	$result = $query->result_array();

          	if($result){
          		$this->load->view('changepassword', $this->data);
          	}else{
          		echo "<center>❌ Sorry this link has expired !❌  </center>";
          	}

           	
        }

	}


  // contact
  public function ajax_contact()
  {
    $config = Array(
      'protocol' => 'smtp',
      'smtp_host' => 'ssl://smtp.googlemail.com',
      'smtp_port' => 465,
      'smtp_user' => SMTP_USER, // change it to yours
      'smtp_pass' => SMTP_PASS, // change it to yours
      'mailtype' => 'html',
      'charset' => 'iso-8859-1',
      'wordwrap' => TRUE
    );

    $data['site_name'] = FROM_NAME;

    $data['link'] = $message;
    $body = 'msg';

      
    $this->load->library('email', $config);
    $this->email->set_newline("\r\n");
    $this->email->from(FROM_MAIL); // change it to yours
    $this->email->to(TO_MAIL);// change it to yours
    $this->email->subject(FROM_NAME.' - admin forgot password');
    $this->email->message($body);

   
    if($this->email->send())
    {
        return true;
    }
    else
    {
        show_error($this->email->print_debugger());
    } 
  }



}
