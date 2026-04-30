<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\CcfmV3Service;
use Foncier\Core\ApiException;

/**
 * Contrôleur CCFM v3 — Certification Foncière Mixte
 *
 * Workflow 10 étapes / 7 acteurs / 15 états
 * NUS format : NUS-AAAA-NNNNN
 * Certificat : PDF A5 + QR Code 4 formats
 */
class CcfmController extends BaseController
{
    public function __construct(
        private readonly CcfmV3Service $service
    ) {}

    // ── Étape 0 : Dashboard ────────────────────────────────

    public function dashboard(array $params = []): void
    {
        try {
            $stats = $this->service->getDashboard();
            $this->view('ccfm/dashboard', ['stats' => $stats]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 1 : Enregistrement guichetière ───────────────

    public function index(array $params = []): void
    {
        try {
            $query = array_filter([
                'etat'   => $_GET['etat']   ?? null,
                'region' => $_GET['region'] ?? null,
                'page'   => (int)($_GET['page']  ?? 1),
                'limit'  => min((int)($_GET['limit'] ?? 20), 500),
            ]);
            $demandes = $this->service->listerDemandes(query: $query);
            $this->view('ccfm/index', ['demandes' => $demandes]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    public function showNouvel(array $params = []): void
    {
        $this->view('ccfm/nouveau');
    }

    public function store(array $params = []): void
    {
        $input = $this->allInput();

        // Validation locale avant envoi API
        $errors = [];
        $required = [
            'nom_prenom','nip_passeport','date_naissance','adresse',
            'telephone','localite','lot','parcelle',
            'superficie_m2','mode_paiement','reference_paiement',
        ];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                $errors[] = "Le champ '$field' est obligatoire";
            }
        }
        if (!empty($input['superficie_m2']) && (float)$input['superficie_m2'] <= 0) {
            $errors[] = "La superficie doit être > 0";
        }
        if (!empty($input['telephone']) && strlen((string)$input['telephone']) < 8) {
            $errors[] = "Le téléphone doit comporter au moins 8 chiffres";
        }
        if ($errors) {
            $this->view('ccfm/nouveau', ['errors' => $errors, 'input' => $input]);
            return;
        }

        try {
            $result = $this->service->enregistrerDemande(data: $input);
            $_SESSION['flash_success'] = "Demande enregistrée — NUS : " . ($result['nus'] ?? '');
            $this->redirect('/ccfm/demandes/' . ($result['ccfm_id'] ?? ''));
        } catch (ApiException $e) {
            $this->view('ccfm/nouveau', [
                'errors' => [$e->getMessage()], 'input' => $input,
            ]);
        }
    }

    public function show(array $params = []): void
    {
        try {
            $demande = $this->service->getDemande($params['id'] ?? '');
            $this->view('ccfm/detail', ['demande' => $demande]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 2 : Vérification automatique ─────────────────

    public function verificationAuto(array $params = []): void
    {
        try {
            $result = $this->service->lancerVerificationAuto(
                ccfmId: $params['id'] ?? '',
                data:   ['force_refresh' => (bool)$this->input('force_refresh', false)],
            );
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 3 : Ordre de mission ─────────────────────────

    public function ordreMission(array $params = []): void
    {
        try {
            $result = $this->service->emettreOrdreMission(
                ccfmId: $params['id'] ?? '',
                data:   $this->allInput(),
            );
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 4a : Démarrer visite terrain ─────────────────

    public function demarrerVisite(array $params = []): void
    {
        try {
            $result = $this->service->demarrerVisite(
                ccfmId: $params['id'] ?? '',
                data:   $this->allInput(),
            );
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 4b : Fiche de constat terrain ────────────────

    public function showFicheConstat(array $params = []): void
    {
        try {
            $demande = $this->service->getDemande($params['id'] ?? '');
            $this->view('ccfm/fiche-constat', ['demande' => $demande]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    public function ficheConstat(array $params = []): void
    {
        $input = $this->allInput();

        $errors = [];
        if (empty($input['superficie_mesuree_m2']) || (float)$input['superficie_mesuree_m2'] <= 0) {
            $errors[] = "La superficie mesurée doit être > 0";
        }
        if (empty($input['gps_mesure_latitude']) || empty($input['gps_mesure_longitude'])) {
            $errors[] = "Les coordonnées GPS sont obligatoires";
        }
        if (empty($input['decision'])) {
            $errors[] = "La décision AUTORISATION ou REFUS est obligatoire";
        }
        if (($input['decision'] ?? '') === 'REFUS' && empty($input['motif_refus'])) {
            $errors[] = "Le motif de refus est obligatoire en cas de refus";
        }

        if ($errors) {
            $this->json(['errors' => $errors], 422);
            return;
        }

        try {
            $result = $this->service->deposerFicheConstat(
                ccfmId: $params['id'] ?? '',
                data:   $input,
            );
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 6 : Signature directeur ──────────────────────

    public function validerDirecteur(array $params = []): void
    {
        try {
            $result = $this->service->validerDirecteur(
                ccfmId: $params['id'] ?? '',
                data:   $this->allInput(),
            );
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 7 : Archivage ANNF ───────────────────────────

    public function archiver(array $params = []): void
    {
        try {
            $result = $this->service->archiver(
                ccfmId: $params['id'] ?? '',
                data:   $this->allInput(),
            );
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Étape 8 : Retrait ──────────────────────────────────

    public function marquerRetrait(array $params = []): void
    {
        try {
            $result = $this->service->marquerRetrait(
                ccfmId: $params['id'] ?? '',
                data:   $this->allInput(),
            );
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Vérification publique (sans compte) ────────────────

    public function showVerifier(array $params = []): void
    {
        $this->view('ccfm/verifier');
    }

    public function verifier(array $params = []): void
    {
        $nus    = trim($_GET['nus'] ?? $params['nus'] ?? '');
        $nicad  = trim($_GET['nicad'] ?? $params['nicad'] ?? '');
        $qr     = trim($_GET['qr_code'] ?? '');

        if (empty($nus) && empty($nicad) && empty($qr)) {
            $this->json(['error' => 'NUS, NICAD ou QR Code requis'], 400);
            return;
        }

        try {
            $result = $this->service->verifierCcfm(query: array_filter([
                'nus'      => $nus,
                'nicad'    => $nicad,
                'qr_code'  => $qr,
            ]));
            $this->json($result);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // ── Statistiques ───────────────────────────────────────

    public function statistiques(array $params = []): void
    {
        try {
            $stats = $this->service->getStatistiques(
                query: ['region' => $_GET['region'] ?? null]
            );
            $this->json($stats);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
