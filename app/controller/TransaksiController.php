<?php
require_once __DIR__ . '/../model/TransaksiModel.php';
require_once __DIR__ . '/../model/PenyewaModel.php';
require_once __DIR__ . '/../model/PeralatanModel.php';
require_once __DIR__ . '/../model/DetailTransaksiModel.php';

class TransaksiController {
    private $transaksiModel;
    private $penyewaModel;
    private $peralatanModel;
    private $detailModel;

    public function __construct() {
        $this->transaksiModel = new TransaksiModel();
        $this->penyewaModel = new PenyewaModel();
        $this->peralatanModel = new PeralatanModel();
        $this->detailModel = new DetailTransaksiModel();
    }

    public function index() {
        $data = $this->transaksiModel->getAllWithJoin();
        include __DIR__ . '/../view/pages/transaksi_list.php';
    }

    public function create() {
        $penyewa = $this->penyewaModel->getAll();
        $alat = $this->peralatanModel->getAll();
        include __DIR__ . '/../view/pages/transaksi_form.php';
    }

    public function store() {
        $id_admin = $_SESSION['admin']['id_admin'];
        $id_penyewa = $_POST['id_penyewa'];
        $tanggal_sewa = $_POST['tanggal_sewa'];
        $tanggal_kembali = $_POST['tanggal_kembali'];

        // ✅ buat transaksi baru & ambil ID terakhir
        $id_transaksi = $this->transaksiModel->insert([
            'id_admin' => $id_admin,
            'id_penyewa' => $id_penyewa,
            'tanggal_sewa' => $tanggal_sewa,
            'tanggal_kembali' => $tanggal_kembali,
            'total' => 0
        ]);

        // ✅ simpan detail peralatan
        foreach ($_POST['alat'] as $i => $id_alat) {
            $jumlah = $_POST['jumlah'][$i];
            $alat = $this->peralatanModel->getById($id_alat);
            $subtotal = $alat['harga_sewa'] * $jumlah;

            $this->detailModel->insert([
                'id_transaksi' => $id_transaksi,
                'id_peralatan' => $id_alat,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal
            ]);

            // ✅ Kurangi stok
            $this->peralatanModel->kurangiStok($id_alat, $jumlah);
        }

        // ✅ hitung total transaksi
        $total = $this->transaksiModel->hitungTotal($id_transaksi);
        $this->transaksiModel->updateTotal($id_transaksi, $total);

        header("Location: ?page=transaksi");
        exit;
    }

    public function detail($id) {
        $transaksi = $this->transaksiModel->getByIdWithJoin($id);
        $detail = $this->detailModel->getByTransaksi($id);
        include __DIR__ . '/../view/pages/transaksi_detail.php';
    }

    public function delete($id) {
        $this->transaksiModel->delete($id);
        header("Location: ?page=transaksi");
    }
}
?>
