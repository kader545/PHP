<?php
declare(strict_types=1);

namespace Foncier\DTOs\CcfmV3;

/** DTO FONCIER+ — RapportAppreciationV3In (module: ccfm_v3) */
final class RapportAppreciationV3In
{
    public function __construct(
    public readonly string $verdict_global,
    public readonly ?array $points_conformite = null,
    public readonly ?array $anomalies_detectees = null,
    public readonly ?mixed $commentaire_auto = null,
    ) {
        if (strlen((string)$this->verdict_global) < 1) throw new \InvalidArgumentException('verdict_global min 1 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            verdict_global: $data['verdict_global'] ?? null,
            points_conformite: $data['points_conformite'] ?? null,
            anomalies_detectees: $data['anomalies_detectees'] ?? null,
            commentaire_auto: $data['commentaire_auto'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
