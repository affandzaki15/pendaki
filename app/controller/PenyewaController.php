<?php
require_once __DIR__ . '/../model/PenyewaModel.php';

class PenyewaController {
    private $model;

    public function __construct() {
        $this->model = new PenyewaModel();
    }

    public function index() {
        $data = $this->model->getAll();
        include __DIR__ . '/../view/pages/penyewa_list.php';
    }

    public function create() {
        include __DIR__ . '/../view/pages/penyewa_form.php';
    }

    public function store() {
        $this->model->insert($_POST);
        header("Location: ?page=penyewa");
    }

    public function edit($id) {
        $penyewa = $this->model->getById($id);
        include __DIR__ . '/../view/pages/penyewa_form.php';
    }

    public function update($id) {
        $this->model->update($id, $_POST);
        header("Location: ?page=penyewa");
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: ?page=penyewa");
    }
}
?>
