
<?php
/**
 * Affichage des réservations de l'employé connecté.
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
    <meta name="description" content="Consulter et gérer mes réservations de covoiturage.">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Mes réservations - Touche pas au klaxon</title>
</head>

<body>

<header>
    <h1>🚗 Touche pas au klaxon</h1>
    <p>Mes réservations</p>
</header>

<main>

    <h2>Mes trajets réservés</h2>

    <?php if (($_GET['annulation'] ?? '') === 'ok'): ?>

        <p class="message-ok" role="status">
            Votre réservation a bien été annulée.
        </p>

    <?php elseif (($_GET['annulation'] ?? '') === 'refusee'): ?>

        <p class="erreur" role="alert">
            Impossible d'annuler cette réservation.
        </p>

    <?php endif; ?>

    <?php if (empty($reservations)): ?>

        <p>Vous n'avez réservé aucun trajet pour le moment.</p>

    <?php else: ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Départ</th>
                        <th scope="col">Destination</th>
                        <th scope="col">Date de départ</th>
                        <th scope="col">Heure de départ</th>
                        <th scope="col">Date d'arrivée</th>
                        <th scope="col">Heure d'arrivée</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($reservations as $reservation): ?>

                        <?php
                        $villeDepart = $reservation['agence_depart']
                            ?? $reservation['ville_depart']
                            ?? '';

                        $villeArrivee = $reservation['agence_arrivee']
                            ?? $reservation['ville_arrivee']
                            ?? '';

                        $datesValides = false;

                        try {
                            $depart = new DateTimeImmutable(
                                $reservation['date_heure_depart']
                            );

                            $arrivee = new DateTimeImmutable(
                                $reservation['date_heure_arrivee']
                            );

                            $datesValides = true;
                        } catch (Exception $e) {
                            // Les dates seront remplacées par un message.
                        }
                        ?>

                        <tr>

                            <td><?= $h($villeDepart) ?></td>

                            <td><?= $h($villeArrivee) ?></td>

                            <?php if ($datesValides): ?>

                                <td><?= $h($depart->format('d/m/Y')) ?></td>
                                <td><?= $h($depart->format('H:i')) ?></td>
                                <td><?= $h($arrivee->format('d/m/Y')) ?></td>
                                <td><?= $h($arrivee->format('H:i')) ?></td>

                            <?php else: ?>

                                <td colspan="4">Dates indisponibles</td>

                            <?php endif; ?>

                            <td>
                                <form
                                    action="index.php?action=annuler_reservation"
                                    method="POST"
                                    onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= $h(CsrfController::getToken()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id_reservation"
                                        value="<?= (int) $reservation['id_reservation'] ?>"
                                    >

                                    <button type="submit">
                                        Annuler
                                    </button>

                                </form>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    <?php endif; ?>

    <p>
        <a href="index.php">← Retour à l'accueil</a>
    </p>

</main>

<footer>
    <p>© <?= date('Y') ?> - Touche pas au klaxon</p>
</footer>

</body>
</html>
