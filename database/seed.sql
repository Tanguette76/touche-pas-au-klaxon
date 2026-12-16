-- Script d'insertion des données initiales de l'application.

-- Insertion des 12 agences de l'entreprise.
INSERT INTO agence (ville)
VALUES
    ('Paris'),
    ('Lyon'),
    ('Marseille'),
    ('Toulouse'),
    ('Nice'),
    ('Nantes'),
    ('Strasbourg'),
    ('Montpellier'),
    ('Bordeaux'),
    ('Lille'),
    ('Rennes'),
    ('Reims');

-- Insertion des employés avec leurs mots de passe hachés et leurs rôles.
INSERT INTO employe (nom, prenom, telephone, email, mot_de_passe, role)
VALUES 
    ('Martin','Alexandre','0612345678','alexandre.martin@email.fr','$2y$10$jyMVFB9L.Axc8SmSQeWG0.W9hY3Bei.fbujGgOd8h/K7QYQc.eyvi', 'employe'),

    ('Dubois','Sophie','0698765432','sophie.dubois@email.fr','$2y$10$UhmQQ8WUFnfAXVWWuGtRpumCQ2urRxLsuI9LK/WQUERXL9pYJqTj.', 'employe' ),

    ('Bernard','Julien','0622446688','julien.bernard@email.fr','$2y$10$yFFnTB32J1bQ2TYlY.hih.xfCnlSCu0q2T.oaR7pIyWsdrLZoTnL.', 'employe'),

    ('Moreau','Camille','0611223344','camille.moreau@email.fr', '$2y$10$G3n6ZEkC4SwUAh9Tht5LTONSmIIeHfDH/l1tnsCXcsP3lcnyNuNBq', 'employe'),

    ('Lefèvre','Lucie','0777889900','lucie.lefevre@email.fr', '$2y$10$j6R.XwEUTEAA/4ukP4YrA.hJZJpNjSJp/a6ib.AXHktLoMU6aiXay', 'employe'),

    ('Leroy','Thomas','0655443322','thomas.leroy@email.fr', '$2y$10$aDrZ5qcuhviEWEqP2K8K0u02pHV.MahykmgUIBsWaG2T/HYQQITSS', 'employe'),

    ('Roux','Chloé','0633221199','chloe.roux@email.fr', '$2y$10$itZF/Vf/h77H9Bvg7ynF5.8Escpa3UWz6UVU/R1ipwibNR5zMMvcW', 'employe'),

    ('Petit','Maxime','0766778899','maxime.petit@email.fr', '$2y$10$Iu060wPP2axOhnH.2Qe5TeVg9odxXUy8V5UsspL0JHKOj7i4Lk1l2', 'employe'),

    ('Garnier','Laura','0688776655','laura.garnier@email.fr', '$2y$10$4DqNHGOqFc/86a2Yzm5Y5.oSpTou5gSfCfR4Ofnil0W.ykK/r7QXe', 'employe'),

    ('Dupuis','Antoine','0744556677','antoine.dupuis@email.fr', '$2y$10$waF0qMsAPyyLdSa4C4tU9O6hrMjD.1nrlBWpBISn.xLqwUJcDpysi', 'employe'),

    ('Lefebvre','Emma','0699887766','emma.lefebvre@email.fr', '$2y$10$y2t93IL8FqFvTuU3Y57XQui.Ku1P0hj7Fr9LrXSVxUUz6AHQy2ZE2', 'employe'),

    ('Fontaine','Louis','0655667788','louis.fontaine@email.fr', '$2y$10$0z2AneXyrjspPah5n9tczepX2BguKjyikqdUYtkefX8BsQWs1LjRq', 'employe'),

    ('Chevalier','Clara','0788990011','clara.chevalier@email.fr', '$2y$10$vjQBD.scQoobCNiXBitGLuJTSiBjVj5L2P7rOCbZeVFgueitPpUzm', 'employe'),

    ('Robin','Nicolas','0644332211','nicolas.robin@email.fr', '$2y$10$VMvb5ZnX335Dv5KFMiKcN.qd8skIEZKqPNbEHLID.fVSlUu7D49Sa', 'employe'),

    ('Gauthier','Marine','0677889922','marine.gauthier@email.fr', '$2y$10$Hd55Tgck30b8RHZIegwDMuXz0BJDGPFktLnwz.ybbs3GuSIZWQGre', 'employe'),

    ('Fournier','Pierre','0722334455','pierre.fournier@email.fr', '$2y$10$DI7nQmbhqmKHXshar4z0Vudp.5OvJnJ3kjgIKoX0ALmj22fjgHrk', 'employe'),

    ('Girard','Sarah','0688665544','sarah.girard@email.fr', '$2y$10$m3Z9z2C3zhqWZHPEdo/TGeZE0UrDcru2P77JNQR/8PkUQH8wFLNrW', 'employe'),

    ('Lambert','Hugo','0611223366','hugo.lambert@email.fr', '$2y$10$2RgXFVZ9T3eVT.2mtPnPmesRzaFep1GqVQtNhmndQPHUozMm189hy', 'employe'),

    ('Masson','Julie','0733445566','julie.masson@email.fr', '$2y$10$sCz8yV9yOVLLRHrHNinj9.pKoDM0k3djLbyLWB3YLDDIKJjBrlFTu', 'employe'),

    ('Henry','Arthur','0666554433','arthur.henry@email.fr', '$2y$10$2lpVp/fH7XRMW4UNZP7XG.yR5eT3MKcPA3pgNpu62KDm0CEMjysGa', 'employe'),

    ('Admin', 'Administrateur', '0600000000', 'admin@example.com', '$2y$10$C1eozb2/LoELv3mR3HQiqOCCOMU6gHGzpijXIpJpRzR8/GhjeLTUe', 'admin');

