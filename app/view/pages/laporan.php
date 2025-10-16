<?php include __DIR__ . '/../layout/header.php'; ?>

<h2 class="text-2xl font-bold text-green-700 mb-4">Laporan Transaksi</h2>

<a href="export_laporan.php" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">Export PDF</a>

<table class="min-w-full bg-white border">
    <thead class="bg-green-700 text-white">
        <tr>
            <th class="py-2 px-4">ID</th>
            <th class="py-2 px-4">Penyewa</th>
            <th class="py-2 px-4">Tanggal Sewa</th>
            <th class="py-2 px-4">Tanggal Kembali</th>
            <th class="py-2 px-4">Total</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($data as $t): ?>
        <tr class="border-b">
            <td class="py-2 px-4"><?= $t['id_transaksi'] ?></td>
            <td class="py-2 px-4"><?= $t['nama_penyewa'] ?></td>
            <td class="py-2 px-4"><?= $t['tanggal_sewa'] ?></td>
            <td class="py-2 px-4"><?= $t['tanggal_kembali'] ?></td>
            <td class="py-2 px-4">Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
