
<?php

/**
 * Modèle permettant de consulter les employés
 * et de récupérer leurs informations de connexion.
 *
 * Les comptes employés sont fournis par le système RH.
 *
 * @package TouchePasAuKlaxon
 */
class Employe
{
    /**
     * Connexion à la base de données.
     *
     * @var PDO
     */
    private PDO $pdo;

    /**
     * Initialise le modèle Employe.
     *
     * @param PDO $pdo Connexion à la base de données.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère un employé grâce à son adresse e-mail.
     *
     * @param string $email Adresse e-mail.
     * @return array<string, mixed>|null Informations de connexion ou null.
     */
    public function getEmployeByEmail(string $email): ?array
    {
        $sql = "SELECT
                    id_employe,
                    nom,
                    prenom,
                    telephone,
                    email,
                    mot_de_passe,
                    role
                FROM employe
                WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'email' => trim($email)
        ]);

        $employe = $stmt->fetch(PDO::FETCH_ASSOC);

        return $employe !== false ? $employe : null;
    }

    /**
     * Récupère la liste de tous les employés.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllEmployes(): array
    {
        $sql = "SELECT
                    id_employe,
                    nom,
                    prenom,
                    email,
                    role
                FROM employe
                ORDER BY nom ASC, prenom ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un employé grâce à son identifiant.
     *
     * @param int $id Identifiant de l'employé.
     * @return array<string, mixed>|null Informations de l'employé ou null.
     */
    public function getEmployeById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $sql = "SELECT
                    id_employe,
                    nom,
                    prenom,
                    telephone,
                    email,
                    role
                FROM employe
                WHERE id_employe = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        $employe = $stmt->fetch(PDO::FETCH_ASSOC);

        return $employe !== false ? $employe : null;
    }
}
