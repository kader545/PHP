<?php
/**
 * FONCIER+ — Routes API (proxy JSON vers FastAPI)
 * Toutes les routes /api/* sont proxifiées vers le backend FastAPI
 */
declare(strict_types=1);

use Foncier\Middleware\AuthMiddleware;

$router = $app->getRouter();
$auth   = [AuthMiddleware::class];

// ── Auth API ─────────────────────────────────────────────────
$router->post('/api/auth/login',   ['Foncier\Controllers\AuthController', 'login']);
$router->get( '/api/auth/me',      ['Foncier\Controllers\AuthController', 'me'],    $auth);
$router->post('/api/auth/logout',  ['Foncier\Controllers\AuthController', 'logout'],$auth);

// ── CCFM API ─────────────────────────────────────────────────
$router->get( '/api/v3/ccfm/verifier',               ['Foncier\Controllers\CcfmController','verifier']);
$router->post('/api/v3/ccfm/demandes',               ['Foncier\Controllers\CcfmController','store'],           $auth);
$router->get( '/api/v3/ccfm/demandes',               ['Foncier\Controllers\CcfmController','index'],           $auth);
$router->get( '/api/v3/ccfm/demandes/{id}',          ['Foncier\Controllers\CcfmController','show'],            $auth);
$router->post('/api/v3/ccfm/demandes/{id}/verification-auto',  ['Foncier\Controllers\CcfmController','verificationAuto'],$auth);
$router->post('/api/v3/ccfm/demandes/{id}/ordre-mission',      ['Foncier\Controllers\CcfmController','ordreMission'],   $auth);
$router->post('/api/v3/ccfm/demandes/{id}/demarrer-visite',    ['Foncier\Controllers\CcfmController','demarrerVisite'], $auth);
$router->post('/api/v3/ccfm/demandes/{id}/fiche-constat',      ['Foncier\Controllers\CcfmController','ficheConstat'],   $auth);
$router->post('/api/v3/ccfm/demandes/{id}/valider-directeur',  ['Foncier\Controllers\CcfmController','validerDirecteur'],$auth);
$router->post('/api/v3/ccfm/demandes/{id}/archiver',           ['Foncier\Controllers\CcfmController','archiver'],       $auth);
$router->get( '/api/v3/ccfm/statistiques',           ['Foncier\Controllers\CcfmController','statistiques'],    $auth);

// ── Notaire API ───────────────────────────────────────────────
$router->get( '/api/v1/notaire',       ['Foncier\Controllers\NotaireController','index'], $auth);
$router->post('/api/v1/notaire',       ['Foncier\Controllers\NotaireController','store'], $auth);
$router->get( '/api/v1/notaire/{id}',  ['Foncier\Controllers\NotaireController','show'],  $auth);

// ── Banque API ────────────────────────────────────────────────
$router->get( '/api/v1/banque',       ['Foncier\Controllers\BanqueController','index'], $auth);
$router->post('/api/v1/banque',       ['Foncier\Controllers\BanqueController','store'], $auth);
$router->get( '/api/v1/banque/{id}',  ['Foncier\Controllers\BanqueController','show'],  $auth);

// ── Justice API ───────────────────────────────────────────────
$router->get( '/api/v1/justice',       ['Foncier\Controllers\JusticeController','index'], $auth);
$router->post('/api/v1/justice',       ['Foncier\Controllers\JusticeController','store'], $auth);
$router->get( '/api/v1/justice/{id}',  ['Foncier\Controllers\JusticeController','show'],  $auth);

// ── Dashboard API ─────────────────────────────────────────────
$router->get('/api/v1/dashboard',      ['Foncier\Controllers\DashboardController','index'], $auth);

// ── Monitoring API ────────────────────────────────────────────
$router->get('/api/v1/monitoring/alertes', ['Foncier\Controllers\MonitoringController','alertes'], $auth);

// ── Risk API ──────────────────────────────────────────────────
$router->get('/api/v1/risk/parcelle/{id}', ['Foncier\Controllers\RiskController','parcelle'], $auth);

// ── Annf API ──────────────────────────────────────────────────
$router->get('/api/v1/annf/integrite', ['Foncier\Controllers\AnnfController','integrite'], $auth);
