<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Accommodation extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Accommodation_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data['accommodations'] = $this->Accommodation_model->get_all_accommodations();
        $data['viewpage'] = 'accommodation/index';

        $this->load->view('welcome_message', $data);
    }
}
