-- Requêtes SQL de test et d'apprentissage utilisées
-- pendant le développement de l'application.

-- 1. Afficher tous les trajets
SELECT * FROM trajet;


-- 2. Afficher les trajets avec des places disponibles
SELECT * FROM trajet
WHERE nb_places_disponibles > 0;


-- 3. Afficher les trajets futurs avec des places disponibles
SELECT * FROM trajet
WHERE nb_places_disponibles > 0
AND date_heure_depart > NOW();


-- 4. Trier les trajets par date et heure de départ
SELECT * FROM trajet
WHERE nb_places_disponibles > 0
AND date_heure_depart > NOW()
ORDER BY date_heure_depart ASC;


-- 5. Récupérer la ville de départ
SELECT *
FROM trajet
INNER JOIN agence
ON trajet.id_agence_depart = agence.id_agence;


-- 6. Utiliser un alias de table
SELECT *
FROM trajet
INNER JOIN agence AS agence_depart
ON trajet.id_agence_depart = agence_depart.id_agence;


-- 7. Récupérer les agences de départ et d'arrivée
SELECT *
FROM trajet
INNER JOIN agence AS agence_depart
ON trajet.id_agence_depart = agence_depart.id_agence
INNER JOIN agence AS agence_arrivee
ON trajet.id_agence_arrivee = agence_arrivee.id_agence;


-- 8. Afficher uniquement les noms des villes
SELECT agence_depart.ville AS ville_depart,
       agence_arrivee.ville AS ville_arrivee
FROM trajet
INNER JOIN agence AS agence_depart
ON trajet.id_agence_depart = agence_depart.id_agence
INNER JOIN agence AS agence_arrivee
ON trajet.id_agence_arrivee = agence_arrivee.id_agence;


-- 9. Requêtes de la page d'accueil 
SELECT agence_depart.ville AS ville_depart,
       agence_arrivee.ville AS ville_arrivee,
       trajet.date_heure_depart,
       trajet.date_heure_arrivee,
       trajet.nb_places_disponibles
FROM trajet
INNER JOIN agence AS agence_depart
ON trajet.id_agence_depart = agence_depart.id_agence
INNER JOIN agence AS agence_arrivee
ON trajet.id_agence_arrivee = agence_arrivee.id_agence
WHERE nb_places_disponibles > 0
AND date_heure_depart > NOW()
ORDER BY date_heure_depart ASC; 

-- 10. Recherche d'un employé par son adresse email.
SELECT * FROM employe 
WHERE email = 'alexandre.martin@email.fr';

-- 11. Modification du mot de passe d'un employé.
UPDATE employe
SET mot_de_passe = '$2y$10$jyMVFB9L.Axc8SmSQeWG0.W9hY3Bei.fbujGgOd8h/K7QYQc.eyvi'
Where id_employe = 1;
