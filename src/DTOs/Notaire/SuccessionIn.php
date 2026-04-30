<?php
declare(strict_types=1);

namespace Foncier\DTOs\Notaire;

/** DTO FONCIER+ — SuccessionIn (module: notaire) */
final class SuccessionIn
{
    public function __construct(
    public readonly ?string $de_cujus_id = null,
    public readonly ?string $type_succession = null,
    public readonly ?mixed $date_ouverture = null,
    public readonly ?mixed $reference_acte = null,
    public readonly ?array $parcelles_ids = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            de_cujus_id: $data['de_cujus_id'] ?? null,
            type_succession: $data['type_succession'] ?? null,
            date_ouverture: $data['date_ouverture'] ?? null,
            reference_acte: $data['reference_acte'] ?? null,
            parcelles_ids: $data['parcelles_ids'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
