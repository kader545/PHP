<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module CADASTRE_PARCELLAIRE
 * Préfixe : /cadastre/parcelles · 10 endpoints
 */
class CadastreParcellaireService
{
    public function __construct(private ApiClient $api) {}

    /** Liste les parcelles avec filtres. Exclut les ANNULEES par défaut. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function listerParcelles(array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/", $query);
    }
    /** Récupère une parcelle par UUID ou NICAD. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function getParcelle(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/" . $parcelle_id", $query);
    }
    /** Crée une nouvelle parcelle avec statut EN_ATTENTE_VALIDATION. NICAD généré automatiquement. Version  — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function creerParcelle(array $data = []): array
    {
        return $this->api->post("/cadastre/parcelles/", $data);
    }
    /** Subdivise une parcelle en 2 filles (a et b). Règles : 1 niveau max, 2 filles max, parent → SUBDIVISE — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function subdiviserParcelle(string $parcelle_id, array $data = []): array
    {
        return $this->api->post("/cadastre/parcelles/" . $parcelle_id . "/subdiviser", $data);
    }
    /** Annule une parcelle (statut ANNULE). Jamais de DELETE physique. Requiert validation multi-niveaux :  — Rôles: 'ADMIN', 'DIRECTEUR_URBANISME' */
    public function annulerParcelle(string $parcelle_id, array $data = []): array
    {
        return $this->api->post("/cadastre/parcelles/" . $parcelle_id . "/annuler", $data);
    }
    /** Retourne l'historique complet des versions d'une parcelle. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function getVersions(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/" . $parcelle_id . "/versions", $query);
    }
    /** Retourne les conflits antifraude d'une parcelle. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function getConflits(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/" . $parcelle_id . "/conflits", $query);
    }
    /** Vérifie si une parcelle peut faire l'objet d'un acte notarial ou hypothèque. Gate antifraude : statu — Rôles: 'ADMIN', 'NOTAIRE' */
    public function checkPeutActe(string $parcelle_id, array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/" . $parcelle_id . "/check-acte", $query);
    }
    /** Récupère une parcelle par son NICAD exact. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function getByNicad(string $nicad, array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/nicad/" . $nicad", $query);
    }
    /** Liste tous les conflits antifraude ouverts ou bloqués — tableau de bord supervision. — Rôles: 'ADMIN', 'ADMIN_CADASTRE' */
    public function listerConflitsOuverts(array $query = []): array
    {
        return $this->api->get("/cadastre/parcelles/conflits/ouverts", $query);
    }
}