-- Insertion des trajets de test pour vérifier le fonctionnement de l'application.
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_agence_arrivee, id_agence_depart, id_employe)
VALUES
    ('2026-12-15 08:00:00', '2026-12-15 13:00:00', 4, 3, 2, 1, 1),

    ('2026-12-16 09:00:00', '2026-12-16 13:00:00', 4, 2, 3, 2, 2),

    ('2026-12-17 10:00:00', '2026-12-17 12:00:00', 3, 3, 11, 6, 3),

    ('2026-12-18 08:00:00', '2026-12-18 11:00:00', 4, 0, 1, 10, 4),
    
    ('2026-12-05 14:00:00', '2026-12-05 17:00:00', 3, 2, 4, 9, 5),

    ('2026-12-14 07:00:00', '2026-12-14 12:00:00', 4, 1, 8, 5, 6);

    -- =====================================================
-- INSERTION DES 6 TRAJETS DE DEMONSTRATION
-- =====================================================

INSERT INTO trajet (
date_heure_depart,
date_heure_arrivee,
nb_places_total,
nb_places_disponibles,
personne_contact,
id_agence_depart,
id_agence_arrivee,
id_employe
)
VALUES
('2026-12-15 08:00:00', '2026-12-15 13:00:00', 4, 3, 'Alexandre Martin', 1, 2, 1),
('2026-12-16 09:00:00', '2026-12-16 13:00:00', 4, 2, 'Sophie Dubois', 2, 3, 2),
('2026-12-17 10:00:00', '2026-12-17 12:00:00', 3, 3, 'Julien Bernard', 6, 11, 3),
('2026-12-18 08:00:00', '2026-12-18 11:00:00', 4, 0, 'Camille Moreau', 10, 1, 4),
('2026-12-05 14:00:00', '2026-12-05 17:00:00', 3, 2, 'Lucie Lefèvre', 9, 4, 5),
('2026-12-14 07:00:00', '2026-12-14 12:00:00', 4, 1, 'Thomas Leroy', 5, 8, 6);