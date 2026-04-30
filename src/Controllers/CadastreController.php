<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\CadastreService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — CadastreController
 * Service : CadastreService
 */
class CadastreController extends BaseController
{
    public function __construct(
        private readonly CadastreService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBordCadastre($query);
            $this->view('cadastre/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getUsageFoncier($params['id'] ?? '');
            $this->view('cadastre/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Formulaire de création */
    public function showNouvel(array $params = []): void
    {
        $this->view('cadastre/nouveau');
    }

    /** Enregistrement d'un nouvel élément */
    public function store(array $params = []): void
    {
        try {
            $result = $this->service->enregistrerUsageFoncier(data: $this->allInput());
            $this->json($result, 201);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
