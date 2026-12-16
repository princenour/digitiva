# DIGITIVA – Lot 3 (refait sur la base de ton dépôt princenour/digitiva)

Basé sur ton commit « Lot 2 » : aucun des fichiers que tu as corrigés (package.json, .env, config/app.php,
RoleResource, User, AdminAccessTest) n'est touché.

## Appliquer
Option A (recommandée) : `git apply --check digitiva-lot3.patch` puis `git apply digitiva-lot3.patch`
Option B : copier le contenu de ce zip par-dessus le projet, puis supprimer **à la main** :
  - `vite.config.ts` (reste de Vite+, inutilisé)
  - `resources/views/welcome.blade.php` (page d'accueil du squelette, remplacée)

Ensuite :
```
php artisan migrate          # table testimonials
php artisan optimize:clear
php artisan test
```
`routes/web.php`, `config/admin.php`, `config/permissions.php`, `lang/fr/permissions.php` sont modifiés (ajout des témoignages / routes publiques).
`PublicSiteTest` contient déjà `withoutVite()` (même correction que ton AdminAccessTest).

## Contenu : voir le message de livraison (pages, devis, inscriptions, anti-spam, SEO).
Aucune clé `__()` ne porte le nom d'un fichier de langue (problème « Permissions » de Windows évité).
