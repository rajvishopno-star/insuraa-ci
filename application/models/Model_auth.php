<?php 

class Model_auth extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	/* 
		This function checks if the email exists in the database
	*/
	public function check_email($email) 
	{
		if($email) {
			$sql = 'SELECT * FROM tbl_admin WHERE email = ?';
			$query = $this->db->query($sql, array($email));
			$result = $query->num_rows();
			// print_r($result);die;
			return ($result == 1) ? true : false;
		}

		return false;
	}

	public function login($email, $password) {
		if($email && $password) {

			$sql="SELECT * FROM users WHERE email='$email' and password='$password'";
			$query = $this->db->query($sql, array($email));

			if($query->num_rows() == 1) {
				$result = $query->row_array();
				return $result;	
			}
			else {
				return false;
			}
		}
	}

	public function sendmail($email) {

		$token = md5($email).rand(10,100);
		$message = base_url(). 'auth/changepass/'.$token;

		$this->sendToMail($email,$message);

		$data = array('token'=> $token);

				  $this->db->where('email',$email);	
		$insert = $this->db->update('tbl_admin', $data);
		if($this->db->affected_rows() > 0){
			return true;	
		}else{
			return false;
		}
		
		
	}

	function sendToMail($email,$message)
	{
		
		$this->load->library('email');
		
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

		$data['site_name'] = FROM_NAME;
		$data['link'] = $message;

		$body = $this->load->view('mail/forgotpassword', $data ,TRUE);
		
	    $this->email->initialize($config);
	    $this->email->set_mailtype("html");
        $this->email->set_newline("\r\n");
        $this->email->set_crlf("\r\n");
	    $this->email->from(FROM_MAIL, FROM_NAME);
	    $this->email->to($email);
	    $this->email->subject('Forgot Password - Insuraa Best Insurance Agent Software!');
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