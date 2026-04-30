<?php
/**
 * FONCIER+ — Point d'entrée HTTP
 * République du Niger — DNCD
 */
declare(strict_types=1);

// Sécurité headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Charger l'application
$app = require_once __DIR__ . '/../bootstrap/app.php';

// Charger les routes
require_once __DIR__ . '/../routes/web.php';
require_once __DIR__ . '/../routes/api.php';

// Dispatcher la requête
$app->run();
