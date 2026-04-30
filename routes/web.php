<?php
/**
 * FONCIER+ — Routes Web complètes
 * Toutes les routes HTML de la plateforme
 */
declare(strict_types=1);

use Foncier\Middleware\AuthMiddleware;

$router = $app->getRouter();
$auth   = [AuthMiddleware::class];

// ══ Auth (public) ════════════════════════════════════════════
$router->get( '/auth/login',   ['Foncier\Controllers\AuthController', 'showLogin']);
$router->post('/auth/login',   ['Foncier\Controllers\AuthController', 'login']);
$router->post('/auth/logout',  ['Foncier\Controllers\AuthController', 'logout'],  $auth);
$router->get( '/auth/profil',  ['Foncier\Controllers\AuthController', 'profil'],  $auth);

// ══ Portail public (sans compte) ════════════════════════════
$router->get('/verify',               ['Foncier\Controllers\CcfmController', 'showVerifier']);
$router->get('/verify/{nus}',         ['Foncier\Controllers\CcfmController', 'verifier']);
$router->get('/verify/ccfm/{nicad}',  ['Foncier\Controllers\CcfmController', 'verifier']);

// ══ Dashboard ════════════════════════════════════════════════
$router->get('/',          ['Foncier\Controllers\DashboardController', 'index'], $auth);
$router->get('/dashboard', ['Foncier\Controllers\DashboardController', 'index'], $auth);

// ══ CCFM ═════════════════════════════════════════════════════
$router->get( '/ccfm',                                    ['Foncier\Controllers\CcfmController', 'index'],          $auth);
$router->get( '/ccfm/dashboard',                          ['Foncier\Controllers\CcfmController', 'dashboard'],      $auth);
$router->get( '/ccfm/demandes',                           ['Foncier\Controllers\CcfmController', 'index'],          $auth);
$router->get( '/ccfm/demandes/nouveau',                   ['Foncier\Controllers\CcfmController', 'showNouvel'],     $auth);
$router->post('/ccfm/demandes',                           ['Foncier\Controllers\CcfmController', 'store'],          $auth);
$router->get( '/ccfm/demandes/{id}',                      ['Foncier\Controllers\CcfmController', 'show'],           $auth);
$router->post('/ccfm/demandes/{id}/verification-auto',    ['Foncier\Controllers\CcfmController', 'verificationAuto'],$auth);
$router->post('/ccfm/demandes/{id}/ordre-mission',        ['Foncier\Controllers\CcfmController', 'ordreMission'],   $auth);
$router->post('/ccfm/demandes/{id}/demarrer-visite',      ['Foncier\Controllers\CcfmController', 'demarrerVisite'], $auth);
$router->get( '/ccfm/demandes/{id}/fiche-constat',        ['Foncier\Controllers\CcfmController', 'showFicheConstat'],$auth);
$router->post('/ccfm/demandes/{id}/fiche-constat',        ['Foncier\Controllers\CcfmController', 'ficheConstat'],   $auth);
$router->post('/ccfm/demandes/{id}/valider-directeur',    ['Foncier\Controllers\CcfmController', 'validerDirecteur'],$auth);
$router->post('/ccfm/demandes/{id}/archiver',             ['Foncier\Controllers\CcfmController', 'archiver'],       $auth);
$router->post('/ccfm/demandes/{id}/retrait',              ['Foncier\Controllers\CcfmController', 'marquerRetrait'], $auth);
$router->get( '/ccfm/statistiques',                       ['Foncier\Controllers\CcfmController', 'statistiques'],   $auth);

// ══ Commune ══════════════════════════════════════════════════
$router->get( '/commune',          ['Foncier\Controllers\CommuneController', 'index'],     $auth);
$router->get( '/commune/nouveau',  ['Foncier\Controllers\CommuneController', 'showNouvel'],$auth);
$router->post('/commune',          ['Foncier\Controllers\CommuneController', 'store'],     $auth);
$router->get( '/commune/{id}',     ['Foncier\Controllers\CommuneController', 'show'],      $auth);
$router->put( '/commune/{id}',     ['Foncier\Controllers\CommuneController', 'update'],    $auth);

