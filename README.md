# FONCIER+ — Version Full-Stack PHP

> Plateforme Nationale de Gestion Foncière — République du Niger — DNCD  
> Version PHP complète : Frontend + Backend + Base de données + API

## Architecture

```
foncier-php/
├── src/
│   ├── Core/           Application, Router, Container, ApiClient, JwtService
│   │                   Database, ExceptionHandler, ScopeFilter, CcfmGate
│   ├── Controllers/    26 contrôleurs (un par module FONCIER+)
│   ├── Services/       25 services proxy → FastAPI (415 méthodes)
│   ├── Repository/     6 repositories PDO (lecture locale)
│   ├── Models/         11 modèles PHP (miroir SQLAlchemy)
│   ├── DTOs/           93 classes DTO (miroir Pydantic)
│   ├── Validators/     Validation PHP avant envoi API
│   ├── Middleware/     Auth (JWT) + RBAC (29 rôles)
│   ├── Events/         CcfmEvent + autres
│   ├── Listeners/      NotificationListener
│   ├── Console/        SeedCommand
│   └── Config/         Roles.php (29 const) + Regions.php (8 régions)
├── database/
│   ├── schema/         001_schema_initial.sql (45 tables PostgreSQL+PostGIS)
│   └── seeds/          001_regions.sql + seed.php (29 users)
├── routes/
│   ├── web.php         60+ routes HTML (navigateur)
│   └── api.php         Routes JSON (proxy → FastAPI)
├── resources/
│   ├── views/          41 vues PHP (layouts, modules, erreurs)
│   └── lang/fr/        Traductions françaises
├── public/
│   ├── index.php       Point d'entrée HTTP
│   ├── css/foncier.css Styles institutionnels Niger (COL_GREEN, COL_SAND, COL_RED)
│   └── js/foncier.js   JavaScript interactions, AJAX, GPS, vérification CCFM
├── docker/
│   ├── docker-compose.php.yml  Stack complète (PHP + Nginx + DB + Redis + MinIO)
│   ├── Dockerfile.php           Image PHP 8.2-FPM Alpine
│   └── nginx/php.conf           Configuration Nginx TLS 1.3
├── config/             app.php, database.php, api.php, jwt.php, mail.php
├── tests/              PHPUnit — Unit + Feature + Integration
├── scripts/seed.php    Seeding 29 utilisateurs
├── composer.json
├── Makefile
└── .env.example
```

## Démarrage rapide

```bash
# 1. Installer les dépendances
make install-dev

# 2. Configurer l'environnement
make setup-env
nano .env  # Configurer API_BASE_URL, JWT_SECRET, DB_*

# 3. Démarrer avec Docker (recommandé)
make docker-up

# 4. Initialiser la base de données
make db-migrate
make db-seed

# 5. Accéder à l'application
# http://localhost:8080
```

## Connexion

| Email | Mot de passe | Rôle |
|---|---|---|
| admin@foncier.gov.ne | Admin@2026! | ADMIN |
| agent.ccfm@foncier.gov.ne | AgtCCFM@2026! | GUICHETIER_CCFM |
| notaire@foncier.gov.ne | Notaire@2026! | NOTAIRE |
| topographe@foncier.gov.ne | Topo@2026! | TOPOGRAPHE |

## Tests

```bash
make test         # PHPUnit
make analyse      # PHPStan niveau 8
make cs           # PSR-12 CodeSniffer
make lint         # Syntaxe PHP
```

## Modules disponibles (25 modules actifs)

| Module | Routes | Workflows |
|---|---|---|
| CCFM v3 | 15 routes HTML + 12 API | WF3, WF23 |
| Notaire | 45 méthodes service | WF4, WF17, WF18, WF19 |
| Domaine | 37 méthodes service | WF10–WF16 |
| Justice | 26 méthodes service | WF5, WF24–WF28 |
| Banque | 22 méthodes service | WF8 |
| ANNF | 22 méthodes service | WF27, WF30, WF31 |
| Commune | 21 méthodes service | WF1, WF12, WF14 |
| ... | ... | ... |

## Note importante

Ce projet PHP est un **client HTTP complet** vers l'API FastAPI FONCIER+.  
La logique métier (CCFM Gate, ScopeFilter, RBAC, audit immuable) est dans le backend Python.  
La couche PHP gère la présentation, les formulaires, la session et le routage.
