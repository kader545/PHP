<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module JUSTICE
 * Préfixe : /justice · 26 endpoints
 */
class JusticeService
{
    public function __construct(private ApiClient $api) {}

    /** Vue consolidée du module Justice. — Rôles: 'public' */
    public function tableauDeBordJustice(array $query = []): array
    {
        return $this->api->get("/justice/tableau-de-bord", $query);
    }
    /** Liste les greffes judiciaires (9 TGI + Cour d'appel de Niamey). — Rôles: 'public' */
    public function listerGreffes(array $query = []): array
    {
        return $this->api->get("/justice/greffes", $query);
    }
    /** Détail d'un greffe avec ses huissiers rattachés et statistiques. — Rôles: 'public' */
    public function getGreffe(string $greffe_id, array $query = []): array
    {
        return $this->api->get("/justice/greffes/" . $greffe_id", $query);
    }
    /** Liste des huissiers de justice agréés. — Rôles: 'public' */
    public function listerHuissiers(array $query = []): array
    {
        return $this->api->get("/justice/huissiers", $query);
    }
    /** Enregistre un huissier titulaire de charge (migration 020). — Rôles: 'public' */
    public function enregistrerHuissier(array $data = []): array
    {
        return $this->api->post("/justice/huissiers", $data);
    }
    /** WF25 étape 1 — Ouvre un litige foncier. Actions automatiques : - Gel de la parcelle (is_gele=true) - — Rôles: 'public' */
    public function ouvrirLitige(array $data = []): array
    {
        return $this->api->post("/justice/litiges", $data);
    }
    /** Liste les litiges filtrés par juridiction de l acteur. — Rôles: 'public' */
    public function listerLitiges(array $query = []): array
    {
        return $this->api->get("/justice/litiges", $query);
    }
    /** Détail d'un litige avec son historique de gel. — Rôles: 'public' */
    public function getLitige(string $litige_id, array $query = []): array
    {
        return $this->api->get("/justice/litiges/" . $litige_id", $query);
    }
    /** Tous les litiges d'une parcelle (ouverts + clôturés). — Rôles: 'public' */
    public function listerLitigesParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/justice/litiges/parcelle/" . $parcelle_id", $query);
    }
    /** WF26 — Résout un litige et déclenche le dégel automatique. Le trigger tg_conflit_degel_automatique ( — Rôles: 'public' */
    public function resoudreLitige(string $litige_id, array $data = []): array
    {
        return $this->api->post("/justice/litiges/" . $litige_id . "/resoudre", $data);
    }
    /** Gèle judiciaire d'une parcelle — tracé dans parcel_freeze_events. — Rôles: 'public' */
    public function gelerParcelleJudiciaire(string $parcelle_id, array $data = []): array
    {
        return $this->api->post("/justice/gel/" . $parcelle_id", $data);
    }
    /** Dégèle judiciaire d'une parcelle — tracé dans parcel_freeze_events. — Rôles: 'public' */
    public function degelerParcelle(string $parcelle_id, array $data = []): array
    {
        return $this->api->post("/justice/degeler/" . $parcelle_id", $data);
    }
    /** Historique complet des gels/dégels d'une parcelle. — Rôles: 'public' */
    public function historiqueGelParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/justice/gel/historique/" . $parcelle_id", $query);
    }
    /** Prononce une annulation judiciaire d'un objet foncier. Pipeline via executer_annulation_complete() : — Rôles: 'public' */
    public function prononcerAnnulationJudiciaire(array $data = []): array
    {
        return $this->api->post("/justice/annulations", $data);
    }
    /** Détail d'une annulation judiciaire avec historique complet. — Rôles: 'public' */
    public function getAnnulation(string $decision_id, array $query = []): array
    {
        return $this->api->get("/justice/annulations/" . $decision_id", $query);
    }
    /** Enregistre une décision judiciaire impactant un RNAF. Si retablit_rnaf=true → RNAF repasse à PUBLIE  — Rôles: 'public' */
    public function creerDecisionRnaf(array $data = []): array
    {
        return $this->api->post("/justice/decisions-rnaf", $data);
    }
    /** Liste les décisions judiciaires sur les RNAF. — Rôles: 'public' */
    public function listerDecisionsRnaf(array $query = []): array
    {
        return $this->api->get("/justice/decisions-rnaf", $query);
    }
    /** Enregistre la signature PKI d'un jugement dans signature_judiciaire. — Rôles: 'public' */
    public function signerJugement(array $data = []): array
    {
        return $this->api->post("/justice/signatures", $data);
    }
    /** Vérifie l'authenticité d'un jugement signé. — Rôles: 'public' */
    public function getSignatureJugement(string $decision_id, array $query = []): array
    {
        return $this->api->get("/justice/signatures/" . $decision_id", $query);
    }
    /** Statistiques du module Justice. — Rôles: 'public' */
    public function statsModuleJustice(array $query = []): array
    {
        return $this->api->get("/justice/stats", $query);
    }
    /** Archives du module Justice (sous-module DAR). Retourne les archives liées à ce module depuis annf_ar — Rôles: ''ADMIN'', ''JUGE_FONCIER'' */
    public function listerArchivesDarJustice(array $query = []): array
    {
        return $this->api->get("/justice/dar/archives", $query);
    }
    /** Archive un document du module Justice vers l'ANNF national. Crée une entrée dans annf_archive_links  — Rôles: ''ADMIN'', ''JUGE_FONCIER'' */
    public function archiverVersAnnfJustice(array $data = []): array
    {
        return $this->api->post("/justice/dar/archiver", $data);
    }
    /** Vérifie l'intégrité des archives DAR du module Justice. Retourne le compte d'archives scellées vs no — Rôles: ''ADMIN'', ''JUGE_FONCIER'' */
    public function verifierIntegriteDarJustice(array $query = []): array
    {
        return $this->api->get("/justice/dar/integrite", $query);
    }
    /** Vérifie le certificat CCFM d'une parcelle depuis le module JUSTICE. Obligatoire avant toute action t — Rôles: 'public' */
    public function verifierCcfmJustice(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/justice/verifier-ccfm/" . $parcelle_id", $query);
    }
    /** Vérification CCFM par QR CODE depuis le module JUSTICE. 4 formats QR supportés : URL, JSON, Pipe, NU — Rôles: 'public' */
    public function verifierCcfmQrJustice(array $data = []): array
    {
        return $this->api->post("/justice/verifier-ccfm-qr", $data);
    }
    /** Gate CCFM — Bloque si CCFM absent, non signé, contesté ou parcelle gelée. À appeler avant tout acte  — Rôles: 'ADMIN', 'JUGE_FONCIER' */
    public function ccfmGateJustice(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/justice/ccfm-gate/" . $parcelle_id", $query);
    }
}
