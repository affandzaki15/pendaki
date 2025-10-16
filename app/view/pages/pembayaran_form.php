<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-lg mx-auto bg-white p-6 rounded shadow mt-6">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Tambah Pembayaran</h2>

    <form method="POST" action="?page=pembayaran&action=store" enctype="multipart/form-data" class="space-y-3">
        <label class="block">Transaksi</label>
        <select name="id_transaksi" class="border rounded px-3 py-2 w-full" required>
            <option value="">-- Pilih Transaksi --</option>
            <?php foreach ($transaksi as $t): ?>
                <option value="<?= $t['id_transaksi'] ?>">#<?= $t['id_transaksi'] ?> - <?= $t['nama_penyewa'] ?> (Rp <?= number_format($t['total'], 0, ',', '.') ?>)</option>
            <?php endforeach; ?>
        </select>

        <label class="block">Tanggal Bayar</label>
        <input type="date" name="tanggal_bayar" class="border rounded px-3 py-2 w-full" required>

        <label class="block">Metode Pembayaran</label>
        <select name="metode" class="border rounded px-3 py-2 w-full">
            <option>Transfer Bank</option>
            <option>Cash</option>
            <option>QRIS</option>
        </select>

        <label class="block">Status</label>
        <select name="status" class="border rounded px-3 py-2 w-full">
            <option>Belum Lunas</option>
            <option>Lunas</option>
        </select>

        <label class="block">Upload Bukti (Opsional)</label>
        <input type="file" name="bukti" class="border rounded px-3 py-2 w-full">

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan</button>
    </form>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
