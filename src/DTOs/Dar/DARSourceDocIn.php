<?php
declare(strict_types=1);

namespace Foncier\DTOs\Dar;

/** DTO FONCIER+ — DARSourceDocIn (module: dar) */
final class DARSourceDocIn
{
    public function __construct(
    public readonly string $reference_doc,
    public readonly ?string $type_doc = null,
    public readonly ?mixed $geom_wkt = null,
    public readonly ?mixed $surface_m2 = null,
    public readonly ?mixed $date_document = null,
    public readonly ?string $qualite_scan = null,
    public readonly ?mixed $observations = null,
    ) {
        if (strlen((string)$this->reference_doc) < 3) throw new \InvalidArgumentException('reference_doc min 3 car');
        if ($this->surface_m2 !== null && $this->surface_m2 <= 0) throw new \InvalidArgumentException('surface_m2 > 0 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            reference_doc: $data['reference_doc'] ?? null,
            type_doc: $data['type_doc'] ?? null,
            geom_wkt: $data['geom_wkt'] ?? null,
            surface_m2: $data['surface_m2'] ?? null,
            date_document: $data['date_document'] ?? null,
            qualite_scan: $data['qualite_scan'] ?? null,
            observations: $data['observations'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
