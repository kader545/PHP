<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module DASHBOARD
 * Préfixe : /dashboard · 15 endpoints
 */
class DashboardService
{
    public function __construct(private ApiClient $api) {}

    /** Tableau de bord décisionnel national complet. Retourne : - **kpis** : 13 indicateurs clés (K01-K13)  — Rôles: 'public' */
    public function tableauBordNational(array $query = []): array
    {
        return $this->api->get("/dashboard/national", $query);
    }
    /** KPIs uniquement — plus rapide pour les mises à jour fréquentes (polling). Retourne la liste des 13 K — Rôles: 'public' */
    public function kpis(array $query = []): array
    {
        return $this->api->get("/dashboard/kpis", $query);
    }
    /** Données cartographiques par région (score risque, parcelles, mutations, conflits). — Rôles: 'public' */
    public function zones(array $query = []): array
    {
        return $this->api->get("/dashboard/zones", $query);
    }
    /** 4 séries temporelles : mutations, conflits, validations, risques zones. — Rôles: 'public' */
    public function seriesTemporelles(array $query = []): array
    {
        return $this->api->get("/dashboard/series", $query);
    }
    /** Synthèse stratégique automatique. Génère un rapport exécutif avec indicateurs clés, alertes, tendanc — Rôles: 'public' */
    public function syntheseStrategique(array $query = []): array
    {
        return $this->api->get("/dashboard/synthese", $query);
    }
    /** Tableau de bord complet pour une région spécifique (NI-01 à NI-08). — Rôles: 'public' */
    public function tableauBordRegional(string $code, array $query = []): array
    {
        return $this->api->get("/dashboard/region/" . $code", $query);
    }
    /** Conflits fonciers et litiges par région (vue v_conflits_par_region). — Rôles: 'public' */
    public function conflitsParRegion(array $query = []): array
    {
        return $this->api->get("/dashboard/conflits", $query);
    }
    /** Performance de validation par région (délais, taux approbation). — Rôles: 'public' */
    public function performanceValidation(array $query = []): array
    {
        return $this->api->get("/dashboard/validation", $query);
    }
    /** Activité des agents par région (nb agents actifs, opérations). — Rôles: 'public' */
    public function activiteAgents(array $query = []): array
    {
        return $this->api->get("/dashboard/agents", $query);
    }
    /** Export CSV pour rapports institutionnels. Contient : KPIs, données régionales, synthèse stratégique. — Rôles: 'public' */
    public function exportCsv(array $query = []): array
    {
        return $this->api->get("/dashboard/export/csv", $query);
    }
    /** Export JSON structuré pour intégrations institutionnelles. Format : rapport complet avec métadonnées — Rôles: 'public' */
    public function exportJson(array $query = []): array
    {
        return $this->api->get("/dashboard/export/json", $query);
    }
    /** Force le recalcul de tous les tableaux de bord (invalide le cache). — Rôles: 'public' */
    public function invaliderCache(array $data = []): array
    {
        return $this->api->post("/dashboard/cache/invalider", $data);
    }
    /** KPIs nationaux depuis la vue DB v_kpi_national (sans cache engine). — Rôles: 'public' */
    public function dbKpiNational(array $query = []): array
    {
        return $this->api->get("/dashboard/db/kpis", $query);
    }
    /** KPIs par région depuis v_kpi_par_region. — Rôles: 'public' */
    public function dbKpiParRegion(array $query = []): array
    {
        return $this->api->get("/dashboard/db/par-region", $query);
    }
    /** Série temporelle des mutations via dashboard_series_mutations(). — Rôles: 'public' */
    public function dbMutationsSeries(array $query = []): array
    {
        return $this->api->get("/dashboard/db/mutations-series", $query);
    }
}
