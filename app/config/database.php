<?php
/**
 * Configuration et initialisation de la connexion
 * à la base de données avec PDO.
 */

// Paramètres de connexion à la base de données.
$host = 'localhost';
$dbname = 'touche_pas_au_klaxon';
$username = 'root';
$password = '';

// Construction de la chaîne de connexion avec l'encodage UTF-8.
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// Création de la connexion PDO à la base de données.
$pdo = new PDO($dsn, $username, $password);
