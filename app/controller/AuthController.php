<?php
require_once __DIR__ . '/../model/AdminModel.php';

class AuthController {
    private $adminModel;

    public function __construct() {
        $this->adminModel = new AdminModel();
    }

    // Tampilan login
    public function login() {
        include __DIR__ . '/../view/pages/login.php';
    }

    // Proses login
    public function doLogin() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $admin = $this->adminModel->checkLogin($username, $password);

        if ($admin) {
            $_SESSION['admin'] = $admin;
            header("Location: ?page=dashboard");
        } else {
            $error = "Username atau password salah!";
            include __DIR__ . '/../view/pages/login.php';
        }
    }

    // Logout
    public function logout() {
        session_destroy();
        header("Location: ?page=auth&action=login");
        exit;
    }
}
?>
