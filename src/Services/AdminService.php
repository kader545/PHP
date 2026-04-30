<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module ADMIN
 * Préfixe : /admin · 44 endpoints
 */
class AdminService
{
    public function __construct(private ApiClient $api) {}

    /** Cree une institution (ministere, direction, commune...). — Rôles: 'public' */
    public function creerInstitution(array $data = []): array
    {
        return $this->api->post("/admin/institutions", $data);
    }
    /** Liste des institutions, filtrable par region. — Rôles: 'public' */
    public function listerInstitutions(array $query = []): array
    {
        return $this->api->get("/admin/institutions", $query);
    }
    /** Cree ou met a jour le profil institutionnel d un agent. — Rôles: 'public' */
    public function creerProfilAgent(array $data = []): array
    {
        return $this->api->post("/admin/agents/profil", $data);
    }
    /** Vue agents et leurs juridictions. — Rôles: 'public' */
    public function listerAgentsJuridictions(array $query = []): array
    {
        return $this->api->get("/admin/agents/juridictions", $query);
    }
    /** Evalue le Decision Engine pour une entite et une operation. — Rôles: 'public' */
    public function evaluerDecision(array $data = []): array
    {
        return $this->api->post("/admin/decision-engine/evaluer", $data);
    }
    /** Tableau de bord Decision Engine (7 derniers jours). — Rôles: 'public' */
    public function dashboardDecisionEngine(array $query = []): array
    {
        return $this->api->get("/admin/decision-engine/dashboard", $query);
    }
    /** Cree une nouvelle regle metier. Historise automatiquement. — Rôles: 'public' */
    public function creerRegleMetier(array $data = []): array
    {
        return $this->api->post("/admin/regles-metier", $data);
    }
    /** Liste les regles metier actives. — Rôles: 'public' */
    public function listerRegles(array $query = []): array
    {
        return $this->api->get("/admin/regles-metier", $query);
    }
    /** Consulte le journal d audit immuable. — Rôles: 'public' */
    public function journalAudit(array $query = []): array
    {
        return $this->api->get("/admin/audit/journal", $query);
    }
    /** Verifie l integrite du hash chaining de l audit immuable. — Rôles: 'public' */
    public function verifierIntegriteAudit(array $query = []): array
    {
        return $this->api->get("/admin/audit/integrite", $query);
    }
    /** Liste tous les verrous d entites actifs. — Rôles: 'public' */
    public function listerVerrous(array $query = []): array
    {
        return $this->api->get("/admin/locks", $query);
    }
    /** Force la libération d'un verrou actif (ADMIN uniquement). Retourne 404 si aucun verrou actif n'est t — Rôles: 'public' */
    public function libererVerrouAdmin(string $entite_type, string $entite_id): array
    {
        return $this->api->delete("/admin/locks/" . $entite_type . "/" . $entite_id");
    }
    /** Cree une delegation administrative temporaire. — Rôles: 'public' */
    public function creerDelegation(array $data = []): array
    {
        return $this->api->post("/admin/delegations", $data);
    }
    /** Liste toutes les delegations actives. — Rôles: 'public' */
    public function listerDelegationsActives(array $query = []): array
    {
        return $this->api->get("/admin/delegations/actives", $query);
    }
    /** Active une delegation en attente (validation hierarchique). — Rôles: 'public' */
    public function activerDelegation(string $delegation_id, array $data = []): array
    {
        return $this->api->patch("/admin/delegations/" . $delegation_id . "/activer", $data);
    }
    /** Etat du pipeline de validation multi-niveaux d une entite. — Rôles: 'public' */
    public function pipelineValidation(string $entite_type, string $entite_id, array $query = []): array
    {
        return $this->api->get("/admin/validations/pipeline/" . $entite_type . "/" . $entite_id", $query);
    }
    /** Valide le niveau courant du pipeline (selon le niveau_autorite de l agent). — Rôles: 'public' */
    public function validerNiveau(string $pipeline_id, array $data = []): array
    {
        return $this->api->post("/admin/validations/" . $pipeline_id . "/valider", $data);
    }
    /** Journal des sauvegardes DRP. — Rôles: 'public' */
    public function listerBackups(array $query = []): array
    {
        return $this->api->get("/admin/drp/backups", $query);
    }
    /** Statut de la replication (replicas DRP). — Rôles: 'public' */
    public function statutReplication(array $query = []): array
    {
        return $this->api->get("/admin/drp/replication", $query);
    }
    /** Liste les integrations externes configurees. — Rôles: 'public' */
    public function listerIntegrations(array $query = []): array
    {
        return $this->api->get("/admin/integrations", $query);
    }
    /** Historique des appels webhook d une integration. — Rôles: 'public' */
    public function webhooksIntegration(string $integration_id, array $query = []): array
    {
        return $this->api->get("/admin/integrations/" . $integration_id . "/webhooks", $query);
    }
    /** Bilan sante de tous les composants architecturaux. — Rôles: 'public' */
    public function santeArchitecture(array $query = []): array
    {
        return $this->api->get("/admin/sante", $query);
    }
    /** Valide une règle SQL en 4 couches successives. ``` POST /admin/regles-metier/valider │ C1 ── Validat — Rôles: 'public' */
    public function validerRegleSql(array $data = []): array
    {
        return $this->api->post("/admin/regles-metier/valider", $data);
    }
    /** Valide un lot de règles SQL (max 50) en une passe. — Rôles: 'public' */
    public function validerLot(array $data = []): array
    {
        return $this->api->post("/admin/regles-metier/valider-lot", $data);
    }
    /** Active une règle validée (sandbox_valide=TRUE requis par le trigger). — Rôles: 'public' */
    public function activerRegle(string $regle_id, array $data = []): array
    {
        return $this->api->patch("/admin/regles-metier/" . $regle_id . "/activer", $data);
    }
    /** Désactive une règle sans la supprimer (logique no-DELETE FONCIER+). — Rôles: 'public' */
    public function desactiverRegle(string $regle_id, array $data = []): array
    {
        return $this->api->patch("/admin/regles-metier/" . $regle_id . "/desactiver", $data);
    }
    /** Rapport complet de santé du système de validation SQL. — Rôles: 'public' */
    public function rapportSandbox(array $query = []): array
    {
        return $this->api->get("/admin/sandbox/rapport", $query);
    }
    /** Statistiques 30 jours du sandbox. — Rôles: 'public' */
    public function statsSandbox(array $query = []): array
    {
        return $this->api->get("/admin/sandbox/stats", $query);
    }
    /** Règles en attente de validation sandbox. — Rôles: 'public' */
    public function reglesAttente(array $query = []): array
    {
        return $this->api->get("/admin/sandbox/attente", $query);
    }
    /** Historique des tentatives de validation d'une règle. — Rôles: 'public' */
    public function historiqueValidation(string $regle_id, array $query = []): array
    {
        return $this->api->get("/admin/regles-metier/" . $regle_id . "/historique-validation", $query);
    }
    /** Valide une règle SQL via le moteur logique C5 uniquement (sans repasser par C1-C4). Analyse par rapp — Rôles: 'public' */
    public function validerLogique(array $data = []): array
    {
        return $this->api->post("/admin/regles-metier/valider-logique", $data);
    }
    /** Crée une règle métier après validation complète C1→C5. — Rôles: 'public' */
    public function creerRegleMetierV2(array $data = []): array
    {
        return $this->api->post("/admin/regles-metier", $data);
    }
    /** Rapport de santé du moteur logique (24h + 30j). — Rôles: 'public' */
    public function rapportLogique(array $query = []): array
    {
        return $this->api->get("/admin/logic/rapport", $query);
    }
    /** Liste des règles avec conflits logiques détectés. — Rôles: 'public' */
    public function reglesAvecConflits(array $query = []): array
    {
        return $this->api->get("/admin/logic/conflits", $query);
    }
    /** Liste et configuration des heuristiques du moteur logique. — Rôles: 'public' */
    public function listerHeuristiques(array $query = []): array
    {
        return $this->api->get("/admin/logic/heuristiques", $query);
    }
    /** Taux de conflit par domaine (défaut : 30 derniers jours). — Rôles: 'public' */
    public function tauxConflitDomaine(array $query = []): array
    {
        return $this->api->get("/admin/logic/taux-conflit", $query);
    }
    /** Simule complètement une opération foncière sans modifier les données réelles. Le moteur exécute 6 co — Rôles: 'public' */
    public function lancerSimulation(array $data = []): array
    {
        return $this->api->post("/admin/simulation/lancer", $data);
    }
    /** Simule plusieurs scénarios alternatifs sur un même dossier (max 5). Utile pour comparer différentes  — Rôles: 'public' */
    public function simulationBatch(array $data = []): array
    {
        return $this->api->post("/admin/simulation/batch", $data);
    }
    /** Récupère le rapport complet d'une simulation par son ID. — Rôles: 'public' */
    public function getSimulation(string $simulation_id, array $query = []): array
    {
        return $this->api->get("/admin/simulation/" . $simulation_id", $query);
    }
    /** Historique des simulations (filtrables par type et statut). — Rôles: 'public' */
    public function historiqueSimulations(array $query = []): array
    {
        return $this->api->get("/admin/simulation/historique", $query);
    }
    /** Tableau de bord complet du moteur de simulation. — Rôles: 'public' */
    public function rapportSimulation(array $query = []): array
    {
        return $this->api->get("/admin/simulation/rapport", $query);
    }
    /** Statistiques de simulation par type d'opération. — Rôles: 'public' */
    public function statsSimulation(array $query = []): array
    {
        return $this->api->get("/admin/simulation/stats", $query);
    }
    /** Liste des types d'opérations foncières disponibles pour simulation. — Rôles: 'public' */
    public function listerOperations(array $query = []): array
    {
        return $this->api->get("/admin/simulation/operations", $query);
    }
    /** Met à jour un paramètre de configuration du moteur de simulation. — Rôles: 'public' */
    public function updateSimulationConfig(string $cle, array $data = []): array
    {
        return $this->api->patch("/admin/simulation/config/" . $cle", $data);
    }
}
