<?php
declare(strict_types=1);

namespace Foncier\DTOs\Users;

/** DTO FONCIER+ — UserCreateIn (module: users) */
final class UserCreateIn
{
    public function __construct(
    public readonly ?mixed $email = null,
    public readonly string $password,
    public readonly ?string $role = null,
    public readonly ?mixed $region = null,
    ) {
        if (strlen((string)$this->password) < 8) throw new \InvalidArgumentException('password min 8 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'] ?? null,
            password: $data['password'] ?? null,
            role: $data['role'] ?? null,
            region: $data['region'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
