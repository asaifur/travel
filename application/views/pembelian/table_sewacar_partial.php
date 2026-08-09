<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>Kode Transaksi</th>
            <th>Penyewa</th>
            <th>Mobil</th>
            <th>Lokasi Penjemputan</th>
            <th>Mulai Sewa</th>
            <th>Durasi</th>
            <th>Driver</th>
            <th>Total Bayar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($transaksi)): ?>
            <?php foreach ($transaksi as $row): ?>
                <tr>
                    <td><strong><?= $row['kode_sewa']; ?></strong></td>
                    <td><?= $row['nama_user']; ?></td>
                    <td><span class="badge badge-info"><?= $row['nama_mobil'] ?? 'Toyota Avanza'; ?></span></td>
                    <td><?= $row['lokasi_penjemputan']; ?></td>
                    <td><?= date('d M Y', strtotime($row['tgl_mulai'])); ?></td>
                    <td><?= $row['durasi_hari']; ?> Hari</td>
                    <td>
                        <?= $row['dengan_sopir'] == 'Ya' ? '<span class="badge badge-success">Dengan Driver</span>' : '<span class="badge badge-secondary">Lepas Kunci</span>'; ?>
                    </td>
                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?></td>
                    <td>
                        <?php if ($row['status'] == 'Lunas'): ?>
                            <span class="badge badge-success">Lunas</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-xs btn-primary"><i class="fas fa-print"></i> Cetak Invoice</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="10" class="text-center text-muted">Belum ada transaksi sewa mobil.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>