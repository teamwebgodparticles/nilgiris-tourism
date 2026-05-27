<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load the database library
    }

    /**
     * Get products from the database, with an optional limit.
     * @param int $limit The maximum number of products to retrieve. Default is null (no limit).
     * @return array An array of product objects.
     */
    public function get_all_products($limit = null) {
        $this->db->select('*');
        $this->db->from('products');

        // Apply limit if provided
        if ($limit !== null && is_numeric($limit) && $limit > 0) {
            $this->db->limit($limit);
        }

        // You can add an order by clause if you want specific products, e.g., by latest or by rating
        // $this->db->order_by('created_at', 'DESC');

        $query = $this->db->get();
        return $query->result(); // Returns an array of objects
    }

    /**
     * Get a single product by its ID.
     * @param int $product_id The ID of the product.
     * @return object A single product object, or null if not found.
     */
    public function get_product_by_id($product_id) {
        $this->db->select('*');
        $this->db->from('products');
        $this->db->where('id', $product_id);
        $query = $this->db->get();
        return $query->row(); // Returns a single object
    }
}