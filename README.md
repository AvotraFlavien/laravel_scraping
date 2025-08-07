## Fonctionnalités

* Création et gestion des articles via Eloquent.
* API RESTful pour la récupération des articles.
* Pagination des résultats pour une meilleure performance et expérience utilisateur.

## Technologies Utilisées

* **PHP 8.1+**
* **Laravel 10**
* **Composer**
* **MySQL** (ou autre SGBD configuré dans `.env`)

## Installation

Suivez les étapes ci-dessous pour installer et configurer le projet localement :
 
## Configuration de la Base de Données

Ouvrez le fichier `.env` et mettez à jour les informations de connexion à votre base de données. Exemple pour MySQL :

 
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel10_taram_articles # Nom de votre base de données
DB_USERNAME=root # Votre nom d'utilisateur de base de données
DB_PASSWORD= # Votre mot de passe de base de données (laisser vide si pas de mot de passe)

## Lancement du Serveur de Développement
php artisan serve

## Lancer la migration
php artisan migrate 

## Lancer le seeder pour avoir des données faker
php artisan db:seed --class=ArticleSeeder

## Lancer le route : http://127.0.0.1:8000/api/articles
Avec paramètre sur le forms, mais par défaut la pagination est 10
{
    "per_page" : 900
}