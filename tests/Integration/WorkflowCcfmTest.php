<?php
declare(strict_types=1);

namespace Foncier\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Foncier\Core\ApiClient;
use Foncier\Core\CcfmGate;
use Foncier\Core\ApiException;
use Foncier\Services\CcfmV3Service;
use Foncier\Services\NotaireService;
use Foncier\Services\AuthService;
use Foncier\Validators\CcfmValidator;
use Foncier\Validators\NotaireValidator;

/**
 * Tests d'intégration — Workflow CCFM complet (10 étapes)
 * Nécessite un backend FastAPI actif
 */
class WorkflowCcfmTest extends TestCase
{
    private static ApiClient  $api;
    private static CcfmV3Service $ccfm;
    private static AuthService   $auth;
    private static string $ccfmId = '';
    private static string $nus    = '';

    public static function setUpBeforeClass(): void
    {
        self::$api  = new ApiClient($_ENV['API_BASE_URL'] ?? 'http://localhost:8000', 30);
        self::$ccfm = new CcfmV3Service(self::$api);
        self::$auth = new AuthService(self::$api);
    }

    // ── Étape 1 : Enregistrement ─────────────────────────────
    public function testEtape1EnregistrerDemande(): void
    {
        self::$auth->login('agent.ccfm@foncier.gov.ne', 'AgtCCFM@2026!');

        $result = self::$ccfm->enregistrerDemande([
            'nom_prenom'         => 'Integration Test User',
            'nip_passeport'      => 'NE-TEST-INT001',
            'date_naissance'     => '1985-06-15',
            'adresse'            => 'Quartier Test Integration PHP, Rue 01',
            'telephone'          => '+22791000001',
            'localite'           => 'Niamey — Test',
            'lot'                => 'LOT-INT-01',
            'parcelle'           => 'PAR-INT-01',
            'superficie_m2'      => 350.0,
            'mode_paiement'      => 'AIRTEL_MONEY',
            'reference_paiement' => 'INTTEST-' . time(),
        ]);

        $this->assertArrayHasKey('nus',    $result, 'NUS absent de la réponse');
        $this->assertArrayHasKey('ccfm_id',$result, 'ccfm_id absent');
        $this->assertMatchesRegularExpression('/^NUS-\d{4}-\d{5}$/', $result['nus']);
        $this->assertEquals('DEMANDE_RECUE', $result['etat'] ?? '');

        self::$nus    = $result['nus'];
        self::$ccfmId = $result['ccfm_id'];
    }

    // ── Validator PHP ─────────────────────────────────────────
    public function testValidateurCcfm(): void
    {
        $v = new CcfmValidator();

        // Valide
        $this->assertTrue($v->validateDemande([
            'nom_prenom'=>'Test Valide','nip_passeport'=>'NE-001',
            'date_naissance'=>'1990-01-01','adresse'=>'Rue Test Niamey',
            'telephone'=>'+22790000001','localite'=>'Niamey',
            'lot'=>'L01','parcelle'=>'P01','superficie_m2'=>100,
            'mode_paiement'=>'AIRTEL_MONEY','reference_paiement'=>'REF001',
        ]));

        // Superficie = 0 → invalide
        $v2 = new CcfmValidator();
        $v2->validateDemande(['superficie_m2'=>0, 'nom_prenom'=>'X', 'nip_passeport'=>'X',
            'date_naissance'=>'1990-01-01','adresse'=>'X','telephone'=>'00000000',
            'localite'=>'X','lot'=>'X','parcelle'=>'X','mode_paiement'=>'AIRTEL_MONEY',
            'reference_paiement'=>'X']);
        $this->assertNotEmpty($v2->getErrors());
    }

    // ── Fiche constat validator ───────────────────────────────
    public function testValidateurFicheConstat(): void
    {
        $v = new CcfmValidator();

        // GPS hors limites → invalide
        $v->validateFicheConstat([
            'superficie_mesuree_m2' => 100,
            'gps_mesure_latitude'   => 200, // invalide > 90
            'gps_mesure_longitude'  => 2.0,
            'decision'              => 'AUTORISATION',
        ]);
        $this->assertNotEmpty($v->getErrors());

        // REFUS sans motif → invalide
        $v2 = new CcfmValidator();
        $v2->validateFicheConstat([
            'superficie_mesuree_m2' => 100,
            'gps_mesure_latitude'   => 13.5,
            'gps_mesure_longitude'  => 2.1,
            'decision'              => 'REFUS',
            // motif_refus absent → erreur
        ]);
        $this->assertNotEmpty($v2->getErrors());
    }

    // ── CCFM Gate bloque NUS inexistant ──────────────────────
    public function testCcfmGateBlocksInvalidNus(): void
    {
        $gate = new CcfmGate(self::$api);
        $this->expectException(ApiException::class);
        $this->expectExceptionCode(422);
        $gate->verifier('NUS-9999-99999'); // Inexistant
    }

    // ── Notaire validator ─────────────────────────────────────
    public function testNotaireValidatorSommeParts(): void
    {
        $v = new NotaireValidator();

        // Parts < 100% → invalide
        $v->validateSuccession([
            'parcelle_id' => 'uuid-test',
            'defunt_id'   => 'uuid-def',
            'nus_ccfm'    => 'NUS-2025-00001',
            'heritiers'   => [
                ['id'=>'h1','lien'=>'fils','part_pct'=>40],
                ['id'=>'h2','lien'=>'fille','part_pct'=>40],
                // Total = 80% ≠ 100%
            ],
        ]);
        $this->assertNotEmpty($v->getErrors());
        $this->assertStringContainsString('100', implode(' ', $v->getErrors()));
    }
}
