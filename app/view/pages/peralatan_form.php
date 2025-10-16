<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6 mt-8">
    <h2 class="text-xl font-bold text-green-700 mb-4">
        <?= isset($alat) ? 'Edit Alat' : 'Tambah Alat' ?>
    </h2>

    <form method="POST" action="?page=peralatan&action=<?= isset($alat) ? 'update&id=' . $alat['id_peralatan'] : 'store' ?>" class="space-y-3">
        <input type="text" name="nama_alat" placeholder="Nama Alat" class="border rounded px-3 py-2 w-full" required value="<?= $alat['nama_alat'] ?? '' ?>">
        <input type="number" name="stok" placeholder="Stok" class="border rounded px-3 py-2 w-full" required value="<?= $alat['stok'] ?? '' ?>">
        <input type="number" name="harga_sewa" placeholder="Harga Sewa" class="border rounded px-3 py-2 w-full" required value="<?= $alat['harga_sewa'] ?? '' ?>">
        <select name="kondisi" class="border rounded px-3 py-2 w-full">
            <option value="Baik" <?= (isset($alat) && $alat['kondisi'] == 'Baik') ? 'selected' : '' ?>>Baik</option>
            <option value="Rusak" <?= (isset($alat) && $alat['kondisi'] == 'Rusak') ? 'selected' : '' ?>>Rusak</option>
        </select>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan</button>
        <a href="index.php?page=peralatan" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Kembali
        </a>
    </form>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>