# RapCritik

Site de critiques et de notes d'albums de rap français (projet Laravel, BUT3 S5).

## Installation

1. Installer les dépendances : `composer install`
2. Copier `.env.example` en `.env`, puis créer la clé : `php artisan key:generate`
3. Créer une base MySQL `rapcritik` (identifiants dans `.env`)
4. Créer les tables et les données de démo : `php artisan migrate:fresh --seed`
5. Lancer le site : `php artisan serve`

## Comptes de démo (mot de passe : `password`)

- Admin : `admin@rapcritik.test`
- Utilisateur : `user@rapcritik.test`

## Tests

`php artisan test`
