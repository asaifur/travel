<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pembelian extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pembelian_model');
        $this->load->library('form_validation');
        $this->load->model('Kereta_model');
        $this->load->model('Bus_model');
        $this->load->model('Sewa_car_model');
        if (!$this->session->userdata('email')) {

            redirect('auth');
        }
    }

    // Halaman Utama Pembelian / Riwayat Transaksi
    public function index()
    {
        $data['title'] = 'Daftar Pembelian Tiket';
        $data['user']  = $this->session->userdata();

        $this->template->load('pembelian/index', $data);
    }

    // Form Pemesanan Tiket Pesawat
    public function pesawat()
    {
        $data['title'] = 'Pembelian Tiket Pesawat';
        $data['user']  = $this->session->userdata();

        $this->template->load('pembelian/pesawat', $data);
    }

    // Endpoint AJAX untuk Memuat Tabel Pembelian
    public function get_table_pembelian()
    {
        $start_date = $this->input->get('start_date', TRUE);
        $end_date   = $this->input->get('end_date', TRUE);

        $data['pembelian'] = $this->Pembelian_model->get_all_pembelian($start_date, $end_date);
        $this->load->view('pembelian/table_partial', $data);
    }

    // Proses Simpan Pembelian Baru
    public function simpan()
    {
        $this->form_validation->set_rules('id_maskapai', 'Maskapai', 'required');
        $this->form_validation->set_rules('jumlah_tiket', 'Jumlah Tiket', 'required|numeric');
        $this->form_validation->set_rules('total_bayar', 'Total Bayar', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pembelian/pesawat');
        } else {
            $data_insert = [
                'kode_transaksi'    => 'TRX-' . time(),
                'id_user'           => $this->session->userdata('id_user'),
                'id_maskapai'       => $this->input->post('id_maskapai', TRUE),
                'asal'              => $this->input->post('asal', TRUE),
                'tujuan'            => $this->input->post('tujuan', TRUE),
                'tgl_keberangkatan' => $this->input->post('tgl_keberangkatan', TRUE),
                'jumlah_tiket'      => $this->input->post('jumlah_tiket', TRUE),
                'total_bayar'       => $this->input->post('total_bayar', TRUE),
                'status_pembayaran' => 'Pending',
                'tgl_transaksi'     => date('Y-m-d H:i:s')
            ];

            $insert_id = $this->Pembelian_model->insert_pembelian($data_insert);
            if ($insert_id) {
                $this->session->set_flashdata('success', 'Transaksi berhasil dibuat!');
                redirect('pembelian');
            } else {
                $this->session->set_flashdata('error', 'Gagal memproses transaksi.');
                redirect('pembelian/pesawat');
            }
        }
    }

    public function kereta()
    {
        $data['title']   = 'Pembelian Tiket Kereta Api';
        $data['user']    = $this->session->userdata();
        $data['stasiun'] = $this->Kereta_model->get_stasiun();

        $this->template->load('pembelian/kereta', $data);
    }

    // Endpoint AJAX untuk reload tabel pemesanan kereta
    public function get_table_kereta()
    {
        $start_date = $this->input->get('start_date', TRUE);
        $end_date   = $this->input->get('end_date', TRUE);

        $data['transaksi'] = $this->Kereta_model->get_all_pembelian($start_date, $end_date);
        $this->load->view('pembelian/table_kereta_partial', $data);
    }

    // Proses Simpan Transaksi Kereta
    public function simpan_kereta()
    {
        $this->form_validation->set_rules('id_kereta', 'Kereta', 'required');
        $this->form_validation->set_rules('stasiun_asal', 'Stasiun Asal', 'required');
        $this->form_validation->set_rules('stasiun_tujuan', 'Stasiun Tujuan', 'required');
        $this->form_validation->set_rules('tgl_berangkat', 'Tanggal Berangkat', 'required');
        $this->form_validation->set_rules('jumlah_penumpang', 'Jumlah Penumpang', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pembelian/kereta');
        } else {
            $data_insert = [
                'kode_booking'     => 'KAI-' . time(),
                'id_user'          => $this->session->userdata('id_user'),
                'id_kereta'        => $this->input->post('id_kereta', TRUE),
                'stasiun_asal'     => $this->input->post('stasiun_asal', TRUE),
                'stasiun_tujuan'   => $this->input->post('stasiun_tujuan', TRUE),
                'tgl_berangkat'    => $this->input->post('tgl_berangkat', TRUE),
                'kelas'            => $this->input->post('kelas', TRUE),
                'jumlah_penumpang' => $this->input->post('jumlah_penumpang', TRUE),
                'total_bayar'      => $this->input->post('total_bayar', TRUE),
                'status'           => 'Pending',
                'tgl_transaksi'    => date('Y-m-d H:i:s')
            ];

            $this->Kereta_model->insert_pembelian($data_insert);
            $this->session->set_flashdata('success', 'Pemesanan tiket kereta berhasil dibuat!');
            redirect('pembelian/kereta');
        }
    }

    public function bus()
    {
        $data['title']    = 'Pembelian Tiket Bus & Travel';
        $data['user']     = $this->session->userdata();
        $data['terminal'] = $this->Bus_model->get_terminal();

        $this->template->load('pembelian/bus', $data);
    }

    // Endpoint AJAX untuk reload tabel pemesanan bus
    public function get_table_bus()
    {
        $start_date = $this->input->get('start_date', TRUE);
        $end_date   = $this->input->get('end_date', TRUE);

        $data['transaksi'] = $this->Bus_model->get_all_pembelian($start_date, $end_date);
        $this->load->view('pembelian/table_bus_partial', $data);
    }

    // Proses Simpan Transaksi Bus
    public function simpan_bus()
    {
        $this->form_validation->set_rules('terminal_asal', 'Terminal Asal', 'required');
        $this->form_validation->set_rules('terminal_tujuan', 'Terminal Tujuan', 'required');
        $this->form_validation->set_rules('tgl_berangkat', 'Tanggal Berangkat', 'required');
        $this->form_validation->set_rules('jumlah_penumpang', 'Jumlah Penumpang', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pembelian/bus');
        } else {
            $data_insert = [
                'kode_booking'     => 'BUS-' . time(),
                'id_user'          => $this->session->userdata('id_user'),
                'id_po'            => $this->input->post('id_po', TRUE) ?: 1,
                'terminal_asal'    => $this->input->post('terminal_asal', TRUE),
                'terminal_tujuan'  => $this->input->post('terminal_tujuan', TRUE),
                'tgl_berangkat'    => $this->input->post('tgl_berangkat', TRUE),
                'kelas'            => $this->input->post('kelas', TRUE),
                'jumlah_penumpang' => $this->input->post('jumlah_penumpang', TRUE),
                'total_bayar'      => $this->input->post('total_bayar', TRUE),
                'status'           => 'Pending',
                'tgl_transaksi'    => date('Y-m-d H:i:s')
            ];

            $this->Bus_model->insert_pembelian($data_insert);
            $this->session->set_flashdata('success', 'Pemesanan tiket bus berhasil dibuat!');
            redirect('pembelian/bus');
        }
    }

    public function sewacar()
    {
        $data['title'] = 'Sewa & Rental Mobil';
        $data['user']  = $this->session->userdata();
        $data['mobil'] = $this->Sewa_car_model->get_mobil_tersedia();

        $this->template->load('pembelian/sewacar', $data);
    }

    // Endpoint AJAX untuk Load Tabel
    public function get_table_sewacar()
    {
        $start_date = $this->input->get('start_date', TRUE);
        $end_date   = $this->input->get('end_date', TRUE);

        $data['transaksi'] = $this->Sewa_car_model->get_all_transaksi($start_date, $end_date);
        $this->load->view('pembelian/table_sewacar_partial', $data);
    }

    // Process Simpan Transaksi Sewa Mobil
    public function simpan_sewacar()
    {
        $this->form_validation->set_rules('id_mobil', 'Pilihan Mobil', 'required');
        $this->form_validation->set_rules('lokasi_penjemputan', 'Lokasi Penjemputan', 'required|trim');
        $this->form_validation->set_rules('tgl_mulai', 'Tanggal Mulai', 'required');
        $this->form_validation->set_rules('durasi_hari', 'Durasi Sewa', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pembelian/sewacar');
        } else {
            $data_insert = [
                'kode_sewa'         => 'CAR-' . time(),
                'id_user'           => $this->session->userdata('id_user'),
                'id_mobil'          => $this->input->post('id_mobil', TRUE),
                'lokasi_penjemputan' => $this->input->post('lokasi_penjemputan', TRUE),
                'tgl_mulai'         => $this->input->post('tgl_mulai', TRUE),
                'durasi_hari'       => $this->input->post('durasi_hari', TRUE),
                'dengan_sopir'      => $this->input->post('dengan_sopir', TRUE) ?: 'Tidak',
                'total_bayar'       => $this->input->post('total_bayar', TRUE),
                'status'            => 'Pending',
                'tgl_transaksi'     => date('Y-m-d H:i:s')
            ];

            if ($this->Sewa_car_model->insert_transaksi($data_insert)) {
                $this->session->set_flashdata('success', 'Pemesanan rental mobil berhasil dibuat!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memproses pemesanan.');
            }
            redirect('pembelian/sewacar');
        }
    }
}
