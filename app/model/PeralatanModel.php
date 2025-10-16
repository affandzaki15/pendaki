<?php
require_once 'BaseModel.php';

class PeralatanModel extends BaseModel {
    public function getAll() {
        $result = $this->db->query("SELECT * FROM peralatan");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM peralatan WHERE id_peralatan = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

   public function insert($data) {
    $stmt = $this->db->prepare("INSERT INTO peralatan (nama_alat, stok, harga_sewa, kondisi) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sids", $data['nama_alat'], $data['stok'], $data['harga_sewa'], $data['kondisi']);
    return $stmt->execute();
}

public function update($id, $data) {
    $stmt = $this->db->prepare("UPDATE peralatan SET nama_alat=?, stok=?, harga_sewa=?, kondisi=? WHERE id_peralatan=?");
    $stmt->bind_param("sidsi", $data['nama_alat'], $data['stok'], $data['harga_sewa'], $data['kondisi'], $id);
    return $stmt->execute();
}

public function delete($id) {
    $stmt = $this->db->prepare("DELETE FROM peralatan WHERE id_peralatan=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

        public function kurangiStok($id, $jumlah) {
        $stmt = $this->db->prepare("UPDATE peralatan SET stok = stok - ? WHERE id_peralatan = ?");
        $stmt->bind_param("ii", $jumlah, $id);
        return $stmt->execute();
    }
    
}
?>
