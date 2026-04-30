<?php
declare(strict_types=1);

namespace Foncier\DTOs\Justice;

/** DTO FONCIER+ — ResolutionIn (module: justice) */
final class ResolutionIn
{
    public function __construct(
    public readonly ?string $decision_reference = null,
    public readonly string $num_jugement,
    public readonly ?string $greffe_id = null,
    public readonly ?mixed $motif_resolution = null,
    ) {
        if (strlen((string)$this->num_jugement) < 3) throw new \InvalidArgumentException('num_jugement min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            decision_reference: $data['decision_reference'] ?? null,
            num_jugement: $data['num_jugement'] ?? null,
            greffe_id: $data['greffe_id'] ?? null,
            motif_resolution: $data['motif_resolution'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
