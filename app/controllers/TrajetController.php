
<?php

/**
 * Contrôleur permettant de gérer les actions liées aux trajets.
 *
 * @package TouchePasAuKlaxon
 */
class TrajetController
{
    private Trajet $trajet;

    private Employe $employe;

    /**
     * Initialise le contrôleur.
     *
     * @param Trajet $trajet Modèle des trajets.
     * @param Employe $employe Modèle des employés.
     */
    public function __construct(Trajet $trajet, Employe $employe)
    {
        $this->trajet = $trajet;
        $this->employe = $employe;
    }

    /**
     * Affiche la page d'accueil.
     */
    public function index(): void
    {
        $trajets = $this->trajet->getTrajetsDisponibles();

        require __DIR__ . '/../views/accueil.php';
    }

    /**
     * Permet de proposer un nouveau trajet.
     */
    public function ajouter(): void
    {
        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $idEmploye = (int) $_SESSION['id_employe'];
        $employeConnecte = $this->employe->getEmployeById($idEmploye);

        if ($employeConnecte === null) {
            http_response_code(403);
            exit('Compte employé introuvable.');
        }

        $agences = $this->trajet->getAllAgences();
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idAgenceDepart = filter_var(
                $_POST['id_agence_depart'] ?? null,
                FILTER_VALIDATE_INT
            );

            $idAgenceArrivee = filter_var(
                $_POST['id_agence_arrivee'] ?? null,
                FILTER_VALIDATE_INT
            );

            $places = filter_var(
                $_POST['nb_places_total'] ?? null,
                FILTER_VALIDATE_INT
            );

            $dateDepart = $_POST['date_heure_depart'] ?? '';
            $dateArrivee = $_POST['date_heure_arrivee'] ?? '';

            if (
                $idAgenceDepart === false ||
                $idAgenceArrivee === false ||
                $places === false ||
                !is_string($dateDepart) ||
                !is_string($dateArrivee)
            ) {
                $erreur = 'Informations invalides. Vérifie les champs du formulaire.';
            } else {
                $dates = $this->validerDates($dateDepart, $dateArrivee);

                $idsAgences = array_map(
                    'intval',
                    array_column($agences, 'id_agence')
                );

                $agencesValides =
                    in_array($idAgenceDepart, $idsAgences, true) &&
                    in_array($idAgenceArrivee, $idsAgences, true);

                if (
                    !$agencesValides ||
                    $idAgenceDepart === $idAgenceArrivee ||
                    $dates === null ||
                    $places < 1 ||
                    $places > 127
                ) {
                    $erreur = 'Vérifie les agences, les dates et le nombre de places.';
                } else {
                    $personneContact = trim(
                        $employeConnecte['prenom'] . ' ' .
                        $employeConnecte['nom']
                    );

                    $ajoutReussi = $this->trajet->ajouterTrajet(
                        $idEmploye,
                        $idAgenceDepart,
                        $idAgenceArrivee,
                        $dates['depart'],
                        $dates['arrivee'],
                        $places,
                        $personneContact
                    );

                    if ($ajoutReussi) {
                        header('Location: index.php?trajet=ajoute');
                        exit;
                    }

                    $erreur = 'Une erreur est survenue lors de l’enregistrement du trajet.';
                }
            }
        }

