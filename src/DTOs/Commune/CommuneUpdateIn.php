<?php
declare(strict_types=1);

namespace Foncier\DTOs\Commune;

/** DTO FONCIER+ — CommuneUpdateIn (module: commune) */
final class CommuneUpdateIn
{
    public function __construct(
    public readonly ?mixed $nom_commune = null,
    public readonly ?mixed $type_commune = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            nom_commune: $data['nom_commune'] ?? null,
            type_commune: $data['type_commune'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
