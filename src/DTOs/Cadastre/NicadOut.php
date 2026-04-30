<?php
declare(strict_types=1);

namespace Foncier\DTOs\Cadastre;

/** DTO FONCIER+ — NicadOut (module: cadastre) */
final class NicadOut
{
    public function __construct(
    public readonly ?string $id = null,
    public readonly ?mixed $region = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $parcelle_id = null,
    public readonly ?string $motif = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $code_region = null,
    public readonly ?mixed $code_commune = null,
    public readonly ?mixed $code_arrete = null,
    public readonly ?int $page = null,
    public readonly ?int $limit = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $nicad = null,
    public readonly ?mixed $db = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            region: $data['region'] ?? null,
            db: $data['db'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
            motif: $data['motif'] ?? null,
            db: $data['db'] ?? null,
            code_region: $data['code_region'] ?? null,
            code_commune: $data['code_commune'] ?? null,
            code_arrete: $data['code_arrete'] ?? null,
            page: $data['page'] ?? null,
            limit: $data['limit'] ?? null,
            db: $data['db'] ?? null,
            nicad: $data['nicad'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
