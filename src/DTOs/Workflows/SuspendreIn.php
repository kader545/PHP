<?php
declare(strict_types=1);

namespace Foncier\DTOs\Workflows;

/** DTO FONCIER+ — SuspendreIn (module: workflows) */
final class SuspendreIn
{
    public function __construct(
    public readonly string $motif,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $instance_id = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $type_workflow = null,
    public readonly ?mixed $statut = null,
    public readonly ?mixed $entite_id = null,
    public readonly ?mixed $en_retard = null,
    public readonly ?int $page = null,
    public readonly ?int $limit = null,
    public readonly ?mixed $db = null,
    public readonly ?array $params = null,
    public readonly ?mixed $instance_id = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $instance_id = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $instance_id = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $instance_id = null,
    public readonly ?mixed $db = null,
    ) {
        if (strlen((string)$this->motif) < 10) throw new \InvalidArgumentException('motif min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            motif: $data['motif'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            instance_id: $data['instance_id'] ?? null,
            db: $data['db'] ?? null,
            type_workflow: $data['type_workflow'] ?? null,
            statut: $data['statut'] ?? null,
            entite_id: $data['entite_id'] ?? null,
            en_retard: $data['en_retard'] ?? null,
            page: $data['page'] ?? null,
            limit: $data['limit'] ?? null,
            db: $data['db'] ?? null,
            params: $data['params'] ?? null,
            instance_id: $data['instance_id'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            instance_id: $data['instance_id'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            instance_id: $data['instance_id'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            instance_id: $data['instance_id'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
