<?php
require_once __DIR__ . '/../model/PeralatanModel.php';

class PeralatanController {
    private $model;

    public function __construct() {
        $this->model = new PeralatanModel();
    }

    public function index() {
        $data = $this->model->getAll();
        include __DIR__ . '/../view/pages/peralatan_list.php';
    }

    public function create() {
        include __DIR__ . '/../view/pages/peralatan_form.php';
    }

    public function store() {
        $this->model->insert($_POST);
        header("Location: ?page=peralatan");
    }

    public function edit($id) {
        $alat = $this->model->getById($id);
        include __DIR__ . '/../view/pages/peralatan_form.php';
    }

    public function update($id) {
        $this->model->update($id, $_POST);
        header("Location: ?page=peralatan");
    }

    public function delete($id) {
        $this->model->delete($id);
        header("Location: ?page=peralatan");
    }
}
?>
