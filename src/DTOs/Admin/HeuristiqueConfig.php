<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — HeuristiqueConfig (module: admin) */
final class HeuristiqueConfig
{
    public function __construct(
    public readonly string $heuristic_id,
    public readonly ?bool $actif = null,
    public readonly ?mixed $seuil_override = null,
    public readonly ?int $jours = null,
    public readonly ?mixed $heuristic_id = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?int $jours = null,
    public readonly ?mixed $db = null,
    ) {
        if (strlen((string)$this->heuristic_id) < 2) throw new \InvalidArgumentException('heuristic_id min 2 car');
        if ($this->jours !== null && $this->jours < 1) throw new \InvalidArgumentException('jours >= 1 requis');
        if ($this->jours !== null && $this->jours > 365) throw new \InvalidArgumentException('jours <= 365 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            heuristic_id: $data['heuristic_id'] ?? null,
            actif: $data['actif'] ?? null,
            seuil_override: $data['seuil_override'] ?? null,
            jours: $data['jours'] ?? null,
            heuristic_id: $data['heuristic_id'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            jours: $data['jours'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
