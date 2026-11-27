<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Binance_config_model extends CI_Model {

    // Function to get the current configuration
    public function get_config() {
        $query = $this->db->get('binance_config');
        return $query->row(); // Return the first row as there will be only one record
    }

    // Function to update the configuration (including the new dynamic parameters)
    public function update_config($data) {
        $this->db->update('binance_config', $data);
    }
}
