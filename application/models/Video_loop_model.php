<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * application/models/Video_loop_model.php
 * Handles Instagram Reels / Video Loop CRUD and auto-creates table with default links.
 */
class Video_loop_model extends CI_Model
{
    protected $table = 'video_loops';

    public function __construct()
    {
        parent::__construct();
        $this->ensure_table_exists();
    }

    /**
     * Ensure table exists in database and auto-seed default reels if empty.
     */
    private function ensure_table_exists()
    {
        if (!$this->db->table_exists($this->table)) {
            $sql = "CREATE TABLE IF NOT EXISTS `{$this->table}` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `title` VARCHAR(255) NULL,
                `instagram_url` VARCHAR(500) NOT NULL,
                `sort_order` INT NOT NULL DEFAULT 0,
                `status` TINYINT(1) NOT NULL DEFAULT 1,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
            $this->db->query($sql);
        }

        // Seed initial 6 reels if table has 0 rows
        $count = $this->db->count_all($this->table);
        if ($count == 0) {
            $initialReels = [
                [
                    'title' => 'Insuraa Reel 1',
                    'instagram_url' => 'https://www.instagram.com/p/DbTH-a9ypkU/',
                    'sort_order' => 1,
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'title' => 'Insuraa Reel 2',
                    'instagram_url' => 'https://www.instagram.com/p/Dd83RKyIXC8/',
                    'sort_order' => 2,
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'title' => 'Insuraa Reel 3',
                    'instagram_url' => 'https://www.instagram.com/p/DU8hcaDjKlG/',
                    'sort_order' => 3,
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'title' => 'Insuraa Reel 4',
                    'instagram_url' => 'https://www.instagram.com/p/DeZqtGGnFsS/',
                    'sort_order' => 4,
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'title' => 'Insuraa Reel 5',
                    'instagram_url' => 'https://www.instagram.com/p/DeyYn6dCCcs/',
                    'sort_order' => 5,
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'title' => 'Insuraa Reel 6',
                    'instagram_url' => 'https://www.instagram.com/p/DeyWDEejs6A/',
                    'sort_order' => 6,
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ],
            ];
            $this->db->insert_batch($this->table, $initialReels);
        }
    }

    /**
     * Get all reels (for admin listing) ordered by sort_order then ID
     */
    public function get_all()
    {
        return $this->db->order_by('sort_order', 'ASC')
                        ->order_by('id', 'ASC')
                        ->get($this->table)
                        ->result_array();
    }

    /**
     * Get active reels (for website frontend)
     */
    public function get_active()
    {
        return $this->db->where('status', 1)
                        ->order_by('sort_order', 'ASC')
                        ->order_by('id', 'ASC')
                        ->get($this->table)
                        ->result_array();
    }

    /**
     * Get single reel by ID
     */
    public function get_by_id($id)
    {
        $row = $this->db->where('id', (int)$id)->get($this->table)->row_array();
        return $row ?: null;
    }

    /**
     * Insert new reel
     */
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update existing reel
     */
    public function update($id, $data)
    {
        $this->db->where('id', (int)$id)->update($this->table, $data);
        return TRUE;
    }

    /**
     * Delete reel by ID
     */
    public function delete($id)
    {
        $this->db->where('id', (int)$id)->delete($this->table);
        return TRUE;
    }
}
