<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — Parcelle
 * Table : parcelles
 */
class Parcelle
{
    public ?string $id = null;
    public ?string $nicad = null;
    public ?string $commune_id = null;
    public ?string $region = null;
    public ?string $superficie_m2 = null;
    public ?string $statut = null;
    public ?string $geom = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'nicad' => \$row['nicad'] ?? null,
            'commune_id' => \$row['commune_id'] ?? null,
            'region' => \$row['region'] ?? null,
            'superficie_m2' => \$row['superficie_m2'] ?? null,
            'statut' => \$row['statut'] ?? null,
            'geom' => \$row['geom'] ?? null,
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
            'nicad' => \$this->nicad,
            'commune_id' => \$this->commune_id,
            'region' => \$this->region,
            'superficie_m2' => \$this->superficie_m2,
            'statut' => \$this->statut,
            'geom' => \$this->geom,
            'created_at' => \$this->created_at,
            'updated_at' => \$this->updated_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
