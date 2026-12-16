
<?php

/**
 * Modèle de gestion des trajets, des réservations et des agences.
 *
 * @author Touche pas au klaxon
 */
class Trajet
{
    private PDO $pdo;

    /**
     * Initialise le modèle avec la connexion à la base de données.
     *
     * @param PDO $pdo Connexion PDO.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère les trajets futurs ayant encore des places disponibles.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTrajetsDisponibles(): array
    {
        $sql = "
            SELECT t.*,
                   a1.ville AS agence_depart,
                   a2.ville AS agence_arrivee
            FROM trajet t
            INNER JOIN agence a1 ON t.id_agence_depart = a1.id_agence
            INNER JOIN agence a2 ON t.id_agence_arrivee = a2.id_agence
            WHERE t.nb_places_disponibles > 0
              AND t.date_heure_depart > NOW()
            ORDER BY t.date_heure_depart ASC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    
    /**
     * Ajoute un nouveau trajet.
     *
     * @return bool
     */
    public function ajouterTrajet(
        int $idEmploye,
        int $idAgenceDepart,
        int $idAgenceArrivee,
        string $dateDepart,
        string $dateArrivee,
        int $nbPlaces,
        string $personneContact
    ): bool {
        if (
            $idEmploye <= 0 ||
            $idAgenceDepart <= 0 ||
            $idAgenceArrivee <= 0 ||
            $idAgenceDepart === $idAgenceArrivee ||
            $nbPlaces < 1 ||
            $nbPlaces > 127 ||
            trim($personneContact) === '' ||
            !$this->datesValides($dateDepart, $dateArrivee)
        ) {
            return false;
        }

        $sql = "
            INSERT INTO trajet (
                id_employe,
                id_agence_depart,
                id_agence_arrivee,
                date_heure_depart,
                date_heure_arrivee,
                nb_places_total,
                nb_places_disponibles,
                personne_contact
            )
            VALUES (
                :id_employe,
                :id_agence_depart,
                :id_agence_arrivee,
                :date_depart,
                :date_arrivee,
                :nb_places_total,
                :nb_places_disponibles,
                :personne_contact
            )
        ";

        try {
            $stmt = $this->pdo->prepare($sql);

            return $stmt->execute([
                ':id_employe' => $idEmploye,
                ':id_agence_depart' => $idAgenceDepart,
                ':id_agence_arrivee' => $idAgenceArrivee,
                ':date_depart' => $dateDepart,
                ':date_arrivee' => $dateArrivee,
                ':nb_places_total' => $nbPlaces,
                ':nb_places_disponibles' => $nbPlaces,
                ':personne_contact' => trim($personneContact)
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }


    /**
     * Réserve une place sur un trajet.
     */
    public function reserverTrajet(int $idTrajet, int $idEmploye): bool
    {
        if ($idTrajet <= 0 || $idEmploye <= 0) {
            return false;
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT id_employe
                FROM trajet
                WHERE id_trajet = :id
                  AND nb_places_disponibles > 0
                  AND date_heure_depart > NOW()
                FOR UPDATE
            ");

            $stmt->execute([':id' => $idTrajet]);
            $trajet = $stmt->fetch();

            if (
                !$trajet ||
                (int) $trajet['id_employe'] === $idEmploye
            ) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                INSERT INTO reservation (id_trajet, id_employe)
                VALUES (:trajet, :employe)
            ");

            $stmt->execute([
                ':trajet' => $idTrajet,
                ':employe' => $idEmploye
            ]);

            $stmt = $this->pdo->prepare("
                UPDATE trajet
                SET nb_places_disponibles = nb_places_disponibles - 1
                WHERE id_trajet = :id
            ");

            $stmt->execute([':id' => $idTrajet]);

            $this->pdo->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }

    /**
     * Récupère toutes les agences.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllAgences(): array
    {
        return $this->pdo
            ->query("SELECT * FROM agence ORDER BY ville ASC")
            ->fetchAll();
    }

    /**
     * Récupère une agence par son identifiant.
     *
     * @return array<string, mixed>|null
     */
    public function getAgenceById(int $idAgence): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM agence WHERE id_agence = :id
        ");

        $stmt->execute([':id' => $idAgence]);
        $agence = $stmt->fetch();

        return $agence !== false ? $agence : null;
    }

    /**
     * Ajoute une agence.
     */
    public function ajouterAgence(string $nom): bool
    {
        $nom = trim($nom);

        if ($nom === '' || mb_strlen($nom) > 70) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO agence (ville) VALUES (:ville)
            ");

            return $stmt->execute([':ville' => $nom]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Modifie une agence.
     */
    public function modifierAgence(int $idAgence, string $nom): bool
    {
        $nom = trim($nom);

        if ($idAgence <= 0 || $nom === '' || mb_strlen($nom) > 70) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare("
                UPDATE agence SET ville = :ville
                WHERE id_agence = :id
            ");

            $stmt->execute([
                ':ville' => $nom,
                ':id' => $idAgence
            ]);

            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Supprime une agence si elle n'est pas utilisée.
     */
    public function supprimerAgence(int $idAgence): bool
    {
        if ($idAgence <= 0) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare("
                DELETE FROM agence WHERE id_agence = :id
            ");

            $stmt->execute([':id' => $idAgence]);

            return $stmt->rowCount() === 1;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Récupère les réservations d'un employé.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMesReservations(int $idEmploye): array
    {
        $sql = "
            SELECT r.*,
                   t.date_heure_depart,
                   t.date_heure_arrivee,
                   t.nb_places_disponibles,
                   a1.ville AS agence_depart,
                   a2.ville AS agence_arrivee
            FROM reservation r
            INNER JOIN trajet t ON r.id_trajet = t.id_trajet
            INNER JOIN agence a1 ON t.id_agence_depart = a1.id_agence
            INNER JOIN agence a2 ON t.id_agence_arrivee = a2.id_agence
            WHERE r.id_employe = :id
            ORDER BY t.date_heure_depart ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idEmploye]);

        return $stmt->fetchAll();
    }

    /**
     * Annule une réservation et restitue une place.
     */
    public function annulerReservation(
        int $idReservation,
        int $idEmploye
    ): bool {
        if ($idReservation <= 0 || $idEmploye <= 0) {
            return false;
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT id_trajet
                FROM reservation
                WHERE id_reservation = :id
                  AND id_employe = :employe
            ");

            $stmt->execute([
                ':id' => $idReservation,
                ':employe' => $idEmploye
            ]);

            $reservation = $stmt->fetch();

            if (!$reservation) {
                $this->pdo->rollBack();
                return false;
            }

            $idTrajet = (int) $reservation['id_trajet'];

            $stmt = $this->pdo->prepare("
                SELECT nb_places_total, nb_places_disponibles
                FROM trajet
                WHERE id_trajet = :id
                FOR UPDATE
            ");

            $stmt->execute([':id' => $idTrajet]);
            $trajet = $stmt->fetch();

            if (
                !$trajet ||
                (int) $trajet['nb_places_disponibles'] >=
                (int) $trajet['nb_places_total']
            ) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                DELETE FROM reservation
                WHERE id_reservation = :id
                  AND id_employe = :employe
            ");

            $stmt->execute([
                ':id' => $idReservation,
                ':employe' => $idEmploye
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                UPDATE trajet
                SET nb_places_disponibles = nb_places_disponibles + 1
                WHERE id_trajet = :id
            ");

            $stmt->execute([':id' => $idTrajet]);

            $this->pdo->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }

    /**
     * Récupère les trajets proposés par un employé.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getMesTrajets(int $idEmploye): array
    {
        $sql = "
            SELECT t.*,
                   a1.ville AS agence_depart,
                   a2.ville AS agence_arrivee
            FROM trajet t
            INNER JOIN agence a1 ON t.id_agence_depart = a1.id_agence
            INNER JOIN agence a2 ON t.id_agence_arrivee = a2.id_agence
            WHERE t.id_employe = :id
            ORDER BY t.date_heure_depart ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idEmploye]);

        return $stmt->fetchAll();
    }

    /**
     * Supprime un trajet appartenant à un employé,
     * uniquement s'il n'a aucune réservation.
     */
    public function supprimerTrajet(int $idTrajet, int $idEmploye): bool
    {
        if ($idTrajet <= 0 || $idEmploye <= 0) {
            return false;
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT id_trajet
                FROM trajet
                WHERE id_trajet = :trajet
                  AND id_employe = :employe
                FOR UPDATE
            ");

            $stmt->execute([
                ':trajet' => $idTrajet,
                ':employe' => $idEmploye
            ]);

            if (!$stmt->fetch()) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM reservation
                WHERE id_trajet = :id
            ");

            $stmt->execute([':id' => $idTrajet]);

            if ((int) $stmt->fetchColumn() > 0) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                DELETE FROM trajet
                WHERE id_trajet = :trajet
                  AND id_employe = :employe
            ");

            $stmt->execute([
                ':trajet' => $idTrajet,
                ':employe' => $idEmploye
            ]);

            $this->pdo->commit();

            return $stmt->rowCount() === 1;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }

    /**
     * Récupère tous les trajets pour l'administration.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getAllTrajetsAdmin(): array
    {
        $sql = "
            SELECT t.*,
                   a1.ville AS agence_depart,
                   a2.ville AS agence_arrivee,
                   e.nom AS nom_employe,
                   e.prenom AS prenom_employe
            FROM trajet t
            INNER JOIN agence a1 ON t.id_agence_depart = a1.id_agence
            INNER JOIN agence a2 ON t.id_agence_arrivee = a2.id_agence
            INNER JOIN employe e ON t.id_employe = e.id_employe
            ORDER BY t.date_heure_depart DESC
        ";

        return $this->pdo->query($sql)->fetchAll();
    }

    /**
     * Récupère les détails d'un trajet et les coordonnées du conducteur.
     *
     * @return array<string, mixed>|null
     */
    public function getDetailsTrajet(int $idTrajet): ?array
    {
        $sql = "
            SELECT t.*,
                   a1.ville AS agence_depart,
                   a2.ville AS agence_arrivee,
                   e.nom AS nom_employe,
                   e.prenom AS prenom_employe,
                   e.email,
                   e.telephone
            FROM trajet t
            INNER JOIN agence a1 ON t.id_agence_depart = a1.id_agence
            INNER JOIN agence a2 ON t.id_agence_arrivee = a2.id_agence
            INNER JOIN employe e ON t.id_employe = e.id_employe
            WHERE t.id_trajet = :id
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idTrajet]);

        $trajet = $stmt->fetch();

        return $trajet !== false ? $trajet : null;
    }

    /**
     * Supprime un trajet depuis l'administration et ses réservations.
     */
    public function supprimerTrajetAdmin(int $idTrajet): bool
    {
        if ($idTrajet <= 0) {
            return false;
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                DELETE FROM trajet WHERE id_trajet = :id
            ");

            $stmt->execute([':id' => $idTrajet]);
            $supprime = $stmt->rowCount() === 1;

            $this->pdo->commit();

            return $supprime;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }

    /**
     * Récupère un trajet appartenant à un employé pour modification.
     *
     * @return array<string, mixed>|null
     */
    public function getTrajetPourModification(
        int $idTrajet,
        int $idEmploye
    ): ?array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM trajet
            WHERE id_trajet = :trajet
              AND id_employe = :employe
        ");

        $stmt->execute([
            ':trajet' => $idTrajet,
            ':employe' => $idEmploye
        ]);

        $trajet = $stmt->fetch();

        return $trajet !== false ? $trajet : null;
    }

    /**
     * Modifie un trajet appartenant à un employé.
     */
    public function modifierTrajet(
        int $idTrajet,
        int $idEmploye,
        int $idAgenceDepart,
        int $idAgenceArrivee,
        string $dateDepart,
        string $dateArrivee,
        int $nbPlaces,
        string $personneContact
    ): bool {
        if (
            $idTrajet <= 0 ||
            $idEmploye <= 0 ||
            $idAgenceDepart <= 0 ||
            $idAgenceArrivee <= 0 ||
            $idAgenceDepart === $idAgenceArrivee ||
            $nbPlaces < 1 ||
            $nbPlaces > 127 ||
            trim($personneContact) === '' ||
            !$this->datesValides($dateDepart, $dateArrivee)
        ) {
            return false;
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("
                SELECT *
                FROM trajet
                WHERE id_trajet = :trajet
                  AND id_employe = :employe
                FOR UPDATE
            ");

            $stmt->execute([
                ':trajet' => $idTrajet,
                ':employe' => $idEmploye
            ]);

            $trajet = $stmt->fetch();

            if (
                !$trajet ||
                strtotime($trajet['date_heure_depart']) <= time()
            ) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM reservation
                WHERE id_trajet = :id
            ");

            $stmt->execute([':id' => $idTrajet]);
            $nbReservations = (int) $stmt->fetchColumn();

            if ($nbPlaces < $nbReservations) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM agence
                WHERE id_agence IN (:depart, :arrivee)
            ");

            $stmt->execute([
                ':depart' => $idAgenceDepart,
                ':arrivee' => $idAgenceArrivee
            ]);

            if ((int) $stmt->fetchColumn() !== 2) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("
                UPDATE trajet
                SET id_agence_depart = :depart,
                    id_agence_arrivee = :arrivee,
                    date_heure_depart = :date_depart,
                    date_heure_arrivee = :date_arrivee,
                    nb_places_total = :total,
                    nb_places_disponibles = :disponibles,
                    personne_contact = :contact
                WHERE id_trajet = :id
            ");

            $stmt->execute([
                ':depart' => $idAgenceDepart,
                ':arrivee' => $idAgenceArrivee,
                ':date_depart' => $dateDepart,
                ':date_arrivee' => $dateArrivee,
                ':total' => $nbPlaces,
                ':disponibles' => $nbPlaces - $nbReservations,
                ':contact' => trim($personneContact),
                ':id' => $idTrajet
            ]);

            $this->pdo->commit();

            return true;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            return false;
        }
    }

    /**
     * Vérifie que le départ est futur et que l'arrivée est postérieure.
     */
    private function datesValides(
        string $dateDepart,
        string $dateArrivee
    ): bool {
        $depart = strtotime($dateDepart);
        $arrivee = strtotime($dateArrivee);

        return $depart !== false
            && $arrivee !== false
            && $depart > time()
            && $arrivee > $depart;
    }
}
