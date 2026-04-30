<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module ANNF
 * Préfixe : /annf · 22 endpoints
 */
class AnnfService
{
    public function __construct(private ApiClient $api) {}

    /** Vue consolidée de l'ANNF nationale. — Rôles: 'public' */
    public function tableauDeBordAnnf(array $query = []): array
    {
        return $this->api->get("/annf/tableau-de-bord", $query);
    }
    /** Archive une entité foncière (étapes 1-3 WF27). Génère un IDA atomique ANNF-YYYY-NNNNNNN via generate — Rôles: 'public' */
    public function archiverEntite(array $data = []): array
    {
        return $this->api->post("/annf/archiver", $data);
    }
    /** Scelle définitivement une archive — IRRÉVERSIBLE (WORM). Seul le RESPONSABLE_ANNF peut sceller. Aprè — Rôles: 'public' */
    public function scellerArchive(string $ida, array $data = []): array
    {
        return $this->api->post("/annf/" . $ida . "/sceller", $data);
    }
    /** Liste les archives ANNF avec filtres. — Rôles: 'public' */
    public function listerArchives(array $query = []): array
    {
        return $this->api->get("/annf/archives", $query);
    }
    /** Récupère une archive par son IDA avec son snapshot complet. — Rôles: 'public' */
    public function getArchiveParIda(string $ida, array $query = []): array
    {
        return $this->api->get("/annf/archives/" . $ida", $query);
    }
    /** Toutes les versions archivées d'une entité (historique de versioning). — Rôles: 'public' */
    public function getArchivesEntite(string $entite_id, array $query = []): array
    {
        return $this->api->get("/annf/archives/entite/" . $entite_id", $query);
    }
    /** Archive une version de droit foncier dans annf_right_archive. — Rôles: 'public' */
    public function archiverDroitFoncier(array $data = []): array
    {
        return $this->api->post("/annf/droits-fonciers", $data);
    }
    /** Archive ANNF d'une version de droit foncier. — Rôles: 'public' */
    public function getArchiveDroit(string $right_version_id, array $query = []): array
    {
        return $this->api->get("/annf/droits-fonciers/" . $right_version_id", $query);
    }
    /** Vérifie l'intégrité de toutes les chaînes SHA-256 via v_integrite_hash. Détecte toute rupture indiqu — Rôles: 'public' */
    public function verifierIntegriteNationale(array $query = []): array
    {
        return $this->api->get("/annf/integrite", $query);
    }
    /** Signale une anomalie foncière détectée. — Rôles: 'public' */
    public function signalerAnomalie(array $data = []): array
    {
        return $this->api->post("/annf/anomalies", $data);
    }
    /** Liste les anomalies foncières détectées. — Rôles: 'public' */
    public function listerAnomalies(array $query = []): array
    {
        return $this->api->get("/annf/anomalies", $query);
    }
    /** Marque une anomalie comme corrigée avec traçabilité complète. — Rôles: 'public' */
    public function marquerAnomalieCorrigee(string $ano_id, array $data = []): array
    {
        return $this->api->patch("/annf/anomalies/" . $ano_id . "/corriger", $data);
    }
    /** Enregistre un KPI foncier national avec SHA-256 anti-manipulation. — Rôles: 'public' */
    public function enregistrerIndicateur(array $data = []): array
    {
        return $this->api->post("/annf/indicateurs", $data);
    }
    /** Consulte les indicateurs nationaux fonciers. — Rôles: 'public' */
    public function consulterIndicateurs(array $query = []): array
    {
        return $this->api->get("/annf/indicateurs", $query);
    }
    /** Rapport trimestriel via generer_etat_trimestriel() (migration 021). — Rôles: 'public' */
    public function etatTrimestriel(array $query = []): array
    {
        return $this->api->get("/annf/indicateurs/etat-trimestriel", $query);
    }
    /** Vue v_etat_trimestriel_courant — trimestre en cours. — Rôles: 'public' */
    public function etatTrimestrielCourant(array $query = []): array
    {
        return $this->api->get("/annf/indicateurs/courant", $query);
    }
    /** Enregistre une sauvegarde système (AES-256, SHA-256 vérifiable). — Rôles: 'public' */
    public function enregistrerSauvegarde(array $data = []): array
    {
        return $this->api->post("/annf/sauvegardes", $data);
    }
    /** Liste des sauvegardes système enregistrées. — Rôles: 'public' */
    public function listerSauvegardes(array $query = []): array
    {
        return $this->api->get("/annf/sauvegardes", $query);
    }
    /** Historique public des changements de statut d'une parcelle. Accessible à tous les acteurs authentifi — Rôles: 'public' */
    public function historiquePublicParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/annf/historique-public/" . $parcelle_id", $query);
    }
    /** Statistiques consolidées du module ANNF. — Rôles: 'public' */
    public function statsModuleAnnf(array $query = []): array
    {
        return $this->api->get("/annf/stats", $query);
    }
    /** Démarre WF27 — Archivage WORM définitif (4 étapes). 1. detection_inactivite — ARCHIVISTE_ANNF 2. tra — Rôles: 'public' */
    public function demarrerWf27(array $data = []): array
    {
        return $this->api->post("/annf/wf27/demarrer", $data);
    }
    /** État courant d une instance WF27. — Rôles: 'public' */
    public function etatWf27(string $instance_id, array $query = []): array
    {
        return $this->api->get("/annf/wf27/" . $instance_id . "/etat", $query);
    }
}
