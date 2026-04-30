<?php
declare(strict_types=1);

namespace Foncier\DTOs\EspaceTravail;

/** DTO FONCIER+ — ConstaterTerrainIn (module: espace_travail) */
final class ConstaterTerrainIn
{
    public function __construct(
    public readonly ?string $parcelle_id = null,
    public readonly ?string $date_constat = null,
    public readonly ?mixed $coordonnees_gps = null,
    public readonly float $surface_mesuree_m2,
    public readonly ?mixed $ecart_surface_pct = null,
    public readonly string $observations,
    public readonly ?mixed $materiaux_reperes = null,
    ) {
        if ($this->surface_mesuree_m2 !== null && $this->surface_mesuree_m2 <= 0) throw new \InvalidArgumentException('surface_mesuree_m2 > 0 requis');
        if (strlen((string)$this->observations) < 10) throw new \InvalidArgumentException('observations min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            date_constat: $data['date_constat'] ?? null,
            coordonnees_gps: $data['coordonnees_gps'] ?? null,
            surface_mesuree_m2: $data['surface_mesuree_m2'] ?? null,
            ecart_surface_pct: $data['ecart_surface_pct'] ?? null,
            observations: $data['observations'] ?? null,
            materiaux_reperes: $data['materiaux_reperes'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
