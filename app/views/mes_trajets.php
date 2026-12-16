
<?php
/**
 * Affichage des trajets proposés par l'employé.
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
    <meta name="description" content="Gérer les trajets que j'ai proposés.">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Mes trajets proposés - Touche pas au klaxon</title>
</head>

<body>

<header class="site-header">
    <h1>🚗 Touche pas au klaxon</h1>
    <p>Mes trajets proposés</p>
</header>

<main class="container trajets-container">

    <div class="page-heading">
        <h2>Mes trajets</h2>
        <p>Retrouvez et gérez les trajets que vous avez proposés.</p>
    </div>

    <?php if (($_GET['suppression'] ?? '') === 'ok'): ?>

        <div class="message-ok" role="status">
            Votre trajet a bien été supprimé.
        </div>

    <?php elseif (($_GET['suppression'] ?? '') === 'refusee'): ?>

        <div class="erreur" role="alert">
            Impossible de supprimer ce trajet. Il possède peut-être déjà des réservations.
        </div>

    <?php endif; ?>

    <?php if (($_GET['modification'] ?? '') === 'ok'): ?>

        <div class="message-ok" role="status">
            Votre trajet a bien été modifié.
        </div>

    <?php endif; ?>

    <?php if (empty($trajets)): ?>

        <section class="empty-state">
            <h3>Aucun trajet proposé</h3>
            <p>Vous n'avez proposé aucun trajet pour le moment.</p>

            <a class="btn btn-primary" href="index.php?action=ajouter_trajet">
                Proposer un trajet
            </a>
        </section>

    <?php else: ?>

        <section class="table-card">

            <div class="table-responsive">

                <table class="trajets-table">

                    <thead>
                        <tr>
                            <th scope="col">Départ</th>
                            <th scope="col">Destination</th>
                            <th scope="col">Date de départ</th>
                            <th scope="col">Heure</th>
                            <th scope="col">Date d'arrivée</th>
                            <th scope="col">Heure</th>
                            <th scope="col">Places disponibles</th>
                            <th scope="col">Places totales</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($trajets as $trajet): ?>

                            <?php
                            $villeDepart = $trajet['agence_depart']
                                ?? $trajet['ville_depart']
                                ?? '';

                            $villeArrivee = $trajet['agence_arrivee']
                                ?? $trajet['ville_arrivee']
                                ?? '';

                            $datesValides = false;

                            try {
                                $depart = new DateTimeImmutable(
                                    $trajet['date_heure_depart']
                                );

                                $arrivee = new DateTimeImmutable(
                                    $trajet['date_heure_arrivee']
                                );

                                $datesValides = true;
                            } catch (Exception $e) {
                                // Les dates invalides seront signalées dans le tableau.
                            }
                            ?>

                            <tr>

                                <td>
                                    <strong><?= $h($villeDepart) ?></strong>
                                </td>

                                <td>
                                    <strong><?= $h($villeArrivee) ?></strong>
                                </td>

                                <?php if ($datesValides): ?>

                                    <td><?= $h($depart->format('d/m/Y')) ?></td>
                                    <td><?= $h($depart->format('H:i')) ?></td>
                                    <td><?= $h($arrivee->format('d/m/Y')) ?></td>
                                    <td><?= $h($arrivee->format('H:i')) ?></td>

                                <?php else: ?>

                                    <td colspan="4">Dates indisponibles</td>

                                <?php endif; ?>

                                <td>
                                    <span class="places-badge">
                                        <?= (int) $trajet['nb_places_disponibles'] ?>
                                    </span>
                                </td>

                                <td>
                                    <?= (int) $trajet['nb_places_total'] ?>
                                </td>

                                <td>
                                    <div class="actions-container">

                                        <a
                                            class="btn btn-edit"
                                            href="index.php?action=modifier&id=<?= (int) $trajet['id_trajet'] ?>"
                                        >
                                            Modifier
                                        </a>

                                        <form
                                            action="index.php?action=supprimer_trajet"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= $h(CsrfController::getToken()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id_trajet"
                                                value="<?= (int) $trajet['id_trajet'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-delete"
                                            >
                                                Supprimer
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </section>

    <?php endif; ?>

    <div class="navigation-links">

        <a href="index.php" class="btn btn-secondary">
            ← Retour à l'accueil
        </a>

        <a href="index.php?action=ajouter_trajet" class="btn btn-primary">
            + Proposer un nouveau trajet
        </a>

    </div>

</main>

<footer class="site-footer">
    <p>© <?= date('Y') ?> - Touche pas au klaxon</p>
</footer>

</body>
</html>
