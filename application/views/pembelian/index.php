<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Data Pembelian Tiket</h1>
                </div>
                <div class="col-sm-6">
                    <a href="<?= base_url('pembelian/pesawat'); ?>" class="btn btn-primary float-sm-right">
                        <i class="fas fa-plus mr-1"></i> Beli Tiket Pesawat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?= $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Filter Transaksi</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" id="daterange" class="form-control" placeholder="Pilih Rentang Tanggal">
                        </div>
                        <div class="col-md-2">
                            <button id="btnFilter" class="btn btn-primary btn-block">Filter</button>
                        </div>
                    </div>
                    <div class="mt-4" id="container_table">
                        <p class="text-center text-muted">Memuat data...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
    $(document).ready(function() {
        let start = '',
            end = '';

        $('#daterange').daterangepicker({
            autoUpdateInput: false,
            locale: {
                format: 'YYYY-MM-DD',
                cancelLabel: 'Clear'
            }
        });

        $('#daterange').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
            start = picker.startDate.format('YYYY-MM-DD');
            end = picker.endDate.format('YYYY-MM-DD');
        });

        $('#daterange').on('cancel.daterangepicker', function() {
            $(this).val('');
            start = '';
            end = '';
        });

        loadTable();

        $('#btnFilter').click(function() {
            loadTable(start, end);
        });

        function loadTable(startDate = '', endDate = '') {
            $.ajax({
                url: "<?= base_url('pembelian/get_table_pembelian'); ?>",
                type: "GET",
                data: {
                    start_date: startDate,
                    end_date: endDate
                },
                success: function(html) {
                    $('#container_table').html(html);
                }
            });
        }
    });
</script>