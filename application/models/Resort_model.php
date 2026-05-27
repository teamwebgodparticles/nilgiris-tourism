<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Resort_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // ✅ For home page list
    public function get_all_resorts($limit = null)
    {
        if ($limit) {
            $this->db->limit($limit);
        }

        $this->db->order_by('rating', 'DESC');
        $this->db->order_by('price_from', 'ASC');

        return $this->db->get('resorts')->result();
    }

    // ✅ Resort detail by slug
    public function get_resort_by_slug($slug)
    {
        return $this->db
                    ->where('slug', $slug)
                    ->get('resorts')
                    ->row();
    }

    // ✅ Similar resorts
    public function get_similar_resorts($id, $location, $limit = 3)
    {
        $this->db->where('id !=', $id);
        $this->db->like('location', $location);
        $this->db->limit($limit);
        return $this->db->get('resorts')->result();
    }

}
