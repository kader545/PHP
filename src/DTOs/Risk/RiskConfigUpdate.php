<?php
declare(strict_types=1);

namespace Foncier\DTOs\Risk;

/** DTO FONCIER+ — RiskConfigUpdate (module: risk) */
final class RiskConfigUpdate
{
    public function __construct(
    public readonly ?string $valeur = null,
    public readonly ?mixed $cle = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $parcelle_id = null,
    public readonly ?mixed $operation_type = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $Retourne = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            valeur: $data['valeur'] ?? null,
            cle: $data['cle'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
            operation_type: $data['operation_type'] ?? null,
            db: $data['db'] ?? null,
            Retourne: $data['Retourne'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
