# SkillHub – Rapport d'avancement

## 1. Configuration de la base de données

J'ai commencé par mettre en place la base de données MySQL `skillhub_db`.

J'ai créé le fichier `schema.sql` pour définir la structure de la table `formations`, avec les différents champs nécessaires :

- Identifiant de la formation.
- Intitulé et description.
- Catégorie et formateur.
- Niveau de difficulté.
- Durée et prix.
- Date de début.
- Nombre de places.
- Image et statut.

J'ai également défini les types de données et les contraintes nécessaires, notamment `PRIMARY KEY`, `AUTO_INCREMENT`, `NOT NULL` et `ENUM`.

## 2. Insertion des données de test

J'ai préparé le fichier `seed.sql` contenant 10 formations avec des informations différentes afin de disposer de données pour tester l'application.

## 3. Connexion à la base de données avec PHP

J'ai commencé la configuration de la connexion entre PHP et MySQL en utilisant PDO.

Le fichier `config/database.php` contient les paramètres de connexion et la gestion des erreurs avec les exceptions PDO.

## 4. Affichage des formations (Read)

J'ai commencé à développer la page principale `index.php`.

Cette page permet de :

- Récupérer les formations depuis la base de données avec une requête SQL `SELECT`.
- Utiliser `fetchAll(PDO::FETCH_ASSOC)` pour récupérer les résultats.
- Afficher les formations dans un tableau HTML.
- Utiliser `htmlspecialchars()` pour sécuriser l'affichage des données.

## 5. Préparation de l'ajout des formations (Create)

J'ai créé un formulaire HTML dans `create.php` contenant les champs nécessaires pour saisir les informations d'une formation.

J'ai également commencé à préparer la réception des données avec la méthode POST dans `store.php`.

## 6. Organisation des fichiers CRUD

J'ai préparé les fichiers nécessaires aux opérations CRUD :

- `create.php` : formulaire d'ajout.
- `store.php` : traitement de l'ajout.
- `edit.php` : formulaire de modification.
- `update.php` : traitement de la modification.
- `delete.php` : suppression.

Les opérations de modification et de suppression restent à développer.

## 7. Prochaines étapes

- Finaliser et tester la connexion PDO.
- Finaliser l'ajout des formations avec INSERT.
- Développer les fonctionnalités Update et Delete.
- Tester les différentes opérations CRUD.
- Améliorer l'affichage et la validation des formulaires.
