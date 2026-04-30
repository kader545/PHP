<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — EtudeTechniqueIn (module: domaine) */
final class EtudeTechniqueIn
{
    public function __construct(
    public readonly ?string $lotissement_id = null,
    public readonly ?string $bureau_etudes = null,
    public readonly ?mixed $surface_nette_m2 = null,
    public readonly ?mixed $surface_voirie_m2 = null,
    public readonly ?mixed $surface_equipements_m2 = null,
    public readonly ?mixed $densite_prevue = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            lotissement_id: $data['lotissement_id'] ?? null,
            bureau_etudes: $data['bureau_etudes'] ?? null,
            surface_nette_m2: $data['surface_nette_m2'] ?? null,
            surface_voirie_m2: $data['surface_voirie_m2'] ?? null,
            surface_equipements_m2: $data['surface_equipements_m2'] ?? null,
            densite_prevue: $data['densite_prevue'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
