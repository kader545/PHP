<?php
declare(strict_types=1);

namespace Foncier\DTOs\Notaire;

/** DTO FONCIER+ — HeritierIn (module: notaire) */
final class HeritierIn
{
    public function __construct(
    public readonly ?string $succession_id = null,
    public readonly ?string $heritier_id = null,
    public readonly ?string $lien_parente = null,
    public readonly float $part_pct,
    ) {
        if ($this->part_pct !== null && $this->part_pct <= 0) throw new \InvalidArgumentException('part_pct > 0 requis');
        if ($this->part_pct !== null && $this->part_pct > 100) throw new \InvalidArgumentException('part_pct <= 100 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            succession_id: $data['succession_id'] ?? null,
            heritier_id: $data['heritier_id'] ?? null,
            lien_parente: $data['lien_parente'] ?? null,
            part_pct: $data['part_pct'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
