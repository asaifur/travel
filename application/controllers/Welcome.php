<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		// Load model
		$this->load->model('Package_model');
	}

	public function index()
	{
		// Ambil data dari model
		$data['packages'] = $this->Package_model->get_all_packages();

		// Passing data ke view
		$this->load->view('welcome/index', $data);
	}
}
