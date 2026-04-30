<?php
declare(strict_types=1);

namespace Foncier\DTOs\Rnp;

/** DTO FONCIER+ — RNPLinkIn (module: rnp) */
final class RNPLinkIn
{
    public function __construct(
    public readonly ?string $rnp_demande_id = null,
    public readonly ?string $rnaf_id = null,
    public readonly ?mixed $parcelle_id = null,
    public readonly ?string $type_droit = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $Règle = null,
    public readonly ?mixed $rnp_demande_id = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rnp_demande_id: $data['rnp_demande_id'] ?? null,
            rnaf_id: $data['rnaf_id'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
            type_droit: $data['type_droit'] ?? null,
            payload: $data['payload'] ?? null,
            Règle: $data['Règle'] ?? null,
            rnp_demande_id: $data['rnp_demande_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
