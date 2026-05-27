<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load the database library
    }

    /**
     * Get all gallery items from the database.
     * @param int $limit Optional limit for the number of items.
     * @return array An array of gallery item objects.
     */
    public function get_all_gallery_items($limit = null) {
        // !!! IMPORTANT: Change 'portfolio_items' to 'gallery_items' if you renamed your table !!!
        $this->db->select('*');
        $this->db->from('gallery_items'); // <--- Make sure this matches your table name

        // You can add an order by clause here if needed, e.g., $this->db->order_by('created_at', 'DESC');

        if ($limit !== null && is_numeric($limit) && $limit > 0) {
            $this->db->limit($limit);
        }

        $query = $this->db->get();
        return $query->result(); // Returns an array of objects
    }

    /**
     * Get a single gallery item by its ID.
     * @param int $item_id The ID of the item.
     * @return object A single item object, or null if not found.
     */
    public function get_gallery_item_by_id($item_id) {
        // !!! IMPORTANT: Change 'portfolio_items' to 'gallery_items' if you renamed your table !!!
        $this->db->select('*');
        $this->db->from('gallery_items'); // <--- Make sure this matches your table name
        $this->db->where('id', $item_id);
        $query = $this->db->get();
        return $query->row(); // Returns a single object
    }
}