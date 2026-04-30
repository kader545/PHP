<?php
declare(strict_types=1);

namespace Foncier\DTOs\CadastreParcellaire;

/** DTO FONCIER+ — ParcelleOut (module: cadastre_parcellaire) */
final class ParcelleOut
{
    public function __construct(
    public readonly ?string $id = null,
    public readonly ?string $nicad = null,
    public readonly ?string $statut = null,
    public readonly ?float $surface_m2 = null,
    public readonly ?bool $is_gele = null,
    public readonly ?mixed $version_numero = null,
    public readonly ?mixed $created_at = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            nicad: $data['nicad'] ?? null,
            statut: $data['statut'] ?? null,
            surface_m2: $data['surface_m2'] ?? null,
            is_gele: $data['is_gele'] ?? null,
            version_numero: $data['version_numero'] ?? null,
            created_at: $data['created_at'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
