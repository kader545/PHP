<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module JOURNAL_OFFICIEL
 * Préfixe : /jo · 17 endpoints
 */
class JournalOfficielService
{
    public function __construct(private ApiClient $api) {}

    /** Vue consolidée de l'éditeur JO : - File des RNAF scellés en attente de publication - Statistiques de — Rôles: 'public' */
    public function tableauDeBordJo(array $query = []): array
    {
        return $this->api->get("/jo/tableau-de-bord", $query);
    }
    /** Enregistre une parution au Journal Officiel. Trigger tg_enforce_rnaf_scelle_for_jo bloque automatiqu — Rôles: 'public' */
    public function creerParution(array $data = []): array
    {
        return $this->api->post("/jo/parutions", $data);
    }
    /** Liste les parutions avec filtres (type, numéro JO, année). — Rôles: 'public' */
    public function listerParutions(array $query = []): array
    {
        return $this->api->get("/jo/parutions", $query);
    }
    /** Détail d'une parution. — Rôles: 'public' */
    public function getParution(string $parution_id, array $query = []): array
    {
        return $this->api->get("/jo/parutions/" . $parution_id", $query);
    }
    /** Toutes les parutions d'un numéro de JO. — Rôles: 'public' */
    public function getNumeroJo(string $numero_jo, array $query = []): array
    {
        return $this->api->get("/jo/numeros/" . $numero_jo", $query);
    }
    /** Publie un RNAF scellé au Journal Officiel. Pipeline : 1. Vérifie que le RNAF est au statut SCELLÉ 2. — Rôles: 'public' */
    public function publierRnafAuJo(array $data = []): array
    {
        return $this->api->post("/jo/publier-rnaf", $data);
    }
    /** Publication groupée de plusieurs RNAF dans un même numéro de JO. Chaque RNAF est traité indépendamme — Rôles: 'public' */
    public function publierRnafBatch(array $data = []): array
    {
        return $this->api->post("/jo/publier-rnaf-batch", $data);
    }
    /** Recherche libre dans les parutions du JO. Accessible à tous les acteurs authentifiés. — Rôles: 'public' */
    public function rechercherParutions(array $query = []): array
    {
        return $this->api->get("/jo/recherche", $query);
    }
    /** Récupère la parution JO d'un RNAF publié. Accessible sans restriction — consultation publique. — Rôles: 'public' */
    public function getParutionRnaf(string $rnaf_workflow_id, array $query = []): array
    {
        return $this->api->get("/jo/rnaf-publie/" . $rnaf_workflow_id", $query);
    }
    /** Historique complet des versions d'un RNAF (rnaf_version_audit). Chaque version est un snapshot immua — Rôles: 'public' */
    public function historiqueVersionsRnaf(string $rnaf_id, array $query = []): array
    {
        return $this->api->get("/jo/historique-rnaf/" . $rnaf_id", $query);
    }
    /** Enregistre un snapshot versionné d'un RNAF dans rnaf_version_audit. Chaque version est immuable et S — Rôles: 'public' */
    public function enregistrerVersionRnaf(array $data = []): array
    {
        return $this->api->post("/jo/versions-rnaf", $data);
    }
    /** Statistiques des parutions par type de contenu. — Rôles: 'public' */
    public function statsParTypeContenu(array $query = []): array
    {
        return $this->api->get("/jo/stats/par-type", $query);
    }
    /** Détail des RNAF scellés en attente de publication au JO. Inclut le délai d'attente depuis le scellem — Rôles: 'public' */
    public function statsRnafEnAttentePublication(array $query = []): array
    {
        return $this->api->get("/jo/stats/rnaf-en-attente", $query);
    }
    /** Activité mensuelle des publications sur N mois. — Rôles: 'public' */
    public function statsActiviteMensuelle(array $query = []): array
    {
        return $this->api->get("/jo/stats/activite-mensuelle", $query);
    }
    /** Archives du module Journal_Officiel (sous-module DAR). Retourne les archives liées à ce module depui — Rôles: ''ADMIN'', ''EDITEUR_JO'' */
    public function listerArchivesDarJournalOfficiel(array $query = []): array
    {
        return $this->api->get("/jo/dar/archives", $query);
    }
    /** Archive un document du module Journal_Officiel vers l'ANNF national. Crée une entrée dans annf_archi — Rôles: ''ADMIN'', ''EDITEUR_JO'' */
    public function archiverVersAnnfJournalOfficiel(array $data = []): array
    {
        return $this->api->post("/jo/dar/archiver", $data);
    }
    /** Vérifie l'intégrité des archives DAR du module Journal_Officiel. Retourne le compte d'archives scell — Rôles: ''ADMIN'', ''EDITEUR_JO'' */
    public function verifierIntegriteDarJournalOfficiel(array $query = []): array
    {
        return $this->api->get("/jo/dar/integrite", $query);
    }
}
