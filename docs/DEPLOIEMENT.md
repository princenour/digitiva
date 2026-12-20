# Déploiement

## Branches et flux
`feature/*` → Pull Request (relue par un autre membre du département IT) → `develop` (intégration, recette) → `main` (production).
Protéger `main` et `develop` (GitHub > Settings > Branches) : PR obligatoire, CI verte obligatoire (`Qualité`, `Tests (SQLite)`, `Migrations + tests (mysql)`, `(pgsql)`, `Build front`).

## Hébergeur
PHP 8.3+, extensions `pdo_pgsql, mbstring, intl, gd, fileinfo, openssl`, HTTPS (Let's Encrypt), accès SSH souhaité (VPS / mutualisé avec SSH).
**La racine web doit pointer sur `public/`.** Sur un mutualisé sans réglage possible, placer le projet hors du dossier public et ne publier que le contenu de `public/` (adapter les chemins dans `public/index.php`).

## Déploiement manuel
```bash
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci --legacy-peer-deps && npm run build      # ou envoyer public/build compilé depuis la CI
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan storage:link
```
Droits en écriture : `storage/` et `bootstrap/cache/`. Fichiers : `.env` (production) **hors dépôt**, `APP_DEBUG=false`.

## Tâches planifiées (sauvegardes, nettoyage)
Ajouter au cron du serveur (chaque minute) :
```
* * * * * cd /chemin/digitiva && php artisan schedule:run >> /dev/null 2>&1
```

## Déploiement automatique (GitHub Actions)
`.github/workflows/deploy.yml` : build (composer sans dev + Vite), `rsync` SSH, `migrate --force`, mise en cache.
Activation :
1. Settings > Environments > `production` (relecteurs obligatoires).
2. Secrets : `SSH_HOST`, `SSH_USER`, `SSH_KEY` (clé privée dédiée, sans mot de passe), `DEPLOY_PATH`.
3. Variable de dépôt `DEPLOY_ENABLED=true`.
Le fichier `.env`, `storage/` et `public/storage` ne sont jamais écrasés.

## Après mise en ligne
- Se connecter sur `/connexion`, **changer le mot de passe du super administrateur**, créer les vrais comptes, supprimer le contenu d'exemple.
- Renseigner Paramètres (e-mail de contact : reçoit les demandes de devis), tester un devis et une inscription (e-mails).
- Soumettre `https://votre-domaine/sitemap.xml` à Google Search Console.
- Tester la restauration d'une sauvegarde.

## Retour arrière
`git revert` du commit fautif sur `main` + redéploiement ; pour une migration : `php artisan migrate:rollback --step=1` (les `down()` sont testés en CI).
