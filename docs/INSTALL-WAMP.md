# Installation locale sur WampServer (Windows)

## Prérequis
- WampServer 3.4+ avec **PHP 8.3 ou plus** et MySQL/MariaDB (icône verte).
- Composer 2, Node.js 22 LTS, Git.
- Extensions PHP actives (Wamp > PHP > Extensions) : `pdo_mysql`, `mbstring`, `intl`, `gd`, `fileinfo`, `openssl`, `zip`.
- Vérifier que la **ligne de commande** utilise la même version de PHP que Wamp : `php -v`.

## Étapes
```bash
git clone https://github.com/princenour/digitiva.git C:\wamp64\www\digitiva
cd C:\wamp64\www\digitiva
composer install
copy .env.example .env
php artisan key:generate
```
1. Dans phpMyAdmin, créer la base **digitiva** (interclassement `utf8mb4_unicode_ci`).
2. Dans `.env` : `DB_CONNECTION=mysql`, `DB_DATABASE=digitiva`, `DB_USERNAME=root`, `DB_PASSWORD=` (vide par défaut sous Wamp), et un `ADMIN_PASSWORD` robuste.
3. Créer les tables et les données de départ :
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Front-end (animations 3D, Tailwind) :
   ```bash
   npm install --legacy-peer-deps
   npm run dev      # laisser tourner
   ```
5. Dans un second terminal : `php artisan serve` → http://127.0.0.1:8000  (admin : `/connexion`).
   Option Wamp : créer un VirtualHost `digitiva.test` pointant sur `C:\wamp64\www\digitiva\public`.

## Tests
```bash
php artisan test
```

## Problèmes fréquents
| Symptôme | Cause / solution |
|---|---|
| « Cannot find native binding » / `.node` bloqué | **Smart App Control** de Windows bloque les binaires natifs. Le projet utilise Vite 7 + Rollup en WebAssembly (bloc `overrides` de `package.json`) : ne pas le supprimer. |
| `ERESOLVE` à `npm install` | utiliser `--legacy-peer-deps` |
| « Vite manifest not found » | lancer `npm run dev` ou `npm run build` |
| Texte `__('Mot')` affiché brut ou tableau | une chaîne de traduction porte le **nom d'un fichier de `lang/`** (Windows ne distingue pas majuscules/minuscules) : renommer la chaîne |
| Images invisibles | `php artisan storage:link` |
| E-mails | en local `MAIL_MAILER=log` : lire `storage/logs/laravel.log` |
