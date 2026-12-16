# DIGITIVA – Lot 2 : authentification, droits, back-office

À copier **par-dessus** le projet du lot 1 (même arborescence), en remplaçant
`bootstrap/app.php`, `routes/web.php`, `vite.config.js`, `resources/css/app.css`,
`resources/js/app.js`, `app/Providers/AppServiceProvider.php`, `app/Models/{User,Department}.php`.

## Dépendances
```
npm install alpinejs
npm install            # tailwindcss + @tailwindcss/vite + laravel-vite-plugin déjà dans le squelette Laravel 13
php artisan storage:link
```
Dans `config/app.php`, ajouter :  `'supported_locales' => ['fr'],`  (et `'locale' => 'fr'`, `APP_LOCALE=fr`, `APP_FAKER_LOCALE=fr_FR` dans `.env`).
Mail local : `MAIL_MAILER=log` (le lien de réinitialisation apparaît dans `storage/logs/laravel.log`).
Lancer : `php artisan serve` + `npm run dev`, puis http://127.0.0.1:8000/connexion

## Ce que contient le lot
- Connexion (limitée à 5 essais / 5 min par e-mail+IP), déconnexion, mot de passe oublié, session régénérée.
- Une Gate par permission (`config/permissions.php`) ; middleware `admin` (compte actif + rôle).
- **Moteur CRUD** : une classe par module dans `app/Admin/Resources/`, un seul contrôleur
  `ResourceController`, 4 vues génériques. Chaque module : ajouter, consulter, modifier, supprimer,
  rechercher, filtrer, paginer. Modules : articles, réalisations, services, catégories, membres,
  départements, formations, inscriptions, devis, utilisateurs, rôles (lecture seule) + médias + paramètres.
- Responsable de département : voit/modifie uniquement les membres, services, réalisations et devis de son département.
- Un administrateur ne voit pas les super administrateurs ; on ne peut pas se supprimer ni se désactiver.
- Tableau de bord : compteurs selon permissions, graphique (Chart.js 4.4.7 via CDN), activités récentes, notifications (devis/inscriptions à traiter).
- Téléchargement des pièces jointes de devis sur disque **privé**.
- Tests : `tests/Feature/AdminAccessTest.php` (+ `database/factories/UserFactory.php` du squelette ; adapter ses champs si besoin).

## Tests / limites connues (à me signaler si une erreur apparaît)
- Je n'ai pas pu exécuter ce code (Packagist inaccessible ici) : seule la syntaxe PHP est vérifiée.
- Les textes d'interface utilisent `__('Texte français')` ; le fichier `lang/en.json` sera produit au lot 5 (multilingue).
- Le champ « contenu » des articles est un textarea (HTML échappé) ; un éditeur riche sera ajouté avec le blog.

## Lot 3
Pages publiques (accueil, services + devis, portfolio filtrable, blog, academy + inscription, équipe, contact) avec Blade/Tailwind, SEO, sitemap.
Lot 4 : animations 3D (Three.js/GSAP), mode « réduire les animations ». Lot 5 : CI GitHub Actions, README final, déploiement PostgreSQL, anglais.
