<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('get_model');
		$this->load->model('Accommodation_model');
		$this->load->model('Product_model');
		$this->load->model('Gallery_model');
		$this->load->model('Testimonial_model');
		$this->load->model('resort_model');
		$this->load->helper('url');
	}
	public function index()
	{
		$accommodations_raw = $this->Accommodation_model->get_active_accommodations();

		// Group accommodations by their 'name'
		$grouped_accommodations = [];
		foreach ($accommodations_raw as $accommodation) {
			$grouped_accommodations[$accommodation->name][] = $accommodation;
		}

		$data['grouped_accommodations'] = $grouped_accommodations;

		$data['products'] = $this->Product_model->get_all_products();
		$data['swiper_slides'] = $this->get_model->getSwiperSlides();
		$data['gallery_items'] = $this->Gallery_model->get_all_gallery_items();
		$data['testimonials'] = $this->Testimonial_model->get_all_testimonials();
		$data['resorts'] = $this->resort_model->get_all_resorts(6);
		$data['viewpage'] = 'index';
		$this->load->view('welcome_message', $data);
	}

	public function resort($slug = null)
	{
		if (!$slug) show_404();

		$resort = $this->resort_model->get_resort_by_slug($slug);

		if (!$resort) show_404();

		$data['resort'] = $resort;
		$data['similar_resorts'] = $this->resort_model->get_similar_resorts(
			$resort->id,
			$resort->location
		);

		$data['viewpage'] = 'resort_detail';   // loads dynamic view inside welcome_message
		$this->load->view('welcome_message', $data);
	}

	public function details($product_id = null)
	{
		if ($product_id === null) {
			show_404();
		}
		$data['product'] = $this->Product_model->get_product_by_id($product_id);

		if (empty($data['product'])) {
			show_404();
		}
		echo "<pre>";
		print_r($data['product']);
		echo "</pre>";
	}
}
