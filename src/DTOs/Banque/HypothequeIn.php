<?php
declare(strict_types=1);

namespace Foncier\DTOs\Banque;

/** DTO FONCIER+ — HypothequeIn (module: banque) */
final class HypothequeIn
{
    public function __construct(
    public readonly ?string $parcelle_id = null,
    public readonly ?string $banque_id = null,
    public readonly ?string $rnp_parcelle_id = null,
    public readonly ?string $rnaf_id = null,
    public readonly ?string $debiteur_id = null,
    public readonly float $montant_fcfa,
    public readonly int $duree_mois,
    public readonly ?mixed $taux_interet = null,
    public readonly ?string $reference_contrat = null,
    public readonly ?mixed $ccfm_validation_id = null,
    ) {
        if ($this->montant_fcfa !== null && $this->montant_fcfa <= 0) throw new \InvalidArgumentException('montant_fcfa > 0 requis');
        if ($this->duree_mois !== null && $this->duree_mois < 1) throw new \InvalidArgumentException('duree_mois >= 1 requis');
        if ($this->duree_mois !== null && $this->duree_mois > 360) throw new \InvalidArgumentException('duree_mois <= 360 requis');
        if ($this->taux_interet !== null && $this->taux_interet < 0) throw new \InvalidArgumentException('taux_interet >= 0 requis');
        if ($this->taux_interet !== null && $this->taux_interet > 100) throw new \InvalidArgumentException('taux_interet <= 100 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            banque_id: $data['banque_id'] ?? null,
            rnp_parcelle_id: $data['rnp_parcelle_id'] ?? null,
            rnaf_id: $data['rnaf_id'] ?? null,
            debiteur_id: $data['debiteur_id'] ?? null,
            montant_fcfa: $data['montant_fcfa'] ?? null,
            duree_mois: $data['duree_mois'] ?? null,
            taux_interet: $data['taux_interet'] ?? null,
            reference_contrat: $data['reference_contrat'] ?? null,
            ccfm_validation_id: $data['ccfm_validation_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
