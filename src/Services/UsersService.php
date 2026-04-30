<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;
use Foncier\Core\ApiException;

/**
 * Service FONCIER+ — Module USERS
 * Préfixe : /admin/users · 4 endpoints
 */
class UsersService
{
    public function __construct(private ApiClient $api) {}

    /** Liste tous les utilisateurs. Réservé ADMIN. Note : ScopeFilter non appliqué — users.py est réservé A — Rôles: 'ADMIN' */
    public function listerUtilisateurs(array $query = []): array
    {
        return $this->api->get("/admin/users/", $query);
    }
    /** Crée un utilisateur avec un rôle RBAC validé. Réservé ADMIN. — Rôles: 'ADMIN' */
    public function creerUtilisateur(array $data = []): array
    {
        return $this->api->post("/admin/users/", $data);
    }
    /** get_utilisateur — Rôles: 'ADMIN' */
    public function getUtilisateur(string $user_id, array $query = []): array
    {
        return $this->api->get("/admin/users/" . $user_id", $query);
    }
    /** Modifie rôle, région ou statut actif. Réservé ADMIN. — Rôles: 'ADMIN' */
    public function modifierUtilisateur(string $user_id, array $data = []): array
    {
        return $this->api->patch("/admin/users/" . $user_id", $data);
    }
}
