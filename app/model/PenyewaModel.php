<?php
require_once 'BaseModel.php';

class PenyewaModel extends BaseModel {
    public function getAll() {
        return $this->db->query("SELECT * FROM penyewa")->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM penyewa WHERE id_penyewa=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insert($data) {
        $stmt = $this->db->prepare("INSERT INTO penyewa (nama_penyewa, email, no_hp, alamat) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $data['nama_penyewa'], $data['email'], $data['no_hp'], $data['alamat']);
        return $stmt->execute();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE penyewa SET nama_penyewa=?, email=?, no_hp=?, alamat=? WHERE id_penyewa=?");
        $stmt->bind_param("ssssi", $data['nama_penyewa'], $data['email'], $data['no_hp'], $data['alamat'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM penyewa WHERE id_penyewa=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
