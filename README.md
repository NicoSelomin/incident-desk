# IncidentDesk

Application web de gestion d'incidents et de suivi d'actions développée avec **Laravel 13**, **PHP 8.5**, **SQLite** et **Pest**, hébergée en local via **Lerd** sur Ubuntu.

## Objectif du projet
Construire progressivement une application métier complète et sécurisée (authentification, gestion des droits/propriété des ressources, CRUD, tests automatisés, puis exposition d'une API JSON) tout en documentant chaque étape.

## Environnement local
- **URL locale :** `http://incident-desk.test` (ou HTTPS via `lerd secure`)
- **Base de données :** SQLite (`database/database.sqlite`)
- **Tests automatisés :** `php artisan test`

## Journal d'avancement
- **Initialisation :** projet Laravel 13 créé et versionné sous Git (`9ef9d37`).

## Modelisation des incidents (V1)
- Table `incidents` reliee a `users` (`user_id` en suppression cascade, `assigned_to` nullable en `nullOnDelete`).
- Protection des cles etrangeres (`user_id`, `assigned_to`) hors de `$fillable`.
- Tests automatises ajoutes dans `tests/Feature/IncidentModelTest.php`.

## Authentification et securite de session (V1)
- Inscription, connexion et deconnexion via `AuthController`.
- Protection anti-force brute avec `RateLimiter` et regeneration de session a la connexion/deconnexion.
- Role `member` force cote serveur lors de l'inscription et autorise via `#[Fillable]` sur `User`.
- Tests automatises dans `tests/Feature/AuthFlowTest.php`.

## Gestion des incidents et prevention IDOR (V1)
- CRUD complet des incidents via `IncidentController` protege par `auth`.
- Controle d'acces strict via `IncidentPolicy` (`view`, `update`, `delete`) contre les acces inter-utilisateurs (IDOR).
- Filtrage par statut et priorite, validation stricte et gestion automatique de `resolved_at`.
- Tests de securite et de flux dans `tests/Feature/IncidentSecurityTest.php`.

## Mini-dashboard et renforcement de la validation (V1)
- Layout dédié `layouts/dashboard.blade.php` avec navigation, compteurs de statut et vues incidents élargies.
- Validation renforcée à l'inscription : adresse e-mail complète avec extension de domaine et mot de passe fort (majuscule, minuscule, chiffre, caractère spécial).
- Tests d'inscription mis à jour dans `tests/Feature/AuthFlowTest.php`.

## Mini-dashboard, validation et protection historique (V1)
- Layout dédié `layouts/dashboard.blade.php` avec barre de navigation, compteurs par statut et script anti-bfcache (`pageshow`).
- Middleware `PreventBackHistory` (en-têtes `Cache-Control` / `Pragma` / `Expires`) sur les routes protégées.
- Validation renforcée à l'inscription (adresse e-mail complète avec extension de domaine et mot de passe fort : majuscule, minuscule, chiffre, caractère spécial).

## Mini-dashboard, validation dynamique et protection historique (V1)
- Layout dedie `layouts/dashboard.blade.php` avec barre de navigation, compteurs par statut et script anti-bfcache (`pageshow`).
- Middleware `PreventBackHistory` (`Cache-Control`, `Pragma`, `Expires`) sur les routes protegees.
- Validation renforcee a l'inscription (e-mail complet avec extension de domaine et mot de passe fort : majuscule, minuscule, chiffre, caractere special) accompagnee d'un checker de force en direct et d'erreurs dynamiques sans bulle HTML native.
