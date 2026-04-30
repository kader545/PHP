<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\DarService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — DarController
 * Service : DarService
 */
class DarController extends BaseController
{
    public function __construct(
        private readonly DarService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->darTableauBord($query);
            $this->view('dar/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getMigrationWf30($params['id'] ?? '');
            $this->view('dar/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
