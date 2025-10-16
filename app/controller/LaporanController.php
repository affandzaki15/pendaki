<?php
require_once __DIR__ . '/../model/TransaksiModel.php';

class LaporanController {
    private $transaksiModel;

    public function __construct() {
        $this->transaksiModel = new TransaksiModel();
    }

    public function index() {
        $data = $this->transaksiModel->getAllWithJoin();
        include __DIR__ . '/../view/pages/laporan.php';
    }
}
?>
