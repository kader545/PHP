<?php
declare(strict_types=1);

namespace Foncier\DTOs\Justice;

/** DTO FONCIER+ — JusticeRNAFDecisionIn (module: justice) */
final class JusticeRNAFDecisionIn
{
    public function __construct(
    public readonly ?string $rnaf_workflow_id = null,
    public readonly ?string $decision_judiciaire_id = null,
    public readonly ?string $numero_decision = null,
    public readonly string $motif_decision,
    public readonly ?bool $retablit_rnaf = null,
    public readonly ?bool $annule_rnaf = null,
    public readonly ?bool $degele_parcelles = null,
    ) {
        if (strlen((string)$this->motif_decision) < 10) throw new \InvalidArgumentException('motif_decision min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rnaf_workflow_id: $data['rnaf_workflow_id'] ?? null,
            decision_judiciaire_id: $data['decision_judiciaire_id'] ?? null,
            numero_decision: $data['numero_decision'] ?? null,
            motif_decision: $data['motif_decision'] ?? null,
            retablit_rnaf: $data['retablit_rnaf'] ?? null,
            annule_rnaf: $data['annule_rnaf'] ?? null,
            degele_parcelles: $data['degele_parcelles'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
