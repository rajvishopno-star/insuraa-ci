<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/models/Policy_model.php
 *
 * Single-row Policy module model.
 * Table: policies
 * Fields: id, privacy_policy, termandcondition, refund_and_cancellationpolicy,
 *         datasecuritypolicy, created_at, updated_at
 */
class Policy_model extends CI_Model
{
    protected $table = 'policies';

    public function __construct()
    {
        parent::__construct();
    }

    // Returns the single policy row, or an empty array if none exists yet.
    public function get_policy()
    {
        $query = $this->db->order_by('id', 'DESC')->limit(1)->get($this->table);
        $row = $query->row_array();
        return $row ? $row : [];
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
}