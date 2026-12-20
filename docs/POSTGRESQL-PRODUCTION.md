# PostgreSQL en production (Neon recommandé)

Le même code tourne sur MySQL (local) et PostgreSQL (production) : seul `.env` change.

## 1. Créer la base (Neon)
1. Créer un projet Neon (région la plus proche de vos visiteurs), base `digitiva`.
2. Copier la chaîne de connexion **pooler** (hôte contenant `-pooler`) et l'hôte **direct** (sans `-pooler`).
3. Offre gratuite (d'après le schéma d'architecture du projet, vérifié le 10/12/2026) : mise en veille après ~5 min d'inactivité,
   1 Go par projet — **revérifier les conditions avant la mise en production**. Alternative : Supabase (PostgreSQL pur), attention à la mise en pause.

## 2. Variables `.env` de production
```
DB_CONNECTION=pgsql
DB_HOST=<hôte pooler>
DB_PORT=5432
DB_DATABASE=digitiva
DB_USERNAME=<utilisateur>
DB_PASSWORD=<mot de passe>
DB_SSLMODE=require
```
Si une migration échoue via le pooler, la lancer avec l'hôte **direct** (variable `DB_HOST` temporaire), puis revenir au pooler.

## 3. Prérequis côté hébergeur
Extension PHP `pdo_pgsql` activée. Vérifier : `php -m | grep pgsql`.

## 4. Premier déploiement
```bash
php artisan migrate --force
php artisan db:seed --force       # rôles, départements, super administrateur (ADMIN_EMAIL / ADMIN_PASSWORD)
```
Ne relancer `db:seed` qu'à l'installation : `ContentSeeder` crée des contenus d'exemple (à supprimer/modifier ensuite depuis l'admin).

## 5. Sauvegardes
- Neon : restauration à un instant donné / branches (selon l'offre) — à activer dans la console Neon.
- Application : `php artisan app:backup` (pg_dump compressé dans `storage/app/private/backups`, 14 conservées), planifié chaque nuit à 02:30 par le planificateur Laravel. Nécessite `pg_dump` sur le serveur ; sinon utiliser la sauvegarde Neon.
- **Copier régulièrement les sauvegardes hors du serveur** (stockage distinct) et tester une restauration : `gunzip -c fichier.sql.gz | psql ...`.

## 6. Règles de portabilité (à respecter dans le code)
- Eloquent / Query Builder uniquement, pas de SQL propre à un moteur.
- Pas de `enum` ni `jsonb` en base : texte + Enum PHP.
- Dates en UTC ; recherche insensible à la casse via `LOWER(col) LIKE ?` (trait `Searchable`).
- La CI exécute migrations (`fresh` → `rollback` → `migrate`) et tests sur **MySQL 8.4 et PostgreSQL 16** avant chaque fusion.
