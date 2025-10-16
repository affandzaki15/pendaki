<?php
require_once __DIR__ . '/../model/PeralatanModel.php';
require_once __DIR__ . '/../model/PenyewaModel.php';
require_once __DIR__ . '/../model/TransaksiModel.php';
require_once __DIR__ . '/../model/PembayaranModel.php';

class DashboardController {
    private $alatModel;
    private $penyewaModel;
    private $transaksiModel;
    private $pembayaranModel;

    public function __construct() {
        $this->alatModel = new PeralatanModel();
        $this->penyewaModel = new PenyewaModel();
        $this->transaksiModel = new TransaksiModel();
        $this->pembayaranModel = new PembayaranModel();
    }

    public function index() {
        $totalAlat = count($this->alatModel->getAll());
        $totalPenyewa = count($this->penyewaModel->getAll());
        $totalTransaksi = count($this->transaksiModel->getAll());
        $pendapatan = $this->pembayaranModel->getTotalPendapatan();

        include __DIR__ . '/../view/pages/dashboard.php';
    }
}
?>
