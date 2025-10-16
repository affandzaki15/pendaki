<?php
session_start();

// AUTOLOAD CONTROLLER
spl_autoload_register(function ($class) {
    if (file_exists("app/controller/$class.php")) {
        require_once "app/controller/$class.php";
    }
});

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Proteksi halaman (selain login)
if (!isset($_SESSION['admin']) && $page !== 'auth') {
    header("Location: ?page=auth&action=login");
    exit;
}

// Routing dinamis
switch ($page) {
    case 'auth':
        $controller = new AuthController();
        break;
    case 'peralatan':
        $controller = new PeralatanController();
        break;
    case 'penyewa':
        $controller = new PenyewaController();
        break;
    case 'transaksi':
        $controller = new TransaksiController();
        break;
    case 'detail_transaksi':
        $controller = new DetailTransaksiController();
        break;
    case 'pembayaran':
        $controller = new PembayaranController();
        break;
    default:
        $controller = new DashboardController();
}

// Jalankan aksi dinamis
if (method_exists($controller, $action)) {
    if ($id) {
        $controller->$action($id);
    } else {
        $controller->$action();
    }
} else {
    echo "<h2 class='text-center mt-10 text-red-600'> Aksi '$action' tidak ditemukan di controller '$page'</h2>";
}
?>
