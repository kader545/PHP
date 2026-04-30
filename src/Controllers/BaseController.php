<?php
declare(strict_types=1);

namespace Foncier\Controllers;

use Foncier\Core\ApiException;

abstract class BaseController
{
    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    protected function view(string $template, array $data = []): void
    {
        extract($data);
        $file = __DIR__ . '/../../resources/views/' . $template . '.php';
        if (!file_exists($file)) {
            throw new \RuntimeException("Vue introuvable : $template");
        }
        include $file;
    }

    protected function redirect(string $url): void
    {
        header("Location: $url"); exit;
    }

    protected function input(string $key, mixed $default = null): mixed
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        return $body[$key] ?? $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function allInput(): array
    {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        return array_merge($_GET, $_POST, $body);
    }

    protected function currentUser(): array { return $_REQUEST['user'] ?? []; }
    protected function currentToken(): string { return $_REQUEST['token'] ?? ''; }

    protected function handleApiException(ApiException $e): void
    {
        if ($e->isCcfmGateFailed()) {
            $this->json(['error' => 'CCFM Gate : certificat absent, expire ou rejete. Renouveler le CCFM avant toute transaction.', 'code' => 'CCFM_GATE_FAILED'], 422);
            return;
        }
        $this->json(['error' => $e->getMessage(), 'code' => $e->getCode()], $e->getStatusCode());
    }
}
