<?php
require_once 'BaseModel.php';

class PembayaranModel extends BaseModel {
    public function getAll() {
        $sql = "
            SELECT p.*, t.id_transaksi, py.nama_penyewa, t.total 
            FROM pembayaran p
            JOIN transaksi t ON p.id_transaksi = t.id_transaksi
            JOIN penyewa py ON t.id_penyewa = py.id_penyewa
            ORDER BY p.id_pembayaran DESC
        ";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getByTransaksi($id_transaksi) {
        $stmt = $this->db->prepare("SELECT * FROM pembayaran WHERE id_transaksi=?");
        $stmt->bind_param("i", $id_transaksi);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("
            INSERT INTO pembayaran (id_transaksi, tanggal_bayar, metode, status, bukti)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("issss", $data['id_transaksi'], $data['tanggal_bayar'], $data['metode'], $data['status'], $data['bukti']);
        return $stmt->execute();
    }

    public function updateStatus($id_transaksi, $status) {
        $stmt = $this->db->prepare("UPDATE pembayaran SET status=? WHERE id_transaksi=?");
        $stmt->bind_param("si", $status, $id_transaksi);
        return $stmt->execute();
    }

    public function getTotalPendapatan() {
        $query = "
            SELECT SUM(t.total) AS pendapatan
            FROM transaksi t
            JOIN pembayaran p ON t.id_transaksi = p.id_transaksi
            WHERE p.status = 'Lunas'
        ";
        $result = $this->db->query($query);
        $row = $result->fetch_assoc();
        return $row['pendapatan'] ?? 0;
    }
}
?>
