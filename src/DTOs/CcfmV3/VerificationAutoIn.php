<?php
declare(strict_types=1);

namespace Foncier\DTOs\CcfmV3;

/** DTO FONCIER+ — VerificationAutoIn (module: ccfm_v3) */
final class VerificationAutoIn
{
    public function __construct(
    public readonly ?bool $force_refresh = null,
    public readonly ?int $timeout_sec = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            force_refresh: $data['force_refresh'] ?? null,
            timeout_sec: $data['timeout_sec'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
