<?php
declare(strict_types=1);

namespace Foncier\DTOs\JournalOfficiel;

/** DTO FONCIER+ — PublicationBatchIn (module: journal_officiel) */
final class PublicationBatchIn
{
    public function __construct(
    public readonly ?string $numero_jo = null,
    public readonly mixed $date_parution,
    public readonly ?array $rnaf_workflow_ids = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            numero_jo: $data['numero_jo'] ?? null,
            date_parution: $data['date_parution'] ?? null,
            rnaf_workflow_ids: $data['rnaf_workflow_ids'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
