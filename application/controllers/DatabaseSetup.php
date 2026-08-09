<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DatabaseSetup extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('migration');
    }

    // Jalankan migration ke versi terbaru
    public function migrate()
    {
        if ($this->migration->latest() === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "Migration berhasil dijalankan!<br>";
        }
    }

    // Rollback migration
    public function rollback($version = 0)
    {
        if ($this->migration->version($version) === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "Rollback ke versi " . $version . " berhasil!<br>";
        }
    }

    // Jalankan seeder
    public function seed()
    {
        $this->load->model('Package_seeder');
        if ($this->Package_seeder->run()) {
            echo "Seeding data berhasil!<br>";
        } else {
            echo "Gagal melakukan seeding data.<br>";
        }
    }

    // Eksekusi migration & seed sekaligus
    public function fresh()
    {
        $this->migrate();
        $this->seed();
    }
}
