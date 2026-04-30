<?php
declare(strict_types=1);

namespace Foncier\DTOs\Notaire;

/** DTO FONCIER+ — ActeIn (module: notaire) */
final class ActeIn
{
    public function __construct(
    public readonly ?string $parcelle_id = null,
    public readonly ?string $type_acte = null,
    public readonly ?string $vendeur_id = null,
    public readonly ?string $acquereur_id = null,
    public readonly ?float $pourcentage = null,
    public readonly ?mixed $prix_fcfa = null,
    public readonly ?string $nus_ccfm = null,
    public readonly ?string $motif = null,
    ) {
        if ($this->pourcentage !== null && $this->pourcentage <= 0) throw new \InvalidArgumentException('pourcentage > 0 requis');
        if ($this->pourcentage !== null && $this->pourcentage > 100) throw new \InvalidArgumentException('pourcentage <= 100 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            type_acte: $data['type_acte'] ?? null,
            vendeur_id: $data['vendeur_id'] ?? null,
            acquereur_id: $data['acquereur_id'] ?? null,
            pourcentage: $data['pourcentage'] ?? null,
            prix_fcfa: $data['prix_fcfa'] ?? null,
            nus_ccfm: $data['nus_ccfm'] ?? null,
            motif: $data['motif'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
