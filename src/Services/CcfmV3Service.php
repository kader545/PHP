<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module CCFM v3
 * Préfixe : /api/v3/ccfm
 * Workflow 10 étapes / 7 acteurs / 15 états
 * NUS format : NUS-AAAA-NNNNN
 */
class CcfmV3Service
{
    public function __construct(private ApiClient $api) {}

    /**
     * Enregistrer une nouvelle demande CCFM — Étape 1
     * POST /api/v3/ccfm/demandes
     * Rôles : GUICHETIER_CCFM, AGENT_CCFM
     */
    public function enregistrerDemande(array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes", $data);
    }

    /**
     * Lister les demandes CCFM avec filtres et pagination
     * GET /api/v3/ccfm/demandes
     * Rôles : Tous rôles CCFM (ScopeFilter région actif)
     */
    public function listerDemandes(array $query = []): array
    {
        return $this->api->get("/api/v3/ccfm/demandes", $query);
    }

    /**
     * Récupérer une demande CCFM par son ID
     * GET /api/v3/ccfm/demandes/{ccfm_id}
     */
    public function getDemande(string $ccfmId, array $query = []): array
    {
        return $this->api->get("/api/v3/ccfm/demandes/{$ccfmId}", $query);
    }

    /**
     * Valider et signer le certificat CCFM — Directeur Urbanisme
     * Étape 6 — POST /api/v3/ccfm/demandes/{ccfm_id}/valider-directeur
     * Rôles : DIRECTEUR_URBANISME, CHEF_CCFM
     */
    public function validerDirecteur(string $ccfmId, array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes/{$ccfmId}/valider-directeur", $data);
    }

    /**
     * Vérification publique d'un CCFM par NUS ou NICAD (sans authentification)
     * GET /api/v3/ccfm/verifier
     * Rôles : public (sans token)
     */
    public function verifierCcfm(array $query = []): array
    {
        return $this->api->get("/api/v3/ccfm/verifier", $query);
    }

    /**
     * Statistiques CCFM par région
     * GET /api/v3/ccfm/statistiques
     * Rôles : CHEF_CCFM, DIRECTEUR_URBANISME, ADMIN, AUDITEUR
     */
    public function getStatistiques(array $query = []): array
    {
        return $this->api->get("/api/v3/ccfm/statistiques", $query);
    }

    /**
     * Lancer vérification automatique RNAF + BGU + GPS
     * Étape 2 — POST /api/v3/ccfm/demandes/{ccfm_id}/verification-auto
     */
    public function lancerVerificationAuto(string $ccfmId, array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes/{$ccfmId}/verification-auto", $data);
    }

    /**
     * Émettre un ordre de mission au topographe
     * Étape 3 — POST /api/v3/ccfm/demandes/{ccfm_id}/ordre-mission
     */
    public function emettreOrdreMission(string $ccfmId, array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes/{$ccfmId}/ordre-mission", $data);
    }

    /**
     * Démarrer la visite terrain
     * Étape 4a — POST /api/v3/ccfm/demandes/{ccfm_id}/demarrer-visite
     */
    public function demarrerVisite(string $ccfmId, array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes/{$ccfmId}/demarrer-visite", $data);
    }

    /**
     * Déposer la fiche de constat terrain (topographe)
     * Étape 4b — POST /api/v3/ccfm/demandes/{ccfm_id}/fiche-constat
     */
    public function deposerFicheConstat(string $ccfmId, array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes/{$ccfmId}/fiche-constat", $data);
    }

    /**
     * Archiver le certificat dans l'ANNF
     * Étape 7 — POST /api/v3/ccfm/demandes/{ccfm_id}/archiver
     */
    public function archiver(string $ccfmId, array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes/{$ccfmId}/archiver", $data);
    }

    /**
     * Marquer comme retiré par le bénéficiaire
     * Étape 8 — POST /api/v3/ccfm/demandes/{ccfm_id}/retrait
     */
    public function marquerRetrait(string $ccfmId, array $data = []): array
    {
        return $this->api->post("/api/v3/ccfm/demandes/{$ccfmId}/retrait", $data);
    }

    /**
     * Récupérer le dashboard CCFM (stats globales)
     * GET /api/v3/ccfm/dashboard
     */
    public function getDashboard(array $query = []): array
    {
        return $this->api->get("/api/v3/ccfm/dashboard", $query);
    }

}
