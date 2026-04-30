<?php
declare(strict_types=1);

namespace Foncier\DTOs\Urbanisme;

/** DTO FONCIER+ — ArreteCreateIn (module: urbanisme) */
final class ArreteCreateIn
{
    public function __construct(
    public readonly ?string $commune_id = null,
    public readonly string $numero_arrete,
    public readonly ?string $code_arrete = null,
    public readonly ?mixed $date_signature = null,
    public readonly ?mixed $objet = null,
    ) {
        if (strlen((string)$this->numero_arrete) < 3) throw new \InvalidArgumentException('numero_arrete min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            commune_id: $data['commune_id'] ?? null,
            numero_arrete: $data['numero_arrete'] ?? null,
            code_arrete: $data['code_arrete'] ?? null,
            date_signature: $data['date_signature'] ?? null,
            objet: $data['objet'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
