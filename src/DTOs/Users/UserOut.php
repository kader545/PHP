<?php
declare(strict_types=1);

namespace Foncier\DTOs\Users;

/** DTO FONCIER+ — UserOut (module: users) */
final class UserOut
{
    public function __construct(
    public readonly ?string $id = null,
    public readonly ?string $email = null,
    public readonly ?string $role = null,
    public readonly ?mixed $region = null,
    public readonly ?bool $actif = null,
    public readonly ?mixed $role = null,
    public readonly ?mixed $actif = null,
    public readonly ?int $page = null,
    public readonly ?int $limit = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $Note = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $user_id = null,
    public readonly ?mixed $user_id = null,
    public readonly ?mixed $db = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            email: $data['email'] ?? null,
            role: $data['role'] ?? null,
            region: $data['region'] ?? null,
            actif: $data['actif'] ?? null,
            role: $data['role'] ?? null,
            actif: $data['actif'] ?? null,
            page: $data['page'] ?? null,
            limit: $data['limit'] ?? null,
            db: $data['db'] ?? null,
            Note: $data['Note'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            user_id: $data['user_id'] ?? null,
            user_id: $data['user_id'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
