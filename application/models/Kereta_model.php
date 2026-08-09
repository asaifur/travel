<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kereta_model extends CI_Model
{

    // Ambil daftar transaksi tiket kereta
    public function get_all_pembelian($start_date = null, $end_date = null)
    {
        $this->db->select('pembelian_kereta.*, user.nama_user, kereta.nama_kereta');
        $this->db->from('pembelian_kereta');
        $this->db->join('user', 'user.id_user = pembelian_kereta.id_user', 'left');
        $this->db->join('kereta', 'kereta.id_kereta = pembelian_kereta.id_kereta', 'left');

        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('pembelian_kereta.tgl_transaksi >=', $start_date . ' 00:00:00');
            $this->db->where('pembelian_kereta.tgl_transaksi <=', $end_date . ' 23:59:59');
        }

        $this->db->order_by('pembelian_kereta.tgl_transaksi', 'DESC');
        return $this->db->get()->result_array();
    }

    // Ambil daftar stasiun untuk dropdown
    public function get_stasiun()
    {
        return $this->db->get('stasiun')->result_array();
    }

    // Simpan transaksi tiket kereta
    public function insert_pembelian($data)
    {
        $this->db->insert('pembelian_kereta', $data);
        return $this->db->insert_id();
    }
}
