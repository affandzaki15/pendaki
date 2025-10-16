<?php
require_once __DIR__ . '/../model/PembayaranModel.php';
require_once __DIR__ . '/../model/TransaksiModel.php';
require_once __DIR__ . '/../model/PenyewaModel.php';

class PembayaranController {
    private $pembayaranModel;
    private $transaksiModel;
    private $penyewaModel;

    public function __construct() {
        $this->pembayaranModel = new PembayaranModel();
        $this->transaksiModel = new TransaksiModel();
        $this->penyewaModel = new PenyewaModel();
    }

    public function index() {
        $data = $this->pembayaranModel->getAll();
        include __DIR__ . '/../view/pages/pembayaran_list.php';
    }

    public function create() {
        $transaksi = $this->transaksiModel->getAllWithJoin();
        include __DIR__ . '/../view/pages/pembayaran_form.php';
    }

    public function store() {
        $id_transaksi = $_POST['id_transaksi'];
        $tanggal_bayar = $_POST['tanggal_bayar'];
        $metode = $_POST['metode'];
        $status = $_POST['status'];
        $bukti = $_FILES['bukti']['name'];

        if ($bukti) {
            move_uploaded_file($_FILES['bukti']['tmp_name'], 'uploads/' . $bukti);
        }

        $this->pembayaranModel->insert([
            'id_transaksi' => $id_transaksi,
            'tanggal_bayar' => $tanggal_bayar,
            'metode' => $metode,
            'status' => $status,
            'bukti' => $bukti
        ]);

        header("Location: ?page=pembayaran");
    }
}
?>
