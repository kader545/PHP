<?php
declare(strict_types=1);

namespace Foncier\DTOs\JournalOfficiel;

/** DTO FONCIER+ — PublicationRNAFIn (module: journal_officiel) */
final class PublicationRNAFIn
{
    public function __construct(
    public readonly ?string $rnaf_workflow_id = null,
    public readonly ?string $numero_jo = null,
    public readonly mixed $date_parution,
    public readonly ?mixed $extrait_texte = null,
    ) {
        if (strlen((string)$this->extrait_texte) < 10) throw new \InvalidArgumentException('extrait_texte min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rnaf_workflow_id: $data['rnaf_workflow_id'] ?? null,
            numero_jo: $data['numero_jo'] ?? null,
            date_parution: $data['date_parution'] ?? null,
            extrait_texte: $data['extrait_texte'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
