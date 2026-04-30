<?php
declare(strict_types=1);

namespace Foncier\DTOs\DroitsFonciers;

/** DTO FONCIER+ — TransfertIn (module: droits_fonciers) */
final class TransfertIn
{
    public function __construct(
    public readonly ?string $rnp_parcelle_id = null,
    public readonly ?string $rnaf_id = null,
    public readonly ?string $ancien_titulaire_id = null,
    public readonly ?string $nouveau_titulaire_id = null,
    public readonly float $pourcentage_transfere,
    public readonly ?string $type_transfert = null,
    public readonly ?mixed $notaire_id = null,
    public readonly ?mixed $acte_reference = null,
    public readonly ?mixed $payload = null,
    ) {
        if ($this->pourcentage_transfere !== null && $this->pourcentage_transfere <= 0) throw new \InvalidArgumentException('pourcentage_transfere > 0 requis');
        if ($this->pourcentage_transfere !== null && $this->pourcentage_transfere > 100) throw new \InvalidArgumentException('pourcentage_transfere <= 100 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rnp_parcelle_id: $data['rnp_parcelle_id'] ?? null,
            rnaf_id: $data['rnaf_id'] ?? null,
            ancien_titulaire_id: $data['ancien_titulaire_id'] ?? null,
            nouveau_titulaire_id: $data['nouveau_titulaire_id'] ?? null,
            pourcentage_transfere: $data['pourcentage_transfere'] ?? null,
            type_transfert: $data['type_transfert'] ?? null,
            notaire_id: $data['notaire_id'] ?? null,
            acte_reference: $data['acte_reference'] ?? null,
            payload: $data['payload'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
