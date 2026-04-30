<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module MONITORING
 * Préfixe : /monitoring · 13 endpoints
 */
class MonitoringService
{
    public function __construct(private ApiClient $api) {}

    /** Server-Sent Events : flux continu des événements et alertes en temps réel. Format des messages : dat — Rôles: 'public' */
    public function streamMonitoring(array $query = []): array
    {
        return $this->api->get("/monitoring/stream", $query);
    }
    /** Métriques temps réel : parcelles, workflows, validations, alertes, santé. — Rôles: 'public' */
    public function tableauBord(array $query = []): array
    {
        return $this->api->get("/monitoring/tableau-bord", $query);
    }
    /** Liste des alertes actives (non acquittées), triées par niveau. — Rôles: 'public' */
    public function alertesActives(array $query = []): array
    {
        return $this->api->get("/monitoring/alertes", $query);
    }
    /** Historique des alertes depuis la DB (alerte_monitoring). — Rôles: 'public' */
    public function historiqueAlertes(array $query = []): array
    {
        return $this->api->get("/monitoring/alertes/historique", $query);
    }
    /** Acquitte une alerte active (mémoire + DB). — Rôles: 'public' */
    public function acquitterAlerte(string $alerte_id, array $data = []): array
    {
        return $this->api->post("/monitoring/alertes/" . $alerte_id . "/acquitter", $data);
    }
    /** Événements récents depuis le buffer mémoire du monitoring engine. Catégories : PARCELLE | WORKFLOW | — Rôles: 'public' */
    public function evenementsRecents(array $query = []): array
    {
        return $this->api->get("/monitoring/evenements", $query);
    }
    /** Santé système depuis la vue v_monitoring_sante (DB). — Rôles: 'public' */
    public function santeSysteme(array $query = []): array
    {
        return $this->api->get("/monitoring/sante", $query);
    }
    /** Activité récente par catégorie (vue v_activite_recente, 1h). — Rôles: 'public' */
    public function activiteRecente(array $query = []): array
    {
        return $this->api->get("/monitoring/activite", $query);
    }
    /** Volume d'activité par heure sur les N dernières heures. — Rôles: 'public' */
    public function statsHoraires(array $query = []): array
    {
        return $this->api->get("/monitoring/stats-horaires", $query);
    }
    /** Liste des détecteurs d'anomalies et leur état. — Rôles: 'public' */
    public function listerDetecteurs(array $query = []): array
    {
        return $this->api->get("/monitoring/detecteurs", $query);
    }
    /** Configuration actuelle du moteur de monitoring. — Rôles: 'public' */
    public function getConfig(array $query = []): array
    {
        return $this->api->get("/monitoring/config", $query);
    }
    /** Met à jour un paramètre de configuration du monitoring. — Rôles: 'public' */
    public function updateConfig(string $cle, array $data = []): array
    {
        return $this->api->patch("/monitoring/config/" . $cle", $data);
    }
    /** Statistiques internes du moteur de monitoring (compteurs mémoire). — Rôles: 'public' */
    public function statsMoteur(array $query = []): array
    {
        return $this->api->get("/monitoring/stats-moteur", $query);
    }
}
