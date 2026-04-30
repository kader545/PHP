<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module RNP
 * Préfixe : /cadastre/rnp · 2 endpoints
 */
class RnpService
{
    public function __construct(private ApiClient $api) {}

    /** WF2 — Crée le lien entre un RNP et un RNAF publié. Règle : RNAF doit être au statut PUBLIE pour qu'u — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function creerLienRnpRnaf(array $data = []): array
    {
        return $this->api->post("/cadastre/rnp/liens", $data);
    }
    /** get_lien_rnp — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function getLienRnp(string $rnp_demande_id, array $query = []): array
    {
        return $this->api->get("/cadastre/rnp/liens/" . $rnp_demande_id", $query);
    }

    /**
     * Tableau de bord rnp
     * GET /v1/cadastre/rnp/tableau-de-bord
     */
    public function tableauDeBord(array $query = []): array
    {
        return $this->api->get("/v1/cadastre/rnp/tableau-de-bord", $query);
    }
}
