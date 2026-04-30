<?php
declare(strict_types=1);

namespace Foncier\DTOs\Bgu;

/** DTO FONCIER+ — BGUGeomScellerIn (module: bgu) */
final class BGUGeomScellerIn
{
    public function __construct(
    public readonly ?mixed $blockchain_hash = null,
    public readonly ?string $blockchain_network = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            blockchain_hash: $data['blockchain_hash'] ?? null,
            blockchain_network: $data['blockchain_network'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
