<?php
declare(strict_types=1);

namespace Foncier\DTOs\Annf;

/** DTO FONCIER+ — ArchivageIn (module: annf) */
final class ArchivageIn
{
    public function __construct(
    public readonly ?string $type_archive = null,
    public readonly ?string $entite_id = null,
    public readonly ?string $entite_table = null,
    public readonly ?array $snapshot = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type_archive: $data['type_archive'] ?? null,
            entite_id: $data['entite_id'] ?? null,
            entite_table: $data['entite_table'] ?? null,
            snapshot: $data['snapshot'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
