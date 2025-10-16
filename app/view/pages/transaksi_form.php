<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6 mt-6">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Transaksi Baru</h2>

    <form method="POST" action="?page=transaksi&action=store" class="space-y-4">
        <div>
            <label class="block mb-1 font-medium">Penyewa</label>
            <select name="id_penyewa" class="border rounded px-3 py-2 w-full" required>
                <option value="">-- Pilih Penyewa --</option>
                <?php foreach ($penyewa as $p): ?>
                    <option value="<?= $p['id_penyewa'] ?>"><?= $p['nama_penyewa'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Tanggal Sewa</label>
                <input type="date" name="tanggal_sewa" class="border rounded px-3 py-2 w-full" required>
            </div>
            <div>
                <label class="block mb-1 font-medium">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="border rounded px-3 py-2 w-full" required>
            </div>
        </div>

        <div id="alat-container" class="space-y-2">
            <div class="grid grid-cols-2 gap-3">
                <select name="alat[]" class="border rounded px-3 py-2 w-full" required>
                    <?php foreach ($alat as $a): ?>
                        <option value="<?= $a['id_peralatan'] ?>"><?= $a['nama_alat'] ?> (stok: <?= $a['stok'] ?>)</option>
                    <?php endforeach; ?>
                </select>
                <input type="number" name="jumlah[]" placeholder="Jumlah" class="border rounded px-3 py-2 w-full" min="1" required>
            </div>
        </div>

        <button type="button" onclick="tambahAlat()" class="bg-gray-300 px-3 py-1 rounded">+ Tambah Alat</button>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan Transaksi</button>
    </form>
</div>

<script>
function tambahAlat() {
    const container = document.getElementById('alat-container');
    const newRow = container.firstElementChild.cloneNode(true);
    container.appendChild(newRow);
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
