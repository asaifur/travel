<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<section class="content">
    <div class="container-fluid pt-3">
        <!-- Form Pemesanan -->
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-bus mr-1"></i> Cari & Pesan Tiket Bus / Travel</h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('pembelian/simpan_bus'); ?>" method="POST" id="formOrderBus">
                    <?php if ($this->security) : ?>
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Terminal / Kota Asal</label>
                                <select name="terminal_asal" id="terminal_asal" class="form-control select2bs4" required>
                                    <option value="">Pilih Terminal Asal</option>
                                    <?php foreach ($terminal as $t): ?>
                                        <option value="<?= $t['kode']; ?>"><?= $t['nama']; ?> (<?= $t['kota']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Terminal / Kota Tujuan</label>
                                <select name="terminal_tujuan" id="terminal_tujuan" class="form-control select2bs4" required>
                                    <option value="">Pilih Terminal Tujuan</option>
                                    <?php foreach ($terminal as $t): ?>
                                        <option value="<?= $t['kode']; ?>"><?= $t['nama']; ?> (<?= $t['kota']; ?>)</option>
                                    <?php endforeach; ?>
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
                                <label>Kelas Armada</label>
                                <select name="kelas" id="kelas" class="form-control">
                                    <option value="Executive" data-harga="180000">Executive - Rp 180.000</option>
                                    <option value="VIP" data-harga="220000">VIP - Rp 220.000</option>
                                    <option value="Sleeper" data-harga="350000">Sleeper Bus - Rp 350.000</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="id_po" value="1">
                    <input type="hidden" name="total_bayar" id="total_bayar" value="180000">

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Jumlah Penumpang</label>
                                <select name="jumlah_penumpang" id="jumlah_penumpang" class="form-control">
                                    <option value="1">1 Kursi</option>
                                    <option value="2">2 Kursi</option>
                                    <option value="3">3 Kursi</option>
                                    <option value="4">4 Kursi</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Estimasi Total Pembayaran</label>
                                <h4 class="text-success font-weight-bold" id="display_total">Rp 180.000</h4>
                            </div>
                        </div>
                        <div class="col-md-5 d-flex align-items-center justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg mt-3">
                                <i class="fas fa-ticket-alt mr-1"></i> Pesan Tiket Bus
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Riwayat Pemesanan -->
        <div class="card card-secondary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list mr-1"></i> Riwayat Pemesanan Tiket Bus</h3>
            </div>
            <div class="card-body">
                <div id="table_bus_container">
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

        $('#tgl_berangkat').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minDate: moment(),
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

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

        $('#formOrderBus').submit(function(e) {
            if ($('#terminal_asal').val() === $('#terminal_tujuan').val()) {
                e.preventDefault();
                alert('Terminal asal dan tujuan tidak boleh sama!');
                return false;
            }
        });

        loadTableBus();

        function loadTableBus() {
            $.ajax({
                url: "<?= base_url('pembelian/get_table_bus'); ?>",
                type: "GET",
                success: function(response) {
                    $('#table_bus_container').html(response);
                },
                error: function() {
                    $('#table_bus_container').html('<p class="text-center text-danger">Gagal memuat data.</p>');
                }
            });
        }
    });
</script>