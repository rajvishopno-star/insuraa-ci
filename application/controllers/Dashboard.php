<?php 

class Dashboard extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->not_logged_in();
		$this->data['page_title'] = 'Dashboard';
	}

	public function index()
	{
		$username = $this->session->userdata('username');
		if($username == 'admin'){

			$this->data['is_admin'] = $username;
			$this->render_template('dashboard', $this->data);
			
		}elseif($username == 'agent'){	    
		
			$this->data['is_admin'] = $username;
			$this->agent_template('agent/dashboard', $this->data);
			
				
		}elseif($username == 'user'){
		    
			$this->data['is_admin'] = $username;
			$this->employee_template('user/dashboard', $this->data);
		    
		}
	}
	
	function bulk_entry() 
	{
	    
	    $all = $this->db->select('*')->where('done',0)->limit(50)->get('agents')->result_array();
	    foreach ($all as $k => $v){
	        
    	    $check = $this->db->select('email')->where('email',$v['email'])->get('tbl_admin')->row_array();
        
    		if(@$check){
    			$this->session->set_flashdata('error_email', 'error');
                 echo "Email already exist!";
                 //die;
    
    		}else{
    		    
    		    $vprofile = $v['profile_image'];
                $upload_path = './upload/agent/';
                
                $new_name = rand(100000, 1000000000000000) . '.' . pathinfo($vprofile, PATHINFO_EXTENSION);
                
                $image_data = file_get_contents($vprofile);
                
                if ($image_data === FALSE) {
                    echo "Failed to download image.";
                } else {
                    $file_path = $upload_path . $new_name;
                    file_put_contents($file_path, $image_data);
                }

    
                $in['idid'] = '';
                $in['refer'] = 'SHOPNO';
    			$in['email'] = $v['email'];
    			$in['vemail'] = $v['email'];
    			$in['vname'] = $v['name'];
    			$in['vprofile'] = $new_name;
                $in['url'] = url_title($v['name'], 'dash', true);
            	$pass = mt_rand(100000,1000000);
            	$in['pass'] = $this->mdl_common->ept($pass);
            	$in['vnumber'] = $v['phone'];
            	$in['vnumber2'] = '';
            	$in['vdetail'] = 'Insurance Agent';
            	$in['h1'] = '';
            	$in['xdate'] = date('Y-m-d', strtotime('+1 years'));
            	$in['payment'] = 'free';
    			
    			$in['vaddress'] = $v['address'];
            	$in['wp'] = $this->clean_mobile_number($v['phone']);
            	$in['fb'] = 'https://www.facebook.com/';
            	$in['insta'] = 'https://www.instagram.com/';
            	$in['google_map'] = '';
            	$in['pi'] = '';
            	$in['tw'] = '';
            	$in['yo'] = 'https://www.youtube.com/';
            	$in['about_us'] = $v['about'];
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
            	$in['theme'] = 'card1';
            	$in['active_plan'] = 'business';
            	$in['payment_text'] = 'free';
            	$in['vdate'] = '2025-01-01';
            	
            	$this->db->insert('tbl_admin', $in);
                $error = $this->db->error(); // Error check karein
                
                if (!empty($error['message'])) {
                    echo "Error: " . $error['message'];
                } else {
                    echo "Data inserted successfully!";
                }
    
    
    			$insert_id = $this->db->insert_id();
    			
    			// update
    			$up['done'] = 1;
    			$this->db->where('id', $v['id']);
    			$this->db->update('agents',$up);
    			
    			// up url
    			$up2['pii'] = 'https://insuraa.in/'.$insert_id.'/'.url_title($v['name'], 'dash', true);
    			$this->db->where('id', $insert_id);
    			$this->db->update('tbl_admin',$up2);
    			
    			// in type
    			$in2['uid'] = $insert_id;
    			$in2['email_type'] = 'Business';
    			$in2['number1_type'] = 'Work';
    			$in2['wp_type'] = 'Business';
    			$in2['address_type'] = 'Office';
    			$in2['date_type'] = 'Insuraa Join';
    			$in2['email_type'] = 'Business';
    			$in2['email_type'] = 'Business';
    			$in2['extra_text'] = 'Health Insurance, Life Insurance, Home Insurance, Auto Insurance, Travel Insurance, Business Insurance, Property Insurance, Commercial Insurance, Fire Insurance, Liability Insurance';
    			$in2['extra_op'] = 'Text';
    			$this->db->insert('tbl_types', $in2);
    			
    		}
		
	    }
        die;
        
	}
	
	function clean_mobile_number($mobile) {
        $mobile = preg_replace('/^\+?91/', '', $mobile);
        return substr($mobile, -10);
    }

	
	
}