<?php
declare(strict_types=1);

namespace Foncier\DTOs\Dar;

/** DTO FONCIER+ — DARMigrationIn (module: dar) */
final class DARMigrationIn
{
    public function __construct(
    public readonly ?string $module_source = null,
    public readonly string $source,
    public readonly string $description,
    public readonly ?mixed $periode_couverte = null,
    public readonly ?mixed $region = null,
    public readonly ?mixed $volume_estime = null,
    ) {
        if (strlen((string)$this->description) < 10) throw new \InvalidArgumentException('description min 10 car');
        if ($this->volume_estime !== null && $this->volume_estime < 1) throw new \InvalidArgumentException('volume_estime >= 1 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            module_source: $data['module_source'] ?? null,
            source: $data['source'] ?? null,
            description: $data['description'] ?? null,
            periode_couverte: $data['periode_couverte'] ?? null,
            region: $data['region'] ?? null,
            volume_estime: $data['volume_estime'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
