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

## Notions utilisées en plus du cours

- `orderBy` et `limit` (accueil) : équivalents du `ORDER BY` et du `LIMIT` de SQL, pour afficher les 4 dernières sorties.
- Composant Blade `<x-carte-album>` : même principe que `<x-layout>`, avec un paramètre (`@props`). Il évite de recopier la carte d'album dans 4 pages.
- `lang/fr/validation.php` : traduction des messages de `validate()`, activée par `APP_LOCALE=fr` dans `.env`.
- `confirm()` en JavaScript : demande une confirmation avant une suppression.
- Tests PHPUnit : vérifient les droits des 3 profils (visiteur, utilisateur, admin).
