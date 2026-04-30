<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — BguParcel
 * Table : bgu_parcel_status
 */
class BguParcel
{
    public ?string $id = null;
    public ?string $parcelle_id = null;
    public ?string $geom = null;
    public ?string $statut = null;
    public ?string $scellement_hash = null;
    public ?string $created_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'parcelle_id' => \$row['parcelle_id'] ?? null,
            'geom' => \$row['geom'] ?? null,
            'statut' => \$row['statut'] ?? null,
            'scellement_hash' => \$row['scellement_hash'] ?? null,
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
            'geom' => \$this->geom,
            'statut' => \$this->statut,
            'scellement_hash' => \$this->scellement_hash,
            'created_at' => \$this->created_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
