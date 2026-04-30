<?php
declare(strict_types=1);

namespace Foncier\DTOs\Annf;

/** DTO FONCIER+ — IndicateurIn (module: annf) */
final class IndicateurIn
{
    public function __construct(
    public readonly ?string $type_indicateur = null,
    public readonly ?float $valeur = null,
    public readonly string $unite,
    public readonly ?mixed $region_id = null,
    public readonly ?mixed $commune_id = null,
    public readonly string $periode,
    public readonly ?mixed $methode_calcul = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type_indicateur: $data['type_indicateur'] ?? null,
            valeur: $data['valeur'] ?? null,
            unite: $data['unite'] ?? null,
            region_id: $data['region_id'] ?? null,
            commune_id: $data['commune_id'] ?? null,
            periode: $data['periode'] ?? null,
            methode_calcul: $data['methode_calcul'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
