<?php
require_once 'app/config/database.php';
$db = new Database();

if ($db->conn) {
    echo "✅ Koneksi ke database berhasil!";
}
?>
