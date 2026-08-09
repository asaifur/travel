<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<section class="content">
    <div class="container-fluid pt-3">
        <!-- Notification -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <!-- Form Pemesanan -->
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-car mr-1"></i> Form Sewa / Rental Mobil</h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('pembelian/simpan_sewacar'); ?>" method="POST" id="formSewaCar">
                    <?php if ($this->security) : ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Pilih Armada Mobil</label>
                                <select name="id_mobil" id="id_mobil" class="form-control select2bs4" required>
                                    <option value="">Pilih Mobil</option>
                                    <?php if (!empty($mobil)): ?>
                                        <?php foreach ($mobil as $m): ?>
                                            <option value="<?= $m['id_mobil']; ?>" data-sewa="<?= $m['harga_sewa_per_hari']; ?>">
                                                <?= $m['nama_mobil']; ?> - Rp <?= number_format($m['harga_sewa_per_hari'], 0, ',', '.'); ?>/hari
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="1" data-sewa="350000">Toyota Avanza - Rp 350.000/hari</option>
                                        <option value="2" data-sewa="450000">Toyota Innova - Rp 450.000/hari</option>
                                        <option value="3" data-sewa="1200000">Toyota Alphard - Rp 1.200.000/hari</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Lokasi Penjemputan / Antar</label>
                                <input type="text" name="lokasi_penjemputan" class="form-control" placeholder="Alamat atau Bandara/Stasiun" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tanggal Mulai Sewa</label>
                                <input type="text" id="tgl_mulai" name="tgl_mulai" class="form-control" required readonly style="background-color: #fff;">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Durasi Sewa (Hari)</label>
                                <select name="durasi_hari" id="durasi_hari" class="form-control">
                                    <option value="1">1 Hari</option>
                                    <option value="2">2 Hari</option>
                                    <option value="3">3 Hari</option>
                                    <option value="5">5 Hari</option>
                                    <option value="7">7 Hari</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Layanan Driver</label>
                                <select name="dengan_sopir" id="dengan_sopir" class="form-control">
                                    <option value="Tidak" data-tambahan="0">Lepas Kunci (Tanpa Driver)</option>
                                    <option value="Ya" data-tambahan="150000">Dengan Driver (+Rp 150.000/hari)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Total Pembayaran</label>
                                <h4 class="text-success font-weight-bold" id="display_total">Rp 0</h4>
                                <input type="hidden" name="total_bayar" id="total_bayar" value="0">
                            </div>
                        </div>
                        <div class="col-md-3 d-flex align-items-center justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg mt-2 btn-block">
                                <i class="fas fa-check-circle mr-1"></i> Sewa Mobil
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat Pemesanan -->
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list mr-1"></i> Riwayat Transaksi Rental Mobil</h3>
            </div>
            <div class="card-body">
                <div id="table_sewacar_container">
                    <p class="text-center text-muted"><i class="fas fa-spinner fa-spin mr-1"></i> Memuat data...</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select2bs4').select2({
            theme: 'bootstrap4',
            width: '100%'
        });

        $('#tgl_mulai').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minDate: moment(),
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

        function hitungTotal() {
            let hargaMobil = parseInt($('#id_mobil option:selected').data('sewa')) || 0;
            let biayaDriver = parseInt($('#dengan_sopir option:selected').data('tambahan')) || 0;
            let durasi = parseInt($('#durasi_hari').val()) || 1;

            let total = (hargaMobil + biayaDriver) * durasi;

            $('#total_bayar').val(total);
            $('#display_total').text('Rp ' + total.toLocaleString('id-ID'));
        }

        $('#id_mobil, #dengan_sopir, #durasi_hari').change(function() {
            hitungTotal();
        });

        loadTableSewaCar();

        function loadTableSewaCar() {
            $.ajax({
                url: "<?= base_url('pembelian/get_table_sewacar'); ?>",
                type: "GET",
                success: function(response) {
                    $('#table_sewacar_container').html(response);
                },
                error: function() {
                    $('#table_sewacar_container').html('<p class="text-center text-danger">Gagal memuat data.</p>');
                }
            });
        }
    });
</script>