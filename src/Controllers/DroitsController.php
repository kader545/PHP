<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\DroitsFonciersService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — DroitsController
 * Service : DroitsFonciersService
 */
class DroitsController extends BaseController
{
    public function __construct(
        private readonly DroitsFonciersService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBord($query);
            $this->view('droits/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getDroitsActifs($params['id'] ?? '');
            $this->view('droits/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
