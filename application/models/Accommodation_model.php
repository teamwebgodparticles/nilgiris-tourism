<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Accommodation_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_accommodations()
    {
        // UPDATED: Using 'selling_price' instead of 'price', and 'review_score' instead of 'rating'
        $this->db->select('a.*, r.room_type, r.bed_info, r.original_price, r.selling_price, r.taxes, r.cancellation_policy, r.breakfast_included, r.max_adults');
        $this->db->from('accommodations a');
        $this->db->join('rooms r', 'a.id = r.accommodation_id', 'left');
        
        // Group by ID so we don't get duplicate hotels if they have multiple rooms
        $this->db->group_by('a.id');
        
        // Order by "Genius" items first, then by review score
        $this->db->order_by('a.is_genius', 'DESC'); 
        $this->db->order_by('a.review_score', 'DESC');

        return $this->db->get()->result();
    }
}