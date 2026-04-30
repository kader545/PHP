<?php
declare(strict_types=1);

namespace Foncier\Tests\Feature;

use PHPUnit\Framework\TestCase;
use Foncier\Services\AuthService;
use Foncier\Services\CcfmV3Service;
use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;
use Foncier\Core\CcfmGate;

/**
 * Tests Feature — Module CCFM
 * Nécessite un backend FastAPI actif sur API_BASE_URL
 */
class CcfmTest extends TestCase
{
    private static ApiClient $api;
    private static string $token = '';

    public static function setUpBeforeClass(): void
    {
        self::$api = new ApiClient(
            baseUrl: $_ENV['API_BASE_URL'] ?? 'https://foncier.gov.ne',
            timeout: 30,
        );
    }

    protected function authenticate(string $role = 'GUICHETIER_CCFM'): void
    {
        $credentials = [
            'GUICHETIER_CCFM'     => ['agent.ccfm@foncier.gov.ne',   'AgtCCFM@2026!'],
            'TOPOGRAPHE'          => ['topographe@foncier.gov.ne',    'Topo@2026!'],
            'DIRECTEUR_URBANISME' => ['dir.urb@foncier.gov.ne',       'DirUrb@2026!'],
            'NOTAIRE'             => ['notaire@foncier.gov.ne',       'Notaire@2026!'],
        ];
        [$email, $pwd] = $credentials[$role] ?? $credentials['GUICHETIER_CCFM'];

        $result = self::$api->post('/v1/auth/login', [
            'email'    => $email,
            'password' => $pwd,
        ]);
        self::$api->setToken($result['access_token']);
    }

    // ── Test 1 : Enregistrer une demande CCFM ─────────────

    public function testEnregistrerDemande(): void
    {
        $this->authenticate('GUICHETIER_CCFM');
        $service = new CcfmV3Service(self::$api);

        $result = $service->enregistrerDemande([
            'nom_prenom'         => 'Test Unitaire PHPUnit',
            'nip_passeport'      => 'NE-2024-TEST001',
            'date_naissance'     => '1990-01-15',
            'adresse'            => 'Quartier Test, Rue PHPUnit',
            'telephone'          => '+22790000001',
            'localite'           => 'Niamey — Test',
            'lot'                => 'Lot PHPUnit',
            'parcelle'           => 'Parcelle Test',
            'superficie_m2'      => 250.0,
            'mode_paiement'      => 'AIRTEL_MONEY',
            'reference_paiement' => 'TEST-' . time(),
        ]);

        $this->assertArrayHasKey('nus', $result);
        $this->assertMatchesRegularExpression('/^NUS-\d{4}-\d{5}$/', $result['nus']);
        $this->assertEquals('DEMANDE_RECUE', $result['etat'] ?? '');
    }

    // ── Test 2 : CCFM Gate bloque si pas de CCFM ──────────

    public function testCcfmGateBlocksWithoutCcfm(): void
    {
        $gate = new CcfmGate(self::$api);

        $this->expectException(ApiException::class);
        $this->expectExceptionCode(422);

        $gate->verifier('NUS-XXXX-XXXXX'); // NUS inexistant → 422
    }

    // ── Test 3 : Vérification publique sans token ──────────

    public function testVerificationPublique(): void
    {
        // Vérification publique sans authentification
        $publicApi = new ApiClient(
            baseUrl: $_ENV['API_BASE_URL'] ?? 'https://foncier.gov.ne',
        );
        $result = $publicApi->get('/api/v3/ccfm/verifier', ['nus' => 'NUS-XXXX-XXXXX']);

        $this->assertArrayHasKey('valide', $result);
        $this->assertFalse((bool)$result['valide']); // NUS inexistant → non valide
    }

    // ── Test 4 : ScopeFilter régional ─────────────────────

    public function testScopeFilterRegional(): void
    {
        $this->authenticate('GUICHETIER_CCFM');
        $service = new CcfmV3Service(self::$api);

        $result = $service->listerDemandes();

        // Un GUICHETIER_CCFM ne doit voir que les demandes de SA région
        $this->assertArrayHasKey('items', $result);
        // Toutes les demandes doivent être de la même région
        $regions = array_unique(array_column($result['items'], 'region'));
        $this->assertLessThanOrEqual(1, count($regions),
            'ScopeFilter : le guichetier voit des données de plusieurs régions !');
    }
}
