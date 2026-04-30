<?php
declare(strict_types=1);

namespace Foncier\Middleware;

/**
 * Middleware RBAC — Vérification des rôles
 * 
 * Vérifie que l'utilisateur connecté possède l'un des rôles requis.
 * Les 29 rôles FONCIER+ sont définis dans Config/Roles.php.
 */
class RbacMiddleware
{
    /** @param string[] $allowedRoles */
    public function __construct(private array $allowedRoles) {}

    public function handle(callable $next): void
    {
        $user = $_REQUEST['user'] ?? null;

        if (!$user) {
            $this->forbidden('Utilisateur non authentifié');
            return;
        }

        $userRole = $user['role'] ?? '';

        // ADMIN a toujours accès
        if ($userRole === 'ADMIN') {
            $next();
            return;
        }

        if (!in_array($userRole, $this->allowedRoles, true)) {
            $this->forbidden(
                "Rôle insuffisant. Requis : " . implode(' ou ', $this->allowedRoles) .
                ". Votre rôle : {$userRole}"
            );
            return;
        }

        $next();
    }

    private function forbidden(string $message): void
    {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode([
            'error'  => $message,
            'code'   => 'ROLE_INSUFFISANT',
            'status' => 403,
        ]);
    }
}
