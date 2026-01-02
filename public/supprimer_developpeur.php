<?php
require_once '../controllers/DeveloppeurController.php';

if (isset($_GET['id'])) {
    (new DeveloppeurController())->destroy($_GET['id']);
}

header("Location: liste_developpeurs.php");
exit;
