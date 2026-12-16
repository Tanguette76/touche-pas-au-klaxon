
<?php

/**
 * Configuration et initialisation de la connexion
 * à la base de données avec PDO.
 *
 * @package TouchePasAuKlaxon
 */

// Paramètres de connexion.
$host = 'localhost';
$dbname = 'touche_pas_au_klaxon';
$username = 'root';
$password = '';

// Construction de la chaîne de connexion.
$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

// Options PDO.
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_STRINGIFY_FETCHES => false
];

// Initialisation de la connexion.
$pdo = new PDO(
    $dsn,
    $username,
    $password,
    $options
);
