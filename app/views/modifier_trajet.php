
<?php
/**
 * Formulaire de modification d'un trajet.
 *
 * @package TouchePasAuKlaxon
 */

$h = static function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};

$ancienneValeur = static function (string $champ, string $defaut = ''): string {
    $valeur = $_POST[$champ] ?? $defaut;

    return is_string($valeur) ? $valeur : $defaut;
};

$dateDepart = $ancienneValeur(
    'date_heure_depart',
    (new DateTimeImmutable($trajetActuel['date_heure_depart']))
        ->format('Y-m-d\TH:i')
);

$dateArrivee = $ancienneValeur(
    'date_heure_arrivee',
    (new DateTimeImmutable($trajetActuel['date_heure_arrivee']))
        ->format('Y-m-d\TH:i')
);

$idAgenceDepart = filter_var(
    $ancienneValeur('id_agence_depart', (string) $trajetActuel['id_agence_depart']),
    FILTER_VALIDATE_INT
);

$idAgenceArrivee = filter_var(
    $ancienneValeur('id_agence_arrivee', (string) $trajetActuel['id_agence_arrivee']),
    FILTER_VALIDATE_INT
);

$nombrePlaces = $ancienneValeur(
    'nb_places_total',
    (string) $trajetActuel['nb_places_total']
);

$personneContact = $trajetActuel['personne_contact'] ?? '';
$erreur = $erreur ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Modifier un trajet proposé.">
    <link rel="stylesheet" href="public/css/style.css">
    <title>Modifier mon trajet - Touche pas au klaxon</title>
</head>

<body>

<header class="site-header">
    <h1>🚗 Touche pas au klaxon</h1>
    <p>Modifier mon trajet</p>
</header>

<main class="trajets-container">

    <section class="table-card">

        <h2>Modifier mon trajet</h2>

        <p>Modifiez les informations de votre trajet ci-dessous.</p>

        <?php if (is_string($erreur) && $erreur !== ''): ?>
            <div class="erreur" role="alert">
                <?= $h($erreur) ?>
            </div>
        <?php endif; ?>

        <form
            method="POST"
            action="index.php?action=modifier&id=<?= (int) $trajetActuel['id_trajet'] ?>"
            class="form-trajet"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $h(CsrfController::getToken()) ?>"
            >

            <input
                type="hidden"
                name="id_trajet"
                value="<?= (int) $trajetActuel['id_trajet'] ?>"
            >

            <div class="form-group">
                <label for="id_agence_depart">Ville de départ</label>

                <select
                    id="id_agence_depart"
                    name="id_agence_depart"
                    required
                >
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
            </div>

            <div class="form-group">
                <label for="id_agence_arrivee">Ville d'arrivée</label>

                <select
                    id="id_agence_arrivee"
                    name="id_agence_arrivee"
                    required
                >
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
            </div>

            <div class="form-group">
                <label for="date_heure_depart">
                    Date et heure de départ
                </label>

                <input
                    type="datetime-local"
                    id="date_heure_depart"
                    name="date_heure_depart"
                    value="<?= $h($dateDepart) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="date_heure_arrivee">
                    Date et heure d'arrivée
                </label>

                <input
                    type="datetime-local"
                    id="date_heure_arrivee"
                    name="date_heure_arrivee"
                    value="<?= $h($dateArrivee) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="nb_places_total">
                    Nombre total de places
                </label>

                <input
                    type="number"
                    id="nb_places_total"
                    name="nb_places_total"
                    min="1"
                    max="127"
                    step="1"
                    value="<?= $h($nombrePlaces) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="personne_contact">
                    Personne à contacter
                </label>

                <input
                    type="text"
                    id="personne_contact"
                    value="<?= $h($personneContact) ?>"
                    readonly
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>

                <a
                    href="index.php?action=mes_trajets"
                    class="btn btn-secondary"
                >
                    Annuler
                </a>
            </div>

        </form>

    </section>

</main>

<footer class="site-footer">
    <p>© <?= date('Y') ?> - Touche pas au klaxon</p>
</footer>

</body>
</html>
