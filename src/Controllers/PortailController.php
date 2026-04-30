<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\PortailPublicService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — PortailController
 * Service : PortailPublicService
 */
class PortailController extends BaseController
{
    public function __construct(
        private readonly PortailPublicService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBord($query);
            $this->view('portail/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
