<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — ZoneSpecialeIn (module: domaine) */
final class ZoneSpecialeIn
{
    public function __construct(
    public readonly string $code_zone,
    public readonly string $nom_zone,
    public readonly ?string $type_zone = null,
    public readonly ?string $autorite_gestionnaire = null,
    public readonly ?string $arrete_ref = null,
    public readonly ?mixed $surface_ha = null,
    public readonly ?mixed $geom_wkt = null,
    ) {
        if (strlen((string)$this->code_zone) < 3) throw new \InvalidArgumentException('code_zone min 3 car');
        if (strlen((string)$this->nom_zone) < 3) throw new \InvalidArgumentException('nom_zone min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            code_zone: $data['code_zone'] ?? null,
            nom_zone: $data['nom_zone'] ?? null,
            type_zone: $data['type_zone'] ?? null,
            autorite_gestionnaire: $data['autorite_gestionnaire'] ?? null,
            arrete_ref: $data['arrete_ref'] ?? null,
            surface_ha: $data['surface_ha'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
