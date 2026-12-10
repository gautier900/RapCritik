# Plan du projet RapCritik (Laravel, rap français)

Contrainte : n'utiliser que les notions vues en cours (PHP, PHP POO, Laravel 13). Tout le reste doit être justifié.

**Deadline urgente : PDF « sujet + description des fonctionnalités » (1 page minimum) à rendre sur Moodle le 09/12/26.**
Présentation de 10 minutes : première semaine de janvier 2027 (non alternants) ou troisième semaine (alternants).

## Concept

Site de critiques et de notes d'albums de rap français. Les visiteurs consultent. Les utilisateurs connectés écrivent des critiques et gèrent leurs favoris. Les admins gèrent le catalogue.

## Ce que le cours couvre

| Domaine | Notions autorisées |
|---|---|
| Setup | `laravel new` (sans starter kit, Blade), `composer run dev`, `.env` MySQL |
| Artisan | `make:model -m`, `make:controller`, `make:migration`, `make:factory`, `make:seeder`, `make:view`, `migrate`, `migrate:fresh --seed`, `tinker` |
| Routes | `Route::get/post/patch/delete`, `Route::view`, routes vers `[Controller::class, 'méthode']`, binding `{user}` |
| Vues | Blade (`{{ }}`, `@if`, `@for`, `@foreach`), composant layout `<x-layout>` avec `$slot` et `<x-slot:title>` |
| BDD | Migrations (`up`/`down`), `foreignIdFor()->constrained()->cascadeOnDelete()`, Eloquent (`all`, `find`, `where`, `create`, `update`, `save`, `delete`) |
| Relations | `hasMany`, `belongsTo`, `belongsToMany` |
| Données | Factories (`fake()`), Seeders, `DatabaseSeeder` avec `$this->call()` |
| Formulaires | `@csrf`, `request()`, `$fillable`, `validate()`, `@error`, `$errors->any()` |
| Auth | Authentification manuelle : `Auth::attempt`, `Auth::user/id/check`, `session()->regenerate()`, `Hash::make` |
| Autorisation | Gates : `Gate::define` dans `AppServiceProvider`, `Gate::authorize`, `@can` / `@cannot` |
| PHP / POO | Classes, héritage, interfaces, traits, exceptions, sessions, cookies, upload (`$_FILES`) |

## Hors cours : à éviter ou à justifier

- Breeze, Fortify et les starter kits : l'auth se fait à la main.
- Policies : utiliser les Gates.
- Middleware (`auth`, middleware admin) : protéger avec `Auth::check()` dans les contrôleurs et `@auth` dans Blade.
- `Route::resource`, `withAvg`, `with()`, pagination : écrire les routes une par une, calculer la moyenne en PHP.
- Bootstrap et Tailwind : CSS maison (à confirmer avec le prof).
- Upload de fichiers : stocker une URL d'image dans un champ texte pour la pochette.
- `attach`/`detach` pour les favoris : non cités dans le cours. À valider avec le prof, sinon utiliser un modèle `Favori` avec `create` et `delete`.

## Base de données (6 migrations)

| Table | Champs |
|---|---|
| `users` | name, email (unique), password, `is_admin` (boolean) |
| `artistes` | nom, ville, bio, photo_url |
| `genres` | nom |
| `albums` | titre, date_sortie, pochette_url, `artiste_id`, `genre_id` |
| `reviews` | note (1-5), titre, contenu, `user_id`, `album_id` |
| `favoris` | `user_id`, `album_id` (pivot Many-to-Many) |

### Relations

- Artiste `hasMany` Album.
- Genre `hasMany` Album.
- Album `belongsTo` Artiste et Genre, `hasMany` Review, `belongsToMany` User (favoris).
- Review `belongsTo` User et Album.
- User `hasMany` Review, `belongsToMany` Album (favoris).

## État actuel (10/12/26)

Étapes 1 à 5 faites. Étape 6 écrite (contrôleurs `AccueilController`, `AlbumController`, `ArtisteController`, vues `accueil`, `albums/index`, `albums/show`, `artistes/show`), à tester avant de commiter.

## Étapes

### Étape 0 : rendu Moodle (09/12)

- [ ] Compléter les noms du trinôme dans `docs/description-projet.html`.
- [ ] Régénérer `docs/RapCritik_description.pdf`, le déposer sur Moodle, commiter `docs/`.

### Étape 1 : socle (semaine du 14/12)

- [x] 1. **Setup** : `.env` MySQL (base `rapcritik`), `php artisan migrate`, vérifier `composer run dev`, pousser sur GitHub.
- [x] 2. **Migrations et modèles** : ajouter `is_admin` à `users` ; `make:model -m` pour `Artiste`, `Genre`, `Album`, `Review`, `Favori` ; `$fillable` et relations.
- [x] 3. **Factories et seeders** : vrais artistes et albums FR, compte admin, compte de test, quelques reviews ; `migrate:fresh --seed` sans erreur.
- [x] 4. **Layout** : `components/layout.blade.php` avec navbar (liens selon `@auth`), footer et `$slot`.
- [x] 5. **Auth manuelle** : `AuthController` (`showRegister`, `register` avec `validate` + `Hash::make` + `Auth::login`, `showLogin`, `login` avec `Auth::attempt` + `regenerate`, `logout`) et vues `register` / `login`. À terminer avant l'étape 7.

