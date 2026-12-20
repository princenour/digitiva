# Sécurité : ce qui est en place et ce qu'il reste à faire

| Exigence | Mise en œuvre |
|---|---|
| CSRF | middleware Laravel sur tous les formulaires (`@csrf`) |
| Authentification | mots de passe hachés (bcrypt via cast `hashed`), session régénérée à la connexion, comptes désactivables |
| Limitation des tentatives | 5 essais / 5 min par e-mail + IP (`LoginRequest`), routes `throttle` |
| Permissions | une Gate par permission (`config/permissions.php`), rôles, périmètre par département, administrateurs ne voient pas les super administrateurs |
| Validation | Form Requests / règles côté serveur sur tous les formulaires |
| Injection SQL | Eloquent / requêtes paramétrées uniquement (`LOWER(col) LIKE ?`) |
| XSS | Blade échappe par défaut (`{{ }}`), contenu des articles en texte (pas de HTML brut) |
| Fichiers envoyés | images : type réel vérifié (fileinfo + getimagesize), nom aléatoire, SVG refusé ; pièces jointes de devis sur **disque privé**, téléchargement contrôlé par permission |
| Sessions | cookie HttpOnly, `SESSION_SECURE_COOKIE=true` et `SESSION_ENCRYPT=true` en production |
| HTTPS | schéma forcé + HSTS en production, proxy de confiance configuré |
| En-têtes | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, `no-store` sur admin/connexion |
| Anti-spam | champ piège + délai minimal + limitation par IP |
| Secrets | uniquement dans `.env` (non versionné) ; jamais exposés au front |
| Sauvegardes | `app:backup` nocturne + sauvegarde Neon |

## Reste à votre charge (non couvert par le code)
- **Content-Security-Policy** : non activée (le tableau de bord charge Chart.js depuis un CDN et des scripts inline existent) ; à définir après audit si souhaité.
- Authentification à deux facteurs, journal d'audit des actions admin : non implémentés.
- Analyse antivirus des pièces jointes de devis : non implémentée (les fichiers ne sont jamais servis publiquement).
- Mises à jour : `composer audit` et `npm audit` régulièrement ; activer Dependabot.
- Audit de sécurité externe avant ouverture publique si les données le justifient.
