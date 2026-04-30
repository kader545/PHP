<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — DelegationIn (module: admin) */
final class DelegationIn
{
    public function __construct(
    public readonly ?string $delegataire_id = null,
    public readonly string $type_delegation,
    public readonly ?string $domaine = null,
    public readonly string $date_fin,
    public readonly string $motif,
    public readonly ?mixed $region_concernee = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $delegation_id = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $entite_type = null,
    public readonly ?mixed $entite_id = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $pipeline_id = null,
    public readonly ?mixed $commentaire = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $integration_id = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    ) {
        if (strlen((string)$this->motif) < 5) throw new \InvalidArgumentException('motif min 5 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            delegataire_id: $data['delegataire_id'] ?? null,
            type_delegation: $data['type_delegation'] ?? null,
            domaine: $data['domaine'] ?? null,
            date_fin: $data['date_fin'] ?? null,
            motif: $data['motif'] ?? null,
            region_concernee: $data['region_concernee'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            delegation_id: $data['delegation_id'] ?? null,
            db: $data['db'] ?? null,
            entite_type: $data['entite_type'] ?? null,
            entite_id: $data['entite_id'] ?? null,
            db: $data['db'] ?? null,
            pipeline_id: $data['pipeline_id'] ?? null,
            commentaire: $data['commentaire'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            integration_id: $data['integration_id'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
