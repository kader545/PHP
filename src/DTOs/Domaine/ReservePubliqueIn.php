<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — ReservePubliqueIn (module: domaine) */
final class ReservePubliqueIn
{
    public function __construct(
    public readonly ?string $lotissement_id = null,
    public readonly ?string $type_reserve = null,
    public readonly float $surface_m2,
    public readonly ?mixed $gestionnaire = null,
    public readonly ?mixed $geom_wkt = null,
    ) {
        if ($this->surface_m2 !== null && $this->surface_m2 <= 0) throw new \InvalidArgumentException('surface_m2 > 0 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            lotissement_id: $data['lotissement_id'] ?? null,
            type_reserve: $data['type_reserve'] ?? null,
            surface_m2: $data['surface_m2'] ?? null,
            gestionnaire: $data['gestionnaire'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
