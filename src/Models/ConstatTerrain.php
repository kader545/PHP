<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — ConstatTerrain
 * Table : constats_terrain
 */
class ConstatTerrain
{
    public ?string $id = null;
    public ?string $parcelle_id = null;
    public ?string $topographe_id = null;
    public ?string $superficie_mesuree_m2 = null;
    public ?string $gps_latitude = null;
    public ?string $gps_longitude = null;
    public ?string $concordance_gps = null;
    public ?string $decision = null;
    public ?string $motif_refus = null;
    public ?string $created_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'parcelle_id' => \$row['parcelle_id'] ?? null,
            'topographe_id' => \$row['topographe_id'] ?? null,
            'superficie_mesuree_m2' => \$row['superficie_mesuree_m2'] ?? null,
            'gps_latitude' => \$row['gps_latitude'] ?? null,
            'gps_longitude' => \$row['gps_longitude'] ?? null,
            'concordance_gps' => \$row['concordance_gps'] ?? null,
            'decision' => \$row['decision'] ?? null,
            'motif_refus' => \$row['motif_refus'] ?? null,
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
            'topographe_id' => \$this->topographe_id,
            'superficie_mesuree_m2' => \$this->superficie_mesuree_m2,
            'gps_latitude' => \$this->gps_latitude,
            'gps_longitude' => \$this->gps_longitude,
            'concordance_gps' => \$this->concordance_gps,
            'decision' => \$this->decision,
            'motif_refus' => \$this->motif_refus,
            'created_at' => \$this->created_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
