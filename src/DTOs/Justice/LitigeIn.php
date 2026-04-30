<?php
declare(strict_types=1);

namespace Foncier\DTOs\Justice;

/** DTO FONCIER+ — LitigeIn (module: justice) */
final class LitigeIn
{
    public function __construct(
    public readonly ?string $parcelle_id = null,
    public readonly ?string $rnp_parcelle_id = null,
    public readonly ?string $type_litige = null,
    public readonly ?string $autorite_saisie = null,
    public readonly string $description,
    public readonly ?mixed $plaignant_id = null,
    public readonly ?mixed $defendeur_id = null,
    public readonly ?string $greffe_id = null,
    ) {
        if (strlen((string)$this->description) < 20) throw new \InvalidArgumentException('description min 20 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            rnp_parcelle_id: $data['rnp_parcelle_id'] ?? null,
            type_litige: $data['type_litige'] ?? null,
            autorite_saisie: $data['autorite_saisie'] ?? null,
            description: $data['description'] ?? null,
            plaignant_id: $data['plaignant_id'] ?? null,
            defendeur_id: $data['defendeur_id'] ?? null,
            greffe_id: $data['greffe_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
