<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

if ( ! function_exists('pr'))
{
	function pr($array){
		echo "<pre>";
		print_r($array);
		echo "</pre>";
	}
}
if ( ! function_exists('stdToArray'))
{
	function stdToArray($obj){
	  $reaged = (array)$obj;
	  foreach($reaged as $key => &$field){
	    if(is_object($field))$field = stdToArray($field);
	  }
	  return $reaged;
	}
}

if( ! function_exists('sendResponse')){
	function sendResponse($data = array()){
		echo json_encode(array('error' => (count($data) > 0) ? 0 : 1, 'data' => (count($data) > 0) ? $data : array(), 'msg' => ''));
	}
}
function single_image_upload($file_name = '',$path = '',$old_photo = '')
{
	$C = & get_instance();
	if(!empty($_FILES[$file_name]['name'])){			
        $config['upload_path'] = $path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $newname = rand(1,10000);
        $config['file_name'] = $newname;                
        $C->load->library('upload');
        $C->upload->initialize($config);                
        if(!$C->upload->do_upload($file_name)){
         $error = $C->upload->display_errors();
        }
        else{
            $uploadData = $C->upload->data();              
            $profile_img = $path.$uploadData['file_name'];
            @unlink($old_photo);
        }
    } else {
       $profile_img = '';
    }  
    return  ($profile_img) ? $profile_img  : $old_photo;
}

