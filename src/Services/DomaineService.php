<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module DOMAINE
 * Préfixe : /domaine · 37 endpoints
 */
class DomaineService
{
    public function __construct(private ApiClient $api) {}

    /** Déclare un projet d'utilité publique — déclenche WF11. — Rôles: 'public' */
    public function creerProjetPublic(array $data = []): array
    {
        return $this->api->post("/domaine/projets-publics", $data);
    }
    /** lister_projets — Rôles: 'public' */
    public function listerProjets(array $query = []): array
    {
        return $this->api->get("/domaine/projets-publics", $query);
    }
    /** Ouvre un dossier d'expropriation. Trigger tg_te1_expropriation_gel gèle automatiquement la parcelle. — Rôles: 'public' */
    public function ouvrirExpropriation(array $data = []): array
    {
        return $this->api->post("/domaine/expropriations", $data);
    }
    /** Liste les expropriations filtrees par region de l agent. — Rôles: 'public' */
    public function listerExpropriations(array $query = []): array
    {
        return $this->api->get("/domaine/expropriations", $query);
    }
    /** get_expropriation — Rôles: 'public' */
    public function getExpropriation(string $exp_id, array $query = []): array
    {
        return $this->api->get("/domaine/expropriations/" . $exp_id", $query);
    }
    /** avancer_expropriation — Rôles: 'public' */
    public function avancerExpropriation(string $exp_id, array $data = []): array
    {
        return $this->api->patch("/domaine/expropriations/" . $exp_id . "/statut", $data);
    }
    /** Évaluation officielle de l'indemnisation — étape 3 WF11. — Rôles: 'ADMIN', 'DIRECTEUR_DOMAINE' */
    public function creerEvaluation(string $exp_id, array $data = []): array
    {
        return $this->api->post("/domaine/expropriations/" . $exp_id . "/evaluation", $data);
    }
    /** Paiement de l'indemnisation (SHA-256 tracé). — Rôles: 'public' */
    public function enregistrerPaiement(string $exp_id, array $data = []): array
    {
        return $this->api->post("/domaine/expropriations/" . $exp_id . "/paiement", $data);
    }
    /** Contestation judiciaire de l'expropriation. — Rôles: 'public' */
    public function contesterExpropriation(string $exp_id, array $data = []): array
    {
        return $this->api->post("/domaine/expropriations/" . $exp_id . "/contestation", $data);
    }
    /** Dépôt d'une demande de régularisation (étape 1 WF12). Trigger tg_te2_regularisation_anti_double bloq — Rôles: 'public' */
    public function deposerRegularisation(array $data = []): array
    {
        return $this->api->post("/domaine/regularisations", $data);
    }
    /** lister_regularisations — Rôles: 'public' */
    public function listerRegularisations(array $query = []): array
    {
        return $this->api->get("/domaine/regularisations", $query);
    }
    /** Rapport d'enquête terrain (étape 2 WF12). — Rôles: 'public' */
    public function soumettreEnquete(string $reg_id, array $data = []): array
    {
        return $this->api->post("/domaine/regularisations/" . $reg_id . "/enquete", $data);
    }
    /** Arrêté de régularisation — étape 4 WF12. — Rôles: 'public' */
    public function emettreArreteReg(string $reg_id, array $data = []): array
    {
        return $this->api->post("/domaine/regularisations/" . $reg_id . "/arrete", $data);
    }
    /** Attribution du titre de propriété — étape finale WF12. — Rôles: 'public' */
    public function attribuerTitre(string $reg_id, array $data = []): array
    {
        return $this->api->post("/domaine/regularisations/" . $reg_id . "/attribution", $data);
    }
    /** Déclare un conflit foncier (étape 1 WF13). Trigger tg_te3_conflit_gel_parcelles gèle les parcelles c — Rôles: 'public' */
    public function declarerConflitFoncier(array $data = []): array
    {
        return $this->api->post("/domaine/conflits-fonciers", $data);
    }
    /** lister_conflits_fonciers — Rôles: 'public' */
    public function listerConflitsFonciers(array $query = []): array
    {
        return $this->api->get("/domaine/conflits-fonciers", $query);
    }
    /** Procès-verbal de médiation (étape 2 WF13). — Rôles: 'public' */
    public function soumettreMediation(string $conf_id, array $data = []): array
    {
        return $this->api->post("/domaine/conflits-fonciers/" . $conf_id . "/mediation", $data);
    }
    /** Décision finale sur le conflit foncier (étape 3 WF13). — Rôles: 'public' */
    public function rendreDecisionConflit(string $conf_id, array $data = []): array
    {
        return $this->api->post("/domaine/conflits-fonciers/" . $conf_id . "/decision", $data);
    }
    /** Étude technique d'un lotissement — étape 2 WF14. — Rôles: 'public' */
    public function creerEtudeTechnique(array $data = []): array
    {
        return $this->api->post("/domaine/etudes-techniques", $data);
    }
    /** Enregistre une réserve publique dans un lotissement. — Rôles: 'public' */
    public function enregistrerReservePublique(array $data = []): array
    {
        return $this->api->post("/domaine/reserves-publiques", $data);
    }
    /** lister_reserves — Rôles: 'public' */
    public function listerReserves(array $query = []): array
    {
        return $this->api->get("/domaine/reserves-publiques", $query);
    }
    /** Attribution d'un lot de lotissement à un bénéficiaire. — Rôles: 'public' */
    public function attribuerLot(array $data = []): array
    {
        return $this->api->post("/domaine/attribution-lots", $data);
    }
    /** Enregistre un financement de lotissement. — Rôles: 'public' */
    public function enregistrerFinancement(array $data = []): array
    {
        return $this->api->post("/domaine/financements-lotissement", $data);
    }
    /** Crée une zone spéciale (étape 1 WF15). — Rôles: 'public' */
    public function creerZoneSpeciale(array $data = []): array
    {
        return $this->api->post("/domaine/zones-speciales", $data);
    }
    /** lister_zones_speciales — Rôles: 'public' */
    public function listerZonesSpeciales(array $query = []): array
    {
        return $this->api->get("/domaine/zones-speciales", $query);
    }
    /** Ajoute une règle d'usage à une zone spéciale. — Rôles: 'public' */
    public function ajouterRegleZone(string $zone_id, array $data = []): array
    {
        return $this->api->post("/domaine/zones-speciales/" . $zone_id . "/regles", $data);
    }
    /** Règles d'usage d'une zone — accessible à tous les acteurs. — Rôles: 'public' */
    public function listerReglesZone(string $zone_id, array $query = []): array
    {
        return $this->api->get("/domaine/zones-speciales/" . $zone_id . "/regles", $query);
    }
    /** Signale une infraction aux règles d'une zone spéciale. — Rôles: 'public' */
    public function signalerInfractionZone(string $zone_id, array $data = []): array
    {
        return $this->api->post("/domaine/zones-speciales/" . $zone_id . "/infractions", $data);
    }
    /** SELECT * FROM infraction_zone WHERE zone_id=:zid AND statut=:s ORDER BY date_detection DESC — Rôles: 'public' */
    public function listerInfractionsZone(string $zone_id, array $query = []): array
    {
        return $this->api->get("/domaine/zones-speciales/" . $zone_id . "/infractions", $query);
    }
    /** Marque une infraction comme résolue avec sanction éventuelle. — Rôles: 'public' */
    public function resoudreInfraction(string $zone_id, string $inf_id, array $data = []): array
    {
        return $this->api->patch("/domaine/zones-speciales/" . $zone_id . "/infractions/" . $inf_id . "/resoudre", $data);
    }
    /** Situation domaniale complète d'une parcelle : expropriations, régularisations, conflits, zones spéci — Rôles: 'public' */
    public function situationDomanialeParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/domaine/parcelle/" . $parcelle_id . "/situation-domaniale", $query);
    }
    /** Archives du module Domaine (sous-module DAR). Retourne les archives liées à ce module depuis annf_ar — Rôles: ''ADMIN'', ''DIRECTEUR_DOMAINE'' */
    public function listerArchivesDarDomaine(array $query = []): array
    {
        return $this->api->get("/domaine/dar/archives", $query);
    }
    /** Archive un document du module Domaine vers l'ANNF national. Crée une entrée dans annf_archive_links  — Rôles: ''ADMIN'', ''DIRECTEUR_DOMAINE'' */
    public function archiverVersAnnfDomaine(array $data = []): array
    {
        return $this->api->post("/domaine/dar/archiver", $data);
    }
    /** Vérifie l'intégrité des archives DAR du module Domaine. Retourne le compte d'archives scellées vs no — Rôles: ''ADMIN'', ''DIRECTEUR_DOMAINE'' */
    public function verifierIntegriteDarDomaine(array $query = []): array
    {
        return $this->api->get("/domaine/dar/integrite", $query);
    }
    /** Vérifie le certificat CCFM d'une parcelle depuis le module DOMAINE. Obligatoire avant toute action t — Rôles: 'public' */
    public function verifierCcfmDomaine(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/domaine/verifier-ccfm/" . $parcelle_id", $query);
    }
    /** Vérification CCFM par QR CODE depuis le module DOMAINE. 4 formats QR supportés : URL, JSON, Pipe, NU — Rôles: 'public' */
    public function verifierCcfmQrDomaine(array $data = []): array
    {
        return $this->api->post("/domaine/verifier-ccfm-qr", $data);
    }
    /** Gate CCFM — Bloque si CCFM absent, non signé, contesté ou parcelle gelée. À appeler avant tout acte  — Rôles: 'ADMIN', 'DIRECTEUR_DOMAINE' */
    public function ccfmGateDomaine(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/domaine/ccfm-gate/" . $parcelle_id", $query);
    }
}
