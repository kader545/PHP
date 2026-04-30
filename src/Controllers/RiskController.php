<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\RiskService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — RiskController
 * Service : RiskService
 */
class RiskController extends BaseController
{
    public function __construct(
        private readonly RiskService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauBord($query);
            $this->view('risk/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getConfig($params['id'] ?? '');
            $this->view('risk/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
