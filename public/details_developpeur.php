<?php
require_once '../controllers/DeveloppeurController.php';

$data = (new DeveloppeurController())->show($_GET['id']);

include '../views/developpeurs/details.php';
