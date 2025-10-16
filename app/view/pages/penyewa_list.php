<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="p-6">
    <h2 class="text-2xl font-bold mb-4 text-green-700">Daftar Penyewa</h2>

    <a href="?page=penyewa&action=create" class="bg-green-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah Penyewa</a>

    <table class="min-w-full bg-white border rounded-lg">
        <thead class="bg-green-700 text-white">
            <tr>
                <th class="py-2 px-4">Nama</th>
                <th class="py-2 px-4">Email</th>
                <th class="py-2 px-4">No HP</th>
                <th class="py-2 px-4">Alamat</th>
                <th class="py-2 px-4 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($data as $p): ?>
            <tr class="border-b">
                <td class="py-2 px-4"><?= $p['nama_penyewa'] ?></td>
                <td class="py-2 px-4"><?= $p['email'] ?></td>
                <td class="py-2 px-4"><?= $p['no_hp'] ?></td>
                <td class="py-2 px-4"><?= $p['alamat'] ?></td>
                <td class="py-2 px-4 text-center">
                    <a href="?page=penyewa&action=edit&id=<?= $p['id_penyewa'] ?>" class="text-blue-600 hover:underline">Edit</a> |
                    <a href="?page=penyewa&action=delete&id=<?= $p['id_penyewa'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
