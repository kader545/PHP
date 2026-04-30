<?php
declare(strict_types=1);

namespace Foncier\DTOs\Rnaf;

/** DTO FONCIER+ — RNAFCreateIn (module: rnaf) */
final class RNAFCreateIn
{
    public function __construct(
    public readonly string $rnaf_id,
    public readonly string $arrete_foncier_id,
    public readonly ?mixed $commune_id = null,
    public readonly ?mixed $region = null,
    public readonly ?mixed $jo_parution_id = null,
    public readonly ?mixed $nombre_parcelles = null,
    public readonly ?mixed $surface_totale_ha = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rnaf_id: $data['rnaf_id'] ?? null,
            arrete_foncier_id: $data['arrete_foncier_id'] ?? null,
            commune_id: $data['commune_id'] ?? null,
            region: $data['region'] ?? null,
            jo_parution_id: $data['jo_parution_id'] ?? null,
            nombre_parcelles: $data['nombre_parcelles'] ?? null,
            surface_totale_ha: $data['surface_totale_ha'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
