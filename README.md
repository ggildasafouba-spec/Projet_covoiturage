# Touché pas au klaxon

# 🚗 Projet Covoiturage

Application web de covoiturage permettant aux utilisateurs de proposer et réserver des trajets en ligne.

## Fonctionnalités
- Page d'accueil publique avec trajets futurs et places disponibles
- Connexion utilisateur
- Détails d'un trajet pour utilisateur connecté
- Création, modification et suppression d'un trajet par son auteur
- Tableau de bord administrateur
- Consultation des utilisateurs
- Gestion complète des agences par l'administrateur
- Consultation et suppression des trajets par l'administrateur

## Installation
1. Placer le dossier dans `C:\xampp\htdocs\Projet_covoiturage`
2. Démarrer Apache avec XAMPP
3. Créer la base via `database/schema.sql`
4. Alimenter la base via `database/seed.sql`
5. Mettre le bon mot de passe MySQL dans `config/database.php`
6. Ouvrir `http://localhost/Projet_covoiturage/public`

## Comptes de test
### Admin
- Email : admin@test.com
- Mot de passe : password

### Utilisateur
- Email : user@test.com
- Mot de passe : password

## Qualité
- Architecture MVC
- Bootstrap
- Requêtes préparées
- Validation métier côté serveur
- Base PHPUnit et PHPStan

## 👨‍💼 Auteur
- Germain Gildas AFOUBA
- Développeur Full Stack
- GitHub : https://github.com/ggildasafouba-spec
