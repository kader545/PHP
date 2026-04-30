<?php
declare(strict_types=1);

namespace Foncier\DTOs\Urbanisme;

/** DTO FONCIER+ — LotissementCreateIn (module: urbanisme) */
final class LotissementCreateIn
{
    public function __construct(
    public readonly ?string $arrete_id = null,
    public readonly string $nom_lotissement,
    public readonly float $surface_totale_m2,
    public readonly ?int $nb_ilots_attendus = null,
    public readonly ?mixed $geom_wkt = null,
    ) {
        if (strlen((string)$this->nom_lotissement) < 3) throw new \InvalidArgumentException('nom_lotissement min 3 car');
        if ($this->surface_totale_m2 !== null && $this->surface_totale_m2 <= 0) throw new \InvalidArgumentException('surface_totale_m2 > 0 requis');
        if ($this->nb_ilots_attendus !== null && $this->nb_ilots_attendus < 50) throw new \InvalidArgumentException('nb_ilots_attendus >= 50 requis');
        if ($this->nb_ilots_attendus !== null && $this->nb_ilots_attendus > 200) throw new \InvalidArgumentException('nb_ilots_attendus <= 200 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            arrete_id: $data['arrete_id'] ?? null,
            nom_lotissement: $data['nom_lotissement'] ?? null,
            surface_totale_m2: $data['surface_totale_m2'] ?? null,
            nb_ilots_attendus: $data['nb_ilots_attendus'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
