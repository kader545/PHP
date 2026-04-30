<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — ValiderLotIn (module: admin) */
final class ValiderLotIn
{
    public function __construct(
    public readonly ?array $regles = null,
    public readonly ?string $mode = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            regles: $data['regles'] ?? null,
            mode: $data['mode'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
