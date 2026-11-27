<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/models/Customer_mobile_app_model.php
 *
 * Single-row config table for the "Customer Mobile App" section
 * (multiple images, title, subtitle, description, app store / play store links).
 */
class Customer_mobile_app_model extends CI_Model
{
    protected $table = 'customer_mobile_app';

    public function __construct()
    {
        parent::__construct();
    }

    // Always returns the single record (or NULL if not created yet).
    public function get_record()
    {
        $row = $this->db->limit(1)->get($this->table)->row_array();
        return $row ?: null;
    }

    public function get_by_id($id)
    {
        $row = $this->db->where('id', $id)->get($this->table)->row_array();
        return $row ?: null;
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id)->update($this->table, $data);
        return TRUE;
    }
}