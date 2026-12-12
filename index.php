<?php

session_start();
/**
 * Point d'entrée principal de l'application Touche pas au klaxon.
 */

// Chargement de la configuration, du modèle et du contrôleur.
require_once 'app/config/database.php';
require_once 'app/models/Trajet.php';
require_once 'app/controllers/TrajetController.php';
require_once 'app/models/Employe.php';
require_once 'app/controllers/AuthController.php';

// Initialisation du modèle Trajet avec la connexion PDO.
$trajet = new Trajet($pdo);
$employe = new Employe($pdo);

// Initialisation du contrôleur avec le modèle Trajet.
$controller = new TrajetController($trajet);
$authController = new AuthController($employe);
$action = $_GET['action'] ?? 'accueil';
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') 
{
    $authController->login();
}
else 
{
    $controller->index(); // Appel du contrôleur pour afficher la page d'accueil.
}




