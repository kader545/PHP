<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — RegleMetierIn (module: admin) */
final class RegleMetierIn
{
    public function __construct(
    public readonly string $code,
    public readonly string $nom,
    public readonly ?string $domaine = null,
    public readonly string $condition_sql,
    public readonly ?string $niveau_blocage = null,
    public readonly ?mixed $description = null,
    public readonly ?mixed $effectif_depuis = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $regle_id = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $regle_id = null,
    public readonly ?mixed $motif = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?array $rapport = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $regle_id = null,
    public readonly ?mixed $db = null,
    ) {
        if (strlen((string)$this->code) < 3) throw new \InvalidArgumentException('code min 3 car');
        if (strlen((string)$this->nom) < 3) throw new \InvalidArgumentException('nom min 3 car');
        if (strlen((string)$this->condition_sql) < 10) throw new \InvalidArgumentException('condition_sql min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            code: $data['code'] ?? null,
            nom: $data['nom'] ?? null,
            domaine: $data['domaine'] ?? null,
            condition_sql: $data['condition_sql'] ?? null,
            niveau_blocage: $data['niveau_blocage'] ?? null,
            description: $data['description'] ?? null,
            effectif_depuis: $data['effectif_depuis'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            regle_id: $data['regle_id'] ?? null,
            db: $data['db'] ?? null,
            regle_id: $data['regle_id'] ?? null,
            motif: $data['motif'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            rapport: $data['rapport'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            regle_id: $data['regle_id'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
