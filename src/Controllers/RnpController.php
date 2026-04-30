<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\RnpService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — RnpController
 * Service : RnpService
 */
class RnpController extends BaseController
{
    public function __construct(
        private readonly RnpService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBord($query);
            $this->view('cadastre/rnp/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getLienRnp($params['id'] ?? '');
            $this->view('cadastre/rnp/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Formulaire de création */
    public function showNouvel(array $params = []): void
    {
        $this->view('cadastre/rnp/nouveau');
    }

    /** Enregistrement d'un nouvel élément */
    public function store(array $params = []): void
    {
        try {
            $result = $this->service->creerLienRnpRnaf(data: $this->allInput());
            $this->json($result, 201);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
