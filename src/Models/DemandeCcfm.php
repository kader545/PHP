<?php
declare(strict_types=1);

namespace Foncier\Models;

/**
 * Modèle FONCIER+ — DemandeCcfm
 * Table : demandes_ccfm
 */
class DemandeCcfm
{
    public ?string $id = null;
    public ?string $nus = null;
    public ?string $nom_prenom = null;
    public ?string $nip_passeport = null;
    public ?string $date_naissance = null;
    public ?string $adresse = null;
    public ?string $telephone = null;
    public ?string $localite = null;
    public ?string $lot = null;
    public ?string $parcelle = null;
    public ?string $superficie_m2 = null;
    public ?string $mode_paiement = null;
    public ?string $reference_paiement = null;
    public ?string $etat = null;
    public ?string $region = null;
    public ?string $agent_id = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public static function fromArray(array $row): self
    {
        $m = new self();
        foreach ([
            'id' => \$row['id'] ?? null,
            'nus' => \$row['nus'] ?? null,
            'nom_prenom' => \$row['nom_prenom'] ?? null,
            'nip_passeport' => \$row['nip_passeport'] ?? null,
            'date_naissance' => \$row['date_naissance'] ?? null,
            'adresse' => \$row['adresse'] ?? null,
            'telephone' => \$row['telephone'] ?? null,
            'localite' => \$row['localite'] ?? null,
            'lot' => \$row['lot'] ?? null,
            'parcelle' => \$row['parcelle'] ?? null,
            'superficie_m2' => \$row['superficie_m2'] ?? null,
            'mode_paiement' => \$row['mode_paiement'] ?? null,
            'reference_paiement' => \$row['reference_paiement'] ?? null,
            'etat' => \$row['etat'] ?? null,
            'region' => \$row['region'] ?? null,
            'agent_id' => \$row['agent_id'] ?? null,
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
            'nus' => \$this->nus,
            'nom_prenom' => \$this->nom_prenom,
            'nip_passeport' => \$this->nip_passeport,
            'date_naissance' => \$this->date_naissance,
            'adresse' => \$this->adresse,
            'telephone' => \$this->telephone,
            'localite' => \$this->localite,
            'lot' => \$this->lot,
            'parcelle' => \$this->parcelle,
            'superficie_m2' => \$this->superficie_m2,
            'mode_paiement' => \$this->mode_paiement,
            'reference_paiement' => \$this->reference_paiement,
            'etat' => \$this->etat,
            'region' => \$this->region,
            'agent_id' => \$this->agent_id,
            'created_at' => \$this->created_at,
            'updated_at' => \$this->updated_at,
        ], fn($v) => $v !== null);
    }

    public function getId(): ?string { return $this->id; }
}
