# Contribuer

1. `git checkout develop && git pull` puis `git checkout -b feature/nom-court`.
2. Développer, `php artisan test`, `npm run build`.
3. Ouvrir une Pull Request vers **develop** (jamais directement vers `main`). Un membre du département IT & Solutions relit.
4. La CI doit être verte (tests SQLite, MySQL, PostgreSQL, build front).
5. `develop` → `main` par PR de release après recette.

Règles : Eloquent seulement (pas de SQL propre à un moteur) · pas de `enum`/`json` en base · textes via `__()` · accessibilité (labels, alt, focus) ·
jamais de secret dans le dépôt · une migration = un `down()` fonctionnel.
