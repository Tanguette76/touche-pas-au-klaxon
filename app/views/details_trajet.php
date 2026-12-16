
<?php
/**
 * Page de détails d'un trajet.
 *
 * @package TouchePasAuKlaxon
 */

$h = static function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};

$dateDepart = new DateTimeImmutable($detailsTrajet['date_heure_depart']);
$dateArrivee = new DateTimeImmutable($detailsTrajet['date_heure_arrivee']);

$nomConducteur = trim(
    ($detailsTrajet['prenom_employe'] ?? '') . ' ' .
    ($detailsTrajet['nom_employe'] ?? '')
);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Détails du trajet</title>
</head>

<body>

<header>
    <h1>🚗 Touche pas au klaxon</h1>
    <p>Détails du trajet</p>
</header>

<main>

    <h2>Informations du trajet</h2>

    <p>
        <strong>Départ :</strong>
        <?= $h($detailsTrajet['agence_depart']) ?>
    </p>

    <p>
        <strong>Arrivée :</strong>
        <?= $h($detailsTrajet['agence_arrivee']) ?>
    </p>

    <p>
        <strong>Date de départ :</strong>
        <?= $h($dateDepart->format('d/m/Y à H:i')) ?>
    </p>

    <p>
        <strong>Date d'arrivée :</strong>
        <?= $h($dateArrivee->format('d/m/Y à H:i')) ?>
    </p>

    <p>
        <strong>Places disponibles :</strong>
        <?= (int) $detailsTrajet['nb_places_disponibles'] ?>
    </p>

    <h2>Coordonnées du conducteur</h2>

    <p>
        <strong>Nom :</strong>
        <?= $h($nomConducteur) ?>
    </p>

    <p>
        <strong>Téléphone :</strong>
        <a href="tel:<?= $h($detailsTrajet['telephone']) ?>">
            <?= $h($detailsTrajet['telephone']) ?>
        </a>
    </p>

    <p>
        <strong>E-mail :</strong>
        <a href="mailto:<?= $h($detailsTrajet['email']) ?>">
            <?= $h($detailsTrajet['email']) ?>
        </a>
    </p>

    <p>
        <a href="index.php" class="btn btn-primary">
            Retour à l'accueil
        </a>
    </p>

</main>

<footer>
    <p>© <?= date('Y') ?> - Touche pas au klaxon</p>
</footer>

</body>
</html>
