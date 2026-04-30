<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\DashboardService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — DashboardController
 * Service : DashboardService
 */
class DashboardController extends BaseController
{
    public function __construct(
        private readonly DashboardService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauBordNational($query);
            $this->view('dashboard/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
