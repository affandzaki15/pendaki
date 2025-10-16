<?php include __DIR__ . '/../layout/header.php'; ?>

<h2 class="text-2xl font-bold text-green-700 mb-4">Data Pembayaran</h2>

<a href="?page=pembayaran&action=create" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah Pembayaran</a>

<table class="min-w-full bg-white border rounded">
    <thead class="bg-green-700 text-white">
        <tr>
            <th class="py-2 px-4">Transaksi</th>
            <th class="py-2 px-4">Penyewa</th>
            <th class="py-2 px-4">Tanggal Bayar</th>
            <th class="py-2 px-4">Metode</th>
            <th class="py-2 px-4">Status</th>
            <th class="py-2 px-4">Total</th>
            <th class="py-2 px-4">Bukti</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($data as $p): ?>
        <tr class="border-b">
            <td class="py-2 px-4">#<?= $p['id_transaksi'] ?></td>
            <td class="py-2 px-4"><?= $p['nama_penyewa'] ?></td>
            <td class="py-2 px-4"><?= $p['tanggal_bayar'] ?></td>
            <td class="py-2 px-4"><?= $p['metode'] ?></td>
            <td class="py-2 px-4">
                <?php if ($p['status'] == 'Lunas'): ?>
                    <span class="bg-green-500 text-white px-2 py-1 rounded">Lunas</span>
                <?php else: ?>
                    <span class="bg-red-500 text-white px-2 py-1 rounded">Belum</span>
                <?php endif; ?>
            </td>
            <td class="py-2 px-4">Rp <?= number_format($p['total'], 0, ',', '.') ?></td>
            <td class="py-2 px-4">
                <?php if ($p['bukti']): ?>
                    <a href="uploads/<?= $p['bukti'] ?>" target="_blank" class="text-blue-600 hover:underline">Lihat</a>
                <?php else: ?>
                    <span class="text-gray-400">-</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
