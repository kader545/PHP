<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — RegleZoneIn (module: domaine) */
final class RegleZoneIn
{
    public function __construct(
    public readonly ?string $zone_id = null,
    public readonly ?string $code_regle = null,
    public readonly ?string $libelle = null,
    public readonly ?string $type_regle = null,
    public readonly ?mixed $operations_visees = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            zone_id: $data['zone_id'] ?? null,
            code_regle: $data['code_regle'] ?? null,
            libelle: $data['libelle'] ?? null,
            type_regle: $data['type_regle'] ?? null,
            operations_visees: $data['operations_visees'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
