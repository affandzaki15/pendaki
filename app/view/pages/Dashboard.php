<?php include __DIR__ . '/../layout/header.php'; ?>

<h2 class="text-2xl font-bold text-green-700 mb-4">Dashboard</h2>

<!-- ✅ Sapaan Admin -->
<div class="bg-white shadow p-4 rounded-lg mb-6">
    <h3 class="text-lg text-gray-700">
        👋 Selamat Datang, 
        <span class="font-semibold text-green-700">
            <?= ucfirst($_SESSION['admin']['nama_admin'] ?? 'Admin') ?>
        </span>!
    </h3>
</div>

<!-- Statistik -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white p-4 shadow rounded-lg text-center border-t-4 border-green-600">
        <h3 class="text-lg font-semibold">Total Alat</h3>
        <p class="text-3xl font-bold mt-2"><?= $totalAlat ?></p>
    </div>
    <div class="bg-white p-4 shadow rounded-lg text-center border-t-4 border-blue-600">
        <h3 class="text-lg font-semibold">Total Penyewa</h3>
        <p class="text-3xl font-bold mt-2"><?= $totalPenyewa ?></p>
    </div>
    <div class="bg-white p-4 shadow rounded-lg text-center border-t-4 border-yellow-600">
        <h3 class="text-lg font-semibold">Total Transaksi</h3>
        <p class="text-3xl font-bold mt-2"><?= $totalTransaksi ?></p>
    </div>
    <div class="bg-white p-4 shadow rounded-lg text-center border-t-4 border-red-600">
        <h3 class="text-lg font-semibold">Pendapatan</h3>
        <p class="text-3xl font-bold mt-2">Rp <?= number_format($pendapatan, 0, ',', '.') ?></p>
    </div>
</div>



<?php include __DIR__ . '/../layout/footer.php'; ?>
