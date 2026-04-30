<?php
declare(strict_types=1);

namespace Foncier\DTOs\CcfmV3;

/** DTO FONCIER+ — ArchiverV3In (module: ccfm_v3) */
final class ArchiverV3In
{
    public function __construct(
    public readonly ?mixed $observations = null,
    public readonly ?bool $confirmer_integrite = null,
    ) {
        if (strlen((string)$this->observations) < 5) throw new \InvalidArgumentException('observations min 5 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            observations: $data['observations'] ?? null,
            confirmer_integrite: $data['confirmer_integrite'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
