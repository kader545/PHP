<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\UrbanismeService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — UrbanismeController
 * Service : UrbanismeService
 */
class UrbanismeController extends BaseController
{
    public function __construct(
        private readonly UrbanismeService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBordUrbanisme($query);
            $this->view('urbanisme/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getArrete($params['id'] ?? '');
            $this->view('urbanisme/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Formulaire de création */
    public function showNouvel(array $params = []): void
    {
        $this->view('urbanisme/nouveau');
    }

    /** Enregistrement d'un nouvel élément */
    public function store(array $params = []): void
    {
        try {
            $result = $this->service->creerArrete(data: $this->allInput());
            $this->json($result, 201);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
