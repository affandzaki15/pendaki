<?php
require_once __DIR__ . '/../model/AdminModel.php';

class AdminController {
    private $model;

    public function __construct() {
        $this->model = new AdminModel();
    }

    public function index() {
        $data = $this->model->getAll();
        include __DIR__ . '/../view/pages/admin_list.php';
    }
}
?>
