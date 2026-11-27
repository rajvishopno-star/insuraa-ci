<?php
defined ( 'BASEPATH' ) or exit ( 'No direct script access allowed' );

date_default_timezone_set("Asia/Kolkata");

require APPPATH.'/libraries/api/REST_Controller.php';
require APPPATH.'/libraries/api/Format.php';

use Restserver\Libraries\REST_Controller;

class V1 extends REST_Controller
{
    public function __construct()
	{
		parent::__construct ();
		$this->load->model('api/mdl_api');
	}
	
	public function dcarduser_post(){
	    
	    $email = @$this->input->post('email');
	    $pass = @$this->input->post('pass');
	    
	    $user = $this->db->select('*')->where('email',$email)->where('pass',$pass)->get('dcard_users')->row_array();
	    if(@$user){
            $response[RESPONSE_FLAG] = RESPONSE_FLAG_SUCCESS;
            $response[RESPONSE_MESSAGE] = 'Successfully find user.';
            $response[RESPONSE_DATA] = $user;
		}else{
			$response[RESPONSE_FLAG] = RESPONSE_FLAG_FAIL;
			$response[RESPONSE_MESSAGE] = 'User not found!';
		}
		$this->response($response, 200);
    }
	
	public function test_post(){
	    echo "API WORKING!";
    }    
    
}

?>