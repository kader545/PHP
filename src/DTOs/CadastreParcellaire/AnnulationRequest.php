<?php
declare(strict_types=1);

namespace Foncier\DTOs\CadastreParcellaire;

/** DTO FONCIER+ — AnnulationRequest (module: cadastre_parcellaire) */
final class AnnulationRequest
{
    public function __construct(
    public readonly string $motif,
    public readonly string $base_juridique,
    public readonly ?string $preuve_document_path = null,
    public readonly string $valideur2_id,
    ) {
        if (strlen((string)$this->motif) < 20) throw new \InvalidArgumentException('motif min 20 car');
        if (strlen((string)$this->base_juridique) < 5) throw new \InvalidArgumentException('base_juridique min 5 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            motif: $data['motif'] ?? null,
            base_juridique: $data['base_juridique'] ?? null,
            preuve_document_path: $data['preuve_document_path'] ?? null,
            valideur2_id: $data['valideur2_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
