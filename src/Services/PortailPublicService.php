<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module PORTAIL_PUBLIC
 * Préfixe : /verify · 2 endpoints
 */
class PortailPublicService
{
    public function __construct(private ApiClient $api) {}

    /** Accessible sans authentification. Retourne les données publiques d'une parcelle (statut, validité).  — Rôles: 'public' */
    public function verifierParcellePublique(string $nicad, array $query = []): array
    {
        return $this->api->get("/verify/ccfm/" . $nicad", $query);
    }
    /** Historique public des statuts d'une parcelle. — Rôles: 'public' */
    public function historiqueStatutsPublic(string $nicad, array $query = []): array
    {
        return $this->api->get("/verify/ccfm/" . $nicad . "/historique", $query);
    }

    /**
     * Portail public stats
     * GET /v1/portail/tableau-de-bord
     */
    public function tableauDeBord(array $query = []): array
    {
        return $this->api->get("/v1/portail/tableau-de-bord", $query);
    }
}
