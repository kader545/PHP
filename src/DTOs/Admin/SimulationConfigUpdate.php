<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — SimulationConfigUpdate (module: admin) */
final class SimulationConfigUpdate
{
    public function __construct(
    public readonly string $valeur,
    public readonly ?mixed $cle = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    ) {
        if (strlen((string)$this->valeur) < 1) throw new \InvalidArgumentException('valeur min 1 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            valeur: $data['valeur'] ?? null,
            cle: $data['cle'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
