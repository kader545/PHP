<?php
declare(strict_types=1);

namespace Foncier\DTOs\Notaire;

/** DTO FONCIER+ — MutationDossierIn (module: notaire) */
final class MutationDossierIn
{
    public function __construct(
    public readonly ?string $parcelle_id = null,
    public readonly ?string $rnp_parcelle_id = null,
    public readonly ?string $type_mutation = null,
    public readonly ?string $cedant_id = null,
    public readonly ?string $acquereur_id = null,
    public readonly float $pourcentage_cede,
    public readonly ?mixed $prix_fcfa = null,
    public readonly ?mixed $nus_ccfm = null,
    ) {
        if ($this->pourcentage_cede !== null && $this->pourcentage_cede <= 0) throw new \InvalidArgumentException('pourcentage_cede > 0 requis');
        if ($this->pourcentage_cede !== null && $this->pourcentage_cede > 100) throw new \InvalidArgumentException('pourcentage_cede <= 100 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            rnp_parcelle_id: $data['rnp_parcelle_id'] ?? null,
            type_mutation: $data['type_mutation'] ?? null,
            cedant_id: $data['cedant_id'] ?? null,
            acquereur_id: $data['acquereur_id'] ?? null,
            pourcentage_cede: $data['pourcentage_cede'] ?? null,
            prix_fcfa: $data['prix_fcfa'] ?? null,
            nus_ccfm: $data['nus_ccfm'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
