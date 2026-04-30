<?php
declare(strict_types=1);

namespace Foncier\DTOs\Annf;

/** DTO FONCIER+ — AnomalieIn (module: annf) */
final class AnomalieIn
{
    public function __construct(
    public readonly ?string $type_anomalie = null,
    public readonly ?string $gravite = null,
    public readonly ?mixed $parcelle_id = null,
    public readonly ?mixed $entite_type = null,
    public readonly ?mixed $entite_id = null,
    public readonly ?mixed $nicad = null,
    public readonly string $description,
    public readonly ?mixed $valeur_mesuree = null,
    public readonly ?mixed $action_requise = null,
    ) {
        if (strlen((string)$this->description) < 10) throw new \InvalidArgumentException('description min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type_anomalie: $data['type_anomalie'] ?? null,
            gravite: $data['gravite'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
            entite_type: $data['entite_type'] ?? null,
            entite_id: $data['entite_id'] ?? null,
            nicad: $data['nicad'] ?? null,
            description: $data['description'] ?? null,
            valeur_mesuree: $data['valeur_mesuree'] ?? null,
            action_requise: $data['action_requise'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
