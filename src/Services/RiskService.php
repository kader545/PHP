<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module RISK
 * Préfixe : /risk · 16 endpoints
 */
class RiskService
{
    public function __construct(private ApiClient $api) {}

    /** Calcule le score de risque prédictif d'une parcelle. Analyse 6 dimensions : - A1 Conflits judiciaire — Rôles: 'public' */
    public function analyserParcelle(string $parcelle_id, array $data = []): array
    {
        return $this->api->post("/risk/analyser/parcelle/" . $parcelle_id", $data);
    }
    /** Calcule le score de risque d'une zone géographique (région NI-XX). Analyse : densité conflits, taux  — Rôles: 'public' */
    public function analyserZone(string $region, array $data = []): array
    {
        return $this->api->post("/risk/analyser/zone/" . $region", $data);
    }
    /** Évalue le profil de risque comportemental d'un utilisateur. Analyse : taux refus, accès inhabituels, — Rôles: 'public' */
    public function analyserUtilisateur(string $user_id, array $data = []): array
    {
        return $this->api->post("/risk/analyser/utilisateur/" . $user_id", $data);
    }
    /** Calcule le risque intrinsèque d'un type d'opération foncière. Combine le risque de base et les stati — Rôles: 'public' */
    public function analyserOperation(string $op_type, array $data = []): array
    {
        return $this->api->post("/risk/analyser/operation/" . $op_type", $data);
    }
    /** Métriques globales de risque (vue v_risk_tableau_bord). — Rôles: 'public' */
    public function tableauBord(array $query = []): array
    {
        return $this->api->get("/risk/tableau-bord", $query);
    }
    /** Données cartographiques de risque par zone géographique. Retourne : [{ region, score, niveau, nb_par — Rôles: 'public' */
    public function carteRisque(array $query = []): array
    {
        return $this->api->get("/risk/carte", $query);
    }
    /** Déclenche le recalcul des scores pour toutes les régions Niger. — Rôles: 'public' */
    public function recalculerCarte(array $query = []): array
    {
        return $this->api->get("/risk/carte/recalculer", $query);
    }
    /** Top parcelles par score de risque décroissant. — Rôles: 'public' */
    public function parcellesTop(array $query = []): array
    {
        return $this->api->get("/risk/parcelles-top", $query);
    }
    /** Alertes prédictives actives (non acquittées). — Rôles: 'public' */
    public function alertesActives(array $query = []): array
    {
        return $this->api->get("/risk/alertes", $query);
    }
    /** Historique complet des alertes prédictives. — Rôles: 'public' */
    public function historiqueAlertes(array $query = []): array
    {
        return $this->api->get("/risk/alertes/historique", $query);
    }
    /** Acquitte une alerte prédictive. — Rôles: 'public' */
    public function acquitterAlerte(string $alerte_id, array $data = []): array
    {
        return $this->api->post("/risk/alertes/" . $alerte_id . "/acquitter", $data);
    }
    /** Statistiques de risque par zone géographique. — Rôles: 'public' */
    public function zonesStats(array $query = []): array
    {
        return $this->api->get("/risk/zones-stats", $query);
    }
    /** Rapport global de risque sur toutes les entités actives. Analyse les parcelles, zones, utilisateurs  — Rôles: 'public' */
    public function rapportGlobal(array $query = []): array
    {
        return $this->api->get("/risk/rapport-global", $query);
    }
    /** Configuration actuelle du moteur de risque. — Rôles: 'public' */
    public function getConfig(array $query = []): array
    {
        return $this->api->get("/risk/config", $query);
    }
    /** Met à jour un paramètre de configuration du moteur de risque. — Rôles: 'public' */
    public function updateConfig(string $cle, array $data = []): array
    {
        return $this->api->patch("/risk/config/" . $cle", $data);
    }
    /** Enrichit une décision en cours avec le score de risque prédictif. Utilisé par le pipeline décisionne — Rôles: 'public' */
    public function enrichirDecision(array $query = []): array
    {
        return $this->api->get("/risk/enrichir-decision", $query);
    }
}
