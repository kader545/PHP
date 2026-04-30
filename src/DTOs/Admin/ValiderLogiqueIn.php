<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — ValiderLogiqueIn (module: admin) */
final class ValiderLogiqueIn
{
    public function __construct(
    public readonly string $sql,
    public readonly string $domaine,
    public readonly string $code,
    public readonly ?string $niveau_blocage = null,
    public readonly ?string $nom = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?array $rapport = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    ) {
        if (strlen((string)$this->sql) < 3) throw new \InvalidArgumentException('sql min 3 car');
        if (strlen((string)$this->domaine) < 2) throw new \InvalidArgumentException('domaine min 2 car');
        if (strlen((string)$this->code) < 3) throw new \InvalidArgumentException('code min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            sql: $data['sql'] ?? null,
            domaine: $data['domaine'] ?? null,
            code: $data['code'] ?? null,
            niveau_blocage: $data['niveau_blocage'] ?? null,
            nom: $data['nom'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            rapport: $data['rapport'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
