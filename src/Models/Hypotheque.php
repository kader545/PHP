<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — Hypotheque
 * Table : hypotheques
 */
class Hypotheque
{
    public ?string $id = null;
    public ?string $parcelle_id = null;
    public ?string $banque_id = null;
    public ?string $montant_pret = null;
    public ?string $taux_interet = null;
    public ?string $duree_mois = null;
    public ?string $type_hypotheque = null;
    public ?string $statut = null;
    public ?string $nus_ccfm = null;
    public ?string $created_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'parcelle_id' => \$row['parcelle_id'] ?? null,
            'banque_id' => \$row['banque_id'] ?? null,
            'montant_pret' => \$row['montant_pret'] ?? null,
            'taux_interet' => \$row['taux_interet'] ?? null,
            'duree_mois' => \$row['duree_mois'] ?? null,
            'type_hypotheque' => \$row['type_hypotheque'] ?? null,
            'statut' => \$row['statut'] ?? null,
            'nus_ccfm' => \$row['nus_ccfm'] ?? null,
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
            'banque_id' => \$this->banque_id,
            'montant_pret' => \$this->montant_pret,
            'taux_interet' => \$this->taux_interet,
            'duree_mois' => \$this->duree_mois,
            'type_hypotheque' => \$this->type_hypotheque,
            'statut' => \$this->statut,
            'nus_ccfm' => \$this->nus_ccfm,
            'created_at' => \$this->created_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
