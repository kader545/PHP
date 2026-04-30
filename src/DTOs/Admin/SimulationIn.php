<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — SimulationIn (module: admin) */
final class SimulationIn
{
    public function __construct(
    public readonly string $operation_type,
    public readonly array $parcelle_ids,
    public readonly string $region,
    public readonly ?mixed $nouveau_titulaire_id = null,
    public readonly ?mixed $montant_hypotheque = null,
    public readonly ?mixed $parcelles_cibles = null,
    public readonly ?mixed $nb_lots = null,
    public readonly ?mixed $motif = null,
    public readonly ?mixed $contexte_extra = null,
    ) {
        if (strlen((string)$this->region) < 2) throw new \InvalidArgumentException('region min 2 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            operation_type: $data['operation_type'] ?? null,
            parcelle_ids: $data['parcelle_ids'] ?? null,
            region: $data['region'] ?? null,
            nouveau_titulaire_id: $data['nouveau_titulaire_id'] ?? null,
            montant_hypotheque: $data['montant_hypotheque'] ?? null,
            parcelles_cibles: $data['parcelles_cibles'] ?? null,
            nb_lots: $data['nb_lots'] ?? null,
            motif: $data['motif'] ?? null,
            contexte_extra: $data['contexte_extra'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
