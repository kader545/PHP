<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module DROITS_FONCIERS
 * Préfixe : /droits · 3 endpoints
 */
class DroitsFonciersService
{
    public function __construct(private ApiClient $api) {}

    /** Retourne les droits de propriété actifs sur une parcelle. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function getDroitsActifs(string $rnp_parcelle_id, array $query = []): array
    {
        return $this->api->get("/droits/parcelle/" . $rnp_parcelle_id . "/actifs", $query);
    }
    /** Retourne l'historique complet des droits d'une parcelle. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function getHistoriqueDroits(string $rnp_parcelle_id, array $query = []): array
    {
        return $this->api->get("/droits/parcelle/" . $rnp_parcelle_id . "/historique", $query);
    }
    /** Effectue un transfert de propriété via DroitVersionService. — Rôles: 'ADMIN', 'NOTAIRE' */
    public function effectuerTransfert(array $data = []): array
    {
        return $this->api->post("/droits/transfert", $data);
    }

    /**
     * Tableau de bord droits fonciers
     * GET /v1/droits/tableau-de-bord
     */
    public function tableauDeBord(array $query = []): array
    {
        return $this->api->get("/v1/droits/tableau-de-bord", $query);
    }
}
