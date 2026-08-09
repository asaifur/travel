<?php $user = $this->session->userdata(); ?>

<!-- CSS Dependency -->
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Dashboard Pembelian Tiket</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard Tiket</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <!-- 1. STATISTIC BOXES -->
            <div class="row">
                <!-- Total Tiket Terjual -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= isset($total_terjual) ? $total_terjual : '0'; ?></h3>
                            <p>Tiket Terjual</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <a href="<?= base_url('tiket/penjualan'); ?>" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Pendapatan Total -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><sup style="font-size: 20px">Rp</sup><?= number_format($total_pendapatan ?? 0, 0, ',', '.'); ?></h3>
                            <p>Total Pendapatan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <a href="<?= base_url('laporan/keuangan'); ?>" class="small-box-footer">Lihat Laporan <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Menunggu Pembayaran -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= isset($pending_payment) ? $pending_payment : '0'; ?></h3>
                            <p>Menunggu Pembayaran</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <a href="<?= base_url('transaksi/pending'); ?>" class="small-box-footer">Proses Pembayaran <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>

                <!-- Event / Rute Aktif -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= isset($total_event) ? $total_event : '0'; ?></h3>
                            <p>Event / Rute Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <a href="<?= base_url('event'); ?>" class="small-box-footer">Kelola Event <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- 2. CHART SECTION -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary card-outline">
                        <div class="card-header border-0">
                            <div class="d-flex justify-content-between">
                                <h3 class="card-title"><i class="fas fa-chart-line mr-1"></i> Grafik Penjualan Tiket</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="chartPenjualanTiket" style="height: 300px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. FILTER & RECENT TRANSACTIONS TABLE -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Laporan Transaksi Tiket</h3>
                        </div>
                        <div class="card-body">
                            <!-- Filter Date Range -->
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                        </div>
                                        <input type="text" id="daterange_tiket" class="form-control" placeholder="Pilih Rentang Tanggal">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button id="btnFilterTiket" class="btn btn-primary btn-block">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                </div>
                                <div class="col-md-2 ml-auto text-right">
                                    <button id="btn-export-tiket" class="btn btn-success btn-block">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button>
                                </div>
                            </div>

                            <!-- Table Container (AJAX Target) -->
                            <div id="table_transaksi_container" class="table-responsive" style="min-height: 250px;">
                                <p class="text-center text-muted">Memuat data transaksi...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- JavaScript Dependencies -->
<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/rainabba/jquery-table2excel@1.1.1/dist/jquery.table2excel.min.js"></script>

<script>
    $(document).ready(function() {
        let startDateTiket = '';
        let endDateTiket = '';

        // 1. Inisialisasi Chart Penjualan Tiket
        loadChartPenjualan();

        function loadChartPenjualan() {
            $.ajax({
                url: "<?= base_url('dashboard/chartPenjualanTiket'); ?>",
                method: "GET",
                dataType: "json",
                success: function(data) {
                    if (!data || data.length === 0) {
                        $('#chartPenjualanTiket').html('<p class="text-center text-muted">Belum ada data penjualan</p>');
                        return;
                    }

                    new Morris.Line({
                        element: 'chartPenjualanTiket',
                        data: data,
                        xkey: 'tanggal',
                        ykeys: ['total_tiket'],
                        labels: ['Tiket Terjual'],
                        lineColors: ['#007bff'],
                        lineWidth: 2,
                        parseTime: false,
                        resize: true
                    });
                },
                error: function() {
                    $('#chartPenjualanTiket').html('<p class="text-center text-danger">Gagal memuat grafik penjualan</p>');
                }
            });
        }

        // 2. Inisialisasi DateRangePicker
        $('#daterange_tiket').daterangepicker({
            opens: 'right',
            autoUpdateInput: false,
            locale: {
                format: 'YYYY-MM-DD',
                cancelLabel: 'Clear'
            }
        });

        $('#daterange_tiket').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
            startDateTiket = picker.startDate.format('YYYY-MM-DD');
            endDateTiket = picker.endDate.format('YYYY-MM-DD');
        });

        $('#daterange_tiket').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            startDateTiket = '';
            endDateTiket = '';
        });

        // 3. Load Table Transaksi Pertama Kali
        loadTableTransaksi();

        $('#btnFilterTiket').click(function() {
            if (startDateTiket === '' || endDateTiket === '') {
                alert('Pilih rentang tanggal terlebih dahulu!');
                return;
            }
            loadTableTransaksi(startDateTiket, endDateTiket);
        });

        function loadTableTransaksi(start = '', end = '') {
            $('#table_transaksi_container').html('<p class="text-center text-muted">Memuat data...</p>');

            $.ajax({
                url: "<?= base_url('dashboard/getTabelTransaksiTiket'); ?>",
                method: "GET",
                data: {
                    start_date: start,
                    end_date: end
                },
                success: function(response) {
                    $('#table_transaksi_container').html(response);
                },
                error: function() {
                    $('#table_transaksi_container').html('<p class="text-center text-danger">Gagal memuat data transaksi</p>');
                }
            });
        }

        // 4. Export Table ke Excel
        $("#btn-export-tiket").click(function() {
            if ($("#tabel-transaksi-tiket").length) {
                $("#tabel-transaksi-tiket").table2excel({
                    exclude: ".noExl",
                    name: "Laporan Tiket",
                    filename: "Laporan_Penjualan_Tiket_" + new Date().getTime() + ".xls",
                    fileext: ".xls"
                });
            } else {
                alert('Tabel transaksi belum dimuat.');
            }
        });
    });
</script>

<?php $this->load->view('template/scriptes.php') ?>