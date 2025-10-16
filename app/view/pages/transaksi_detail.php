<?php include __DIR__ . '/../layout/header.php'; ?>

<h2 class="text-2xl font-bold text-green-700 mb-4">Detail Transaksi #<?= $transaksi['id_transaksi'] ?></h2>

<div class="bg-white p-4 rounded shadow mb-4">
    <p><strong>Penyewa:</strong> <?= $transaksi['nama_penyewa'] ?></p>
    <p><strong>Tanggal Sewa:</strong> <?= $transaksi['tanggal_sewa'] ?></p>
    <p><strong>Tanggal Kembali:</strong> <?= $transaksi['tanggal_kembali'] ?></p>
    <p><strong>Total:</strong> Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></p>
</div>

<table class="min-w-full bg-white border">
    <thead class="bg-green-700 text-white">
        <tr>
            <th class="py-2 px-4">Nama Alat</th>
            <th class="py-2 px-4">Jumlah</th>
            <th class="py-2 px-4">Harga Sewa</th>
            <th class="py-2 px-4">Subtotal</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($detail as $d): ?>
        <tr class="border-b">
            <td class="py-2 px-4"><?= $d['nama_alat'] ?></td>
            <td class="py-2 px-4"><?= $d['jumlah'] ?></td>
            <td class="py-2 px-4">Rp <?= number_format($d['harga_sewa'], 0, ',', '.') ?></td>
            <td class="py-2 px-4">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<a href="?page=transaksi" class="mt-4 inline-block bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>

<?php include __DIR__ . '/../layout/footer.php'; ?>
