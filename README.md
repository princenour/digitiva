# DIGITIVA — site web de la Junior Entreprise

Site vitrine + back-office, Laravel 13 / PHP 8.3, Blade + Tailwind CSS 4 + Alpine.js, animations GSAP et Three.js.
MySQL/MariaDB en local (WampServer), PostgreSQL en production — **même code, seul `.env` change**.

## Fonctionnalités
- **Site public** : accueil immersif (scène 3D), services (+ demande de devis), réalisations filtrables, blog (recherche, catégories, pagination),
  DIGITIVA Academy (formations + inscriptions avec gestion des places), équipe, contact, SEO (métadonnées, Open Graph, JSON-LD, sitemap, robots).
- **Back-office `/admin`** : tableau de bord (statistiques, graphique, activités), CRUD complet (utilisateurs, rôles, départements, membres, services,
  catégories, articles, réalisations, formations, inscriptions, devis, témoignages, médias, paramètres) avec recherche, filtres et pagination.
- **Rôles** : super administrateur, administrateur, responsable de département (périmètre limité à son département), éditeur de contenu.
- **Sécurité** : CSRF, hachage, limitation de connexion, validation serveur, uploads sécurisés, pièces jointes privées, en-têtes, anti-spam — voir [docs/SECURITE.md](docs/SECURITE.md).
- **Accessibilité** WCAG 2.2 AA visée : labels, focus visible, navigation clavier, textes alternatifs, option « Réduire les animations ».
- **Multilingue** : français (principal) + anglais prêt (`lang/`), sélecteur dans le footer.
- **Qualité** : tests automatisés, CI GitHub Actions sur SQLite, MySQL et PostgreSQL, sauvegardes planifiées.

## Démarrage rapide (local)
```bash
composer install && cp .env.example .env && php artisan key:generate
# créer la base « digitiva » (phpMyAdmin), renseigner .env (dont ADMIN_PASSWORD)
php artisan migrate --seed && php artisan storage:link
npm install --legacy-peer-deps && npm run dev      # + php artisan serve
php artisan test
```
Guide complet WampServer : [docs/INSTALL-WAMP.md](docs/INSTALL-WAMP.md).

## Documentation
| Sujet | Fichier |
|---|---|
| Installation WampServer | [docs/INSTALL-WAMP.md](docs/INSTALL-WAMP.md) |
| PostgreSQL / Neon en production | [docs/POSTGRESQL-PRODUCTION.md](docs/POSTGRESQL-PRODUCTION.md) |
| Déploiement, branches, GitHub Actions | [docs/DEPLOIEMENT.md](docs/DEPLOIEMENT.md) |
| Architecture, ajouter un module / une langue | [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) |
| Sécurité | [docs/SECURITE.md](docs/SECURITE.md) |
| Contribuer | [CONTRIBUTING.md](CONTRIBUTING.md) |

## Identité
Vert `#17683D` · vert foncé `#104C32` · vert secondaire `#26794D` · jaune doré `#E5C92F` · blanc cassé `#F7F9F6` · gris clair `#E8EEE9` · noir profond `#17231D`.
