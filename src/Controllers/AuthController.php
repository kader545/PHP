<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Services\AuthService;
use Foncier\Core\ApiException;

/**
 * Contrôleur Authentification FONCIER+
 * JWT HS256 — Access 2h — Refresh 7j — Blacklist Redis
 */
class AuthController extends BaseController
{
    public function __construct(
        private readonly AuthService $service
    ) {}

    public function showLogin(array $params = []): void
    {
        if ($this->service->isAuthenticated()) {
            $this->redirect('/dashboard');
            return;
        }
        $this->view('auth/login', [
            'error'    => $_GET['error']    ?? null,
            'redirect' => $_GET['redirect'] ?? '/dashboard',
        ]);
    }

    public function login(array $params = []): void
    {
        $email    = trim($this->input('email', ''));
        $password = $this->input('password', '');
        $redirect = $this->input('redirect', '/dashboard');

        if (empty($email) || empty($password)) {
            $this->view('auth/login', [
                'error'    => 'Email et mot de passe obligatoires',
                'redirect' => $redirect,
            ]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/login', [
                'error' => 'Adresse email invalide',
            ]);
            return;
        }

        try {
            $result = $this->service->login($email, $password);
            $user   = $this->service->me();

            // Stocker le profil en session
            $_SESSION['user_role']     = $user['role']     ?? '';
            $_SESSION['user_region']   = $user['region']   ?? '';
            $_SESSION['user_name']     = $user['nom_prenom'] ?? $email;
            $_SESSION['user_entite_id']= $user['entite_id'] ?? null;

            // Rediriger
            $safe_redirect = preg_match('#^/[a-zA-Z0-9/_-]*$#', $redirect)
                ? $redirect : '/dashboard';
            $this->redirect($safe_redirect);

        } catch (ApiException $e) {
            match ($e->getStatusCode()) {
                429 => $this->view('auth/login', [
                    'error' => 'Compte temporairement bloqué (5 tentatives). '
                             . 'Réessayez dans 5 minutes.',
                ]),
                401 => $this->view('auth/login', [
                    'error' => 'Identifiants incorrects. Vérifiez votre email et mot de passe.',
                ]),
                default => $this->view('auth/login', [
                    'error' => 'Erreur de connexion : ' . $e->getMessage(),
                ]),
            };
        }
    }

    public function logout(array $params = []): void
    {
        $this->service->logout();
        $this->redirect('/auth/login');
    }

    public function profil(array $params = []): void
    {
        try {
            $user = $this->service->me();
            $this->view('auth/profil', ['user' => $user]);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }

    // API JSON — retourne le profil courant
    public function me(array $params = []): void
    {
        try {
            $user = $this->service->me();
            $this->json($user);
        } catch (ApiException $e) {
            $this->handleApiException($e);
        }
    }
}
