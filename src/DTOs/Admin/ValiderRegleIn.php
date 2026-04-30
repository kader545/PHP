<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — ValiderRegleIn (module: admin) */
final class ValiderRegleIn
{
    public function __construct(
    public readonly ?string $sql = null,
    public readonly ?string $domaine = null,
    public readonly ?string $code = null,
    public readonly ?string $niveau_blocage = null,
    public readonly ?string $mode = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            sql: $data['sql'] ?? null,
            domaine: $data['domaine'] ?? null,
            code: $data['code'] ?? null,
            niveau_blocage: $data['niveau_blocage'] ?? null,
            mode: $data['mode'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
