<?php

/**
 * Modèle permettant de gérer les trajets
 * et leurs interactions avec la base de données.
 */
class Trajet
{

    /**
     * Connexion à la base de données.
     */
    private PDO $pdo;

    /**
     * Initialise le modèle Trajet avec une connexion PDO.
     *
     * @param PDO $pdo Connexion à la base de données.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère les trajets à venir ayant des places disponibles,
     * triés par date et heure de départ croissantes.
     *
     * @return array Liste des trajets disponibles.
     */

    public function getTrajetsDisponibles(): array
    {

        // Requête SQL permettant de récupérer les trajets et leurs villes associées.
        $sql =
            "SELECT agence_depart.ville AS ville_depart,
            agence_arrivee.ville AS ville_arrivee,
            trajet.date_heure_depart,
            trajet.date_heure_arrivee,
            trajet.nb_places_disponibles
            FROM trajet
            INNER JOIN agence AS agence_depart
            ON trajet.id_agence_depart = agence_depart.id_agence
            INNER JOIN agence AS agence_arrivee
            ON trajet.id_agence_arrivee = agence_arrivee.id_agence
            WHERE nb_places_disponibles > 0
            AND date_heure_depart > NOW()
            ORDER BY date_heure_depart ASC";

        // Exécution de la requête SQL.
        $stmt = $this->pdo->query($sql);

        // Récupération des résultats sous forme de tableau associatif.
        return $stmt->fetchALL(PDO::FETCH_ASSOC);
    }
}
