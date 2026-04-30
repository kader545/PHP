<?php
declare(strict_types=1);

namespace Foncier\Core;

use Foncier\Config\Roles;

/**
 * ScopeFilter PHP — Miroir du ScopeFilter Python
 *
 * Génère les filtres de requête automatiques selon le rôle de l'utilisateur.
 * Les rôles nationaux (ADMIN, AUDITEUR…) voient tout.
 * Les rôles régionaux filtrent par région.
 * Les rôles entité filtrent par entite_id.
 *
 * Note : le filtrage SQL réel est effectué côté FastAPI.
 * Ce ScopeFilter PHP génère les paramètres de requête HTTP.
 */
class ScopeFilter
{
    private string  $role;
    private ?string $region;
    private ?string $entiteId;
    private bool    $peutVoirNational;

    private function __construct(
        string  $role,
        ?string $region,
        ?string $entiteId
    ) {
        $this->role             = $role;
        $this->region           = $region;
        $this->entiteId         = $entiteId;
        $this->peutVoirNational = in_array($role, Roles::NATIONAL_ROLES, true);
    }

    /**
     * Construire depuis le payload JWT courant
     */
    public static function fromUser(array $user): self
    {
        return new self(
            role:     $user['role']      ?? '',
            region:   $user['region']    ?? null,
            entiteId: $user['entite_id'] ?? null,
        );
    }

    /**
     * Générer les paramètres de filtre à ajouter aux requêtes API
     */
    public function filtresActifs(): array
    {
        if ($this->peutVoirNational) {
            return [];  // Aucun filtre — vision totale
        }

        $filtres = [];

        if (in_array($this->role, Roles::REGION_ROLES, true) && $this->region) {
            $filtres['region'] = $this->region;
        }

        if (in_array($this->role, Roles::ENTITY_ROLES, true) && $this->entiteId) {
            $filtres['entite_id'] = $this->entiteId;
        }

        return $filtres;
    }

    /**
     * Appliquer les filtres à un tableau de paramètres de requête
     */
    public function apply(array $queryParams = []): array
    {
        return array_merge($queryParams, $this->filtresActifs());
    }

    /**
     * Vérifie si l'utilisateur peut voir les données d'une région
     */
    public function peutVoirRegion(string $region): bool
    {
        if ($this->peutVoirNational) return true;
        return $this->region === null || $this->region === $region;
    }

    /**
     * Vérifie si l'utilisateur peut voir les données d'une entité
     */
    public function peutVoirEntite(string $entiteId): bool
    {
        if ($this->peutVoirNational) return true;
        return $this->entiteId === null || $this->entiteId === $entiteId;
    }

    public function getRole(): string       { return $this->role; }
    public function getRegion(): ?string    { return $this->region; }
    public function getEntiteId(): ?string  { return $this->entiteId; }
    public function peutVoirNational(): bool{ return $this->peutVoirNational; }
}
