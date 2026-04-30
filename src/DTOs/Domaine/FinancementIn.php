<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — FinancementIn (module: domaine) */
final class FinancementIn
{
    public function __construct(
    public readonly ?string $lotissement_id = null,
    public readonly ?string $bailleur = null,
    public readonly ?string $type_financement = null,
    public readonly float $montant_fcfa,
    public readonly ?mixed $date_accord = null,
    ) {
        if ($this->montant_fcfa !== null && $this->montant_fcfa <= 0) throw new \InvalidArgumentException('montant_fcfa > 0 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            lotissement_id: $data['lotissement_id'] ?? null,
            bailleur: $data['bailleur'] ?? null,
            type_financement: $data['type_financement'] ?? null,
            montant_fcfa: $data['montant_fcfa'] ?? null,
            date_accord: $data['date_accord'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
