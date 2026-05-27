<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Get_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }
    public function getSwiperSlides()
    {
        $query = $this->db->order_by('id', 'ASC')->get('carousel_content');

        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return [];
        }
    }
}
