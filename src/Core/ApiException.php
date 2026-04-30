<?php
declare(strict_types=1);

namespace Foncier\Core;

use RuntimeException;

/**
 * Exception levée par l'ApiClient lors d'une erreur HTTP
 */
class ApiException extends RuntimeException
{
    private array $apiData;

    public function __construct(string $message, int $statusCode, array $apiData = [])
    {
        parent::__construct($message, $statusCode);
        $this->apiData = $apiData;
    }

    public function getStatusCode(): int
    {
        return $this->getCode();
    }

    public function getApiData(): array
    {
        return $this->apiData;
    }

    public function isNotFound(): bool       { return $this->getCode() === 404; }
    public function isForbidden(): bool      { return $this->getCode() === 403; }
    public function isUnauthorized(): bool   { return $this->getCode() === 401; }
    public function isValidationError(): bool{ return $this->getCode() === 422; }
    public function isConflict(): bool       { return $this->getCode() === 409; }
    public function isCcfmGateFailed(): bool {
        return $this->getCode() === 422 &&
               str_contains(strtoupper($this->getMessage()), 'CCFM_GATE_FAILED');
    }
}
