
<?php
/**
 * Tableau de bord de l'administrateur.
 *
 * Gestion des employés, des agences et des trajets.
 *
 * @package TouchePasAuKlaxon
 */

$h = static function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};

$messages = [
    'ajoutee' => 'L’agence a bien été ajoutée.',
    'modifiee' => 'L’agence a bien été modifiée.',
    'supprimee' => 'L’agence a bien été supprimée.',
    'suppression_refusee' => 'Impossible de supprimer cette agence : elle est peut-être utilisée par un trajet.',
    'erreur' => 'Une erreur est survenue pendant l’opération.'
];

$messageAgence = $_GET['agence'] ?? '';
$messageTrajet = $_GET['trajet'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Administration - Touche pas au klaxon</title>
</head>

<body>

<header>
    <h1>
        <a href="index.php?action=admin">
            🚗 Touche pas au klaxon
        </a>
    </h1>

    <p>Tableau de bord administrateur</p>

    <nav>
        <a href="index.php?action=admin">Tableau de bord</a>

        <form action="index.php?action=logout" method="POST">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= $h(CsrfController::getToken()) ?>"
            >
            <button type="submit">Déconnexion</button>
        </form>
    </nav>
</header>

<main>

    <h2>Bienvenue dans l'administration</h2>

    <p>
        Depuis cet espace, vous pouvez consulter les employés,
        gérer les agences et administrer les trajets.
    </p>

    <?php if (isset($messages[$messageAgence])): ?>
        <p role="status">
            <?= $h($messages[$messageAgence]) ?>
        </p>
    <?php endif; ?>

    <?php if ($messageTrajet === 'supprime'): ?>
        <p role="status">Le trajet a bien été supprimé.</p>
    <?php elseif ($messageTrajet === 'erreur'): ?>
        <p role="alert">Impossible de supprimer ce trajet.</p>
    <?php endif; ?>


    <!-- GESTION DES EMPLOYÉS -->

    <section>
        <h2>Gestion des employés</h2>

        <p>
            Les comptes employés sont fournis par le système RH.
            Ils sont consultables mais ne peuvent pas être modifiés
            depuis cette application.
        </p>

        <?php if (empty($employes)): ?>

            <p>Aucun employé enregistré.</p>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th scope="col">Identifiant</th>
                        <th scope="col">Nom</th>
                        <th scope="col">Prénom</th>
                        <th scope="col">Adresse e-mail</th>
                        <th scope="col">Rôle</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($employes as $employe): ?>
                        <tr>
                            <td><?= (int) ($employe['id_employe'] ?? 0) ?></td>
                            <td><?= $h($employe['nom'] ?? '') ?></td>
                            <td><?= $h($employe['prenom'] ?? '') ?></td>
                            <td><?= $h($employe['email'] ?? '') ?></td>
                            <td><?= $h($employe['role'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </section>


    <!-- GESTION DES AGENCES -->

    <section>
        <h2>Gestion des agences</h2>

        <h3>Ajouter une agence</h3>

        <form action="index.php?action=ajouter_agence" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $h(CsrfController::getToken()) ?>"
            >

            <label for="nouvelle_ville">Nom de la ville :</label>

            <input
                type="text"
                id="nouvelle_ville"
                name="ville"
                maxlength="70"
                required
            >

            <button type="submit">Ajouter l'agence</button>

        </form>

        <h3>Liste des agences</h3>

        <?php if (empty($agences)): ?>

            <p>Aucune agence enregistrée.</p>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th scope="col">Identifiant</th>
                        <th scope="col">Ville</th>
                        <th scope="col">Modifier</th>
                        <th scope="col">Supprimer</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($agences as $agence): ?>

                        <tr>
                            <td><?= (int) $agence['id_agence'] ?></td>

                            <td><?= $h($agence['ville']) ?></td>

                            <td>
                                <form
                                    action="index.php?action=modifier_agence"
                                    method="POST"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= $h(CsrfController::getToken()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_agence"
                                        value="<?= (int) $agence['id_agence'] ?>"
                                    >

                                    <label for="ville_<?= (int) $agence['id_agence'] ?>">
                                        Nouvelle ville :
                                    </label>

                                    <input
                                        type="text"
                                        id="ville_<?= (int) $agence['id_agence'] ?>"
                                        name="ville"
                                        value="<?= $h($agence['ville']) ?>"
                                        maxlength="70"
                                        required
                                    >

                                    <button type="submit">Modifier</button>
                                </form>
                            </td>

                            <td>
                                <form
                                    action="index.php?action=supprimer_agence"
                                    method="POST"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette agence ?');"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= $h(CsrfController::getToken()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_agence"
                                        value="<?= (int) $agence['id_agence'] ?>"
                                    >

                                    <button type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </section>


    <!-- GESTION DES TRAJETS -->

    <section>
        <h2>Gestion des trajets</h2>

        <?php if (empty($trajets)): ?>

            <p>Aucun trajet enregistré.</p>

        <?php else: ?>

            <table>
                <thead>
                    <tr>
                        <th scope="col">Identifiant</th>
                        <th scope="col">Départ</th>
                        <th scope="col">Arrivée</th>
                        <th scope="col">Date de départ</th>
                        <th scope="col">Proposé par</th>
                        <th scope="col">Places disponibles</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($trajets as $trajetAdmin): ?>

                        <?php
                        $dateDepart = new DateTimeImmutable(
                            $trajetAdmin['date_heure_depart']
                        );

                        $villeDepart = $trajetAdmin['agence_depart'] ?? '';
                        $villeArrivee = $trajetAdmin['agence_arrivee'] ?? '';

                        $conducteur = trim(
                            ($trajetAdmin['prenom_employe'] ?? '') . ' ' .
                            ($trajetAdmin['nom_employe'] ?? '')
                        );
                        ?>

                        <tr>
                            <td>
                                <?= (int) $trajetAdmin['id_trajet'] ?>
                            </td>

                            <td>
                                <?= $h($villeDepart) ?>
                            </td>

                            <td>
                                <?= $h($villeArrivee) ?>
                            </td>

                            <td>
                                <?= $h($dateDepart->format('d/m/Y à H:i')) ?>
                            </td>

                            <td>
                                <?= $h($conducteur) ?>
                            </td>

                            <td>
                                <?= (int) $trajetAdmin['nb_places_disponibles'] ?>
                                /
                                <?= (int) $trajetAdmin['nb_places_total'] ?>
                            </td>

                            <td>
                                <form
                                    action="index.php?action=supprimer_trajet_admin"
                                    method="POST"
                                    onsubmit="return confirm('Supprimer ce trajet et ses réservations associées ?');"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= $h(CsrfController::getToken()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_trajet"
                                        value="<?= (int) $trajetAdmin['id_trajet'] ?>"
                                    >

                                    <button type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </section>

    <p>
        <a href="index.php">← Retour à l'accueil</a>
    </p>

</main>

<footer>
    <p>© <?= date('Y') ?> - Touche pas au klaxon</p>
</footer>

</body>
</html>
