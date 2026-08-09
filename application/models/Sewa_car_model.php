<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sewa_car_model extends CI_Model
{

    private $table = 'sewa_car';

    // Ambil daftar transaksi rental mobil
    public function get_all_transaksi($start_date = null, $end_date = null)
    {
        $this->db->select('sewa_car.*, user.nama_user, mobil.nama_mobil, mobil.plat_nomor');
        $this->db->from($this->table);
        $this->db->join('user', 'user.id_user = sewa_car.id_user', 'left');
        $this->db->join('mobil', 'mobil.id_mobil = sewa_car.id_mobil', 'left');

        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('sewa_car.tgl_transaksi >=', $start_date . ' 00:00:00');
            $this->db->where('sewa_car.tgl_transaksi <=', $end_date . ' 23:59:59');
        }

        $this->db->order_by('sewa_car.tgl_transaksi', 'DESC');
        return $this->db->get()->result_array();
    }

    // Ambil mobil yang tersedia
    public function get_mobil_tersedia()
    {
        return $this->db->get_where('mobil', ['status' => 'Tersedia'])->result_array();
    }

    // Simpan transaksi
    public function insert_transaksi($data)
    {
        return $this->db->insert($this->table, $data);
    }
}
