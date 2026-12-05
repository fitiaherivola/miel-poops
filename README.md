# Miel Poops

Plateforme SaaS de gestion d'exploitations apicoles, développée avec Laravel.

Projet individuel – ESMIA, Licence 3 SIO, module Framework PHP – Laravel (2026).

## Objectif
Centraliser le suivi des ruchers, ruches, colonies, campagnes, activités, stocks,
récoltes, ventes et finances, avec isolation stricte des données entre exploitations.

## Stack
PHP / Laravel · MySQL · Blade · API REST (Sanctum)

## Installation

```bash
composer install
npm install
npm run build
php artisan migrate
php artisan db:seed
php artisan serve
```

## Comptes de test

Créés par `php artisan db:seed`, **uniquement pour le développement local** (rien n'est créé en production).
Mot de passe de tous les comptes : `password`

| Rôle | E-mail | Ce qu'il voit |
|------|--------|---------------|
| Administrateur | `admin@mielpoops.test` | Tableau de bord plateforme, gestion des utilisateurs, aucune donnée métier |
| Responsable | `responsable@mielpoops.test` | Pilotage : finances, récoltes, ventes, clients, stocks, campagnes et toute la gestion |
| Agent | `agent@mielpoops.test` | Ses activités, saisie d'activités et de récoltes, consultation |

## Alertes

Les responsables reçoivent une alerte (cloche en haut à droite) quand un stock passe sous son seuil, qu'une campagne se termine ou qu'elle arrive à échéance. Les échéances sont vérifiées à chaque affichage : les commandes ci-dessous sont facultatives.

```bash
php artisan alertes:generer   # génère tout de suite les alertes de stock et d'échéance
php artisan schedule:work     # exécute la tâche chaque jour à 06:00 (en local)
```

En production, ajouter au cron : `* * * * * php artisan schedule:run`.

## Rapport annuel (responsable)

Menu « Rapports » : chiffre d'affaires et évolution sur la même période, projection, résultat et taux de marge, meilleurs produits et clients, rentabilité par campagne, rendement par rucher, autonomie des stocks, export CSV. Les définitions des calculs sont en tête de `app/Services/RapportService.php`.

## API REST

Authentification par jeton (Sanctum). Envoyer `Accept: application/json`.

| Méthode | URL | Rôle |
|---------|-----|------|
| POST | `/api/login` (`email`, `password`) | tous |
| GET | `/api/me` | connecté |
| POST | `/api/logout` | connecté |
| GET | `/api/ruchers`, `/api/ruches`, `/api/ruches/{id}`, `/api/campagnes`, `/api/produits`, `/api/activites` | responsable, agent |
| POST | `/api/activites` | responsable, agent |

Exemple (PowerShell) :

```powershell
$r = Invoke-RestMethod -Method Post http://127.0.0.1:8000/api/login -Body @{email='agent@mielpoops.test'; password='password'}
Invoke-RestMethod http://127.0.0.1:8000/api/ruches -Headers @{Authorization="Bearer $($r.token)"; Accept='application/json'}
```

## Plan de développement
1. Analyse, règles de gestion, MCD
2. Installation Laravel, authentification, rôles
3. Modèles, migrations, isolation multi-exploitation
4. Ruchers, ruches, colonies, campagnes, activités
5. Intrants et stocks
6. Récoltes, clients, ventes, finances
7. Module santé et contrainte de clôture
8. Events, notifications, jobs, cache
9. API REST
10. Module floraison, tableau de bord
11. Seeders, tests, revue de sécurité
12. Documentation et rapport

## Convention de commits
`feat:` `fix:` `test:` `docs:` `refactor:` – un commit par évolution cohérente.
