<?php
require_once __DIR__ . '/../core/Database.php';

class Technologie {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $sql = "
        SELECT t.*, COUNT(pt.projet_id) AS nb_projets
        FROM technologies t
        LEFT JOIN projet_technologie pt ON t.id = pt.technologie_id
        GROUP BY t.id
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM technologies WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getProjects($id) {
        $sql = "
        SELECT p.titre, p.statut
        FROM projet_technologie pt
        JOIN projets p ON p.id = pt.projet_id
        WHERE pt.technologie_id = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO technologies (nom, description) VALUES (?,?)"
        );
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE technologies SET nom=?, description=? WHERE id=?"
        );
        return $stmt->execute([...$data, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM technologies WHERE id=?");
        return $stmt->execute([$id]);
    }
}
