<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Kode Booking</th>
            <th>Pemesan</th>
            <th>Rute Stasiun</th>
            <th>Tanggal Berangkat</th>
            <th>Kelas</th>
            <th>Total Bayar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($transaksi)): ?>
            <?php foreach ($transaksi as $row): ?>
                <tr>
                    <td><strong><?= $row['kode_booking']; ?></strong></td>
                    <td><?= $row['nama_user']; ?></td>
                    <td><?= $row['stasiun_asal']; ?> &rarr; <?= $row['stasiun_tujuan']; ?></td>
                    <td><?= date('d M Y', strtotime($row['tgl_berangkat'])); ?></td>
                    <td><span class="badge badge-info"><?= $row['kelas']; ?></span></td>
                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                    <td>
                        <?php if ($row['status'] == 'Lunas'): ?>
                            <span class="badge badge-success">Lunas</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-xs btn-primary"><i class="fas fa-print"></i> Cetak Boarding Pass</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center text-muted">Belum ada transaksi tiket kereta.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>