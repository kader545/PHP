<?php
declare(strict_types=1);

namespace Foncier\DTOs\Users;

/** DTO FONCIER+ — UserUpdateIn (module: users) */
final class UserUpdateIn
{
    public function __construct(
    public readonly ?mixed $role = null,
    public readonly ?mixed $region = null,
    public readonly ?mixed $actif = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            role: $data['role'] ?? null,
            region: $data['region'] ?? null,
            actif: $data['actif'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
