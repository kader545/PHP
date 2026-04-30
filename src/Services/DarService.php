<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module DAR
 * Préfixe : /v1/urbanisme/dar · 9 endpoints
 */
class DarService
{
    public function __construct(private ApiClient $api) {}

    /** KPIs de la Direction des Archives : volumes, taux de numérisation, migrations en cours, archives sce — Rôles: 'public' */
    public function darTableauBord(array $query = []): array
    {
        return $this->api->get("/v1/urbanisme/dar/tableau-de-bord", $query);
    }
    /** Démarre le pipeline WF30 depuis la Direction des Archives du module. — Rôles: 'public' */
    public function demarrerMigrationWf30(array $data = []): array
    {
        return $this->api->post("/v1/urbanisme/dar/wf30", $data);
    }
    /** Liste les pipelines WF30 filtrés par région et statut. — Rôles: 'public' */
    public function listerMigrationsWf30(array $query = []): array
    {
        return $this->api->get("/v1/urbanisme/dar/wf30", $query);
    }
    /** Détail complet d'un pipeline WF30 : étapes, sources, GCP, rapport. — Rôles: 'public' */
    public function getMigrationWf30(string $migration_id, array $query = []): array
    {
        return $this->api->get("/v1/urbanisme/dar/wf30/" . $migration_id", $query);
    }
    /** Enregistre un document source dans la DAR (archive papier à numériser). — Rôles: 'public' */
    public function ajouterSourceDoc(string $migration_id, array $data = []): array
    {
        return $this->api->post("/v1/urbanisme/dar/wf30/" . $migration_id . "/sources", $data);
    }
    /** Enregistre un point d'appui géographique pour le géoréférencement. Minimum 4 GCP requis pour lancer  — Rôles: 'public' */
    public function ajouterGcp(string $migration_id, array $data = []): array
    {
        return $this->api->post("/v1/urbanisme/dar/wf30/" . $migration_id . "/gcps", $data);
    }
    /** Avance le pipeline WF30 à l'étape suivante après validation. Séquence des étapes : COLLECTE → NUMERI — Rôles: 'public' */
    public function avancerPipelineWf30(string $migration_id, array $data = []): array
    {
        return $this->api->post("/v1/urbanisme/dar/wf30/" . $migration_id . "/avancer", $data);
    }
    /** Rapport détaillé : progression, sources documentées, GCP, vérifications effectuées, intégration NICA — Rôles: 'public' */
    public function rapportMigration(string $migration_id, array $query = []): array
    {
        return $this->api->get("/v1/urbanisme/dar/wf30/" . $migration_id . "/rapport", $query);
    }
    /** Liste les archives numériques scellées dans ce DAR, filtrées par type et région de l'agent. — Rôles: 'public' */
    public function listerArchivesDar(array $query = []): array
    {
        return $this->api->get("/v1/urbanisme/dar/archives", $query);
    }
}
