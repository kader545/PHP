<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module COMMUNE
 * Préfixe : /commune · 21 endpoints
 */
class CommuneService
{
    public function __construct(private ApiClient $api) {}

    /** Vue consolidée d'une commune : dépôts, mandats, régularisations. — Rôles: 'public' */
    public function tableauDeBordCommune(string $commune_id, array $query = []): array
    {
        return $this->api->get("/commune/tableau-de-bord/" . $commune_id", $query);
    }
    /** Liste toutes les communes du Niger, filtrable par région. — Rôles: 'public' */
    public function listerCommunes(array $query = []): array
    {
        return $this->api->get("/commune/", $query);
    }
    /** Détail d'une commune. — Rôles: 'public' */
    public function getCommune(string $commune_id, array $query = []): array
    {
        return $this->api->get("/commune/" . $commune_id", $query);
    }
    /** Dépôt d'une demande au guichet communal (sous-module DAD). Types de demandes acceptés : regularisati — Rôles: 'public' */
    public function deposerDemandeCommunale(array $data = []): array
    {
        return $this->api->post("/commune/depots", $data);
    }
    /** Liste les dépôts avec filtres avancés (sous-module DAD). — Rôles: 'public' */
    public function listerDepots(array $query = []): array
    {
        return $this->api->get("/commune/depots/", $query);
    }
    /** Consulte un dépôt par son numéro de récépissé. — Rôles: 'public' */
    public function getDepotRecepisse(string $numero_recepisse, array $query = []): array
    {
        return $this->api->get("/commune/depots/" . $numero_recepisse", $query);
    }
    /** Met à jour le statut de suivi d'un dépôt (DAD). — Rôles: 'public' */
    public function mettreAJourSuivi(string $numero_recepisse, array $data = []): array
    {
        return $this->api->patch("/commune/depots/" . $numero_recepisse . "/suivi", $data);
    }
    /** Historique complet d'un dépôt : dossier lié + workflow si existant. — Rôles: 'public' */
    public function historiqueDepot(string $numero_recepisse, array $query = []): array
    {
        return $this->api->get("/commune/depots/" . $numero_recepisse . "/historique", $query);
    }
    /** Initie le workflow approprié depuis un dépôt (DAD → WF12 Régularisation). Selon le type_demande : -  — Rôles: 'public' */
    public function initierWorkflowDepuisDepot(string $numero_recepisse, array $data = []): array
    {
        return $this->api->post("/commune/depots/" . $numero_recepisse . "/initier-workflow", $data);
    }
    /** Enregistre un mandat d'élu. Contrainte : 1 seul maire actif par commune (uq_maire_commune_actif dans — Rôles: 'public' */
    public function enregistrerMandat(array $data = []): array
    {
        return $this->api->post("/commune/mandats", $data);
    }
    /** Liste les mandats d'une commune (maire actif, adjoints, conseillers). — Rôles: 'public' */
    public function listerMandatsCommune(string $commune_id, array $query = []): array
    {
        return $this->api->get("/commune/mandats/" . $commune_id", $query);
    }
    /** Clôture ou révoque un mandat d'élu. — Rôles: 'public' */
    public function terminerMandat(string $mandat_id, array $data = []): array
    {
        return $this->api->patch("/commune/mandats/" . $mandat_id . "/terminer", $data);
    }
    /** Archives de la commune (sous-module DAR). Interroge annf_archive_links pour les documents archivés. — Rôles: 'public' */
    public function listerArchivesCommune(string $commune_id, array $query = []): array
    {
        return $this->api->get("/commune/dar/" . $commune_id . "/archives", $query);
    }
    /** Archive un document de la commune vers l'ANNF (sous-module DAR). — Rôles: 'ADMIN', 'ARCHIVISTE_ANNF' */
    public function archiverDocumentCommune(string $commune_id, array $data = []): array
    {
        return $this->api->post("/commune/dar/" . $commune_id . "/archiver", $data);
    }
    /** Retourne le schéma JSON du formulaire d'une étape de workflow. Utilisé par le frontend pour construi — Rôles: 'public' */
    public function getSchemaFormulaire(string $workflow_code, array $query = []): array
    {
        return $this->api->get("/commune/formulaires/" . $workflow_code", $query);
    }
    /** Retourne tous les schémas de formulaires d'un workflow. — Rôles: 'public' */
    public function getTousSchemasWorkflow(string $workflow_code, array $query = []): array
    {
        return $this->api->get("/commune/formulaires/" . $workflow_code . "/toutes-etapes", $query);
    }
    /** Statistiques nationales des communes. — Rôles: 'public' */
    public function statsCommunesNational(array $query = []): array
    {
        return $this->api->get("/commune/stats/national", $query);
    }
    /** Activité des dépôts sur les N derniers jours. — Rôles: 'public' */
    public function statsActiviteDepots(array $query = []): array
    {
        return $this->api->get("/commune/stats/activite-depots", $query);
    }
    /** Vérifie le certificat CCFM d'une parcelle depuis le module COMMUNE. Obligatoire avant toute action t — Rôles: 'public' */
    public function verifierCcfmCommune(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/commune/verifier-ccfm/" . $parcelle_id", $query);
    }
    /** Vérification CCFM par QR CODE depuis le module COMMUNE. 4 formats QR supportés : URL, JSON, Pipe, NU — Rôles: 'public' */
    public function verifierCcfmQrCommune(array $data = []): array
    {
        return $this->api->post("/commune/verifier-ccfm-qr", $data);
    }
    /** Gate CCFM — Bloque si CCFM absent, non signé, contesté ou parcelle gelée. À appeler avant tout acte  — Rôles: 'ADMIN', 'MAIRE' */
    public function ccfmGateCommune(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/commune/ccfm-gate/" . $parcelle_id", $query);
    }
}
