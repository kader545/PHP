<?php
declare(strict_types=1);

namespace Foncier\DTOs\CcfmV3;

/** DTO FONCIER+ — DemarrerVisiteIn (module: ccfm_v3) */
final class DemarrerVisiteIn
{
    public function __construct(
    public readonly ?mixed $notes_depart = null,
    public readonly ?mixed $gps_depart_lat = null,
    public readonly ?mixed $gps_depart_lon = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            notes_depart: $data['notes_depart'] ?? null,
            gps_depart_lat: $data['gps_depart_lat'] ?? null,
            gps_depart_lon: $data['gps_depart_lon'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
