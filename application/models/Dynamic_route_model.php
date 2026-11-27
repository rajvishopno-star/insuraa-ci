<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dynamic_route_model extends CI_Model
{
    protected $table = 'dynamic_routes';

    public function __construct()
    {
        parent::__construct();
    }

    // Get all dynamic routes
    public function get_all()
    {
        return $this->db->select('*')
            ->order_by('id', 'desc')
            ->get($this->table)
            ->result_array();
    }
  
    public function get_page_type()
    {
        return $this->db->select('*')->where('page_type',1)
            ->order_by('id', 'desc')
            ->get($this->table)
            ->result_array();
    }

    // Get single record by id
    public function get_by_id($id)
    {
        return $this->db->select('*')
            ->where('id', $id)
            ->get($this->table)
            ->row_array();
    }

    // Get single record by route_name
    public function get_by_route($route_name)
    {
        return $this->db->select('*')
            ->where('route_name', $route_name)
            ->get($this->table)
            ->row_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    // Route name uniqueness check
    public function is_route_unique($route_name, $ignore_id = null)
    {
        $this->db->where('route_name', $route_name);
        if ($ignore_id) {
            $this->db->where('id !=', $ignore_id);
        }
        $count = $this->db->get($this->table)->num_rows();
        return $count === 0;
    }

    public function is_title1_unique($title1, $id = null)
    {
        $this->db->where('title1', $title1);

        if (!empty($id)) {
            $this->db->where('id !=', $id);
        }

        return $this->db->count_all_results('dynamic_routes') == 0;
    }
}
