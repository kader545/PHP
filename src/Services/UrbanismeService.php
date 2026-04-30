<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module URBANISME
 * Préfixe : /urbanisme · 18 endpoints
 */
class UrbanismeService
{
    public function __construct(private ApiClient $api) {}

    /** Référentiel des 8 régions du Niger. — Rôles: 'public' */
    public function listerRegions(array $query = []): array
    {
        return $this->api->get("/urbanisme/regions", $query);
    }
    /** Référentiel des communes, filtrable par région. — Rôles: 'public' */
    public function listerCommunes(array $query = []): array
    {
        return $this->api->get("/urbanisme/communes", $query);
    }
    /** Crée un arrêté d'urbanisme signé. — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function creerArrete(array $data = []): array
    {
        return $this->api->post("/urbanisme/arretes", $data);
    }
    /** lister_arretes — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function listerArretes(array $query = []): array
    {
        return $this->api->get("/urbanisme/arretes", $query);
    }
    /** get_arrete — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function getArrete(string $arrete_id, array $query = []): array
    {
        return $this->api->get("/urbanisme/arretes/" . $arrete_id", $query);
    }
    /** Crée un lotissement rattaché à un arrêté. Le trigger tg_wl9_unicite_lotissement_actif bloquera si un — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function creerLotissement(array $data = []): array
    {
        return $this->api->post("/urbanisme/lotissements", $data);
    }
    /** lister_lotissements — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function listerLotissements(array $query = []): array
    {
        return $this->api->get("/urbanisme/lotissements", $query);
    }
    /** Crée un îlot dans un lotissement. Contrainte UNIQUE(lotissement_id, code_ilot) vérifiée en base. — Rôles: 'ADMIN', 'GEOMETRE' */
    public function creerIlot(array $data = []): array
    {
        return $this->api->post("/urbanisme/ilots", $data);
    }
    /** Liste tous les îlots d'un lotissement avec le comptage de parcelles. — Rôles: 'ADMIN', 'GEOMETRE' */
    public function listerIlots(string $lotissement_id, array $query = []): array
    {
        return $this->api->get("/urbanisme/lotissements/" . $lotissement_id . "/ilots", $query);
    }
    /** Enregistre une opération de refonte de lotissement. Vérifie la cohérence des surfaces (tolérance ±1% — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function creerRefonte(array $data = []): array
    {
        return $this->api->post("/urbanisme/refontes", $data);
    }
    /** Ajoute un lot à un lotissement (migration 008 — lotissement_lot). — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function ajouterLot(string $lot_id, array $data = []): array
    {
        return $this->api->post("/urbanisme/lotissements/" . $lot_id . "/lots", $data);
    }
    /** Liste les lots d'un lotissement. — Rôles: 'public' */
    public function listerLots(string $lot_id, array $query = []): array
    {
        return $this->api->get("/urbanisme/lotissements/" . $lot_id . "/lots", $query);
    }
    /** Archive un lotissement vers l'ANNF (migration 008 — archive_lotissement). — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function archiverLotissement(string $lot_id, array $data = []): array
    {
        return $this->api->post("/urbanisme/lotissements/" . $lot_id . "/archiver", $data);
    }
    /** Historique des versions d'une parcelle (parcel_versions — SHA-256 chaîné). — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function historiqueVersionsParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/urbanisme/parcelles/" . $parcelle_id . "/versions", $query);
    }
    /** Vue consolidée du module Urbanisme. — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function tableauDeBordUrbanisme(array $query = []): array
    {
        return $this->api->get("/urbanisme/tableau-de-bord", $query);
    }
    /** Archives DAR du module Urbanisme (annf_archive_links source_module=urbanisme). — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function listerArchivesDarUrbanisme(array $query = []): array
    {
        return $this->api->get("/urbanisme/dar/archives", $query);
    }
    /** Plan de zonage urbain d'une commune (zonage_urbain — migration 011). — Rôles: 'public' */
    public function getZonageCommune(string $commune_id, array $query = []): array
    {
        return $this->api->get("/urbanisme/zonage/" . $commune_id", $query);
    }
    /** Archive un document Urbanisme vers l'ANNF via ANNFArchiveService. Liaison DAR Urbanisme → ANNF natio — Rôles: 'public' */
    public function archiverDocumentDarUrbanisme(array $data = []): array
    {
        return $this->api->post("/urbanisme/dar/archiver-document", $data);
    }
}
