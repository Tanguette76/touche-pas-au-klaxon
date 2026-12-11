<?php

/**
 * Modèle permettant de gérer les employés
 * et leurs interactions avec la base de données.
 */
class Employe
{
/**
 * Connexion à la base de données.
 */
    private PDO $pdo;

    /**
 * Initialise le modèle Employe avec une connexion PDO.
 *
 * @param PDO $pdo Connexion à la base de données.
 */
    public function __construct(PDO $pdo)

    {
        $this->pdo = $pdo;
    }

    public function getEmployeByEmail(string $email): ?array
    {
     $sql = "SELECT * FROM employe WHERE email = :email";
     $stmt = $this->pdo->prepare($sql);
     $stmt->execute(['email' => $email]);
     $employe = $stmt->fetch(PDO::FETCH_ASSOC);
     if ($employe === false) {
     return null;
    }
    return $employe;
    }
}