### Étape 2 : fonctionnalités (vacances de Noël)

- [ ] 6. **Pages publiques** (écrite, à tester) : accueil, liste des albums (`Album::all()`), fiche album (moyenne calculée en PHP, critiques), fiche artiste.
- [ ] 7. **CRUD Review (entité principale)** : `create`, `store`, `edit`, `update`, `destroy` dans `ReviewController`, avec `validate()` et `@error`. Gate `modifier-review` (`$user->id === $review->user_id`) sur l'édition et la suppression.
- [ ] 8. **CRUD admin** (artistes, albums, genres) : Gate `est-admin` (`$user->is_admin`) avec `Gate::authorize`, `@can` pour masquer les boutons.
- [ ] 9. **Favoris** : boutons ajouter/retirer et page « Mes favoris ». **À trancher avec le prof avant de coder** : `attach`/`detach` ou modèle `Favori` (`create`/`delete`).

### Étape 3 : finitions (fin décembre)

- [ ] 10. **CSS maison** et messages d'erreur propres.
- [ ] 11. **Tests des 3 profils** (visiteur, utilisateur, admin) : vérifier qu'un utilisateur ne peut pas modifier les critiques des autres ni accéder à l'admin en tapant l'URL.
- [ ] 12. **README** avec la procédure d'installation (`migrate:fresh --seed`).

### Étape 4 : présentation (début janvier)

- [ ] 13. Jeu de données de démo et compte de test.
- [ ] 14. Répétition des 10 minutes.

## Répartition à deux (deux branches Git)

### Préparation commune sur `main` (avant de se séparer)

- [ ] Tester l'étape 6 avec `composer run dev`, la commiter et la pousser.
- [ ] Définir les deux Gates dans `AppServiceProvider` : `modifier-review` (`$user->id === $review->user_id`) et `est-admin` (`$user->is_admin`).
- [ ] Mettre tous les liens du menu dans le layout (Accueil, Albums, Mes favoris avec `@auth`, Admin avec `@can('est-admin')`). Un lien peut mener à une 404 au début.
- [ ] Dans `routes/web.php`, ajouter deux blocs de commentaires : `// --- Branche critiques ---` et `// --- Branche admin ---`.
- [ ] Dans `albums/show.blade.php`, ajouter deux zones : `{{-- Zone critiques --}}` et `{{-- Zone admin --}}`.
- [ ] Pousser `main`, puis chacun crée sa branche : `git switch -c critiques` ou `git switch -c admin`.

### Branche `critiques` (A) : étapes 6, 7, 9

- Pages publiques (finir l'étape 6 si besoin), CRUD Review, favoris.
- Fichiers à A : `ReviewController`, `FavoriController`, vues `reviews/*` et `favoris`, `AccueilController`, `AlbumController` (`index`, `show`), `ArtisteController` (`show`) et leurs vues existantes.

### Branche `admin` (B) : étapes 8, 10, 12

- CRUD admin des artistes, albums et genres, CSS maison, README.
- Fichiers à B : `GenreController`, `AdminController`, vues `artistes/create`, `artistes/edit`, `albums/create`, `albums/edit`, `genres/*`, `admin`, `public/css/style.css`, `README.md`.
- Pour les méthodes admin d'`AlbumController` et `ArtisteController` (`create`, `store`, `edit`, `update`, `destroy`) : B les ajoute **sous** les méthodes existantes, sans toucher `index` ni `show`.

### Fichiers partagés

| Fichier | Règle |
|---|---|
| `routes/web.php` | Chacun n'écrit que dans son bloc |
| `albums/show.blade.php` | A dans la zone critiques, B dans la zone admin |
| `AlbumController`, `ArtisteController` | A garde `index`/`show`, B ajoute les méthodes admin en dessous |
| Layout, `AppServiceProvider`, migrations, modèles | Préparés sur `main`, on n'y touche plus. Si besoin, prévenir l'autre et le faire sur `main` |

### Fusion

1. Commiter petit et souvent. Quand l'autre a fusionné, faire `git merge main` dans sa branche.
2. Le premier qui a fini fusionne dans `main`. Le second fait `git merge main` dans sa branche, règle les conflits, teste, puis fusionne.
3. Ensemble après la fusion : étapes 11, 13 et 14.

## Calendrier indicatif

| Période | Objectif |
|---|---|
| 08-09/12 | PDF Moodle rendu (étape 0) |
| Semaine du 14/12 | Setup, migrations, seeders, layout, auth (étape 1) |
| Vacances de Noël | CRUD et fonctionnalités principales (étape 2) |
| Fin décembre | Interface, finitions, tests (étape 3) |
| Début janvier | Répétition de la démo (étape 4) |

## Présentation (10 min)

- 1 min : le concept.
- 2 min : le schéma de la BDD.
- 5 min : démo en direct (visiteur, inscription, critique, admin).
- 2 min : difficultés rencontrées et rôle de chacun.

Préparer un jeu de données de démo et un compte de test.
