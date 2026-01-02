<?php
require_once 'Database.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        session_start();
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM developpeurs WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }

    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit;
    }

    public function check() {
        return isset($_SESSION['user']);
    }
}
