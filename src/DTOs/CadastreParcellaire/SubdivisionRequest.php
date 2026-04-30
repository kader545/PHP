<?php
declare(strict_types=1);

namespace Foncier\DTOs\CadastreParcellaire;

/** DTO FONCIER+ — SubdivisionRequest (module: cadastre_parcellaire) */
final class SubdivisionRequest
{
    public function __construct(
    public readonly float $surface_a_m2,
    public readonly float $surface_b_m2,
    public readonly ?string $geom_a_wkt = null,
    public readonly ?string $geom_b_wkt = null,
    public readonly string $motif,
    ) {
        if ($this->surface_a_m2 !== null && $this->surface_a_m2 <= 0) throw new \InvalidArgumentException('surface_a_m2 > 0 requis');
        if ($this->surface_b_m2 !== null && $this->surface_b_m2 <= 0) throw new \InvalidArgumentException('surface_b_m2 > 0 requis');
        if (strlen((string)$this->motif) < 10) throw new \InvalidArgumentException('motif min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            surface_a_m2: $data['surface_a_m2'] ?? null,
            surface_b_m2: $data['surface_b_m2'] ?? null,
            geom_a_wkt: $data['geom_a_wkt'] ?? null,
            geom_b_wkt: $data['geom_b_wkt'] ?? null,
            motif: $data['motif'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
