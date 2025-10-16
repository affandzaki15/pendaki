<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-lg mx-auto bg-white shadow-md rounded-lg p-6 mt-8">
    <h2 class="text-xl font-bold text-green-700 mb-4">
        <?= isset($penyewa) ? 'Edit Penyewa' : 'Tambah Penyewa' ?>
    </h2>

    <form method="POST" action="?page=penyewa&action=<?= isset($penyewa) ? 'update&id='.$penyewa['id_penyewa'] : 'store' ?>" class="space-y-3">
        <input type="text" name="nama_penyewa" placeholder="Nama Penyewa" class="border rounded px-3 py-2 w-full" required value="<?= $penyewa['nama_penyewa'] ?? '' ?>">
        <input type="email" name="email" placeholder="Email" class="border rounded px-3 py-2 w-full" required value="<?= $penyewa['email'] ?? '' ?>">
        <input type="text" name="no_hp" placeholder="No HP" class="border rounded px-3 py-2 w-full" required value="<?= $penyewa['no_hp'] ?? '' ?>">
        <textarea name="alamat" placeholder="Alamat" class="border rounded px-3 py-2 w-full"><?= $penyewa['alamat'] ?? '' ?></textarea>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Simpan</button>
    </form>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
