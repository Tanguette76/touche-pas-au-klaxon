
<?php

/**
 * Contrôleur permettant de gérer la connexion des utilisateurs.
 *
 * @package TouchePasAuKlaxon
 */
class AuthController
{
    /**
     * Modèle des employés.
     *
     * @var Employe
     */
    private Employe $employe;

    /**
     * Initialise le contrôleur.
     *
     * @param Employe $employe Modèle des employés.
     */
    public function __construct(Employe $employe)
    {
        $this->employe = $employe;
    }

    /**
     * Vérifie les identifiants et connecte l'utilisateur.
     *
     * @return void
     */
    public function login(): void
    {
        // Vérifier la méthode HTTP.
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Location: index.php');
            exit;
        }

        // Récupérer les données du formulaire.
        $email = $_POST['email'] ?? '';
        $motDePasseSaisi = $_POST['mot_de_passe'] ?? '';

        // Vérifier les types et les longueurs.
        if (
            !is_string($email) ||
            !is_string($motDePasseSaisi) ||
            strlen($email) > 254 ||
            strlen($motDePasseSaisi) > 1024
        ) {
            $this->refuserConnexion();
        }

        // Nettoyer l'adresse e-mail.
        $email = trim($email);

        // Vérifier le format de l'adresse e-mail.
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->refuserConnexion();
        }

        // Rechercher l'employé.
        $resultat = $this->employe->getEmployeByEmail($email);

        // Vérifier les informations du compte.
        if (
            !is_array($resultat) ||
            !isset(
                $resultat['id_employe'],
                $resultat['mot_de_passe'],
                $resultat['role']
            ) ||
            !is_string($resultat['mot_de_passe']) ||
            !is_string($resultat['role']) ||
            !in_array($resultat['role'], ['admin', 'employe'], true) ||
            !password_verify(
                $motDePasseSaisi,
                $resultat['mot_de_passe']
            )
        ) {
            $this->refuserConnexion();
        }

        // Vérifier l'identifiant de l'employé.
        $idEmploye = filter_var(
            $resultat['id_employe'],
            FILTER_VALIDATE_INT
        );

        if ($idEmploye === false || $idEmploye <= 0) {
            $this->refuserConnexion();
        }

        // Régénérer l'identifiant de session.
        if (!session_regenerate_id(true)) {
            $this->refuserConnexion();
        }

        // Enregistrer les informations de session.
        $_SESSION['id_employe'] = $idEmploye;
        $_SESSION['role'] = $resultat['role'];

        // Régénérer le jeton CSRF après connexion.
        CsrfController::regenerateToken();

        // Supprimer les anciennes erreurs.
        unset($_SESSION['erreur_connexion']);

        // Rediriger selon le rôle.
        if ($resultat['role'] === 'admin') {
            header('Location: index.php?action=admin');
            exit;
        }

        header('Location: index.php');
        exit;
    }

    /**
     * Refuse la connexion et redirige vers l'accueil.
     *
     * @return void
     */
    private function refuserConnexion(): void
    {
        $_SESSION['erreur_connexion'] =
            'Adresse e-mail ou mot de passe incorrect.';

        header('Location: index.php');
        exit;
    }
}
