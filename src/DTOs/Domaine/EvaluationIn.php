<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — EvaluationIn (module: domaine) */
final class EvaluationIn
{
    public function __construct(
    public readonly float $valeur_officielle_fcfa,
    public readonly ?mixed $valeur_marche_fcfa = null,
    public readonly float $indemnite_proposee_fcfa,
    public readonly ?string $expert_evaluateur = null,
    ) {
        if ($this->valeur_officielle_fcfa !== null && $this->valeur_officielle_fcfa <= 0) throw new \InvalidArgumentException('valeur_officielle_fcfa > 0 requis');
        if ($this->indemnite_proposee_fcfa !== null && $this->indemnite_proposee_fcfa <= 0) throw new \InvalidArgumentException('indemnite_proposee_fcfa > 0 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            valeur_officielle_fcfa: $data['valeur_officielle_fcfa'] ?? null,
            valeur_marche_fcfa: $data['valeur_marche_fcfa'] ?? null,
            indemnite_proposee_fcfa: $data['indemnite_proposee_fcfa'] ?? null,
            expert_evaluateur: $data['expert_evaluateur'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
