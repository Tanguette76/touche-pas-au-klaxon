<?php

class TrajetController
{
    private Trajet $trajet;

    public function __construct (Trajet $trajet)
    {
        $this->trajet = $trajet; 
    }

    public function index():void
    {
        $trajets = $this->trajet->getTrajetsDisponibles();
        require __DIR__ . '/../views/accueil.php';
    }
}
