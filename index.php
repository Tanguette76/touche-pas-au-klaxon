<?php

require_once 'app/config/database.php';
require_once 'app/models/Trajet.php';
require_once 'app/controllers/TrajetController.php';
$trajet = new Trajet($pdo);
$controller = new TrajetController($trajet);
$controller ->index();