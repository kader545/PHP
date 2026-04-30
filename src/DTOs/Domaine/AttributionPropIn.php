<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — AttributionPropIn (module: domaine) */
final class AttributionPropIn
{
    public function __construct(
    public readonly ?string $arrete_reg_id = null,
    public readonly ?string $beneficiaire_id = null,
    public readonly ?string $parcelle_id = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            arrete_reg_id: $data['arrete_reg_id'] ?? null,
            beneficiaire_id: $data['beneficiaire_id'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
