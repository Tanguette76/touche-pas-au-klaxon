<?php 

$host = 'localhost';
$dbname = 'touche_pas_au_klaxon';
$username = 'root';
$password = ''; 

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$pdo = new PDO($dsn, $username, $password);
