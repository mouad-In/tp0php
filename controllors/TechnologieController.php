<?php
require_once __DIR__ . '/../models/Technologie.php';

class TechnologieController {
    private $model;

    public function __construct() {
        $this->model = new Technologie();
    }

    public function index() {
        return $this->model->getAll();
    }

    public function show($id) {
        return [
            'technologie' => $this->model->getById($id),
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
