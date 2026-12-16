# DIGITIVA – Lot 1 : socle base de données

Contenu : 12 migrations, 6 Enums, 12 modèles Eloquent (+ `Mediable`), traits
(`HasSlug`, `Searchable` portable MySQL/PG, `HasMedia` polymorphique), permissions
(`config/permissions.php`), traductions FR/EN des enums, seeders.

## Installation sur WampServer (PHP 8.3+, MySQL)
1. Dans `C:\wamp64\www` :
   `composer create-project laravel/laravel digitiva` (Laravel 13)
2. **Supprimer** `database/migrations/0001_01_01_000000_create_users_table.php`
   (remplacée par `2026_12_16_100003_create_users_table.php`). Garder cache et jobs.
3. Copier par-dessus le projet les dossiers de ce lot : `app/`, `config/permissions.php`,
   `database/migrations/`, `database/seeders/`, `lang/`.
   (Si `lang/` n'existe pas : `php artisan lang:publish`.)
4. Créer la base `digitiva` (utf8mb4) dans phpMyAdmin, puis `.env` :
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=digitiva
   DB_USERNAME=root
   DB_PASSWORD=
   ADMIN_EMAIL=admin@digitiva.test
   ADMIN_PASSWORD=ChangeMoi!2026
   ```
5. `php artisan migrate --seed`
6. Vérification : `php artisan tinker` →
   `App\Models\User::first()->role->permissions()` doit lister toutes les permissions.

## Écarts assumés avec le schéma de référence (à valider)
- `mediables` (table pivot polymorphique) ajoutée pour les galeries, en plus des FK `*_media_id`.
- Colonnes ajoutées : `users.is_active`, `members.{linkedin,github,website}_url|sort_order`,
  `posts.excerpt`, `services.{icon,description,features,cover_media_id,sort_order}`,
  `projects.{category_id,show_client,description,technologies,project_url,is_featured}`,
  `academy_courses.{summary,duration,price_info,cover_media_id}`, `enrollments.motivation`,
  `quote_requests.{budget,attachment_*,internal_note,ip_address}`, `media.{disk,original_name,size}`.
- Permissions en configuration (pas de table) : le schéma reste celui des images.
- Pas de `json`/`enum` SQL : listes en texte (features par ligne, technologies par virgules).

## Lot suivant
Authentification (throttle), Gates/Policies + scoping par département, services métier,
layout back-office, dashboard et CRUD.
