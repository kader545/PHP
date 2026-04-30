<?php
declare(strict_types=1);

namespace Foncier\DTOs\Commune;

/** DTO FONCIER+ — DepotIn (module: commune) */
final class DepotIn
{
    public function __construct(
    public readonly ?string $commune_id = null,
    public readonly ?string $type_demande = null,
    public readonly string $demandeur_nom,
    public readonly string $demandeur_cni,
    public readonly string $description,
    public readonly ?mixed $dossier_rattache_id = null,
    ) {
        if (strlen((string)$this->demandeur_nom) < 2) throw new \InvalidArgumentException('demandeur_nom min 2 car');
        if (strlen((string)$this->demandeur_cni) < 3) throw new \InvalidArgumentException('demandeur_cni min 3 car');
        if (strlen((string)$this->description) < 10) throw new \InvalidArgumentException('description min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            commune_id: $data['commune_id'] ?? null,
            type_demande: $data['type_demande'] ?? null,
            demandeur_nom: $data['demandeur_nom'] ?? null,
            demandeur_cni: $data['demandeur_cni'] ?? null,
            description: $data['description'] ?? null,
            dossier_rattache_id: $data['dossier_rattache_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
