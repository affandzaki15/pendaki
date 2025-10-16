<?php
require_once 'BaseModel.php';

class AdminModel extends BaseModel {
    public function getAll() {
        return $this->db->query("SELECT * FROM admin")->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE id_admin=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function checkLogin($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM admin WHERE username=? AND password=MD5(?)");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
