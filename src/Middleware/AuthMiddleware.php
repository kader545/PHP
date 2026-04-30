<?php
declare(strict_types=1);

namespace Foncier\Middleware;

use Foncier\Core\JwtService;
use Foncier\Core\ApiException;

/**
 * Middleware d'authentification JWT
 * 
 * Vérifie le token JWT dans la session ou le cookie.
 * Injecte les données utilisateur dans $_REQUEST['user'].
 */
class AuthMiddleware
{
    public function __construct(private JwtService $jwt) {}

    public function handle(callable $next): void
    {
        $token = $this->extractToken();

        if (!$token) {
            $this->unauthorized('Token manquant — veuillez vous connecter');
            return;
        }

        try {
            $payload = $this->jwt->decode($token);
            // Injecter le payload dans la requête
            $_REQUEST['user']  = $payload;
            $_REQUEST['token'] = $token;
            $next();
        } catch (\Exception) {
            // Nettoyer la session si token invalide
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_unset();
            }
            $this->unauthorized('Session expirée — veuillez vous reconnecter');
        }
    }

    private function extractToken(): ?string
    {
        // 1. En-tête Authorization: Bearer <token>
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (str_starts_with($auth, 'Bearer ')) {
            return substr($auth, 7);
        }

        // 2. Session PHP
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!empty($_SESSION['access_token'])) {
            return $_SESSION['access_token'];
        }

        // 3. Cookie sécurisé
        if (!empty($_COOKIE['foncier_token'])) {
            return $_COOKIE['foncier_token'];
        }

        return null;
    }

    private function unauthorized(string $message): void
    {
        $isApi = str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/');
        if ($isApi) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode(['error' => $message, 'code' => 'UNAUTHORIZED']);
        } else {
            header('Location: /auth/login?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
        }
    }
}
