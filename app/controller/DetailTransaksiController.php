<?php
require_once __DIR__ . '/../model/DetailTransaksiModel.php';
require_once __DIR__ . '/../model/PeralatanModel.php';
require_once __DIR__ . '/../model/TransaksiModel.php';

class DetailTransaksiController {
    private $detailModel;
    private $peralatanModel;
    private $transaksiModel;

    public function __construct() {
        $this->detailModel = new DetailTransaksiModel();
        $this->peralatanModel = new PeralatanModel();
        $this->transaksiModel = new TransaksiModel();
    }

    public function index($id_transaksi) {
        $transaksi = $this->transaksiModel->getById($id_transaksi);
        $detail = $this->detailModel->getByTransaksi($id_transaksi);
        $alat = $this->peralatanModel->getAll();

        include __DIR__ . '/../view/pages/detail_transaksi_list.php';
    }

    public function store($id_transaksi) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_peralatan = $_POST['id_peralatan'];
            $jumlah = $_POST['jumlah'];

            $alat = $this->peralatanModel->getById($id_peralatan);
            $subtotal = $alat['harga_sewa'] * $jumlah;

            // simpan detail
            $this->detailModel->insert([
                'id_transaksi' => $id_transaksi,
                'id_peralatan' => $id_peralatan,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal
            ]);

            // kurangi stok
            $this->peralatanModel->kurangiStok($id_peralatan, $jumlah);

            // update total
            $transaksi = $this->transaksiModel->getById($id_transaksi);
            $total_baru = $transaksi['total'] + $subtotal;
            $this->transaksiModel->updateTotal($id_transaksi, $total_baru);

            header("Location: ?page=detail_transaksi&id=$id_transaksi");
            exit;
        }
    }

    public function delete($id_detail, $id_transaksi) {
        $detail = $this->detailModel->getById($id_detail);
        $this->detailModel->delete($id_detail);
        $this->transaksiModel->kurangiTotal($id_transaksi, $detail['subtotal']);

        header("Location: ?page=detail_transaksi&id=$id_transaksi");
        exit;
    }
}
?>
