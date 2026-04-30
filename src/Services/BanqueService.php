<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module BANQUE
 * Préfixe : /banque · 22 endpoints
 */
class BanqueService
{
    public function __construct(private ApiClient $api) {}

    /** Vue consolidée du module Banque. — Rôles: 'public' */
    public function tableauDeBordBanque(array $query = []): array
    {
        return $this->api->get("/banque/tableau-de-bord", $query);
    }
    /** Registre BCEAO des banques agréées au Niger. Source d'autorité pour le trigger tg_verifier_banque_ag — Rôles: 'public' */
    public function listerBanquesAgreees(array $query = []): array
    {
        return $this->api->get("/banque/registre-bceao", $query);
    }
    /** Détail d'une banque agréée avec son encours hypothécaire. — Rôles: 'public' */
    public function getBanqueAgreee(string $banque_id, array $query = []): array
    {
        return $this->api->get("/banque/registre-bceao/" . $banque_id", $query);
    }
    /** Vérifie si une parcelle est éligible à une hypothèque. Contrôles effectués : 1. Gate transactionnell — Rôles: 'public' */
    public function verifierEligibiliteBancaire(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/banque/verif-parcelle/" . $parcelle_id", $query);
    }
    /** Ouvre un dossier d'hypothèque (étape 1 WF8). Trigger tg_wl7_gate_hypotheque bloque automatiquement s — Rôles: 'public' */
    public function ouvrirDossierHypotheque(array $data = []): array
    {
        return $this->api->post("/banque/dossiers-hypotheque", $data);
    }
    /** Liste les dossiers d'hypothèque avec filtres. — Rôles: 'public' */
    public function listerDossiers(array $query = []): array
    {
        return $this->api->get("/banque/dossiers-hypotheque", $query);
    }
    /** Détail d'un dossier avec son mortgage_registry et ses autorisations. — Rôles: 'public' */
    public function getDossierHypotheque(string $dos_id, array $query = []): array
    {
        return $this->api->get("/banque/dossiers-hypotheque/" . $dos_id", $query);
    }
    /** Avance le statut d'un dossier d'hypothèque (WF8). — Rôles: 'public' */
    public function avancerDossier(string $dos_id, array $data = []): array
    {
        return $this->api->patch("/banque/dossiers-hypotheque/" . $dos_id . "/statut", $data);
    }
    /** WF8 étape 4 — Inscrit officiellement l'hypothèque. Pipeline : 1. Gate transactionnelle 2. Inscriptio — Rôles: 'public' */
    public function inscrireHypotheque(array $data = []): array
    {
        return $this->api->post("/banque/hypotheques", $data);
    }
    /** Toutes les hypothèques d'une parcelle (actives et levées). — Rôles: 'public' */
    public function listerHypothequesParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/banque/hypotheques/parcelle/" . $parcelle_id", $query);
    }
    /** Liste toutes les hypothèques avec filtres. — Rôles: 'public' */
    public function listerToutesHypotheques(array $query = []): array
    {
        return $this->api->get("/banque/hypotheques", $query);
    }
    /** Émet une autorisation bancaire pour une opération sur parcelle hypothéquée. Permet à un notaire d'ef — Rôles: 'public' */
    public function emettreAutorisationBancaire(array $data = []): array
    {
        return $this->api->post("/banque/autorisations", $data);
    }
    /** Refuse ou révoque une autorisation bancaire. — Rôles: 'public' */
    public function refuserAutorisation(string $aut_id, array $data = []): array
    {
        return $this->api->patch("/banque/autorisations/" . $aut_id . "/refuser", $data);
    }
    /** Prononce la mainlevée officielle d'une hypothèque. Crée un enregistrement dans levee_hypotheque (SHA — Rôles: 'public' */
    public function prononcerMainlevee(string $mortgage_id, array $data = []): array
    {
        return $this->api->post("/banque/hypotheques/" . $mortgage_id . "/mainlevee", $data);
    }
    /** Historique des mainlevées enregistrées. — Rôles: 'public' */
    public function listerMainlevees(array $query = []): array
    {
        return $this->api->get("/banque/mainlevees", $query);
    }
    /** Statistiques du module Banque. — Rôles: 'public' */
    public function statsModuleBanque(array $query = []): array
    {
        return $this->api->get("/banque/stats", $query);
    }
    /** Archives du module Banque (sous-module DAR). Retourne les archives liées à ce module depuis annf_arc — Rôles: ''ADMIN'', ''BANQ_DIRECTEUR'' */
    public function listerArchivesDarBanque(array $query = []): array
    {
        return $this->api->get("/banque/dar/archives", $query);
    }
    /** Archive un document du module Banque vers l'ANNF national. Crée une entrée dans annf_archive_links a — Rôles: ''ADMIN'', ''BANQ_DIRECTEUR'' */
    public function archiverVersAnnfBanque(array $data = []): array
    {
        return $this->api->post("/banque/dar/archiver", $data);
    }
    /** Vérifie l'intégrité des archives DAR du module Banque. Retourne le compte d'archives scellées vs non — Rôles: ''ADMIN'', ''BANQ_DIRECTEUR'' */
    public function verifierIntegriteDarBanque(array $query = []): array
    {
        return $this->api->get("/banque/dar/integrite", $query);
    }
    /** Vérifie le certificat CCFM d'une parcelle depuis le module BANQUE. Obligatoire avant toute action tr — Rôles: 'public' */
    public function verifierCcfmBanque(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/banque/verifier-ccfm/" . $parcelle_id", $query);
    }
    /** Vérification CCFM par QR CODE depuis le module BANQUE. 4 formats QR supportés : URL, JSON, Pipe, NUS — Rôles: 'public' */
    public function verifierCcfmQrBanque(array $data = []): array
    {
        return $this->api->post("/banque/verifier-ccfm-qr", $data);
    }
    /** Gate CCFM — Bloque si CCFM absent, non signé, contesté ou parcelle gelée. À appeler avant tout acte  — Rôles: 'ADMIN', 'BANQ_DIRECTEUR' */
    public function ccfmGateBanque(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/banque/ccfm-gate/" . $parcelle_id", $query);
    }
}
