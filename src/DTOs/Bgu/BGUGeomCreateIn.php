<?php
declare(strict_types=1);

namespace Foncier\DTOs\Bgu;

/** DTO FONCIER+ — BGUGeomCreateIn (module: bgu) */
final class BGUGeomCreateIn
{
    public function __construct(
    public readonly ?string $parcelle_id = null,
    public readonly ?string $geom_wkt = null,
    public readonly ?mixed $geojson_id = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
            geojson_id: $data['geojson_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
