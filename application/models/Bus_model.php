<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bus_model extends CI_Model
{

    // Ambil daftar transaksi tiket bus dengan filter tanggal
    public function get_all_pembelian($start_date = null, $end_date = null)
    {
        $this->db->select('pembelian_bus.*, user.nama_user, PO.nama_po');
        $this->db->from('pembelian_bus');
        $this->db->join('user', 'user.id_user = pembelian_bus.id_user', 'left');
        $this->db->join('po_bus PO', 'PO.id_po = pembelian_bus.id_po', 'left');

        if (!empty($start_date) && !empty($end_date)) {
            $this->db->where('pembelian_bus.tgl_transaksi >=', $start_date . ' 00:00:00');
            $this->db->where('pembelian_bus.tgl_transaksi <=', $end_date . ' 23:59:59');
        }

        $this->db->order_by('pembelian_bus.tgl_transaksi', 'DESC');
        return $this->db->get()->result_array();
    }

    // Ambil daftar terminal/kota untuk dropdown
    public function get_terminal()
    {
        return [
            ['kode' => 'KPR', 'nama' => 'Terminal Kampung Rambutan', 'kota' => 'Jakarta'],
            ['kode' => 'LBK', 'nama' => 'Terminal Lebak Bulus', 'kota' => 'Jakarta'],
            ['kode' => 'TGR', 'nama' => 'Terminal Giwangan', 'kota' => 'Yogyakarta'],
            ['kode' => 'PRB', 'nama' => 'Terminal Purabaya (Bungurasih)', 'kota' => 'Surabaya'],
            ['kode' => 'TIR', 'nama' => 'Terminal Tirtonadi', 'kota' => 'Solo']
        ];
    }

    // Simpan transaksi tiket bus
    public function insert_pembelian($data)
    {
        $this->db->insert('pembelian_bus', $data);
        return $this->db->insert_id();
    }
}
