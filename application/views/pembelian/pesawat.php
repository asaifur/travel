<?php $user = $this->session->userdata(); ?>

<!-- CSS Dependency -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />


<!-- Konten Utama -->
<section class="content">
    <div class="container-fluid">

        <!-- 1. STATISTIC BOXES -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $total_penerbangan ?? '12' ?></h3>
                        <p>Rute Tersedia</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-route"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= $tiket_terjual ?? '154' ?></h3>
                        <p>Tiket Pesan Hari Ini</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= $pending_pembayaran ?? '5' ?></h3>
                        <p>Menunggu Pembayaran</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= $maskapai_aktif ?? '8' ?></h3>
                        <p>Maskapai Partner</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-plane"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. FORM PENCARIAN TIKET PESAWAT -->
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-search mr-1"></i> Cari & Pesan Tiket Pesawat</h3>
            </div>
            <div class="card-body">
                <form id="formCariTiket" action="<?= base_url('pembelian/cari_pesawat'); ?>" method="POST">
                    <div class="row">
                        <!-- Kota Asal -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><i class="fas fa-plane-departure mr-1"></i> Kota / Bandara Asal</label>
                                <select name="asal" class="form-control select2bs4" style="width: 100%;" required>
                                    <option value="">Pilih Kota Asal</option>
                                    <option value="CGK">Jakarta (CGK - Soekarno Hatta)</option>
                                    <option value="SUB">Surabaya (SUB - Juanda)</option>
                                    <option value="DPS">Bali (DPS - Ngurah Rai)</option>
                                    <option value="KNO">Medan (KNO - Kualanamu)</option>
                                    <option value="UPG">Makassar (UPG - Sultan Hasanuddin)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Kota Tujuan -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><i class="fas fa-plane-arrival mr-1"></i> Kota / Bandara Tujuan</label>
                                <select name="tujuan" class="form-control select2bs4" style="width: 100%;" required>
                                    <option value="">Pilih Kota Tujuan</option>
                                    <option value="DPS">Bali (DPS - Ngurah Rai)</option>
                                    <option value="CGK">Jakarta (CGK - Soekarno Hatta)</option>
                                    <option value="SUB">Surabaya (SUB - Juanda)</option>
                                    <option value="JOG">Yogyakarta (YIA - Kulon Progo)</option>
                                    <option value="BDO">Bandung (BDO - Husein Sastranegara)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tanggal Pergi -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><i class="far fa-calendar-alt mr-1"></i> Tanggal Pergi</label>
                                <input type="text" id="tgl_pergi" name="tgl_pergi" class="form-control" placeholder="YYYY-MM-DD" required>
                            </div>
                        </div>

                        <!-- Tanggal Pulang (Opsional) -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><i class="far fa-calendar-alt mr-1"></i> Tanggal Pulang (PP)</label>
                                <input type="text" id="tgl_pulang" name="tgl_pulang" class="form-control" placeholder="Pilih jika Pulang-Pergi" disabled>
                                <div class="custom-control custom-checkbox mt-1">
                                    <input class="custom-control-input" type="checkbox" id="checkPP">
                                    <label for="checkPP" class="custom-control-label font-weight-normal">Pulang - Pergi</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Jumlah Penumpang -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><i class="fas fa-users mr-1"></i> Penumpang</label>
                                <select name="jumlah_penumpang" class="form-control">
                                    <option value="1">1 Dewasa</option>
                                    <option value="2">2 Dewasa</option>
                                    <option value="3">3 Dewasa</option>
                                    <option value="4">4 Dewasa</option>
                                </select>
                            </div>
                        </div>

                        <!-- Kelas Penerbangan -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label><i class="fas fa-couch mr-1"></i> Kelas Kabin</label>
                                <select name="kelas" class="form-control">
                                    <option value="economy">Ekonomi</option>
                                    <option value="premium_economy">Premium Ekonomi</option>
                                    <option value="business">Bisnis</option>
                                    <option value="first">First Class</option>
                                </select>
                            </div>
                        </div>

                        <!-- Tombol Cari -->
                        <div class="col-md-6 d-flex align-items-center justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg btn-block mt-3">
                                <i class="fas fa-search mr-2"></i> Cari Jadwal Penerbangan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- 3. TABEL HASIL / RIWAYAT PEMESANAN -->
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list mr-1"></i> Jadwal & Pemesanan Tiket Terakhir</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-striped table-hover align-middle mb-0" id="tabelPenerbangan">
                    <thead class="thead-dark">
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Maskapai</th>
                            <th>Rute</th>
                            <th>Jadwal Keberangkatan</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                        </th>
                    <tbody>
                        <tr>
                            <td><strong>#TK-88291</strong></td>
                            <td>
                                <span class="badge badge-info"><i class="fas fa-plane mr-1"></i> Garuda Indonesia</span><br>
                                <small class="text-muted">GA-402</small>
                            </td>
                            <td>Jakarta (CGK) &rarr; Bali (DPS)</td>
                            <td>10 Aug 2026, 08:30 WIB</td>
                            <td>Rp 1.450.000</td>
                            <td><span class="badge badge-success">Lunas</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-secondary" title="Cetak E-Ticket"><i class="fas fa-print"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>#TK-88292</strong></td>
                            <td>
                                <span class="badge badge-danger"><i class="fas fa-plane mr-1"></i> Lion Air</span><br>
                                <small class="text-muted">JT-610</small>
                            </td>
                            <td>Surabaya (SUB) &rarr; Jakarta (CGK)</td>
                            <td>11 Aug 2026, 14:15 WIB</td>
                            <td>Rp 850.000</td>
                            <td><span class="badge badge-warning">Pending</span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary" title="Bayar"><i class="fas fa-credit-card"></i></button>
                                <button class="btn btn-sm btn-danger" title="Batal"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<!-- JS Dependency -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi Select2 Bootstrap 4
        $('.select2bs4').select2({
            theme: 'bootstrap4',
            placeholder: 'Pilih opsi'
        });

        // Inisialisasi DatePicker Tanggal Pergi
        $('#tgl_pergi').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minDate: moment(),
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

        // Inisialisasi DatePicker Tanggal Pulang
        $('#tgl_pulang').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minDate: moment(),
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

        // Toggle Tanggal Pulang (CheckPP)
        $('#checkPP').change(function() {
            if ($(this).is(':checked')) {
                $('#tgl_pulang').prop('disabled', false);
            } else {
                $('#tgl_pulang').prop('disabled', true).val('');
            }
        });
    });
</script>

<?php $this->load->view('template/scriptes.php') ?>