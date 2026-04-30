<?php
declare(strict_types=1);

namespace Foncier\DTOs\Rnaf;

/** DTO FONCIER+ — RNAFAvancerIn (module: rnaf) */
final class RNAFAvancerIn
{
    public function __construct(
    public readonly ?string $nouveau_statut = null,
    public readonly ?string $motif = null,
    public readonly ?string $publication_jo_id = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            nouveau_statut: $data['nouveau_statut'] ?? null,
            motif: $data['motif'] ?? null,
            publication_jo_id: $data['publication_jo_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
