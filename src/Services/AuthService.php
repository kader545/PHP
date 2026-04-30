<?php
declare(strict_types=1);

namespace Foncier\Services;

use Foncier\Core\ApiClient;

/**
 * Service authentification JWT — FONCIER+
 */
class AuthService
{
    public function __construct(private ApiClient $api) {}

    public function login(string $email, string $password): array
    {
        $result = $this->api->post('/v1/auth/login', [
            'email'    => $email,
            'password' => $password,
        ]);
        $this->api->setToken($result['access_token']);
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start(['cookie_secure'=>true,'cookie_httponly'=>true,'cookie_samesite'=>'Strict']);
        }
        $_SESSION['access_token']  = $result['access_token'];
        $_SESSION['refresh_token'] = $result['refresh_token'] ?? null;
        setcookie('foncier_token',$result['access_token'],[
            'expires'=>time()+7200,'path'=>'/',
            'secure'=>true,'httponly'=>true,'samesite'=>'Strict'
        ]);
        return $result;
    }

    public function me(): array { return $this->api->get('/v1/auth/me'); }

    public function logout(): void
    {
        $this->api->clearToken();
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $_SESSION = []; session_destroy();
        setcookie('foncier_token','',time()-3600,'/','',true,true);
    }

    public function isAuthenticated(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        return !empty($_SESSION['access_token']);
    }

    public function restoreSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (!empty($_SESSION['access_token'])) $this->api->setToken($_SESSION['access_token']);
    }
}
