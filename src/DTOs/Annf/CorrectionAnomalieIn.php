<?php
declare(strict_types=1);

namespace Foncier\DTOs\Annf;

/** DTO FONCIER+ — CorrectionAnomalieIn (module: annf) */
final class CorrectionAnomalieIn
{
    public function __construct(
    public readonly string $motif_correction,
    ) {
        if (strlen((string)$this->motif_correction) < 10) throw new \InvalidArgumentException('motif_correction min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            motif_correction: $data['motif_correction'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
