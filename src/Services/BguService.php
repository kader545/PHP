<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module BGU
 * Préfixe : /bgu · 19 endpoints
 */
class BguService
{
    public function __construct(private ApiClient $api) {}

    /** Vue consolidée du BGU national. — Rôles: 'public' */
    public function tableauDeBordBgu(array $query = []): array
    {
        return $this->api->get("/bgu/tableau-de-bord", $query);
    }
    /** Enregistre une géométrie dans le BGU (avant scellement). La géométrie est stockée non scellée. Elle  — Rôles: 'public' */
    public function enregistrerGeometrie(array $data = []): array
    {
        return $this->api->post("/bgu/geometries", $data);
    }
    /** Scelle une géométrie BGU — opération IRRÉVERSIBLE. Après scellement : - La géométrie ne peut plus êt — Rôles: 'public' */
    public function scellerGeometrie(string $bgu_id, array $data = []): array
    {
        return $this->api->post("/bgu/geometries/" . $bgu_id . "/sceller", $data);
    }
    /** Retourne la géométrie BGU scellée d'une parcelle. — Rôles: 'public' */
    public function getGeometrieBgu(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/bgu/geometries/" . $parcelle_id", $query);
    }
    /** Retourne les résultats du contrôle géométrique PostGIS d'une parcelle. — Rôles: 'public' */
    public function getControleGeometrique(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/bgu/controles/" . $parcelle_id", $query);
    }
    /** Liste les parcelles dont la géométrie BGU est invalide. — Rôles: 'public' */
    public function listerControlesInvalides(array $query = []): array
    {
        return $this->api->get("/bgu/controles/invalides", $query);
    }
    /** Résultats de la projection BGU : cohérence RNAF/RNP et surface calculée. — Rôles: 'public' */
    public function getProjectionBgu(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/bgu/projections/" . $parcelle_id", $query);
    }
    /** Liste les projections BGU non validées. — Rôles: 'public' */
    public function listerProjectionsInvalides(array $query = []): array
    {
        return $this->api->get("/bgu/projections/invalides", $query);
    }
    /** Retourne le statut public BGU d'une parcelle. — Rôles: 'public' */
    public function getStatutBgu(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/bgu/statut/" . $parcelle_id", $query);
    }
    /** Met à jour le statut public d'une parcelle dans le BGU. — Rôles: 'public' */
    public function mettreAJourStatutBgu(string $parcelle_id, array $data = []): array
    {
        return $this->api->put("/bgu/statut/" . $parcelle_id", $data);
    }
    /** Liste les statuts BGU (tableau de bord supervision). — Rôles: 'public' */
    public function listerStatutsBgu(array $query = []): array
    {
        return $this->api->get("/bgu/statuts", $query);
    }
    /** État BGU complet d'une parcelle : géom + contrôle + projection + statut. Accessible à tous les acteu — Rôles: 'public' */
    public function etatCompletBgu(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/bgu/parcelle/" . $parcelle_id . "/etat-complet", $query);
    }
    /** Liste les conflits BGU filtres par region. — Rôles: 'public' */
    public function listerConflitsBgu(array $query = []): array
    {
        return $this->api->get("/bgu/conflits-parcellaires", $query);
    }
    /** Résout un conflit géospatial BGU. — Rôles: 'ADMIN', 'RESPONSABLE_BGU' */
    public function resoudreConflitBgu(string $conf_id, array $data = []): array
    {
        return $this->api->patch("/bgu/conflits-parcellaires/" . $conf_id . "/resoudre", $data);
    }
    /** Conflits critiques BGU non résolus — priorité maximale. — Rôles: 'ADMIN', 'RESPONSABLE_BGU' */
    public function conflitsCritiquesBgu(array $query = []): array
    {
        return $this->api->get("/bgu/conflits-parcellaires/critiques", $query);
    }
    /** Statistiques nationales de la base géospatiale. — Rôles: 'ADMIN', 'RESPONSABLE_BGU' */
    public function statsNationalesBgu(array $query = []): array
    {
        return $this->api->get("/bgu/stats-nationales", $query);
    }
    /** Archives du module Bgu (sous-module DAR). Retourne les archives liées à ce module depuis annf_archiv — Rôles: ''ADMIN'', ''RESPONSABLE_BGU'' */
    public function listerArchivesDarBgu(array $query = []): array
    {
        return $this->api->get("/bgu/dar/archives", $query);
    }
    /** Archive un document du module Bgu vers l'ANNF national. Crée une entrée dans annf_archive_links avec — Rôles: ''ADMIN'', ''RESPONSABLE_BGU'' */
    public function archiverVersAnnfBgu(array $data = []): array
    {
        return $this->api->post("/bgu/dar/archiver", $data);
    }
    /** Vérifie l'intégrité des archives DAR du module Bgu. Retourne le compte d'archives scellées vs non sc — Rôles: ''ADMIN'', ''RESPONSABLE_BGU'' */
    public function verifierIntegriteDarBgu(array $query = []): array
    {
        return $this->api->get("/bgu/dar/integrite", $query);
    }
}
