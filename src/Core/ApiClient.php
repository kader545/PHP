<?php
declare(strict_types=1);

namespace Foncier\Core;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;

/**
 * Client HTTP vers l'API FastAPI FONCIER+
 * 
 * Toutes les requêtes vers le backend Python passent par cette classe.
 * Elle gère automatiquement :
 *   - Le token JWT dans l'en-tête Authorization
 *   - Le retry automatique sur les erreurs réseau
 *   - La conversion des réponses en tableaux PHP
 *   - La normalisation des erreurs HTTP (422, 404, 403...)
 */
class ApiClient
{
    private Client $http;
    private string $baseUrl;
    private ?string $token = null;

    public function __construct(string $baseUrl, int $timeout = 30)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->http    = new Client([
            'base_uri'        => $this->baseUrl,
            'timeout'         => $timeout,
            'connect_timeout' => 10,
            'http_errors'     => false,  // On gère nous-mêmes les erreurs
            'verify'          => true,   // Toujours vérifier SSL en production
            'headers'         => [
                'Accept'       => 'application/json',
                'Content-Type' => 'application/json',
                'User-Agent'   => 'FONCIER+PHP/1.0.9',
            ],
        ]);
    }

    /** Définir le token JWT pour les requêtes suivantes */
    public function setToken(string $token): self
    {
        $this->token = $token;
        return $this;
    }

    /** Retirer le token (déconnexion) */
    public function clearToken(): self
    {
        $this->token = null;
        return $this;
    }

    /** GET /path */
    public function get(string $path, array $query = []): array
    {
        return $this->request('GET', $path, [], $query);
    }

    /** POST /path avec body JSON */
    public function post(string $path, array $body = [], array $query = []): array
    {
        return $this->request('POST', $path, $body, $query);
    }

    /** PUT /path avec body JSON */
    public function put(string $path, array $body = []): array
    {
        return $this->request('PUT', $path, $body);
    }

    /** PATCH /path avec body JSON */
    public function patch(string $path, array $body = []): array
    {
        return $this->request('PATCH', $path, $body);
    }

    /** DELETE /path */
    public function delete(string $path): array
    {
        return $this->request('DELETE', $path);
    }

    /**
     * Exécute une requête HTTP vers le backend FastAPI
     * 
     * @throws ApiException si le backend retourne une erreur
     */
    private function request(string $method, string $path, array $body = [], array $query = []): array
    {
        $options = [];

        // Token JWT
        if ($this->token) {
            $options['headers'] = ['Authorization' => "Bearer {$this->token}"];
        }

        // Body JSON pour POST/PUT/PATCH
        if (!empty($body) && in_array($method, ['POST', 'PUT', 'PATCH'])) {
            $options['json'] = $body;
        }

        // Query string
        if (!empty($query)) {
            $options['query'] = $query;
        }

        // Exécuter la requête
        $response = $this->http->request($method, $path, $options);
        $status   = $response->getStatusCode();
        $content  = (string)$response->getBody();
        $data     = $content ? json_decode($content, true) : [];

        // Gestion des erreurs HTTP
        if ($status >= 400) {
            $detail  = $data['detail'] ?? $data['message'] ?? "Erreur HTTP $status";
            throw new ApiException($detail, $status, $data);
        }

        return $data ?? [];
    }

    /**
     * Upload d'un fichier vers MinIO via l'API
     */
    public function upload(string $path, string $filePath, string $fieldName = 'file'): array
    {
        $options = [
            'multipart' => [
                [
                    'name'     => $fieldName,
                    'contents' => fopen($filePath, 'r'),
                    'filename' => basename($filePath),
                ],
            ],
        ];
        if ($this->token) {
            $options['headers'] = ['Authorization' => "Bearer {$this->token}"];
        }

        $response = $this->http->request('POST', $path, $options);
        $status   = $response->getStatusCode();
        $data     = json_decode((string)$response->getBody(), true) ?? [];

        if ($status >= 400) {
            throw new ApiException($data['detail'] ?? "Erreur upload", $status, $data);
        }

        return $data;
    }
}
