<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module WORKFLOWS
 * Préfixe : /workflows · 7 endpoints
 */
class WorkflowsService
{
    public function __construct(private ApiClient $api) {}

    /** Lance une instance de workflow. L'appelant doit avoir le rôle requis pour l'étape 1 (vérifié par le  — Rôles: 'public' */
    public function demarrerWorkflow(array $data = []): array
    {
        return $this->api->post("/workflows/demarrer", $data);
    }
    /** Retourne l'état complet d'une instance : étape, historique, escalades. — Rôles: 'public' */
    public function getEtatWorkflow(string $instance_id, array $query = []): array
    {
        return $this->api->get("/workflows/" . $instance_id", $query);
    }
    /** Liste les instances de workflow filtrees par acteur. — Rôles: 'public' */
    public function listerInstances(array $query = []): array
    {
        return $this->api->get("/workflows/", $query);
    }
    /** Valide l'étape courante. Le moteur vérifie que le rôle de l'appelant est autorisé. — Rôles: 'public' */
    public function validerEtape(string $instance_id, array $data = []): array
    {
        return $this->api->post("/workflows/" . $instance_id . "/valider", $data);
    }
    /** Rejette l'étape courante. Le moteur vérifie le rôle. — Rôles: 'public' */
    public function rejeterEtape(string $instance_id, array $data = []): array
    {
        return $this->api->post("/workflows/" . $instance_id . "/rejeter", $data);
    }
    /** Suspend un workflow EN_COURS et pose un transaction_block sur la parcelle. — Rôles: 'ADMIN', 'DIRECTEUR_CADASTRE' */
    public function suspendreWorkflow(string $instance_id, array $data = []): array
    {
        return $this->api->post("/workflows/" . $instance_id . "/suspendre", $data);
    }
    /** Retourne l'historique des étapes (log d'audit du workflow). — Rôles: 'ADMIN', 'AUDITEUR' */
    public function historiqueWorkflow(string $instance_id, array $query = []): array
    {
        return $this->api->get("/workflows/" . $instance_id . "/historique", $query);
    }
}
