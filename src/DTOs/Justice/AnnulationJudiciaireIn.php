<?php
declare(strict_types=1);

namespace Foncier\DTOs\Justice;

/** DTO FONCIER+ — AnnulationJudiciaireIn (module: justice) */
final class AnnulationJudiciaireIn
{
    public function __construct(
    public readonly ?string $parcelle_id = null,
    public readonly ?string $decision_id = null,
    public readonly ?string $num_jugement = null,
    public readonly ?string $greffe_id = null,
    public readonly string $motif,
    public readonly ?string $type_annulation = null,
    public readonly ?string $type_objet = null,
    public readonly ?mixed $reference_objet = null,
    ) {
        if (strlen((string)$this->motif) < 10) throw new \InvalidArgumentException('motif min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parcelle_id: $data['parcelle_id'] ?? null,
            decision_id: $data['decision_id'] ?? null,
            num_jugement: $data['num_jugement'] ?? null,
            greffe_id: $data['greffe_id'] ?? null,
            motif: $data['motif'] ?? null,
            type_annulation: $data['type_annulation'] ?? null,
            type_objet: $data['type_objet'] ?? null,
            reference_objet: $data['reference_objet'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
