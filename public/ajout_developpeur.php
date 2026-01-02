<?php
require_once '../controllers/DeveloppeurController.php';

$controller = new DeveloppeurController();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        $_POST['nom'],
        $_POST['email'],
        password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT),
        $_POST['specialite'],
        $_FILES['image']['name']
    ];

    if ($controller->store($data)) {
        header("Location: liste_developpeurs.php");
        exit;
    } else {
        $error = "Erreur lors de l'ajout";
    }
}
?>

<?php include '../views/developpeurs/form.php'; ?>
