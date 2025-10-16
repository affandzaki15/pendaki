<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rental Pendaki</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="bg-green-700 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <span class="text-2xl font-bold tracking-wide">🏔️ Rental Pendaki</span>
            <a href="?page=dashboard" class="hover:text-gray-200">Dashboard</a>
            <a href="?page=penyewa" class="hover:text-gray-200">Penyewa</a>
            <a href="?page=peralatan" class="hover:text-gray-200">Peralatan</a>
            <a href="?page=transaksi" class="hover:text-gray-200">Transaksi</a>
            <a href="?page=pembayaran" class="hover:text-gray-200">Pembayaran</a>
        </div>

        <div>
            <a href="?page=auth&action=logout" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">Logout</a>
        </div>
    </div>
</nav>

<!-- ✅ Content Wrapper (buat isi utama) -->
<main class="flex-grow max-w-7xl mx-auto mt-6 px-4 w-full">
