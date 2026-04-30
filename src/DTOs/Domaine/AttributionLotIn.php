<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — AttributionLotIn (module: domaine) */
final class AttributionLotIn
{
    public function __construct(
    public readonly ?string $lot_id = null,
    public readonly ?string $beneficiaire_id = null,
    public readonly ?string $acte_communal_ref = null,
    public readonly ?mixed $prix_fcfa = null,
    public readonly ?mixed $paiement_ref = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            lot_id: $data['lot_id'] ?? null,
            beneficiaire_id: $data['beneficiaire_id'] ?? null,
            acte_communal_ref: $data['acte_communal_ref'] ?? null,
            prix_fcfa: $data['prix_fcfa'] ?? null,
            paiement_ref: $data['paiement_ref'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
