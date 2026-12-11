<?php
/**
 * Point d'entrée principal de l'application Touche pas au klaxon.
 */

// Chargement de la configuration, du modèle et du contrôleur.
require_once 'app/config/database.php';
require_once 'app/models/Trajet.php';
require_once 'app/controllers/TrajetController.php';

// Initialisation du modèle Trajet avec la connexion PDO.
$trajet = new Trajet($pdo);

// Initialisation du contrôleur avec le modèle Trajet.
$controller = new TrajetController($trajet);

// Appel du contrôleur pour afficher la page d'accueil.
$controller->index();