<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — SimulationBatchIn (module: admin) */
final class SimulationBatchIn
{
    public function __construct(
    public readonly array $scenarios,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $simulation_id = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $operation_type = null,
    public readonly ?mixed $statut = null,
    public readonly ?int $limite = null,
    public readonly ?mixed $db = null,
    public readonly ?array $params = null,
    public readonly ?mixed $db = null,
    public readonly ?array $rapport = null,
    public readonly ?int $jours = null,
    public readonly ?mixed $db = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            scenarios: $data['scenarios'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            simulation_id: $data['simulation_id'] ?? null,
            db: $data['db'] ?? null,
            operation_type: $data['operation_type'] ?? null,
            statut: $data['statut'] ?? null,
            limite: $data['limite'] ?? null,
            db: $data['db'] ?? null,
            params: $data['params'] ?? null,
            db: $data['db'] ?? null,
            rapport: $data['rapport'] ?? null,
            jours: $data['jours'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
