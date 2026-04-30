<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — ContestationExpIn (module: domaine) */
final class ContestationExpIn
{
    public function __construct(
    public readonly ?string $contestataire_id = null,
    public readonly string $motif,
    public readonly ?string $type_contestation = null,
    ) {
        if (strlen((string)$this->motif) < 10) throw new \InvalidArgumentException('motif min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            contestataire_id: $data['contestataire_id'] ?? null,
            motif: $data['motif'] ?? null,
            type_contestation: $data['type_contestation'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
