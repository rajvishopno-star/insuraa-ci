<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/models/Review_model.php
 */
class Review_model extends CI_Model
{
    protected $table = 'reviews';

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all()
    {
        return $this->db->order_by('id', 'DESC')->get($this->table)->result_array();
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

    public function delete($id)
    {
        $this->db->where('id', $id)->delete($this->table);
        return TRUE;
    }

    public function get_random($limit = 5)
    {
        return $this->db->order_by('RAND()')
            ->limit($limit)
            ->get($this->table)
            ->result_array();
    }
}