<?php
require_once '../controllers/DeveloppeurController.php';

$controller = new DeveloppeurController();

$id = $_GET['id'];
$dev = $controller->show($id)['developpeur'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        $_POST['nom'],
        $_POST['email'],
        $_POST['specialite']
    ];

    $controller->update($id, $data);
    header("Location: liste_developpeurs.php");
    exit;
}

include '../views/developpeurs/form.php';
