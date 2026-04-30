<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — PaiementIn (module: domaine) */
final class PaiementIn
{
    public function __construct(
    public readonly ?string $evaluation_id = null,
    public readonly float $montant_verse_fcfa,
    public readonly string $mode_paiement,
    public readonly ?string $reference_paiement = null,
    ) {
        if ($this->montant_verse_fcfa !== null && $this->montant_verse_fcfa <= 0) throw new \InvalidArgumentException('montant_verse_fcfa > 0 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            evaluation_id: $data['evaluation_id'] ?? null,
            montant_verse_fcfa: $data['montant_verse_fcfa'] ?? null,
            mode_paiement: $data['mode_paiement'] ?? null,
            reference_paiement: $data['reference_paiement'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
