<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — RnafWorkflow
 * Table : rnaf_workflow
 */
class RnafWorkflow
{
    public ?string $id = null;
    public ?string $code_rnaf = null;
    public ?string $arrete_id = null;
    public ?string $jo_id = null;
    public ?string $statut = null;
    public ?string $region = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'code_rnaf' => \$row['code_rnaf'] ?? null,
            'arrete_id' => \$row['arrete_id'] ?? null,
            'jo_id' => \$row['jo_id'] ?? null,
            'statut' => \$row['statut'] ?? null,
            'region' => \$row['region'] ?? null,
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
            'code_rnaf' => \$this->code_rnaf,
            'arrete_id' => \$this->arrete_id,
            'jo_id' => \$this->jo_id,
            'statut' => \$this->statut,
            'region' => \$this->region,
            'created_at' => \$this->created_at,
            'updated_at' => \$this->updated_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
