<?php
require_once '../core/Auth.php';

$auth = new Auth();

if (!$auth->check()) {
    header("Location: login.php");
    exit;
}
?>

<h1>Gestion des Projets</h1>

<ul>
    <li><a href="#">Développeurs</a></li>
    <li><a href="#">Projets</a></li>
    <li><a href="#">Technologies</a></li>
    <li><a href="#">Affectations</a></li>
    <li><a href="logout.php">Déconnexion</a></li>
</ul>

<?php include '../views/home.php'; ?>
