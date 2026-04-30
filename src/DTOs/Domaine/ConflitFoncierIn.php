<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — ConflitFoncierIn (module: domaine) */
final class ConflitFoncierIn
{
    public function __construct(
    public readonly ?string $type_conflit = null,
    public readonly string $description,
    public readonly ?string $autorite_saisie = null,
    public readonly ?array $parcelles_ids = null,
    ) {
        if (strlen((string)$this->description) < 10) throw new \InvalidArgumentException('description min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type_conflit: $data['type_conflit'] ?? null,
            description: $data['description'] ?? null,
            autorite_saisie: $data['autorite_saisie'] ?? null,
            parcelles_ids: $data['parcelles_ids'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
