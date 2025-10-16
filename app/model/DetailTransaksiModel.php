<?php
require_once 'BaseModel.php';

class DetailTransaksiModel extends BaseModel {
    // 🔹 Ambil semua detail berdasarkan ID transaksi
    public function getByTransaksi($id_transaksi) {
        $stmt = $this->db->prepare("
            SELECT d.*, p.nama_alat, p.harga_sewa 
            FROM detail_transaksi d 
            JOIN peralatan p ON d.id_peralatan = p.id_peralatan 
            WHERE d.id_transaksi = ?
        ");
        $stmt->bind_param("i", $id_transaksi);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 🔹 Tambah item detail baru
    public function insert($data) {
        $stmt = $this->db->prepare("
            INSERT INTO detail_transaksi (id_transaksi, id_peralatan, jumlah, subtotal)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiid", $data['id_transaksi'], $data['id_peralatan'], $data['jumlah'], $data['subtotal']);
        return $stmt->execute();
    }

    // ✅ Tambahan penting — ambil satu baris detail (by ID)
    public function getById($id_detail) {
        $stmt = $this->db->prepare("
            SELECT d.*, p.nama_alat, p.harga_sewa 
            FROM detail_transaksi d
            JOIN peralatan p ON d.id_peralatan = p.id_peralatan
            WHERE d.id_detail_transaksi = ?
        ");
        $stmt->bind_param("i", $id_detail);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // ✅ Tambahan penting — hapus satu baris detail
    public function delete($id_detail) {
        $stmt = $this->db->prepare("DELETE FROM detail_transaksi WHERE id_detail_transaksi = ?");
        $stmt->bind_param("i", $id_detail);
        return $stmt->execute();
    }
}
?>
