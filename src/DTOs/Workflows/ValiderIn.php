<?php
declare(strict_types=1);

namespace Foncier\DTOs\Workflows;

/** DTO FONCIER+ — ValiderIn (module: workflows) */
final class ValiderIn
{
    public function __construct(
    public readonly ?mixed $commentaire = null,
    public readonly ?mixed $documents = null,
    public readonly ?mixed $snapshot_entite = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            commentaire: $data['commentaire'] ?? null,
            documents: $data['documents'] ?? null,
            snapshot_entite: $data['snapshot_entite'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