// ══ Urbanisme ════════════════════════════════════════════════
$router->get( '/urbanisme',          ['Foncier\Controllers\UrbanismeController', 'index'],     $auth);
$router->get( '/urbanisme/nouveau',  ['Foncier\Controllers\UrbanismeController', 'showNouvel'],$auth);
$router->post('/urbanisme',          ['Foncier\Controllers\UrbanismeController', 'store'],     $auth);
$router->get( '/urbanisme/{id}',     ['Foncier\Controllers\UrbanismeController', 'show'],      $auth);
$router->get( '/urbanisme/rnaf',     ['Foncier\Controllers\RnafController',      'index'],     $auth);
$router->post('/urbanisme/rnaf',     ['Foncier\Controllers\RnafController',      'store'],     $auth);
$router->get( '/urbanisme/rnaf/{id}',['Foncier\Controllers\RnafController',      'show'],      $auth);

// ══ Journal Officiel ══════════════════════════════════════════
$router->get( '/jo',              ['Foncier\Controllers\JournalOfficielController', 'index'], $auth);
$router->get( '/jo/nouveau',      ['Foncier\Controllers\JournalOfficielController', 'showNouvel'],$auth);
$router->post('/jo',              ['Foncier\Controllers\JournalOfficielController', 'store'], $auth);
$router->get( '/jo/{id}',         ['Foncier\Controllers\JournalOfficielController', 'show'],  $auth);
$router->post('/jo/{id}/publier', ['Foncier\Controllers\JournalOfficielController', 'publier'],$auth);

// ══ Cadastre ═════════════════════════════════════════════════
$router->get( '/cadastre',           ['Foncier\Controllers\CadastreController',     'index'], $auth);
$router->get( '/cadastre/{id}',      ['Foncier\Controllers\CadastreController',     'show'],  $auth);
$router->get( '/cadastre/parcelles', ['Foncier\Controllers\CadastreParcController', 'index'], $auth);
$router->post('/cadastre/parcelles', ['Foncier\Controllers\CadastreParcController', 'store'], $auth);
$router->get( '/cadastre/rnp',       ['Foncier\Controllers\RnpController',          'index'], $auth);
$router->post('/cadastre/rnp',       ['Foncier\Controllers\RnpController',          'store'], $auth);

// ══ BGU ══════════════════════════════════════════════════════
$router->get( '/bgu',         ['Foncier\Controllers\BguController', 'index'], $auth);
$router->get( '/bgu/{id}',    ['Foncier\Controllers\BguController', 'show'],  $auth);
$router->post('/bgu',         ['Foncier\Controllers\BguController', 'store'], $auth);
$router->post('/bgu/{id}/sceller', ['Foncier\Controllers\BguController', 'sceller'], $auth);

// ══ Notaire ══════════════════════════════════════════════════
$router->get( '/notaire',          ['Foncier\Controllers\NotaireController', 'index'],     $auth);
$router->get( '/notaire/nouveau',  ['Foncier\Controllers\NotaireController', 'showNouvel'],$auth);
$router->post('/notaire',          ['Foncier\Controllers\NotaireController', 'store'],     $auth);
$router->get( '/notaire/{id}',     ['Foncier\Controllers\NotaireController', 'show'],      $auth);
$router->post('/notaire/{id}/signer',['Foncier\Controllers\NotaireController', 'signer'],  $auth);

