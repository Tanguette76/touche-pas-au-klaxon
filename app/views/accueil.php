<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Découvrez notre toute nouvelle application destinée aux employés qui va vous permettre de faire du covoiturage entre les agences de l'entreprise.">
    <title>Touche pas au klaxon</title>
</head>

<body>
    <h1>Trajets disponibles</h1>

    <!-- Formualire de connexion -->
    <form action="index.php?action=login" method="POST">
        <input type="email" name="email" required>
        <input type="password" name="mot_de_passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <table> <!--Création du tableau pour les utilisateurs-->

        <thead>
            <tr>
                <th>Départ</th>
                <th>Date</th>
                <th>Heure de départ</th>
                <th>Destination</th>
                <th>Date</th>
                <th>Heure d'arrivée</th>
                <th>Places</th>
            </tr>
        </thead>

        <tbody>
             <?php // Parcours des trajets disponibles pour les afficher un par un  ?>
            <?php foreach ($trajets as $trajet_unique): ?>

                <?php // Création des objets DateTime pour formater les dates et les heures ?>

                <?php $date_depart = new DateTime($trajet_unique['date_heure_depart']); ?>
                <?php $date_arrivee = new DateTime($trajet_unique['date_heure_arrivee']); ?>

                <tr>
                    <td><?php echo htmlspecialchars($trajet_unique['ville_depart']); ?></td>
                    <td>
                        <time datetime="<?php echo $date_depart->format('Y-m-d'); ?>">
                            <?php echo $date_depart->format('d/m/Y'); ?>
                        </time>
                    </td>

                    <td>
                        <time datetime="<?php echo $date_depart->format('H:i'); ?>">
                            <?php echo $date_depart->format('H:i'); ?>
                        </time>
                    </td>

                    <td><?php echo htmlspecialchars($trajet_unique['ville_arrivee']); ?></td>

                    <td>
                        <time datetime="<?php echo $date_arrivee->format('Y-m-d'); ?>">
                            <?php echo $date_arrivee->format('d/m/Y'); ?>
                        </time>
                    </td>

                    <td>
                        <time datetime="<?php echo $date_arrivee->format('H:i'); ?>">
                            <?php echo $date_arrivee->format('H:i'); ?>
                        </time>
                    </td>

                    <td><?php echo htmlspecialchars($trajet_unique['nb_places_disponibles']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>