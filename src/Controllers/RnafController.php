<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\RnafService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — RnafController
 * Service : RnafService
 */
class RnafController extends BaseController
{
    public function __construct(
        private readonly RnafService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->listerDecisionsJudiciaires($query);
            $this->view('urbanisme/rnaf/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getRnaf($params['id'] ?? '');
            $this->view('urbanisme/rnaf/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Formulaire de création */
    public function showNouvel(array $params = []): void
    {
        $this->view('urbanisme/rnaf/nouveau');
    }

    /** Enregistrement d'un nouvel élément */
    public function store(array $params = []): void
    {
        try {
            $result = $this->service->creerDecisionJudiciaireRnaf(data: $this->allInput());
            $this->json($result, 201);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
