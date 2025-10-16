<?php
require_once 'BaseModel.php';

class TransaksiModel extends BaseModel {
    public function getAllWithJoin() {
        $sql = "
            SELECT t.*, p.nama_penyewa, a.username AS admin
            FROM transaksi t
            JOIN penyewa p ON t.id_penyewa = p.id_penyewa
            JOIN admin a ON t.id_admin = a.id_admin
            ORDER BY t.id_transaksi DESC
        ";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($data) {
        $stmt = $this->db->prepare("
            INSERT INTO transaksi (id_admin, id_penyewa, tanggal_sewa, tanggal_kembali, total)
            VALUES (?, ?, ?, ?, ?)
        ");
       $stmt->bind_param("iissd",
    $data['id_admin'],
    $data['id_penyewa'],
    $data['tanggal_sewa'],
    $data['tanggal_kembali'],
    $data['total']
);

        $stmt->execute();
        return $this->db->insert_id; // ✅ return id transaksi
    }

    public function hitungTotal($id_transaksi) {
        $result = $this->db->query("SELECT SUM(subtotal) AS total FROM detail_transaksi WHERE id_transaksi = $id_transaksi");
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }

    public function updateTotal($id_transaksi, $total) {
        $stmt = $this->db->prepare("UPDATE transaksi SET total=? WHERE id_transaksi=?");
        $stmt->bind_param("di", $total, $id_transaksi);
        return $stmt->execute();
    }

    public function getByIdWithJoin($id) {
        $stmt = $this->db->prepare("
            SELECT t.*, p.nama_penyewa, a.username AS admin
            FROM transaksi t
            JOIN penyewa p ON t.id_penyewa = p.id_penyewa
            JOIN admin a ON t.id_admin = a.id_admin
            WHERE t.id_transaksi = ?
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

   public function delete($id_detail) {
    $stmt = $this->db->prepare("DELETE FROM detail_transaksi WHERE id_detail_transaksi=?");
    $stmt->bind_param("i", $id_detail);
    return $stmt->execute();
}

    public function getAll() {
    return $this->db->query("SELECT * FROM transaksi")->fetch_all(MYSQLI_ASSOC);
}
public function getById($id) {
    $stmt = $this->db->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
public function kurangiTotal($id_transaksi, $subtotal) {
    $stmt = $this->db->prepare("UPDATE transaksi SET total = total - ? WHERE id_transaksi = ?");
    $stmt->bind_param("di", $subtotal, $id_transaksi);
    return $stmt->execute();
}


}
?>
