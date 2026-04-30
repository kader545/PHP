<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module ESPACE_TRAVAIL
 * Préfixe : /espace · 16 endpoints
 */
class EspaceTravailService
{
    public function __construct(private ApiClient $api) {}

    /** Enregistre un constat terrain par le topographe. — Rôles: 'ADMIN', 'TOPOGRAPHE' */
    public function enregistrerConstatTerrain(array $data = []): array
    {
        return $this->api->post("/espace/topographe/constat", $data);
    }
    /** Tableau de bord HUISSIER : litiges actifs, significations à effectuer. — Rôles: 'ADMIN', 'HUISSIER' */
    public function espaceHuissier(array $query = []): array
    {
        return $this->api->get("/espace/huissier", $query);
    }
    /** Consultation des litiges d'une parcelle par l'huissier. — Rôles: 'ADMIN', 'HUISSIER' */
    public function litigesParcelleHuissier(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/espace/huissier/litiges/" . $parcelle_id", $query);
    }
    /** Espace de travail commune : dépôts du jour, historique. — Rôles: 'ADMIN', 'ADMIN_COMMUNE' */
    public function espaceAgentCommune(array $query = []): array
    {
        return $this->api->get("/espace/commune", $query);
    }
    /** Met à jour le statut de suivi d'une demande déposée en commune. — Rôles: 'ADMIN', 'ADMIN_COMMUNE' */
    public function mettreAJourSuivi(string $numero_recepisse, array $data = []): array
    {
        return $this->api->patch("/espace/commune/suivi/" . $numero_recepisse", $data);
    }
    /** Espace de travail secrétariat cadastre : courriers et rapports. — Rôles: 'ADMIN', 'SECRETARIAT_CADASTRE' */
    public function espaceSecretariatCadastre(array $query = []): array
    {
        return $this->api->get("/espace/secretariat-cadastre", $query);
    }
    /** Enregistre un courrier entrant ou sortant au cadastre. — Rôles: 'ADMIN', 'SECRETARIAT_CADASTRE' */
    public function enregistrerCourrierCadastre(array $data = []): array
    {
        return $this->api->post("/espace/secretariat-cadastre/courrier", $data);
    }
    /** Guichetière CCFM : demandes reçues en attente de traitement. — Rôles: 'ADMIN', 'GUICHETIER_CCFM' */
    public function workspaceCcfmGuichetiere(array $query = []): array
    {
        return $this->api->get("/espace/ccfm/guichetiere", $query);
    }
    /** Secrétaire CCFM : tickets émis — ordres de mission à préparer. — Rôles: 'ADMIN', 'SECRETAIRE_CCFM' */
    public function workspaceCcfmSecretaire(array $query = []): array
    {
        return $this->api->get("/espace/ccfm/secretaire", $query);
    }
    /** Directeur CCFM : rapports d appréciation en attente de signature. — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function workspaceCcfmDirecteur(array $query = []): array
    {
        return $this->api->get("/espace/ccfm/directeur", $query);
    }
    /** Archiviste CCFM : certificats signés à archiver. — Rôles: 'ADMIN', 'ARCHIVISTE_ANNF' */
    public function workspaceCcfmArchiviste(array $query = []): array
    {
        return $this->api->get("/espace/ccfm/archiviste", $query);
    }
    /** Banque : dossiers hypothèque en cours + mainlevées en attente. — Rôles: 'ADMIN', 'BANQ_DIRECTEUR' */
    public function workspaceBanque(array $query = []): array
    {
        return $this->api->get("/espace/banque", $query);
    }
    /** Justice : litiges actifs + parcelles gelées. — Rôles: 'ADMIN', 'JUGE_FONCIER' */
    public function workspaceJustice(array $query = []): array
    {
        return $this->api->get("/espace/justice", $query);
    }
    /** Domaine : expropriations + régularisations en cours. — Rôles: 'ADMIN', 'AGENT_DOMAINE' */
    public function workspaceDomaine(array $query = []): array
    {
        return $this->api->get("/espace/domaine", $query);
    }
    /** Notaire : mutations en cours + successions ouvertes. — Rôles: 'ADMIN', 'NOTAIRE' */
    public function workspaceNotaire(array $query = []): array
    {
        return $this->api->get("/espace/notaire", $query);
    }
    /** ANNF : archives en attente de scellement + anomalies signalées. — Rôles: 'ADMIN', 'ARCHIVISTE_ANNF' */
    public function workspaceAnnf(array $query = []): array
    {
        return $this->api->get("/espace/annf", $query);
    }

    /**
     * Tableau de bord espace travail
     * GET /v1/espace/tableau-de-bord
     */
    public function tableauDeBord(array $query = []): array
    {
        return $this->api->get("/v1/espace/tableau-de-bord", $query);
    }
}
