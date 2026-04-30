<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\EspaceTravailService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — EspaceController
 * Service : EspaceTravailService
 */
class EspaceController extends BaseController
{
    public function __construct(
        private readonly EspaceTravailService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBord($query);
            $this->view('espace/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Formulaire de création */
    public function showNouvel(array $params = []): void
    {
        $this->view('espace/nouveau');
    }

    /** Enregistrement d'un nouvel élément */
    public function store(array $params = []): void
    {
        try {
            $result = $this->service->enregistrerConstatTerrain(data: $this->allInput());
            $this->json($result, 201);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
