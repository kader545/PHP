<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\WorkflowsService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — WorkflowsController
 * Service : WorkflowsService
 */
class WorkflowsController extends BaseController
{
    public function __construct(
        private readonly WorkflowsService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->listerInstances($query);
            $this->view('workflows/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getEtatWorkflow($params['id'] ?? '');
            $this->view('workflows/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
