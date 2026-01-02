<?php
require_once '../controllers/DeveloppeurController.php';

$controller = new DeveloppeurController();

$nom = $_GET['nom'] ?? null;
$projet = $_GET['projet'] ?? null;

$developpeurs = $controller->index($nom, $projet);

include '../views/developpeurs/liste.php';
