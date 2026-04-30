<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — LitigeFoncier
 * Table : litiges_fonciers
 */
class LitigeFoncier
{
    public ?string $id = null;
    public ?string $parcelle_id = null;
    public ?string $demandeur = null;
    public ?string $defendeur = null;
    public ?string $motif = null;
    public ?string $statut = null;
    public ?string $tgi_id = null;
    public ?string $created_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'parcelle_id' => \$row['parcelle_id'] ?? null,
            'demandeur' => \$row['demandeur'] ?? null,
            'defendeur' => \$row['defendeur'] ?? null,
            'motif' => \$row['motif'] ?? null,
            'statut' => \$row['statut'] ?? null,
            'tgi_id' => \$row['tgi_id'] ?? null,
            'created_at' => \$row['created_at'] ?? null,
        ] as $key => $val) {
            $m->$key = $val !== null ? (string)$val : null;
        }
        return $m;
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => \$this->id,
            'parcelle_id' => \$this->parcelle_id,
            'demandeur' => \$this->demandeur,
            'defendeur' => \$this->defendeur,
            'motif' => \$this->motif,
            'statut' => \$this->statut,
            'tgi_id' => \$this->tgi_id,
            'created_at' => \$this->created_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
