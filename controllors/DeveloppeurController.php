<?php
require_once __DIR__ . '/../models/Developpeur.php';

class DeveloppeurController {
    private $model;

    public function __construct() {
        $this->model = new Developpeur();
    }

    public function index($nom = null, $projetId = null) {
        return $this->model->getAll($nom, $projetId);
    }

    public function show($id) {
        return [
            'developpeur' => $this->model->getById($id),
            'projets' => $this->model->getProjects($id)
        ];
    }

    public function store($data) {
        return $this->model->create($data);
    }

    public function update($id, $data) {
        return $this->model->update($id, $data);
    }

    public function destroy($id) {
        return $this->model->delete($id);
    }
}
