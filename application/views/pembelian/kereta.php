<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<section class="content">
    <div class="container-fluid pt-3">
        <!-- Form Pencarian / Pemesanan -->
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-search mr-1"></i> Cari & Pesan Tiket Kereta</h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('pembelian/simpan_kereta'); ?>" method="POST" id="formOrderKereta">
                    <!-- CSRF Token (Jika CSRF CI3 diaktifkan) -->
                    <?php if ($this->security) : ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Stasiun Asal</label>
                                <select name="stasiun_asal" id="stasiun_asal" class="form-control select2bs4" required>
                                    <option value="">Pilih Stasiun Asal</option>
                                    <?php if (!empty($stasiun)): ?>
                                        <?php foreach ($stasiun as $s): ?>
                                            <option value="<?= is_array($s) ? $s['kode_stasiun'] : $s->kode_stasiun; ?>">
                                                <?= is_array($s) ? $s['nama_stasiun'] : $s->nama_stasiun; ?>
                                                (<?= is_array($s) ? $s['kode_stasiun'] : $s->kode_stasiun; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Stasiun Tujuan</label>
                                <select name="stasiun_tujuan" id="stasiun_tujuan" class="form-control select2bs4" required>
                                    <option value="">Pilih Stasiun Tujuan</option>
                                    <?php if (!empty($stasiun)): ?>
                                        <?php foreach ($stasiun as $s): ?>
                                            <option value="<?= is_array($s) ? $s['kode_stasiun'] : $s->kode_stasiun; ?>">
                                                <?= is_array($s) ? $s['nama_stasiun'] : $s->nama_stasiun; ?>
                                                (<?= is_array($s) ? $s['kode_stasiun'] : $s->kode_stasiun; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Keberangkatan</label>
                                <input type="text" id="tgl_berangkat" name="tgl_berangkat" class="form-control" required readonly style="background-color: #fff;">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Kelas Kereta</label>
                                <select name="kelas" id="kelas" class="form-control">
                                    <option value="Ekonomi" data-harga="150000">Ekonomi - Rp 150.000</option>
                                    <option value="Bisnis" data-harga="250000">Bisnis - Rp 250.000</option>
                                    <option value="Eksekutif" data-harga="400000">Eksekutif - Rp 400.000</option>
                                    <option value="Luxury" data-harga="750000">Luxury - Rp 750.000</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="id_kereta" value="1">
                    <input type="hidden" name="total_bayar" id="total_bayar" value="150000">

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Jumlah Penumpang</label>
                                <select name="jumlah_penumpang" id="jumlah_penumpang" class="form-control">
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3">3 Orang</option>
                                    <option value="4">4 Orang</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Estimasi Total Pembayaran</label>
                                <h4 class="text-success font-weight-bold" id="display_total">Rp 150.000</h4>
                            </div>
                        </div>
                        <div class="col-md-5 d-flex align-items-center justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg mt-3">
                                <i class="fas fa-ticket-alt mr-1"></i> Pesan Tiket Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat Pemesanan -->
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list mr-1"></i> Riwayat Pemesanan Tiket Kereta</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="table_kereta_container">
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
        // Initialize Select2
        $('.select2bs4').select2({
            theme: 'bootstrap4',
            width: '100%'
        });

        // Initialize Datepicker
        $('#tgl_berangkat').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minDate: moment(),
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

        // Kalkulasi Total Harga Dinamis
        function hitungTotal() {
            let hargaDasar = parseInt($('#kelas option:selected').data('harga')) || 0;
            let qty = parseInt($('#jumlah_penumpang').val()) || 1;
            let total = hargaDasar * qty;

            $('#total_bayar').val(total);
            $('#display_total').text('Rp ' + total.toLocaleString('id-ID'));
        }

        $('#kelas, #jumlah_penumpang').change(function() {
            hitungTotal();
        });

        // Validasi Stasiun Asal & Tujuan
        $('#formOrderKereta').submit(function(e) {
            let asal = $('#stasiun_asal').val();
            let tujuan = $('#stasiun_tujuan').val();

            if (asal === tujuan) {
                e.preventDefault();
                alert('Stasiun asal dan stasiun tujuan tidak boleh sama!');
                return false;
            }
        });

        // Load AJAX Table Data
        loadTableKereta();

        function loadTableKereta() {
            $.ajax({
                url: "<?= base_url('pembelian/get_table_kereta'); ?>",
                type: "GET",
                success: function(response) {
                    $('#table_kereta_container').html(response);
                },
                error: function() {
                    $('#table_kereta_container').html('<p class="text-center text-danger">Gagal memuat data riwayat pemesanan.</p>');
                }
            });
        }
    });
</script>