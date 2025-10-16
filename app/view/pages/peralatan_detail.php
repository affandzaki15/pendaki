<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-6 mt-8">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Detail Peralatan</h2>

    <table class="w-full text-left border-collapse">
        <tr>
            <th class="py-2 px-4 border-b w-1/3">Nama Alat</th>
            <td class="py-2 px-4 border-b"><?= $data['nama_alat'] ?></td>
        </tr>
        <tr>
            <th class="py-2 px-4 border-b">Stok</th>
            <td class="py-2 px-4 border-b"><?= $data['stok'] ?></td>
        </tr>
        <tr>
            <th class="py-2 px-4 border-b">Harga Sewa</th>
            <td class="py-2 px-4 border-b">Rp <?= number_format($data['harga_sewa'], 0, ',', '.') ?>/hari</td>
        </tr>
        <tr>
            <th class="py-2 px-4 border-b">Kondisi</th>
            <td class="py-2 px-4 border-b"><?= $data['kondisi'] ?></td>
        </tr>
    </table>

    <div class="mt-6 flex justify-between">
        <a href="index.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
            ← Kembali
        </a>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            Sewa Sekarang
        </button>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
