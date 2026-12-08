# FoodLoop - Restaurant, Don, Association

## Installation sur XAMPP
1. Extraire le dossier `foodloop` dans `C:\\xampp\\htdocs\\`.
2. Démarrer Apache et MySQL depuis XAMPP Control Panel.
3. Ouvrir `http://localhost/phpmyadmin`.
4. Importer le fichier `install.sql` (il crée la base `foodloop` et les tables avec des données de démonstration).
5. Vérifier `config/Database.php` : utilisateur `root`, mot de passe vide par défaut sur XAMPP standard.
6. Front Office : `http://localhost/foodloop/views/FrontOffice/index.php`
7. Back Office : `http://localhost/foodloop/views/BackOffice/dashboard.php`

## Templates installés
- SB Admin 2 : ressources dans `views/assets/sb-admin-2/` (`css`, `js`, `img`, `vendor`, `LICENSE`).
- Business Frontpage : `views/assets/css/styles.css`, `views/assets/js/scripts.js`, `views/assets/favicon.ico`.

## Architecture MVC + POO + PDO
- `models/` : classes `Restaurant`, `Association`, `Don` (attributs privés, getters/setters et validation serveur).
- `controllers/` : opérations CRUD avec PDO et requêtes préparées.
- `views/BackOffice/` : tableau de bord et formulaires/listes d'administration.
- `views/FrontOffice/` : pages publiques.
- `views/includes/` : éléments communs des interfaces.
- `views/assets/js/validation.js` : contrôles de saisie côté navigateur.

## Tests à effectuer dans XAMPP
- Tester ajout, affichage, modification et suppression pour chaque entité.
- Vérifier les listes Restaurant et Association du formulaire Don.
- Vérifier la jointure des dons et les compteurs du tableau de bord.
- Tester les validations JavaScript et PHP.

## Important
Les fichiers ont été assemblés à partir des trois archives fournies. Le lint PHP local peut vérifier la syntaxe, mais le fonctionnement complet doit être confirmé sur votre installation XAMPP avec MySQL.
