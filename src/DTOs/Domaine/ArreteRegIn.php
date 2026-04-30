<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — ArreteRegIn (module: domaine) */
final class ArreteRegIn
{
    public function __construct(
    public readonly ?string $numero_arrete = null,
    public readonly ?mixed $date_arrete = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            numero_arrete: $data['numero_arrete'] ?? null,
            date_arrete: $data['date_arrete'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