        require __DIR__ . '/../views/ajouter_trajet.php';
    }

    /**
     * Affiche les réservations de l'employé connecté.
     */
    public function mesReservations(): void
    {
        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $reservations = $this->trajet->getMesReservations(
            (int) $_SESSION['id_employe']
        );

        require __DIR__ . '/../views/mes_reservations.php';
    }

    /**
     * Permet d'annuler une réservation.
     */
    public function annulerReservation(): void
    {
        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $idReservation = filter_var(
            $_POST['id_reservation'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idEmploye = (int) $_SESSION['id_employe'];
        $reussie = false;

        if ($idReservation !== false && $idReservation > 0) {
            $reussie = $this->trajet->annulerReservation(
                $idReservation,
                $idEmploye
            );
        }

        $message = $reussie ? 'ok' : 'refusee';

        header(
            'Location: index.php?action=mes_reservations&annulation=' . $message
        );
        exit;
    }

    /**
     * Affiche les trajets proposés par l'employé connecté.
     */
    public function mesTrajets(): void
    {
        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $trajets = $this->trajet->getMesTrajets(
            (int) $_SESSION['id_employe']
        );

        require __DIR__ . '/../views/mes_trajets.php';
    }

    /**
     * Permet de supprimer un trajet proposé par l'employé connecté.
     */
    public function supprimerTrajet(): void
    {
        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $idTrajet = filter_var(
            $_POST['id_trajet'] ?? null,
            FILTER_VALIDATE_INT
        );

        $idEmploye = (int) $_SESSION['id_employe'];
        $reussie = false;

        if ($idTrajet !== false && $idTrajet > 0) {
            $reussie = $this->trajet->supprimerTrajet(
                $idTrajet,
                $idEmploye
            );
        }

        $message = $reussie ? 'ok' : 'refusee';

        header(
            'Location: index.php?action=mes_trajets&suppression=' . $message
        );
        exit;
    }

    /**
     * Permet à un employé de modifier son propre trajet.
     */
    public function modifier(): void
    {
        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $idEmploye = (int) $_SESSION['id_employe'];

        $idTrajet = filter_var(
            $_GET['id'] ?? $_POST['id_trajet'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($idTrajet === false || $idTrajet <= 0) {
            header('Location: index.php?action=mes_trajets');
            exit;
        }

        $trajetActuel = $this->trajet->getTrajetPourModification(
            $idTrajet,
            $idEmploye
        );

        if ($trajetActuel === null) {
            http_response_code(403);
            exit('Vous ne pouvez pas modifier ce trajet.');
        }

        $employeConnecte = $this->employe->getEmployeById($idEmploye);

        if ($employeConnecte === null) {
            http_response_code(403);
            exit('Compte employé introuvable.');
        }

        $agences = $this->trajet->getAllAgences();
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $idAgenceDepart = filter_var(
                $_POST['id_agence_depart'] ?? null,
                FILTER_VALIDATE_INT
            );

            $idAgenceArrivee = filter_var(
                $_POST['id_agence_arrivee'] ?? null,
                FILTER_VALIDATE_INT
            );

            $places = filter_var(
                $_POST['nb_places_total'] ?? null,
                FILTER_VALIDATE_INT
            );

            $dateDepart = $_POST['date_heure_depart'] ?? '';
            $dateArrivee = $_POST['date_heure_arrivee'] ?? '';

            if (
                $idAgenceDepart === false ||
                $idAgenceArrivee === false ||
                $places === false ||
                !is_string($dateDepart) ||
                !is_string($dateArrivee)
            ) {
                $erreur = 'Informations invalides.';
            } else {
                $dates = $this->validerDates($dateDepart, $dateArrivee);

                $idsAgences = array_map(
                    'intval',
                    array_column($agences, 'id_agence')
                );

                $agencesValides =
                    in_array($idAgenceDepart, $idsAgences, true) &&
                    in_array($idAgenceArrivee, $idsAgences, true);

                if (
                    !$agencesValides ||
                    $idAgenceDepart === $idAgenceArrivee ||
                    $dates === null ||
                    $places < 1 ||
                    $places > 127
                ) {
                    $erreur = 'Vérifie les agences, les dates et le nombre de places.';
                } else {
                    $personneContact = trim(
                        $employeConnecte['prenom'] . ' ' .
                        $employeConnecte['nom']
                    );

                    $modificationReussie = $this->trajet->modifierTrajet(
                        $idTrajet,
                        $idEmploye,
                        $idAgenceDepart,
                        $idAgenceArrivee,
                        $dates['depart'],
                        $dates['arrivee'],
                        $places,
                        $personneContact
                    );

                    if ($modificationReussie) {
                        header(
                            'Location: index.php?action=mes_trajets&modification=ok'
                        );
                        exit;
                    }

                    $erreur = 'Modification impossible. Vérifie les réservations et les informations.';
                }
            }
        }

        require __DIR__ . '/../views/modifier_trajet.php';
    }

    /**
     * Affiche les détails d'un trajet aux employés connectés.
     */
    public function detailsTrajet(): void
    {
        if (!SecurityController::isConnected()) {
            header('Location: index.php');
            exit;
        }

        $idTrajet = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($idTrajet === false || $idTrajet <= 0) {
            http_response_code(400);
            exit('Identifiant de trajet invalide.');
        }

        $detailsTrajet = $this->trajet->getDetailsTrajet($idTrajet);

        if ($detailsTrajet === null) {
            http_response_code(404);
            exit('Trajet introuvable.');
        }

        require __DIR__ . '/../views/details_trajet.php';
    }

    /**
     * Vérifie les dates d'un trajet.
     *
     * @return array{depart: string, arrivee: string}|null
     */
    private function validerDates(
        string $dateDepart,
        string $dateArrivee
    ): ?array {
        if (
            strlen($dateDepart) !== 16 ||
            strlen($dateArrivee) !== 16
        ) {
            return null;
        }

        $depart = DateTimeImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $dateDepart
        );

        $arrivee = DateTimeImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $dateArrivee
        );

        $erreursDepart = DateTimeImmutable::getLastErrors();
        $erreursArrivee = DateTimeImmutable::getLastErrors();

        if (
            $depart === false ||
            $arrivee === false ||
            (
                $erreursDepart !== false &&
                (
                    $erreursDepart['warning_count'] > 0 ||
                    $erreursDepart['error_count'] > 0
                )
            ) ||
            (
                $erreursArrivee !== false &&
                (
                    $erreursArrivee['warning_count'] > 0 ||
                    $erreursArrivee['error_count'] > 0
                )
            )
        ) {
            return null;
        }

        $maintenant = new DateTimeImmutable();

        if (
            $depart->format('Y-m-d\TH:i') !== $dateDepart ||
            $arrivee->format('Y-m-d\TH:i') !== $dateArrivee ||
            $depart <= $maintenant ||
            $arrivee <= $depart
        ) {
            return null;
        }

        return [
            'depart' => $depart->format('Y-m-d H:i:s'),
            'arrivee' => $arrivee->format('Y-m-d H:i:s')
        ];
    }
}
