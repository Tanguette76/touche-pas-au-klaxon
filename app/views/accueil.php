<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez notre toute nouvelle application déstinée aux employés qui va vous permettre de faire du covoiturage entre les agences de l'entreprise.">
    <title>Touche pas au klaxon</title>
</head>
<body>
    <h1>Trajets disponibles</h1>

    <table>

        <thead>
             <tr>
             <th>Départ</th>
                <th>Date</th>
                <th>Heure de départ</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Heure d'arrivé</th>
                <th>Places</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($trajets as $trajet_unique): ?>
            <tr>
                <td><?php echo htmlspecialchars($trajet_unique['ville_depart']); ?></td> 
                <td><time datetime="2026-12-14">14/12/2026</time></td>
                <td><time datetime="07:00">07:00</time></td>
                <td><?php echo htmlspecialchars($trajet_unique['ville_arrivee']); ?></td>
                <td><time datetime="2026-12-14">14/12/2026</time></td>
                <td><time datetime="12:00">12:00</time></td>
                <td><?php echo htmlspecialchars($trajet_unique['nb_places_disponibles']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
