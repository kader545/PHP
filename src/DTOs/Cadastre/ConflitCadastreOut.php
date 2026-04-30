<?php
declare(strict_types=1);

namespace Foncier\DTOs\Cadastre;

/** DTO FONCIER+ — ConflitCadastreOut (module: cadastre) */
final class ConflitCadastreOut
{
    public function __construct(
    public readonly ?string $id = null,
    public readonly ?mixed $type_conflit = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            type_conflit: $data['type_conflit'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
