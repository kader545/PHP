<?php
/**
 * FONCIER+ — Bootstrap complet
 * Initialise l'application, le conteneur IoC et tous les services
 */
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Foncier\Core\Application;
use Foncier\Core\Container;
use Foncier\Core\Database;
use Foncier\Core\JwtService;
use Foncier\Core\ApiClient;
use Foncier\Core\ExceptionHandler;

// ── Chargement de l'environnement ───────────────────────────
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
$dotenv->required([
    'DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD',
    'JWT_SECRET', 'API_BASE_URL',
]);

// ── Fuseau horaire Niger ─────────────────────────────────────
date_default_timezone_set('Africa/Niamey');

// ── Conteneur IoC ────────────────────────────────────────────
$container = new Container();

// ── Enregistrement des services singleton ───────────────────

// Base de données PostgreSQL (lecture locale uniquement)
$container->singleton(
    Database::class,
    fn () => new Database(
        host:     $_ENV['DB_HOST'],
        port:     (int)($_ENV['DB_PORT'] ?? 5432),
        database: $_ENV['DB_DATABASE'],
        username: $_ENV['DB_USERNAME'],
        password: $_ENV['DB_PASSWORD'],
    )
);

// JWT Service (HS256 — compatible FastAPI)
$container->singleton(
    JwtService::class,
    fn () => new JwtService(
        secret:      $_ENV['JWT_SECRET'],
        algorithm:   $_ENV['JWT_ALGORITHM'] ?? 'HS256',
        expireHours: (int)($_ENV['JWT_EXPIRE_HOURS'] ?? 2),
    )
);

// Client HTTP vers FastAPI
$container->singleton(
    ApiClient::class,
    fn () => new ApiClient(
        baseUrl: $_ENV['API_BASE_URL'],
        timeout: (int)($_ENV['API_TIMEOUT'] ?? 30),
    )
);

// ── Application ──────────────────────────────────────────────
$app = new Application($container);

// ── Gestionnaire d'exceptions global ────────────────────────
ExceptionHandler::register($_ENV['APP_DEBUG'] === 'true');

return $app;
