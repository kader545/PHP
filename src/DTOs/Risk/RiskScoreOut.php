<?php
declare(strict_types=1);

namespace Foncier\DTOs\Risk;

/** DTO FONCIER+ — RiskScoreOut (module: risk) */
final class RiskScoreOut
{
    public function __construct(
    public readonly ?mixed $parcelle_id = null,
    public readonly ?array $facteurs = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            facteurs: $data['facteurs'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
