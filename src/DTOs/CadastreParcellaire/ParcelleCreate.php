<?php
declare(strict_types=1);

namespace Foncier\DTOs\CadastreParcellaire;

/** DTO FONCIER+ — ParcelleCreate (module: cadastre_parcellaire) */
final class ParcelleCreate
{
    public function __construct(
    public readonly string $ilot_id,
    public readonly float $surface_m2,
    public readonly string $geom_wkt,
    public readonly string $motif,
    ) {
        if ($this->surface_m2 !== null && $this->surface_m2 <= 0) throw new \InvalidArgumentException('surface_m2 > 0 requis');
        if (strlen((string)$this->motif) < 10) throw new \InvalidArgumentException('motif min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            ilot_id: $data['ilot_id'] ?? null,
            surface_m2: $data['surface_m2'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
            motif: $data['motif'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
