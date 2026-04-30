<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — InstitutionIn (module: admin) */
final class InstitutionIn
{
    public function __construct(
    public readonly string $code,
    public readonly string $nom,
    public readonly ?string $type_institution = null,
    public readonly ?mixed $region = null,
    public readonly ?mixed $parent_id = null,
    public readonly ?int $niveau_hierarchique = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $region = null,
    public readonly ?mixed $db = null,
    public readonly ?array $params = null,
    ) {
        if (strlen((string)$this->code) < 2) throw new \InvalidArgumentException('code min 2 car');
        if (strlen((string)$this->nom) < 3) throw new \InvalidArgumentException('nom min 3 car');
        if ($this->niveau_hierarchique !== null && $this->niveau_hierarchique < 1) throw new \InvalidArgumentException('niveau_hierarchique >= 1 requis');
        if ($this->niveau_hierarchique !== null && $this->niveau_hierarchique > 4) throw new \InvalidArgumentException('niveau_hierarchique <= 4 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            code: $data['code'] ?? null,
            nom: $data['nom'] ?? null,
            type_institution: $data['type_institution'] ?? null,
            region: $data['region'] ?? null,
            parent_id: $data['parent_id'] ?? null,
            niveau_hierarchique: $data['niveau_hierarchique'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            region: $data['region'] ?? null,
            db: $data['db'] ?? null,
            params: $data['params'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
