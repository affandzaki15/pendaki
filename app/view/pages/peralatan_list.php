<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="p-6">
    <h2 class="text-2xl font-bold mb-4 text-green-700">Data Peralatan</h2>

    <a href="?page=peralatan&action=create" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah Alat</a>

    <table class="min-w-full bg-white border">
        <thead class="bg-green-700 text-white">
            <tr>
                <th class="py-2 px-4">Nama Alat</th>
                <th class="py-2 px-4">Stok</th>
                <th class="py-2 px-4">Harga Sewa</th>
                <th class="py-2 px-4">Kondisi</th>
                <th class="py-2 px-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($data as $a): ?>
            <tr class="border-b">
                <td class="py-2 px-4"><?= $a['nama_alat'] ?></td>
                <td class="py-2 px-4"><?= $a['stok'] ?></td>
                <td class="py-2 px-4">Rp <?= number_format($a['harga_sewa'], 0, ',', '.') ?></td>
                <td class="py-2 px-4"><?= $a['kondisi'] ?></td>
                <td class="py-2 px-4 text-center">
                    <a href="?page=peralatan&action=edit&id=<?= $a['id_peralatan'] ?>" class="text-blue-600 hover:underline">Edit</a> |
                    <a href="?page=peralatan&action=delete&id=<?= $a['id_peralatan'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Hapus alat ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
