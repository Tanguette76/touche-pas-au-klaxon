
<?php
/**
 * Page d'accueil de l'application.
 *
 * @package TouchePasAuKlaxon
 */

$h = static function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Application de covoiturage entre les agences de l'entreprise.">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Touche pas au klaxon</title>
</head>

<body>

    <header>
        <h1>🚗 Touche pas au klaxon</h1>
        <p>Le covoiturage entre collègues</p>
    </header>

    <main>

        <?php if (isset($_SESSION['id_employe'])): ?>

            <h2>Bienvenue !</h2>

            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <p>Vous êtes administrateur.</p>
                <p>
                    <a href="index.php?action=admin">
                        Tableau de bord administrateur
                    </a>
                </p>
            <?php else: ?>
                <p>Vous êtes employé.</p>
            <?php endif; ?>

            <p>
                <a href="index.php?action=ajouter_trajet">
                    Proposer un trajet
                </a>
            </p>

            <p>
                <a href="index.php?action=mes_reservations">
                    Mes réservations
                </a>
            </p>

            <p>
                <a href="index.php?action=mes_trajets">
                    Mes trajets proposés
                </a>
            </p>

            <form action="index.php?action=logout" method="POST">
                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $h(CsrfController::getToken()) ?>"
                >
                <button type="submit">Se déconnecter</button>
            </form>

        <?php else: ?>

            <h2>Connexion</h2>

            <?php if (isset($_SESSION['erreur_connexion'])): ?>
                <p class="erreur" role="alert">
                    <?= $h($_SESSION['erreur_connexion']) ?>
                </p>
                <?php unset($_SESSION['erreur_connexion']); ?>
            <?php endif; ?>

            <form action="index.php?action=login" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $h(CsrfController::getToken()) ?>"
                >

                <label for="email">Adresse e-mail :</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    autocomplete="email"
                >

                <label for="mot_de_passe">Mot de passe :</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required
                    autocomplete="current-password"
                >

                <button type="submit">Se connecter</button>

            </form>

        <?php endif; ?>

        <h2>Liste des trajets disponibles</h2>

        <table>
            <thead>
                <tr>
                    <th>Départ</th>
                    <th>Date</th>
                    <th>Heure de départ</th>
                    <th>Destination</th>
                    <th>Date d'arrivée</th>
                    <th>Heure d'arrivée</th>
                    <th>Places disponibles</th>
                    <th>Conducteur</th>
                    <th>Réservation</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($trajets)): ?>

                    <tr>
                        <td colspan="9">
                            Aucun trajet disponible pour le moment.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($trajets as $trajet_unique): ?>

                        <?php
                        $date_depart = new DateTimeImmutable(
                            $trajet_unique['date_heure_depart']
                        );

                        $date_arrivee = new DateTimeImmutable(
                            $trajet_unique['date_heure_arrivee']
                        );

                        $villeDepart = $trajet_unique['ville_depart']
                            ?? $trajet_unique['agence_depart']
                            ?? '';

                        $villeArrivee = $trajet_unique['ville_arrivee']
                            ?? $trajet_unique['agence_arrivee']
                            ?? '';
                        ?>

                        <tr>

                            <td><?= $h($villeDepart) ?></td>

                            <td><?= $h($date_depart->format('d/m/Y')) ?></td>

                            <td><?= $h($date_depart->format('H:i')) ?></td>

                            <td><?= $h($villeArrivee) ?></td>

                            <td><?= $h($date_arrivee->format('d/m/Y')) ?></td>

                            <td><?= $h($date_arrivee->format('H:i')) ?></td>

                            <td>
                                <?= (int) $trajet_unique['nb_places_disponibles'] ?>
                            </td>

                            <td>
                                <?php if (isset($_SESSION['id_employe'])): ?>
                                    <a
                                        href="index.php?action=details_trajet&id=<?= (int) $trajet_unique['id_trajet'] ?>"
                                    >
                                        Voir les coordonnées
                                    </a>
                                <?php else: ?>
                                    Connectez-vous pour consulter le conducteur.
                                <?php endif; ?>
                            </td>

                            <td>

                                <?php if (isset($_SESSION['id_employe'])): ?>

                                    <form
                                        action="index.php?action=reserver_trajet"
                                        method="POST"
                                    >
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= $h(CsrfController::getToken()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_trajet"
                                            value="<?= (int) $trajet_unique['id_trajet'] ?>"
                                        >

                                        <button type="submit">Réserver</button>
                                    </form>

                                <?php else: ?>

                                    Connectez-vous pour réserver.

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>

    </main>

    <footer>
        <p>© <?= date('Y') ?> - Touche pas au klaxon</p>
    </footer>

</body>
</html>
