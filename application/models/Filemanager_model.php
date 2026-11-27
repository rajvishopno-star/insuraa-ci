<?php
class Filemanager_model extends CI_Model {

    public function get_files($agent_id) {
        $folder = FCPATH . "filemanager/agent_$agent_id/";
        if (!is_dir($folder)) {
            return [];
        }
        return array_values(array_diff(scandir($folder), array('.', '..')));
    }
}