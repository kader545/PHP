<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — DemandeRegIn (module: domaine) */
final class DemandeRegIn
{
    public function __construct(
    public readonly ?string $occupant_id = null,
    public readonly float $surface_m2,
    public readonly ?mixed $date_occupation = null,
    public readonly ?mixed $geom_wkt = null,
    ) {
        if ($this->surface_m2 !== null && $this->surface_m2 <= 0) throw new \InvalidArgumentException('surface_m2 > 0 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            occupant_id: $data['occupant_id'] ?? null,
            surface_m2: $data['surface_m2'] ?? null,
            date_occupation: $data['date_occupation'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
