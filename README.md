# Touche pas au klaxon

Application web de covoiturage destinée aux employés d'une entreprise. Elle permet de proposer des trajets, de consulter les trajets disponibles et de réserver des places.

**Dépôt GitHub :** https://github.com/Tanguette76/touche-pas-au-klaxon

## Fonctionnalités

### Employé
- Consulter les trajets disponibles.
- Voir les détails d'un trajet et les coordonnées du conducteur.
- Proposer un trajet.
- Modifier ou supprimer ses propres trajets.
- Réserver un trajet et annuler une réservation.
- Consulter ses trajets et ses réservations.

### Administrateur
- Consulter le tableau de bord.
- Consulter les employés.
- Ajouter, modifier et supprimer des agences.
- Consulter et supprimer des trajets.

Les comptes employés sont issus de l'importation des données RH. L'application ne permet pas de créer ou de modifier les comptes employés.

## Technologies utilisées

- PHP
- MySQL / MariaDB
- HTML5 et CSS3
- Bootstrap
- Sass
- PDO
- PHPUnit
- PHPStan
- Architecture MVC

## Installation

### 1. Prérequis

- XAMPP
- Apache
- PHP
- MySQL ou MariaDB
- Git

### 2. Récupérer le projet

```bash
git clone https://github.com/Tanguette76/touche-pas-au-klaxon.git
```

Placer le dossier dans `C:\xampp\htdocs\` si tu utilises XAMPP.

### 3. Créer la base de données

1. Démarrer Apache et MySQL depuis XAMPP.
2. Ouvrir phpMyAdmin : http://localhost/phpmyadmin
3. Créer la base de données `touche_pas_au_klaxon`.
4. Importer le script SQL fourni dans le dépôt.

### 4. Configurer la connexion

Modifier le fichier :

`app/config/database.php`

Renseigner les paramètres de connexion à MySQL :

```php
$host = 'localhost';
$dbname = 'touche_pas_au_klaxon';
$username = 'root';
$password = '';
```

Adapter ces valeurs à ta configuration locale.

### 5. Lancer l'application

Ouvrir dans le navigateur :

http://localhost/touche-pas-au-klaxon/

## Comptes de test

Les identifiants de test sont disponibles dans le fichier `IDENTIFIANTS_TEST.md`.

**Attention :** les mots de passe de test sont réservés à l'environnement de démonstration. Ne pas les utiliser en production.

## Tests

Les tests automatisés sont réalisés avec PHPUnit.

Commande habituelle :

```bash
vendor/bin/phpunit
```

Cette commande nécessite que les dépendances Composer soient installées et que le fichier de configuration PHPUnit soit présent.

## Sécurité

- Utilisation de requêtes préparées PDO.
- Vérification des rôles employé et administrateur.
- Protection des formulaires par jetons CSRF.
- Vérification des droits avant les opérations sensibles.
- Vérification de la cohérence des trajets et des réservations.

## Architecture

Le projet suit une architecture MVC :

- `app/models/` : accès aux données et logique métier.
- `app/controllers/` : gestion des actions et traitements.
- `app/views/` : affichage des pages.
- `app/config/` : configuration de la base de données.
- `public/` : ressources publiques.
- `index.php` : point d'entrée de l'application.

## Auteur

Projet de développement web : **Touche pas au klaxon**.