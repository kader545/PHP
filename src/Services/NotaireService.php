<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module NOTAIRE
 * Préfixe : /notaire · 45 endpoints
 */
class NotaireService
{
    public function __construct(private ApiClient $api) {}

    /** Vue consolidée du notaire : mutations, successions, actes récents. — Rôles: 'public' */
    public function tableauDeBordNotaire(array $query = []): array
    {
        return $this->api->get("/notaire/tableau-de-bord", $query);
    }
    /** Registre des notaires agréés au Niger. — Rôles: 'public' */
    public function listerNotairesAgrees(array $query = []): array
    {
        return $this->api->get("/notaire/registre", $query);
    }
    /** Détail d'un notaire agréé avec son étude et ses statistiques. — Rôles: 'public' */
    public function getNotaire(string $notaire_id, array $query = []): array
    {
        return $this->api->get("/notaire/registre/" . $notaire_id", $query);
    }
    /** Enregistre une étude notariale agréée (migration 020). — Rôles: 'public' */
    public function creerEtudeNotariale(array $data = []): array
    {
        return $this->api->post("/notaire/etudes", $data);
    }
    /** Liste des études notariales agréées. — Rôles: 'public' */
    public function listerEtudes(array $query = []): array
    {
        return $this->api->get("/notaire/etudes", $query);
    }
    /** Vérifie qu'une parcelle est éligible à un acte notarial. Contrôles : statut parcelle, gel judiciaire — Rôles: 'public' */
    public function verifierGateTransactionnelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/notaire/gate/" . $parcelle_id", $query);
    }
    /** WF17/WF18 — Rédige et enregistre un acte notarié. Pipeline complet : 1. Vérifie l'agrément du notair — Rôles: 'public' */
    public function creerActeNotarie(array $data = []): array
    {
        return $this->api->post("/notaire/actes", $data);
    }
    /** Historique de tous les transferts notariés d'une parcelle. — Rôles: 'public' */
    public function historiqueActesParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/notaire/actes/parcelle/" . $parcelle_id", $query);
    }
    /** Ouvre un dossier de mutation (WF17). Trigger tg_wl5_bloquer_mutation_si_charges bloque si charges ac — Rôles: 'public' */
    public function ouvrirMutationDossier(array $data = []): array
    {
        return $this->api->post("/notaire/mutations", $data);
    }
    /** Liste les dossiers de mutation avec filtres. — Rôles: 'public' */
    public function listerMutations(array $query = []): array
    {
        return $this->api->get("/notaire/mutations", $query);
    }
    /** Avance le statut d'un dossier de mutation (WF17). — Rôles: 'public' */
    public function avancerMutation(string $dos_id, array $data = []): array
    {
        return $this->api->patch("/notaire/mutations/" . $dos_id . "/statut", $data);
    }
    /** Ouvre une succession foncière (étape 1 WF19). Déclenche tg_succession_bloc_si_indivision sur les par — Rôles: 'public' */
    public function ouvrirSuccession(array $data = []): array
    {
        return $this->api->post("/notaire/successions", $data);
    }
    /** Liste les successions foncières. — Rôles: 'public' */
    public function listerSuccessions(array $query = []): array
    {
        return $this->api->get("/notaire/successions", $query);
    }
    /** Détail d'une succession avec héritiers et parcelles. — Rôles: 'public' */
    public function getSuccession(string $succ_id, array $query = []): array
    {
        return $this->api->get("/notaire/successions/" . $succ_id", $query);
    }
    /** Ajoute un héritier à une succession. Trigger tg_succession_somme_parts vérifie que la somme = 100%. — Rôles: 'public' */
    public function ajouterHeritier(string $succ_id, array $data = []): array
    {
        return $this->api->post("/notaire/successions/" . $succ_id . "/heritiers", $data);
    }
    /** Avance le statut d'une succession (WF19). — Rôles: 'public' */
    public function avancerSuccession(string $succ_id, array $data = []): array
    {
        return $this->api->patch("/notaire/successions/" . $succ_id . "/statut", $data);
    }
    /** Liste les indivisions non résolues (à traiter en priorité). — Rôles: 'public' */
    public function listerIndivisionsActives(array $query = []): array
    {
        return $this->api->get("/notaire/indivisions", $query);
    }
    /** Marque une indivision comme résolue — lève le gel des parcelles. — Rôles: 'public' */
    public function resoudreIndivision(string $indivision_id, array $data = []): array
    {
        return $this->api->patch("/notaire/indivisions/" . $indivision_id . "/resoudre", $data);
    }
    /** Statistiques du module Notaire. — Rôles: 'public' */
    public function statsModuleNotaire(array $query = []): array
    {
        return $this->api->get("/notaire/stats", $query);
    }
    /** Crée un bordereau d'envoi inter-services (BOR-YYYY-NNNNNNN). Trace toutes les transmissions de dossi — Rôles: 'public' */
    public function creerBordereauEnvoi(array $data = []): array
    {
        return $this->api->post("/notaire/communication/bordereaux", $data);
    }
    /** Liste les bordereaux d'envoi (envoyés et reçus). — Rôles: 'public' */
    public function listerBordereaux(array $query = []): array
    {
        return $this->api->get("/notaire/communication/bordereaux", $query);
    }
    /** Accuse réception d'un bordereau d'envoi. — Rôles: 'public' */
    public function accuserReceptionBordereau(string $num, array $data = []): array
    {
        return $this->api->patch("/notaire/communication/bordereaux/" . $num . "/accuser-reception", $data);
    }
    /** Escalades workflow en attente pour le module Notaire. Les escalades non traitées signalent des dossi — Rôles: 'public' */
    public function listerEscaladesNotaire(array $query = []): array
    {
        return $this->api->get("/notaire/communication/escalades", $query);
    }
    /** Marque une escalade workflow comme traitée. — Rôles: 'public' */
    public function traiterEscalade(string $escalade_id, array $data = []): array
    {
        return $this->api->patch("/notaire/communication/escalades/" . $escalade_id . "/traiter", $data);
    }
    /** Templates Jinja2 des actes notariaux (document_template). — Rôles: 'public' */
    public function listerTemplatesNotaire(array $query = []): array
    {
        return $this->api->get("/notaire/communication/templates", $query);
    }
    /** Retourne le template actif d'un type d'acte notarial. Utilise la fonction get_template_applicable(co — Rôles: 'public' */
    public function getTemplateNotaire(string $code_template, array $query = []): array
    {
        return $this->api->get("/notaire/communication/templates/" . $code_template", $query);
    }
    /** Répertoire mensuel des actes notariaux (v_repertoire_mensuel_notaire). SHA-256 chaîné pour intégrité — Rôles: 'public' */
    public function getRepertoireMensuel(array $query = []): array
    {
        return $this->api->get("/notaire/archives/repertoire", $query);
    }
    /** Vérifie l'intégrité de la chaîne SHA-256 des actes notariaux via la vue v_integrite_hash (migration  — Rôles: 'ADMIN', 'AUDITEUR' */
    public function verifierIntegriteChaine(array $query = []): array
    {
        return $this->api->get("/notaire/archives/integrite", $query);
    }
    /** Archive un acte notarial dans l'ANNF (annf_archive_links). Génère un IDA (Identifiant d'Archive) ANN — Rôles: 'public' */
    public function archiverActeAnnf(array $data = []): array
    {
        return $this->api->post("/notaire/archives/archiver-acte", $data);
    }
    /** Scelle définitivement une archive notariale (WORM irréversible). — Rôles: 'ADMIN', 'ARCHIVISTE_ANNF' */
    public function scellerArchiveNotariale(string $ida, array $data = []): array
    {
        return $this->api->post("/notaire/archives/" . $ida . "/sceller", $data);
    }
    /** Consulte l'archive ANNF d'un acte notarial. — Rôles: 'public' */
    public function getArchiveActe(string $acte_id, array $query = []): array
    {
        return $this->api->get("/notaire/archives/acte/" . $acte_id", $query);
    }
    /** Crée un fil de discussion (intra ou inter-chambres). Accès restreint à la chambre si chambre_notaria — Rôles: 'public' */
    public function creerFilDiscussion(array $data = []): array
    {
        return $this->api->post("/notaire/messagerie/fils", $data);
    }
    /** Fils de discussion accessibles au notaire connecté. Filtrés par sa chambre notariale automatiquement — Rôles: 'public' */
    public function listerMesFils(array $query = []): array
    {
        return $this->api->get("/notaire/messagerie/fils", $query);
    }
    /** Ajoute un notaire comme participant à un fil. — Rôles: 'public' */
    public function ajouterParticipant(string $fil_id, array $data = []): array
    {
        return $this->api->post("/notaire/messagerie/fils/" . $fil_id . "/participants", $data);
    }
    /** Envoie un message dans un fil ou en direct. Triggers automatiques : - fn_verifier_notaire_agree_mess — Rôles: 'public' */
    public function envoyerMessage(array $data = []): array
    {
        return $this->api->post("/notaire/messagerie/messages", $data);
    }
    /** Message direct entre deux notaires (sans fil de discussion). Crée automatiquement un fil privé si pr — Rôles: 'public' */
    public function envoyerMessageDirect(array $data = []): array
    {
        return $this->api->post("/notaire/messagerie/messages-directs", $data);
    }
    /** Liste les messages d'un fil, du plus récent au plus ancien. — Rôles: 'public' */
    public function listerMessagesFil(string $fil_id, array $query = []): array
    {
        return $this->api->get("/notaire/messagerie/fils/" . $fil_id . "/messages", $query);
    }
    /** Archive un message (pas de DELETE physique — règle FONCIER+). — Rôles: 'public' */
    public function archiverMessage(string $msg_id): array
    {
        return $this->api->delete("/notaire/messagerie/messages/" . $msg_id");
    }
    /** Boîte de réception du notaire connecté : messages directs + messages de fils auxquels il participe. — Rôles: 'public' */
    public function boiteReception(array $query = []): array
    {
        return $this->api->get("/notaire/messagerie/boite-reception", $query);
    }
    /** Archives du module Notaire (sous-module DAR). Retourne les archives liées à ce module depuis annf_ar — Rôles: ''ADMIN'', ''NOTAIRE'' */
    public function listerArchivesDarNotaire(array $query = []): array
    {
        return $this->api->get("/notaire/dar/archives", $query);
    }
    /** Archive un document du module Notaire vers l'ANNF national. Crée une entrée dans annf_archive_links  — Rôles: ''ADMIN'', ''NOTAIRE'' */
    public function archiverVersAnnfNotaire(array $data = []): array
    {
        return $this->api->post("/notaire/dar/archiver", $data);
    }
    /** Vérifie l'intégrité des archives DAR du module Notaire. Retourne le compte d'archives scellées vs no — Rôles: ''ADMIN'', ''NOTAIRE'' */
    public function verifierIntegriteDarNotaire(array $query = []): array
    {
        return $this->api->get("/notaire/dar/integrite", $query);
    }
    /** Vérifie le certificat CCFM d'une parcelle depuis le module NOTAIRE. Obligatoire avant toute action t — Rôles: 'public' */
    public function verifierCcfmNotaire(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/notaire/verifier-ccfm/" . $parcelle_id", $query);
    }
    /** Vérification CCFM par QR CODE depuis le module NOTAIRE. 4 formats QR supportés : URL, JSON, Pipe, NU — Rôles: 'public' */
    public function verifierCcfmQrNotaire(array $data = []): array
    {
        return $this->api->post("/notaire/verifier-ccfm-qr", $data);
    }
    /** Gate CCFM — Bloque si CCFM absent, non signé, contesté ou parcelle gelée. À appeler avant tout acte  — Rôles: 'ADMIN', 'NOTAIRE' */
    public function ccfmGateNotaire(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/notaire/ccfm-gate/" . $parcelle_id", $query);
    }
}
