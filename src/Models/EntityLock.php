<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — EntityLock
 * Table : entity_lock
 */
class EntityLock
{
    public ?string $id = null;
    public ?string $entite_type = null;
    public ?string $entite_id = null;
    public ?string $locked_by = null;
    public ?string $locked_at = null;
    public ?string $actif = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'entite_type' => \$row['entite_type'] ?? null,
            'entite_id' => \$row['entite_id'] ?? null,
            'locked_by' => \$row['locked_by'] ?? null,
            'locked_at' => \$row['locked_at'] ?? null,
            'actif' => \$row['actif'] ?? null,
        ] as $key => $val) {
            $m->$key = $val !== null ? (string)$val : null;
        }
        return $m;
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => \$this->id,
            'entite_type' => \$this->entite_type,
            'entite_id' => \$this->entite_id,
            'locked_by' => \$this->locked_by,
            'locked_at' => \$this->locked_at,
            'actif' => \$this->actif,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
