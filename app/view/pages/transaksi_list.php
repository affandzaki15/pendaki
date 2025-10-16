<?php include __DIR__ . '/../layout/header.php'; ?>

<h2 class="text-2xl font-bold text-green-700 mb-4">Data Transaksi</h2>

<a href="?page=transaksi&action=create" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah Transaksi</a>

<table class="min-w-full bg-white border">
    <thead class="bg-green-700 text-white">
        <tr>
            <th class="py-2 px-4">ID</th>
            <th class="py-2 px-4">Penyewa</th>
            <th class="py-2 px-4">Tanggal Sewa</th>
            <th class="py-2 px-4">Tanggal Kembali</th>
            <th class="py-2 px-4">Total</th>
            <th class="py-2 px-4 text-center">Aksi</th>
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
            <td class="py-2 px-4 text-center">
                <a href="?page=transaksi&action=detail&id=<?= $t['id_transaksi'] ?>" class="text-blue-600 hover:underline">Detail</a> |
                <a href="?page=transaksi&action=delete&id=<?= $t['id_transaksi'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
