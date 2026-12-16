
<?php

/**
 * Point d'entrée principal de l'application.
 *
 * Gère les routes, les contrôles d'accès et la protection CSRF.
 *
 * @package TouchePasAuKlaxon
 */

session_start();

// Chargement des fichiers nécessaires.
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/models/Trajet.php';
require_once __DIR__ . '/app/models/Employe.php';
require_once __DIR__ . '/app/controllers/SecurityController.php';
require_once __DIR__ . '/app/controllers/CsrfController.php';
require_once __DIR__ . '/app/controllers/TrajetController.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

// Initialisation des modèles.
$trajet = new Trajet($pdo);
$employe = new Employe($pdo);

// Initialisation des contrôleurs.
$controller = new TrajetController($trajet, $employe);
$authController = new AuthController($employe);

// Récupération de l'action demandée.
$action = $_GET['action'] ?? 'accueil';

if (!is_string($action)) {
    http_response_code(400);
    exit('Action invalide.');
}

// Vérification de la méthode HTTP.
$method = $_SERVER['REQUEST_METHOD'] ?? '';

if (!in_array($method, ['GET', 'POST'], true)) {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Liste des actions nécessitant obligatoirement POST.
$actionsPost = [
    'logout',
    'login',
    'reserver_trajet',
    'annuler_reservation',
    'supprimer_trajet',
    'supprimer_trajet_admin',
    'ajouter_agence',
    'modifier_agence',
    'supprimer_agence'
];

// Refuser les actions POST appelées en GET.
if (
    in_array($action, $actionsPost, true) &&
    $method !== 'POST'
) {
    http_response_code(405);
    exit('Cette action nécessite une requête POST.');
}

// La création et la modification d'un trajet acceptent GET et POST.
// Les autres actions ne peuvent pas recevoir de requête POST.
$actionsGetEtPost = [
    'ajouter_trajet',
    'modifier'
];

if (
    $method === 'POST' &&
    !in_array($action, $actionsPost, true) &&
    !in_array($action, $actionsGetEtPost, true)
) {
    http_response_code(405);
    exit('Action POST non autorisée.');
}

// Protection CSRF de toutes les requêtes POST.
if (
    $method === 'POST' &&
    !CsrfController::verifyToken()
) {
    http_response_code(403);
    exit('Requête refusée : jeton de sécurité invalide.');
}

// Vérification des identifiants positifs.
$validerIdentifiant = static function ($valeur): int|false {
    $identifiant = filter_var(
        $valeur,
        FILTER_VALIDATE_INT
    );

    if ($identifiant === false || $identifiant <= 0) {
        return false;
    }

    return $identifiant;
};

// Gestion des actions.
switch ($action) {

    // Déconnexion.
    case 'logout':

        session_unset();
        session_destroy();

        header('Location: index.php');
        exit;


    // Connexion.
    case 'login':

        $authController->login();
        exit;


    // Tableau de bord administrateur.
    case 'admin':

        SecurityController::requireAdmin();

        $employes = $employe->getAllEmployes();
        $agences = $trajet->getAllAgences();
        $trajets = $trajet->getAllTrajetsAdmin();

        require __DIR__ . '/app/views/admin.php';
        break;


    // Ajouter une agence.
    case 'ajouter_agence':

        SecurityController::requireAdmin();

        $ville = $_POST['ville'] ?? '';

        if (!is_string($ville)) {
            header('Location: index.php?action=admin&agence=erreur');
            exit;
        }

        $ville = trim($ville);

        if ($ville === '') {
            header('Location: index.php?action=admin&agence=erreur');
            exit;
        }

        $resultat = $trajet->ajouterAgence($ville);

        header(
            'Location: index.php?action=admin&agence=' .
            ($resultat ? 'ajoutee' : 'erreur')
        );
        exit;


    // Modifier une agence.
    case 'modifier_agence':

        SecurityController::requireAdmin();

        $idAgence = $validerIdentifiant(
            $_POST['id_agence'] ?? null
        );

        $ville = $_POST['ville'] ?? '';

        $resultat = false;

        if (
            $idAgence !== false &&
            is_string($ville)
        ) {
            $ville = trim($ville);

            if ($ville !== '') {
                $resultat = $trajet->modifierAgence(
                    $idAgence,
                    $ville
                );
            }
        }

        header(
            'Location: index.php?action=admin&agence=' .
            ($resultat ? 'modifiee' : 'erreur')
        );
        exit;


    // Supprimer une agence.
    case 'supprimer_agence':

        SecurityController::requireAdmin();

        $idAgence = $validerIdentifiant(
            $_POST['id_agence'] ?? null
        );

        $resultat = false;

        if ($idAgence !== false) {
            $resultat = $trajet->supprimerAgence($idAgence);
        }

        header(
            'Location: index.php?action=admin&agence=' .
            ($resultat ? 'supprimee' : 'suppression_refusee')
        );
        exit;


    // Ajouter un trajet.
    case 'ajouter_trajet':

        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $controller->ajouter();
        break;


    // Modifier un trajet.
    case 'modifier':

        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $controller->modifier();
        break;


    // Consulter les détails d'un trajet.
    case 'details_trajet':

        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $controller->detailsTrajet();
        break;


    // Réserver un trajet.
    case 'reserver_trajet':

        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $idTrajet = $validerIdentifiant(
            $_POST['id_trajet'] ?? null
        );

        $idEmploye = (int) $_SESSION['id_employe'];
        $reservationReussie = false;

        if ($idTrajet !== false) {
            $reservationReussie = $trajet->reserverTrajet(
                $idTrajet,
                $idEmploye
            );
        }

        $message = $reservationReussie ? 'ok' : 'refusee';

        header('Location: index.php?reservation=' . $message);
        exit;


    // Afficher les réservations de l'employé.
    case 'mes_reservations':

        $controller->mesReservations();
        break;


    // Annuler une réservation.
    case 'annuler_reservation':

        $controller->annulerReservation();
        exit;


    // Afficher les trajets proposés par l'employé.
    case 'mes_trajets':

        $controller->mesTrajets();
        break;


    // Supprimer un trajet proposé par l'employé.
    case 'supprimer_trajet':

        $controller->supprimerTrajet();
        exit;


    // Supprimer un trajet depuis l'administration.
    case 'supprimer_trajet_admin':

        SecurityController::requireAdmin();

        $idTrajet = $validerIdentifiant(
            $_POST['id_trajet'] ?? null
        );

        $resultat = false;

        if ($idTrajet !== false) {
            $resultat = $trajet->supprimerTrajetAdmin($idTrajet);
        }

        header(
            'Location: index.php?action=admin&trajet=' .
            ($resultat ? 'supprime' : 'erreur')
        );
        exit;


    // Page d'accueil.
    case 'accueil':

        $controller->index();
        break;


    // Action inconnue.
    default:

        http_response_code(404);
        exit('Page introuvable.');
}
