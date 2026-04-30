<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — WorkflowInstance
 * Table : workflow_instances
 */
class WorkflowInstance
{
    public ?string $id = null;
    public ?string $workflow_code = null;
    public ?string $statut = null;
    public ?string $etape_courante = null;
    public ?string $entite_type = null;
    public ?string $entite_id = null;
    public ?string $created_by = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'workflow_code' => \$row['workflow_code'] ?? null,
            'statut' => \$row['statut'] ?? null,
            'etape_courante' => \$row['etape_courante'] ?? null,
            'entite_type' => \$row['entite_type'] ?? null,
            'entite_id' => \$row['entite_id'] ?? null,
            'created_by' => \$row['created_by'] ?? null,
            'created_at' => \$row['created_at'] ?? null,
            'updated_at' => \$row['updated_at'] ?? null,
        ] as $key => $val) {
            $m->$key = $val !== null ? (string)$val : null;
        }
        return $m;
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => \$this->id,
            'workflow_code' => \$this->workflow_code,
            'statut' => \$this->statut,
            'etape_courante' => \$this->etape_courante,
            'entite_type' => \$this->entite_type,
            'entite_id' => \$this->entite_id,
            'created_by' => \$this->created_by,
            'created_at' => \$this->created_at,
            'updated_at' => \$this->updated_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
