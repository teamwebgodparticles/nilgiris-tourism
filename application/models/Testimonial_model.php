<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimonial_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load the database library
    }

    /**
     * Get all testimonials from the database.
     * @return array An array of testimonial objects.
     */
    public function get_all_testimonials() {
        $this->db->select('*');
        $this->db->from('testimonials');
        $this->db->order_by('created_at', 'DESC'); // Order by newest first, or by id if preferred
        $query = $this->db->get();
        return $query->result(); // Returns an array of objects
    }

    /**
     * Get a specific number of testimonials from the database.
     * @param int $limit The maximum number of testimonials to retrieve.
     * @return array An array of testimonial objects.
     */
    public function get_limited_testimonials($limit) {
        if (!is_numeric($limit) || $limit <= 0) {
            return $this->get_all_testimonials(); // Fallback to all if limit is invalid
        }
        $this->db->select('*');
        $this->db->from('testimonials');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }
}