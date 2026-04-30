<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — ScenarioBatch (module: admin) */
final class ScenarioBatch
{
    public function __construct(
    public readonly ?string $nom = null,
    public readonly ?mixed $simulation = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            nom: $data['nom'] ?? null,
            simulation: $data['simulation'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
