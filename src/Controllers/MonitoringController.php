<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\MonitoringService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — MonitoringController
 * Service : MonitoringService
 */
class MonitoringController extends BaseController
{
    public function __construct(
        private readonly MonitoringService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauBord($query);
            $this->view('monitoring/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getConfig($params['id'] ?? '');
            $this->view('monitoring/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
