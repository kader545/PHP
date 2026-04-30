<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\BanqueService;
use Foncier\Core\ApiException;
use Foncier\Core\CcfmGate;

/**
 * Contrôleur FONCIER+ — BanqueController
 * Service : BanqueService
 *
 * CCFM Gate activé : toute mutation foncière requiert un CCFM valide.
 * HTTP 422 CCFM_GATE_FAILED si certificat absent, expiré ou rejeté.
 */
class BanqueController extends BaseController
{
    public function __construct(
        private readonly BanqueService $service,
        private readonly CcfmGate   $ccfmGate,
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1),
                      'limit'=> min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBordBanque($query);
            $this->view('banque/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un dossier */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getBanqueAgreee($params['id'] ?? '');
            $this->view('banque/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Formulaire de création */
    public function showNouvel(array $params = []): void
    {
        $this->view('banque/nouveau');
    }

    /**
     * Créer un dossier — avec vérification CCFM Gate obligatoire
     * Le NUS CCFM doit être fourni et valide avant toute mutation foncière
     */
    public function store(array $params = []): void
    {
        $input = $this->allInput();

        // ── CCFM Gate — vérification OBLIGATOIRE ──────────────
        $nus_ccfm = $input['nus_ccfm'] ?? '';
        if (empty($nus_ccfm)) {
            $this->json([
                'error' => 'Le NUS CCFM est obligatoire pour toute transaction foncière.',
                'code'  => 'CCFM_REQUIRED',
            ], 422);
            return;
        }

        try {
            $this->ccfmGate->verifier($nus_ccfm);
        } catch (ApiException $e) {
            if ($e->isCcfmGateFailed()) {
                $this->json([
                    'error'  => 'CCFM Gate : certificat invalide, expiré ou absent. '
                              . 'Le titulaire doit renouveler son CCFM avant cette transaction.',
                    'code'   => 'CCFM_GATE_FAILED',
                    'nus'    => $nus_ccfm,
                ], 422);
                return;
            }
            $this->handleApiException($e);
            return;
        }

        // ── CCFM valide — procéder à la mutation ──────────────
        try {
            $result = $this->service->ouvrirDossierHypotheque(data: $input);
            $this->json($result, 201);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
