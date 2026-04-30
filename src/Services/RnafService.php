<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module RNAF
 * Préfixe : /urbanisme/rnaf · 7 endpoints
 */
class RnafService
{
    public function __construct(private ApiClient $api) {}

    /** Initialise le workflow RNAF pour un arrêté foncier existant. — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function creerRnafWorkflow(array $data = []): array
    {
        return $this->api->post("/urbanisme/rnaf/", $data);
    }
    /** Liste les workflows RNAF filtres par region de l agent. — Rôles: 'public' */
    public function listerRnaf(array $query = []): array
    {
        return $this->api->get("/urbanisme/rnaf/", $query);
    }
    /** Détail d'un workflow RNAF. — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function getRnaf(string $rnaf_workflow_id, array $query = []): array
    {
        return $this->api->get("/urbanisme/rnaf/" . $rnaf_workflow_id", $query);
    }
    /** Avance le statut RNAF selon les transitions autorisées. Transitions : BROUILLON → EN_VERIFICATION (A — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function avancerRnaf(string $rnaf_workflow_id, array $data = []): array
    {
        return $this->api->post("/urbanisme/rnaf/" . $rnaf_workflow_id . "/avancer", $data);
    }
    /** Suspend un RNAF publié. Déclenche tg_sync_rnp_from_rnaf → RNP suspendu. — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function suspendreRnaf(string $rnaf_workflow_id, array $data = []): array
    {
        return $this->api->post("/urbanisme/rnaf/" . $rnaf_workflow_id . "/suspendre", $data);
    }
    /** Enregistre une décision judiciaire sur un RNAF suspendu. Si retablit_rnaf=True → le RNAF repasse à P — Rôles: 'ADMIN', 'JUGE_FONCIER' */
    public function creerDecisionJudiciaireRnaf(string $rnaf_workflow_id, array $data = []): array
    {
        return $this->api->post("/urbanisme/rnaf/" . $rnaf_workflow_id . "/justice", $data);
    }
    /** Liste les décisions judiciaires sur un RNAF. — Rôles: 'ADMIN', 'JUGE_FONCIER' */
    public function listerDecisionsJudiciaires(string $rnaf_workflow_id, array $query = []): array
    {
        return $this->api->get("/urbanisme/rnaf/" . $rnaf_workflow_id . "/decisions", $query);
    }
}
