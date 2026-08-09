<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembelian extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Set header response ke JSON
        header('Content-Type: application/json');

        $this->load->model('Pembelian_api_model');
        $this->load->library('form_validation');
    }

    // Helper untuk merender response JSON
    private function response($data, $status_code = 200)
    {
        http_response_code($status_code);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ==========================================
    // 1. API PEMBELIAN TIKET PESAWAT
    // ==========================================

    // POST: /api/pembelian/pesawat
    public function pesawat()
    {
        if ($this->input->method() !== 'post') {
            $this->response(['status' => false, 'message' => 'Method Method Not Allowed'], 405);
        }

        $this->form_validation->set_rules('id_user', 'User ID', 'required|numeric');
        $this->form_validation->set_rules('id_maskapai', 'Maskapai ID', 'required|numeric');
        $this->form_validation->set_rules('asal', 'Kota Asal', 'required|trim');
        $this->form_validation->set_rules('tujuan', 'Kota Tujuan', 'required|trim');
        $this->form_validation->set_rules('tgl_keberangkatan', 'Tanggal Keberangkatan', 'required');
        $this->form_validation->set_rules('jumlah_tiket', 'Jumlah Tiket', 'required|numeric');
        $this->form_validation->set_rules('total_bayar', 'Total Bayar', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => false,
                'message' => 'Validation Error',
                'errors'  => $this->form_validation->error_array()
            ], 400);
        }

        $payload = [
            'kode_transaksi'    => 'TRX-AIR-' . time(),
            'id_user'           => $this->input->post('id_user', TRUE),
            'id_maskapai'       => $this->input->post('id_maskapai', TRUE),
            'asal'              => strtoupper($this->input->post('asal', TRUE)),
            'tujuan'            => strtoupper($this->input->post('tujuan', TRUE)),
            'tgl_keberangkatan' => $this->input->post('tgl_keberangkatan', TRUE),
            'jumlah_tiket'      => $this->input->post('jumlah_tiket', TRUE),
            'total_bayar'       => $this->input->post('total_bayar', TRUE),
            'status_pembayaran' => 'Pending',
            'tgl_transaksi'     => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->Pembelian_api_model->insert('pembelian', $payload);

        if ($insert_id) {
            $this->response([
                'status'  => true,
                'message' => 'Transaksi tiket pesawat berhasil dibuat.',
                'data'    => $payload
            ], 201);
        } else {
            $this->response(['status' => false, 'message' => 'Gagal memproses transaksi.'], 500);
        }
    }

    // ==========================================
    // 2. API PEMBELIAN TIKET KERETA
    // ==========================================

    // POST: /api/pembelian/kereta
    public function kereta()
    {
        if ($this->input->method() !== 'post') {
            $this->response(['status' => false, 'message' => 'Method Not Allowed'], 405);
        }

        $this->form_validation->set_rules('id_user', 'User ID', 'required|numeric');
        $this->form_validation->set_rules('id_kereta', 'Kereta ID', 'required|numeric');
        $this->form_validation->set_rules('stasiun_asal', 'Stasiun Asal', 'required|trim');
        $this->form_validation->set_rules('stasiun_tujuan', 'Stasiun Tujuan', 'required|trim');
        $this->form_validation->set_rules('tgl_berangkat', 'Tanggal Berangkat', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas Kereta', 'required|trim');
        $this->form_validation->set_rules('jumlah_penumpang', 'Jumlah Penumpang', 'required|numeric');
        $this->form_validation->set_rules('total_bayar', 'Total Bayar', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => false,
                'message' => 'Validation Error',
                'errors'  => $this->form_validation->error_array()
            ], 400);
        }

        $payload = [
            'kode_booking'     => 'KAI-' . time(),
            'id_user'          => $this->input->post('id_user', TRUE),
            'id_kereta'        => $this->input->post('id_kereta', TRUE),
            'stasiun_asal'     => strtoupper($this->input->post('stasiun_asal', TRUE)),
            'stasiun_tujuan'   => strtoupper($this->input->post('stasiun_tujuan', TRUE)),
            'tgl_berangkat'    => $this->input->post('tgl_berangkat', TRUE),
            'kelas'            => $this->input->post('kelas', TRUE),
            'jumlah_penumpang' => $this->input->post('jumlah_penumpang', TRUE),
            'total_bayar'      => $this->input->post('total_bayar', TRUE),
            'status'           => 'Pending',
            'tgl_transaksi'    => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->Pembelian_api_model->insert('pembelian_kereta', $payload);

        if ($insert_id) {
            $this->response([
                'status'  => true,
                'message' => 'Transaksi tiket kereta berhasil dibuat.',
                'data'    => $payload
            ], 201);
        } else {
            $this->response(['status' => false, 'message' => 'Gagal memproses transaksi.'], 500);
        }
    }

    // ==========================================
    // 3. API PEMBELIAN TIKET BUS
    // ==========================================

    // POST: /api/pembelian/bus
    public function bus()
    {
        if ($this->input->method() !== 'post') {
            $this->response(['status' => false, 'message' => 'Method Not Allowed'], 405);
        }

        $this->form_validation->set_rules('id_user', 'User ID', 'required|numeric');
        $this->form_validation->set_rules('id_po', 'PO Bus ID', 'required|numeric');
        $this->form_validation->set_rules('terminal_asal', 'Terminal Asal', 'required|trim');
        $this->form_validation->set_rules('terminal_tujuan', 'Terminal Tujuan', 'required|trim');
        $this->form_validation->set_rules('tgl_berangkat', 'Tanggal Berangkat', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas Armada', 'required|trim');
        $this->form_validation->set_rules('jumlah_penumpang', 'Jumlah Penumpang', 'required|numeric');
        $this->form_validation->set_rules('total_bayar', 'Total Bayar', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status'  => false,
                'message' => 'Validation Error',
                'errors'  => $this->form_validation->error_array()
            ], 400);
        }

        $payload = [
            'kode_booking'     => 'BUS-' . time(),
            'id_user'          => $this->input->post('id_user', TRUE),
            'id_po'            => $this->input->post('id_po', TRUE),
            'terminal_asal'    => $this->input->post('terminal_asal', TRUE),
            'terminal_tujuan'  => $this->input->post('terminal_tujuan', TRUE),
            'tgl_berangkat'    => $this->input->post('tgl_berangkat', TRUE),
            'kelas'            => $this->input->post('kelas', TRUE),
            'jumlah_penumpang' => $this->input->post('jumlah_penumpang', TRUE),
            'total_bayar'      => $this->input->post('total_bayar', TRUE),
            'status'           => 'Pending',
            'tgl_transaksi'    => date('Y-m-d H:i:s')
        ];

        $insert_id = $this->Pembelian_api_model->insert('pembelian_bus', $payload);

        if ($insert_id) {
            $this->response([
                'status'  => true,
                'message' => 'Transaksi tiket bus berhasil dibuat.',
                'data'    => $payload
            ], 201);
        } else {
            $this->response(['status' => false, 'message' => 'Gagal memproses transaksi.'], 500);
        }
    }

    // ==========================================
    // 4. API GET RIWAYAT PEMBELIAN (USER)
    // ==========================================

    // GET: /api/pembelian/history?id_user=1&kategori=pesawat
    public function history()
    {
        if ($this->input->method() !== 'get') {
            $this->response(['status' => false, 'message' => 'Method Not Allowed'], 405);
        }

        $id_user  = $this->input->get('id_user', TRUE);
        $kategori = $this->input->get('kategori', TRUE); // pesawat, kereta, bus

        if (empty($id_user)) {
            $this->response(['status' => false, 'message' => 'Parameter id_user wajib diisi'], 400);
        }

        $data = $this->Pembelian_api_model->get_history($id_user, $kategori);

        $this->response([
            'status' => true,
            'count'  => count($data),
            'data'   => $data
        ], 200);
    }
}
