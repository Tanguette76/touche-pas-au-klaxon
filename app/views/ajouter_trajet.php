
<?php
/**
 * Formulaire de proposition d'un trajet.
 *
 * @package TouchePasAuKlaxon
 */

$ancienneValeur = static function (string $champ, string $defaut = ''): string {
    $valeur = $_POST[$champ] ?? $defaut;

    return is_string($valeur) ? $valeur : $defaut;
};

$idAgenceDepart = filter_var(
    $ancienneValeur('id_agence_depart'),
    FILTER_VALIDATE_INT
);

$idAgenceArrivee = filter_var(
    $ancienneValeur('id_agence_arrivee'),
    FILTER_VALIDATE_INT
);

$h = static function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};

$employeConnecte = $employeConnecte ?? [];

$nomContact = trim(
    ($employeConnecte['prenom'] ?? '') . ' ' .
    ($employeConnecte['nom'] ?? '')
);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Proposer un trajet de covoiturage.">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Proposer un trajet</title>
</head>

<body>

<header>
    <h1>🚗 Touche pas au klaxon</h1>
    <p>Proposer un trajet</p>
</header>

<main>

    <h2>Ajouter un trajet</h2>

    <?php if (!empty($erreur) && is_string($erreur)): ?>
        <p class="erreur" role="alert">
            <?= $h($erreur) ?>
        </p>
    <?php endif; ?>

    <form action="index.php?action=ajouter_trajet" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= $h(CsrfController::getToken()) ?>"
        >

        <fieldset>
            <legend>Informations du conducteur</legend>

            <label for="nom_conducteur">Nom :</label>
            <input
                type="text"
                id="nom_conducteur"
                value="<?= $h($employeConnecte['nom'] ?? '') ?>"
                readonly
            >

            <label for="prenom_conducteur">Prénom :</label>
            <input
                type="text"
                id="prenom_conducteur"
                value="<?= $h($employeConnecte['prenom'] ?? '') ?>"
                readonly
            >

            <label for="email_conducteur">Adresse e-mail :</label>
            <input
                type="email"
                id="email_conducteur"
                value="<?= $h($employeConnecte['email'] ?? '') ?>"
                readonly
            >

            <label for="telephone_conducteur">Téléphone :</label>
            <input
                type="tel"
                id="telephone_conducteur"
                value="<?= $h($employeConnecte['telephone'] ?? '') ?>"
                readonly
            >

            <label for="personne_contact">Personne à contacter :</label>
            <input
                type="text"
                id="personne_contact"
                value="<?= $h($nomContact) ?>"
                readonly
            >
        </fieldset>

        <fieldset>
            <legend>Informations du trajet</legend>

            <label for="id_agence_depart">Agence de départ :</label>

            <select id="id_agence_depart" name="id_agence_depart" required>
                <option value="">Choisir une agence</option>

                <?php foreach ($agences as $agence): ?>
                    <option
                        value="<?= (int) $agence['id_agence'] ?>"
                        <?= $idAgenceDepart !== false
                            && $idAgenceDepart === (int) $agence['id_agence']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= $h($agence['ville']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="id_agence_arrivee">Agence d'arrivée :</label>

            <select id="id_agence_arrivee" name="id_agence_arrivee" required>
                <option value="">Choisir une agence</option>

                <?php foreach ($agences as $agence): ?>
                    <option
                        value="<?= (int) $agence['id_agence'] ?>"
                        <?= $idAgenceArrivee !== false
                            && $idAgenceArrivee === (int) $agence['id_agence']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= $h($agence['ville']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="date_heure_depart">Date et heure de départ :</label>

            <input
                type="datetime-local"
                id="date_heure_depart"
                name="date_heure_depart"
                value="<?= $h($ancienneValeur('date_heure_depart')) ?>"
                required
            >

            <label for="date_heure_arrivee">Date et heure d'arrivée :</label>

            <input
                type="datetime-local"
                id="date_heure_arrivee"
                name="date_heure_arrivee"
                value="<?= $h($ancienneValeur('date_heure_arrivee')) ?>"
                required
            >

            <label for="nb_places_total">Nombre de places :</label>

            <input
                type="number"
                id="nb_places_total"
                name="nb_places_total"
                min="1"
                max="127"
                step="1"
                value="<?= $h($ancienneValeur('nb_places_total', '1')) ?>"
                required
            >
        </fieldset>

        <button type="submit">Ajouter le trajet</button>

    </form>

    <p>
        <a href="index.php">← Retour à l'accueil</a>
    </p>

</main>

<footer>
    <p>© <?= date('Y') ?> - Touche pas au klaxon</p>
</footer>

</body>
</html>
