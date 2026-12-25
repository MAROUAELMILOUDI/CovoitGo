# CovoitGo
# CovoitGo – Application de Covoiturage

## Présentation du projet

CovoitGo est une application web de covoiturage qui permet aux utilisateurs de publier des trajets, rechercher des destinations, réserver des places et partager leurs avis.

L'objectif est de faciliter les déplacements tout en proposant une plateforme simple, pratique et sécurisée.

## Fonctionnalités principales

- **Authentification :** inscription, connexion et déconnexion.
- **Gestion des utilisateurs :** création et gestion des comptes.
- **Gestion des trajets :** publier, consulter, modifier et supprimer des trajets.
- **Recherche :** rechercher des trajets selon la ville de départ et d'arrivée.
- **Réservations :** réserver des places et consulter les réservations.
- **Avis :** ajouter une note et un commentaire après un trajet.

## Base de données

La base de données MySQL contient exactement quatre tables :

- `users` : informations des utilisateurs.
- `trips` : informations des trajets publiés.
- `reservations` : informations des réservations.
- `reviews` : notes et commentaires des passagers.

Les relations entre les tables sont assurées par des clés primaires et étrangères.

## Technologies utilisées

- PHP
- MySQL
- MySQLi
- UML => https://drive.google.com/file/d/175wwuqNiFYrqTGLek4GVV12-6oL1OJBS/view?usp=sharing 
/ ERD => https://drive.google.com/file/d/1iOGug8pJGFtLTxNbsu2QTA8WWMFibsbK/view?usp=sharing
- Git & GitHub

## Sécurité

Le projet applique plusieurs bonnes pratiques :

- Requêtes préparées avec MySQLi.
- Protection des mots de passe avec `password_hash()` et `password_verify()`.
- Validation des données des formulaires.
- Protection de l'affichage avec `htmlspecialchars()`.
- Gestion des sessions PHP.

## Installation et exécution

1. Installer PHP et MySQL/MariaDB.
2. Placer le projet dans le dossier du serveur web.
3. Créer la base de données `covoitgo_db`.
4. Importer le fichier SQL contenant les quatre tables.
5. Configurer les informations de connexion dans `config.php`.
6. Démarrer le serveur web et MySQL.
7. Ouvrir le projet dans le navigateur.

## Conclusion

CovoitGo est un projet de développement web permettant de mettre en pratique les notions de PHP, MySQL, SQL, PDO, UML et sécurité web à travers une application de covoiturage.