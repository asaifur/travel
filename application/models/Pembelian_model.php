<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembelian_model extends CI_Model
{

    // Mengambil daftar transaksi pembelian dengan filter tanggal
    public function get_all_pembelian($start_date = null, $end_date = null)
    {
        $this->db->select('pembelian.*, user.nama_user, maskapai.nama_maskapai');
        $this->db->from('pembelian');
        $this->db->join('user', 'user.id_user = pembelian.id_user', 'left');
        $this->db->join('maskapai', 'maskapai.id_maskapai = pembelian.id_maskapai', 'left');

        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('pembelian.tgl_transaksi >=', $start_date . ' 00:00:00');
            $this->db->where('pembelian.tgl_transaksi <=', $end_date . ' 23:59:59');
        }

        $this->db->order_by('pembelian.tgl_transaksi', 'DESC');
        return $this->db->get()->result_array();
    }

    // Menyimpan transaksi pembelian tiket baru
    public function insert_pembelian($data)
    {
        $this->db->insert('pembelian', $data);
        return $this->db->insert_id();
    }

    // Ambil detail transaksi berdasarkan kode transaksi
    public function get_pembelian_by_kode($kode_transaksi)
    {
        $this->db->select('pembelian.*, user.nama_user, user.email, maskapai.nama_maskapai');
        $this->db->from('pembelian');
        $this->db->join('user', 'user.id_user = pembelian.id_user', 'left');
        $this->db->join('maskapai', 'maskapai.id_maskapai = pembelian.id_maskapai', 'left');
        $this->db->where('pembelian.kode_transaksi', $kode_transaksi);
        return $this->db->get()->row_array();
    }

    // Update status pembayaran (misal: Lunas, Pending, Batal)
    public function update_status($kode_transaksi, $status)
    {
        $this->db->where('kode_transaksi', $kode_transaksi);
        return $this->db->update('pembelian', ['status_pembayaran' => $status]);
    }

    public function insert($table, $data)
    {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    public function get_history($id_user, $kategori = 'pesawat')
    {
        if ($kategori === 'kereta') {
            $this->db->select('pembelian_kereta.*, kereta.nama_kereta');
            $this->db->from('pembelian_kereta');
            $this->db->join('kereta', 'kereta.id_kereta = pembelian_kereta.id_kereta', 'left');
            $this->db->where('pembelian_kereta.id_user', $id_user);
            $this->db->order_by('pembelian_kereta.tgl_transaksi', 'DESC');
        } elseif ($kategori === 'bus') {
            $this->db->select('pembelian_bus.*, PO.nama_po');
            $this->db->from('pembelian_bus');
            $this->db->join('po_bus PO', 'PO.id_po = pembelian_bus.id_po', 'left');
            $this->db->where('pembelian_bus.id_user', $id_user);
            $this->db->order_by('pembelian_bus.tgl_transaksi', 'DESC');
        } else {
            // Default: pesawat
            $this->db->select('pembelian.*, maskapai.nama_maskapai');
            $this->db->from('pembelian');
            $this->db->join('maskapai', 'maskapai.id_maskapai = pembelian.id_maskapai', 'left');
            $this->db->where('pembelian.id_user', $id_user);
            $this->db->order_by('pembelian.tgl_transaksi', 'DESC');
        }

        return $this->db->get()->result_array();
    }
}