// ══ Banque ════════════════════════════════════════════════════
$router->get( '/banque',              ['Foncier\Controllers\BanqueController', 'index'],        $auth);
$router->get( '/banque/nouveau',      ['Foncier\Controllers\BanqueController', 'showNouvel'],   $auth);
$router->post('/banque',              ['Foncier\Controllers\BanqueController', 'store'],        $auth);
$router->get( '/banque/{id}',         ['Foncier\Controllers\BanqueController', 'show'],         $auth);
$router->post('/banque/{id}/mainlevee',['Foncier\Controllers\BanqueController','mainlevee'],     $auth);

// ══ Justice ═══════════════════════════════════════════════════
$router->get( '/justice',               ['Foncier\Controllers\JusticeController', 'index'],       $auth);
$router->get( '/justice/nouveau',       ['Foncier\Controllers\JusticeController', 'showNouvel'],  $auth);
$router->post('/justice',               ['Foncier\Controllers\JusticeController', 'store'],       $auth);
$router->get( '/justice/{id}',          ['Foncier\Controllers\JusticeController', 'show'],        $auth);
$router->post('/justice/{id}/jugement', ['Foncier\Controllers\JusticeController', 'jugement'],    $auth);
$router->post('/justice/{id}/clore',    ['Foncier\Controllers\JusticeController', 'clore'],       $auth);

// ══ Domaine ═══════════════════════════════════════════════════
$router->get( '/domaine',          ['Foncier\Controllers\DomaineController', 'index'],     $auth);
$router->get( '/domaine/nouveau',  ['Foncier\Controllers\DomaineController', 'showNouvel'],$auth);
$router->post('/domaine',          ['Foncier\Controllers\DomaineController', 'store'],     $auth);
$router->get( '/domaine/{id}',     ['Foncier\Controllers\DomaineController', 'show'],      $auth);

// ══ ANNF ══════════════════════════════════════════════════════
$router->get('/annf',          ['Foncier\Controllers\AnnfController', 'index'],     $auth);
$router->get('/annf/{id}',     ['Foncier\Controllers\AnnfController', 'show'],      $auth);
$router->get('/annf/integrite',['Foncier\Controllers\AnnfController', 'integrite'], $auth);

// ══ DAR — Migration WF30 ═════════════════════════════════════
$router->get( '/dar',        ['Foncier\Controllers\DarController', 'index'],  $auth);
$router->get( '/dar/nouveau',['Foncier\Controllers\DarController', 'showNouvel'],$auth);
$router->post('/dar',        ['Foncier\Controllers\DarController', 'store'],  $auth);
$router->get( '/dar/{id}',   ['Foncier\Controllers\DarController', 'show'],   $auth);

// ══ Monitoring & Risk & Dashboard ════════════════════════════
$router->get('/monitoring',           ['Foncier\Controllers\MonitoringController', 'index'],    $auth);
$router->get('/monitoring/alertes',   ['Foncier\Controllers\MonitoringController', 'alertes'],  $auth);
$router->get('/risk',                 ['Foncier\Controllers\RiskController',       'index'],    $auth);
$router->get('/risk/parcelle/{id}',   ['Foncier\Controllers\RiskController',       'parcelle'], $auth);
$router->get('/workflows',            ['Foncier\Controllers\WorkflowsController',  'index'],    $auth);
$router->get('/workflows/{id}',       ['Foncier\Controllers\WorkflowsController',  'show'],     $auth);

// ══ Admin ════════════════════════════════════════════════════
$router->get( '/admin',           ['Foncier\Controllers\AdminController', 'index'],  $auth);
$router->get( '/admin/users',     ['Foncier\Controllers\UsersController', 'index'],  $auth);
$router->post('/admin/users',     ['Foncier\Controllers\UsersController', 'store'],  $auth);
$router->get( '/admin/users/{id}',['Foncier\Controllers\UsersController', 'show'],   $auth);
$router->get( '/admin/regles',    ['Foncier\Controllers\AdminController', 'regles'], $auth);
$router->post('/admin/regles',    ['Foncier\Controllers\AdminController', 'creerRegle'],$auth);
