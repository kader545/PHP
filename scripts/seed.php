<?php
/**
 * FONCIER+ — Script de seeding
 * Crée les 29 utilisateurs via l'API FastAPI
 * Usage : php scripts/seed.php
 */
require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

use Foncier\Core\ApiClient;
use Foncier\Console\SeedCommand;

$api = new ApiClient(
    baseUrl: $_ENV['API_BASE_URL'] ?? 'http://localhost:8000',
    timeout: 30,
);

$cmd = new SeedCommand($api);
echo "=== FONCIER+ — Seeding 29 utilisateurs ===\n\n";
$cmd->run();
echo "\n✓ Terminé\n";
