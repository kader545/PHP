<?php
declare(strict_types=1);

namespace Foncier\DTOs\Urbanisme;

/** DTO FONCIER+ — IlotCreateIn (module: urbanisme) */
final class IlotCreateIn
{
    public function __construct(
    public readonly ?string $lotissement_id = null,
    public readonly ?string $code_ilot = null,
    public readonly ?mixed $surface_m2 = null,
    public readonly ?int $nb_parcelles_max = null,
    public readonly ?mixed $geom_wkt = null,
    ) {
        if ($this->nb_parcelles_max !== null && $this->nb_parcelles_max < 1) throw new \InvalidArgumentException('nb_parcelles_max >= 1 requis');
        if ($this->nb_parcelles_max !== null && $this->nb_parcelles_max > 30) throw new \InvalidArgumentException('nb_parcelles_max <= 30 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            lotissement_id: $data['lotissement_id'] ?? null,
            code_ilot: $data['code_ilot'] ?? null,
            surface_m2: $data['surface_m2'] ?? null,
            nb_parcelles_max: $data['nb_parcelles_max'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
