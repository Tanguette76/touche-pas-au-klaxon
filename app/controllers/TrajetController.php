<?php

/**
 * Contrôleur permettant de gérer les actions liées aux trajets
 * et de transmettre les données du modèle à la vue.
 */

class TrajetController
{

    /**
     * Instance du modèle Trajet.
     */
    private Trajet $trajet;

    /**
     * Initialise le contrôleur avec le modèle Trajet.
     *
     * @param Trajet $trajet Instance du modèle Trajet.
     */

    public function __construct(Trajet $trajet)
    {
        $this->trajet = $trajet;
    }

    /**
     * Récupère les trajets disponibles et affiche la page d'accueil.
     *
     * @return void
     */

    // Récupération des trajets disponibles depuis le modèle.

    public function index(): void
    {
        $trajets = $this->trajet->getTrajetsDisponibles();
        require __DIR__ . '/../views/accueil.php';
    }
}
