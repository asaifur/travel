<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Package_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    // Mengambil seluruh data paket wisata
    public function get_all_packages()
    {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('tour_packages');
        return $query->result_array();
    }
}
