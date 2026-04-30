<?php
declare(strict_types=1);

namespace Foncier\DTOs\JournalOfficiel;

/** DTO FONCIER+ — VersionRNAFIn (module: journal_officiel) */
final class VersionRNAFIn
{
    public function __construct(
    public readonly ?string $rnaf_id = null,
    public readonly ?mixed $rnaf_workflow_id = null,
    public readonly string $motif_modification,
    public readonly ?array $snapshot_rnaf = null,
    ) {
        if (strlen((string)$this->motif_modification) < 10) throw new \InvalidArgumentException('motif_modification min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rnaf_id: $data['rnaf_id'] ?? null,
            rnaf_workflow_id: $data['rnaf_workflow_id'] ?? null,
            motif_modification: $data['motif_modification'] ?? null,
            snapshot_rnaf: $data['snapshot_rnaf'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
