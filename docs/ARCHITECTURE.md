# Architecture

```
app/
  Admin/            Registry + Resource (moteur CRUD déclaratif) ; Resources/* = un module par fichier
  Concerns/         HasSlug, Searchable (portable MySQL/PG), HasMedia (polymorphe), ClearsPublicCache
  Console/Commands/ app:backup
  Enums/            statuts (texte en base) : PostStatus, QuoteStatus, EnrollmentStatus, CourseLevel, CategoryType, RoleSlug
  Http/Controllers/ Admin/ (Resource, Dashboard, Media, Settings), Auth/, Site/ (pages publiques)
  Http/Middleware/  EnsureAdminAccess, SetLocale, SecurityHeaders
  Http/Requests/    Auth/, Site/ (validation + anti-spam)
  Mail/  Models/  Services/ (logique métier : QuoteService, EnrollmentService, MediaService, DashboardService)
config/permissions.php   rôles → permissions       config/admin.php   modules + navigation
routes/  web.php → auth.php, admin.php, public.php
resources/views/ layouts/ (public, admin, guest) · site/ · admin/ · partials/ · components/ · errors/ · mail/
resources/js/    app.js, motion.js, animations.js (GSAP), hero3d.js (Three.js), tilt.js
lang/            fr/ (+ en/, en.json) — aucun texte en dur dans les vues
```

## Ajouter un module au back-office
1. Migration + modèle. 2. `app/Admin/Resources/XxxResource.php` (colonnes, champs, filtres, règles). 3. Une ligne dans `config/admin.php`
(`resources` + `nav`). 4. Une permission dans `config/permissions.php` et `lang/*/permissions.php`. Liste, formulaire, recherche, pagination, droits : gérés par le moteur.

## Ajouter une langue
1. Copier `lang/en/*.php` et `lang/en.json` vers `lang/xx/…` et `lang/xx.json`, traduire.
2. Ajouter `'xx'` à `supported_locales` dans `config/app.php` : le sélecteur apparaît dans le footer.
3. Les contenus gérés en base (services, articles…) sont dans la langue saisie ; leur traduction (table de traductions) est une évolution prévue.

## Évolutions prévues dans l'architecture
- Academy : cours → modules → leçons / apprenants (tables à ajouter ; `academy_courses` et `enrollments` restent la base).
- Éditeur riche pour les articles (avec nettoyage HTML côté serveur).
