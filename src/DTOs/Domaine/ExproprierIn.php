<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — ExproprierIn (module: domaine) */
final class ExproprierIn
{
    public function __construct(
    public readonly ?string $projet_id = null,
    public readonly ?string $parcelle_id = null,
    public readonly ?string $proprietaire_id = null,
    public readonly float $surface_expropriee_m2,
    public readonly ?bool $est_partielle = null,
    ) {
        if ($this->surface_expropriee_m2 !== null && $this->surface_expropriee_m2 <= 0) throw new \InvalidArgumentException('surface_expropriee_m2 > 0 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            projet_id: $data['projet_id'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
            proprietaire_id: $data['proprietaire_id'] ?? null,
            surface_expropriee_m2: $data['surface_expropriee_m2'] ?? null,
            est_partielle: $data['est_partielle'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
