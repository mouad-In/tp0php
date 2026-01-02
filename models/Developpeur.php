<?php
require_once __DIR__ . '/../core/Database.php';

class Developpeur {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($nom = null, $projetId = null) {
        $sql = "
        SELECT d.*, COUNT(a.projet_id) AS nb_projets
        FROM developpeurs d
        LEFT JOIN affections a ON d.id = a.developpeur_id
        LEFT JOIN projets p ON p.id = a.projet_id
        WHERE 1=1
        ";

        $params = [];

        if ($nom) {
            $sql .= " AND d.nom LIKE ?";
            $params[] = "%$nom%";
        }

        if ($projetId) {
            $sql .= " AND p.id = ?";
            $params[] = $projetId;
        }

        $sql .= " GROUP BY d.id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM developpeurs WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO developpeurs (nom,email,mot_de_passe,specialite,image)
                VALUES (?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $sql = "UPDATE developpeurs SET nom=?, email=?, specialite=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([...$data, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM developpeurs WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function getProjects($id) {
        $sql = "
        SELECT p.titre, p.statut, a.role, a.date_affectation
        FROM affections a
        JOIN projets p ON p.id = a.projet_id
        WHERE a.developpeur_id = ?
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
