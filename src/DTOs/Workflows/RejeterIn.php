<?php
declare(strict_types=1);

namespace Foncier\DTOs\Workflows;

/** DTO FONCIER+ — RejeterIn (module: workflows) */
final class RejeterIn
{
    public function __construct(
    public readonly string $motif,
    ) {
        if (strlen((string)$this->motif) < 10) throw new \InvalidArgumentException('motif min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            motif: $data['motif'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
