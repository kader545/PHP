<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module CADASTRE
 * Préfixe : /cadastre · 18 endpoints
 */
class CadastreService
{
    public function __construct(private ApiClient $api) {}

    /** tableau_de_bord_cadastre — Rôles: 'public' */
    public function tableauDeBordCadastre(array $query = []): array
    {
        return $this->api->get("/cadastre/tableau-de-bord", $query);
    }
    /** Valide une parcelle EN_ATTENTE_VALIDATION → ACTIVE. — Rôles: 'public' */
    public function validerParcelle(string $parcelle_id, array $data = []): array
    {
        return $this->api->post("/cadastre/parcelles/" . $parcelle_id . "/valider", $data);
    }
    /** Recherche dans le registre central des NICAD. — Rôles: 'public' */
    public function listerNicadRegistre(array $query = []): array
    {
        return $this->api->get("/cadastre/nicad/registre", $query);
    }
    /** Décompose un NICAD en ses segments avec enrichissement DB. — Rôles: 'public' */
    public function decomposerNicad(string $nicad, array $query = []): array
    {
        return $this->api->get("/cadastre/nicad/" . $nicad . "/decomposer", $query);
    }
    /** Résout un conflit antifraude ouvert. — Rôles: 'public' */
    public function resoudreConflit(string $conflit_id, array $data = []): array
    {
        return $this->api->post("/cadastre/conflits/" . $conflit_id . "/resoudre", $data);
    }
    /** Liste les conflits antifraude. — Rôles: 'public' */
    public function listerConflitsCadastre(array $query = []): array
    {
        return $this->api->get("/cadastre/conflits", $query);
    }
    /** Fiche cadastrale complète : parcelle + NICAD + conflits + droits. — Rôles: 'public' */
    public function ficheCompleteParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/" . $parcelle_id . "/fiche-complete", $query);
    }
    /** WF6 étape 1 — Ouvre un dossier de division parcellaire. Trigger tg_wl1_bloquer_parcelle_mere gèle la — Rôles: 'ADMIN', 'DIRECTEUR_CADASTRE' */
    public function ouvrirDivisionParcellaire(array $data = []): array
    {
        return $this->api->post("/cadastre/divisions", $data);
    }
    /** lister_divisions — Rôles: 'ADMIN', 'DIRECTEUR_CADASTRE' */
    public function listerDivisions(array $query = []): array
    {
        return $this->api->get("/cadastre/divisions", $query);
    }
    /** Avance le statut d'un dossier de division parcellaire (WF6). — Rôles: 'ADMIN', 'DIRECTEUR_CADASTRE' */
    public function avancerDivision(string $div_id, array $data = []): array
    {
        return $this->api->patch("/cadastre/divisions/" . $div_id . "/statut", $data);
    }
    /** Ajoute un lot projeté à un dossier de division (division_lot_projet). — Rôles: 'ADMIN', 'GEOMETRE' */
    public function ajouterLotProjet(string $div_id, array $data = []): array
    {
        return $this->api->post("/cadastre/divisions/" . $div_id . "/lots-projets", $data);
    }
    /** Servitudes actives sur une parcelle (parcel_servitude — droits_fonciers.py). — Rôles: 'ADMIN', 'DIRECTEUR_CADASTRE' */
    public function listerServitudesParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/" . $parcelle_id . "/servitudes", $query);
    }
    /** Usage foncier actif d'une parcelle (usage_foncier — migration 011). — Rôles: 'public' */
    public function getUsageFoncier(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/cadastre/usage-foncier/" . $parcelle_id", $query);
    }
    /** Enregistre ou met à jour l'usage foncier d'une parcelle. — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function enregistrerUsageFoncier(array $data = []): array
    {
        return $this->api->post("/cadastre/usage-foncier", $data);
    }
    /** Signale un conflit géospatial entre parcelles (conflits_parcellaires — migration 003). — Rôles: 'ADMIN', 'DIRECTEUR_CADASTRE' */
    public function signalerConflitParcellaire(array $data = []): array
    {
        return $this->api->post("/cadastre/conflits-parcellaires", $data);
    }
    /** Archives du module Cadastre (sous-module DAR). Retourne les archives liées à ce module depuis annf_a — Rôles: ''ADMIN'', ''DIRECTEUR_CADASTRE'' */
    public function listerArchivesDarCadastre(array $query = []): array
    {
        return $this->api->get("/cadastre/dar/archives", $query);
    }
    /** Archive un document du module Cadastre vers l'ANNF national. Crée une entrée dans annf_archive_links — Rôles: ''ADMIN'', ''DIRECTEUR_CADASTRE'' */
    public function archiverVersAnnfCadastre(array $data = []): array
    {
        return $this->api->post("/cadastre/dar/archiver", $data);
    }
    /** Vérifie l'intégrité des archives DAR du module Cadastre. Retourne le compte d'archives scellées vs n — Rôles: ''ADMIN'', ''DIRECTEUR_CADASTRE'' */
    public function verifierIntegriteDarCadastre(array $query = []): array
    {
        return $this->api->get("/cadastre/dar/integrite", $query);
    }
}
