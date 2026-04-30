<?php
declare(strict_types=1);

namespace Foncier\Core;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Service JWT — Authentification FONCIER+
 * Compatible avec les tokens générés par le backend FastAPI (HS256)
 */
class JwtService
{
    public function __construct(
        private readonly string $secret,
        private readonly string $algorithm  = 'HS256',
        private readonly int    $expireHours = 2,
    ) {}

    /**
     * Décoder et valider un token JWT
     * @throws \Exception si le token est invalide ou expiré
     */
    public function decode(string $token): array
    {
        $decoded = JWT::decode($token, new Key($this->secret, $this->algorithm));
        return (array)$decoded;
    }

    /**
     * Vérifier si un token est valide (sans lever d'exception)
     */
    public function isValid(string $token): bool
    {
        try {
            $this->decode($token);
            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Extraire le payload sans vérifier la signature (pour debug uniquement)
     */
    public function getPayload(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return [];
        }
        $payload = base64_decode(str_pad(
            strtr($parts[1], '-_', '+/'),
            strlen($parts[1]) % 4,
            '=',
            STR_PAD_RIGHT
        ));
        return json_decode($payload, true) ?? [];
    }
}
