## Résumé
<!-- Que change cette PR ? Lien vers l'issue. -->

## Vérifications
- [ ] `php artisan test` passe en local (Wamp / MySQL)
- [ ] Nouvelle migration : testée avec `migrate:fresh` puis `migrate:rollback`
- [ ] Pas de SQL propre à un seul moteur (MySQL/PostgreSQL), pas de `enum`/`json` en base
- [ ] Textes via `__()` (fichiers de langue), accessibilité (labels, focus, alt)
- [ ] Aucune information sensible dans le code ou les logs
