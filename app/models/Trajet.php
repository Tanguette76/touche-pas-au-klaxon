<?php

class Trajet
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
        
    {
        $this->pdo = $pdo; 
    }   
    
    public function getTrajetsDisponibles(): array
    {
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
        $stmt = $this->pdo->query($sql);
        return $stmt-> fetchALL(PDO::FETCH_ASSOC);
    }
}
