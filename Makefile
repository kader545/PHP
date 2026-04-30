# FONCIER+ PHP Full-Stack — Makefile
.PHONY: install install-dev serve test analyse cs lint db-migrate db-seed db-reset docker-up docker-down docker-logs setup-env

# ── Installation ──────────────────────────────────────────────
install:
	composer install --no-dev --optimize-autoloader
	@echo "✓ Dépendances installées"

install-dev:
	composer install
	@echo "✓ Dépendances dev installées"

# ── Développement ─────────────────────────────────────────────
serve:
	php -S 0.0.0.0:8080 -t public/ -d display_errors=1
	@echo "✓ Serveur démarré sur http://localhost:8080"

# ── Base de données ───────────────────────────────────────────
db-migrate:
	psql -h $${DB_HOST:-localhost} -U $${DB_USERNAME:-foncier} 	     -d $${DB_DATABASE:-foncier_prod} 	     -f database/schema/001_schema_initial.sql
	@echo "✓ Migrations appliquées"

db-seed:
	psql -h $${DB_HOST:-localhost} -U $${DB_USERNAME:-foncier} 	     -d $${DB_DATABASE:-foncier_prod} 	     -f database/seeds/001_regions.sql
	php scripts/seed.php
	@echo "✓ Données de seed créées"

db-reset:
	@echo "⚠ Suppression de la base de données..."
	psql -h $${DB_HOST:-localhost} -U $${DB_USERNAME:-foncier} 	     -c "DROP DATABASE IF EXISTS $${DB_DATABASE:-foncier_prod};"
	psql -h $${DB_HOST:-localhost} -U $${DB_USERNAME:-foncier} 	     -c "CREATE DATABASE $${DB_DATABASE:-foncier_prod};"
	$(MAKE) db-migrate db-seed
	@echo "✓ Base réinitialisée"

# ── Tests ─────────────────────────────────────────────────────
test:
	./vendor/bin/phpunit --testdox
	@echo "✓ Tests exécutés"

test-coverage:
	./vendor/bin/phpunit --coverage-html storage/coverage
	@echo "✓ Rapport de couverture dans storage/coverage/"

analyse:
	./vendor/bin/phpstan analyse src --level=8
	@echo "✓ Analyse statique terminée"

cs:
	./vendor/bin/phpcs --standard=PSR12 src/
	@echo "✓ Code style vérifié"

cs-fix:
	./vendor/bin/phpcbf --standard=PSR12 src/
	@echo "✓ Code style corrigé"

lint:
	@find src -name '*.php' -exec php -l {} \; | grep -v "No syntax errors" || true
	@echo "✓ Syntaxe PHP vérifiée"

# ── Docker ────────────────────────────────────────────────────
docker-up:
	docker compose -f docker/docker-compose.php.yml up -d
	@echo "✓ Services démarrés"

docker-down:
	docker compose -f docker/docker-compose.php.yml down

docker-logs:
	docker compose -f docker/docker-compose.php.yml logs -f

docker-shell:
	docker exec -it foncier_php sh

# ── Configuration ─────────────────────────────────────────────
setup-env:
	@cp .env.example .env
	@echo "✓ Fichier .env créé — éditer avec vos valeurs"

# ── Nettoyage ─────────────────────────────────────────────────
clean:
	rm -rf storage/cache/* storage/logs/*.log vendor/
	@echo "✓ Nettoyage effectué"
