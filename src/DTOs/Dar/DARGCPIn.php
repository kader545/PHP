<?php
declare(strict_types=1);

namespace Foncier\DTOs\Dar;

/** DTO FONCIER+ — DARGCPIn (module: dar) */
final class DARGCPIn
{
    public function __construct(
    public readonly ?float $source_x = null,
    public readonly ?float $source_y = null,
    public readonly ?float $cible_lon = null,
    public readonly ?float $cible_lat = null,
    public readonly ?mixed $precision_m = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            source_x: $data['source_x'] ?? null,
            source_y: $data['source_y'] ?? null,
            cible_lon: $data['cible_lon'] ?? null,
            cible_lat: $data['cible_lat'] ?? null,
            precision_m: $data['precision_m'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
