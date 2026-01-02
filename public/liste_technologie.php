<?php
require_once '../controllers/TechnologieController.php';

$technologies = (new TechnologieController())->index();

include '../views/technologies/liste.php';
