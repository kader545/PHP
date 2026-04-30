<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\JournalOfficielService;
use Foncier\Core\ApiException;

/**
 * Contrôleur FONCIER+ — JournalOfficielController
 * Service : JournalOfficielService
 */
class JournalOfficielController extends BaseController
{
    public function __construct(
        private readonly JournalOfficielService $service
    ) {}

    /** Tableau de bord / liste */
    public function index(array $params = []): void
    {
        try {
            $query = ['page' => (int)($_GET['page'] ?? 1), 'limit' => min((int)($_GET['limit'] ?? 20), 500)];
            $data  = $this->service->tableauDeBordJo($query);
            $this->view('jo/index', ['data' => $data]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Détail d'un élément */
    public function show(array $params = []): void
    {
        try {
            $item = $this->service->getNumeroJo($params['id'] ?? '');
            $this->view('jo/detail', ['item' => $item]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    /** Formulaire de création */
    public function showNouvel(array $params = []): void
    {
        $this->view('jo/nouveau');
    }

    /** Enregistrement d'un nouvel élément */
    public function store(array $params = []): void
    {
        try {
            $result = $this->service->creerParution(data: $this->allInput());
            $this->json($result, 201);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
