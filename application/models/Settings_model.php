<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/models/Settings_model.php
 *
 * `settings` is a single-row config table (site-wide settings).
 * There is intentionally no "list all" here — just fetch/update the one row.
 */
class Settings_model extends CI_Model
{
    protected $table = 'settings';

    public function __construct()
    {
        parent::__construct();
    }

    // Always returns the single settings row (or NULL if not created yet).
    public function get_settings()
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