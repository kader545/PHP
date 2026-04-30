<?php
declare(strict_types=1);

namespace Foncier\DTOs\Workflows;

/** DTO FONCIER+ — DemarrerIn (module: workflows) */
final class DemarrerIn
{
    public function __construct(
    public readonly ?string $type_workflow = null,
    public readonly ?string $entite_type = null,
    public readonly ?string $entite_id = null,
    public readonly ?mixed $nicad = null,
    public readonly ?mixed $parcelle_id = null,
    public readonly ?array $contexte = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type_workflow: $data['type_workflow'] ?? null,
            entite_type: $data['entite_type'] ?? null,
            entite_id: $data['entite_id'] ?? null,
            nicad: $data['nicad'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
            contexte: $data['contexte'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
