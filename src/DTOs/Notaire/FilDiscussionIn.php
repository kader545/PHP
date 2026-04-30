<?php
declare(strict_types=1);

namespace Foncier\DTOs\Notaire;

/** DTO FONCIER+ — FilDiscussionIn (module: notaire) */
final class FilDiscussionIn
{
    public function __construct(
    public readonly string $sujet,
    public readonly ?string $type_fil = null,
    public readonly ?mixed $chambre_notariale = null,
    public readonly ?mixed $parcelle_id = null,
    public readonly ?mixed $dossier_ref = null,
    public readonly ?array $participants_ids = null,
    ) {
        if (strlen((string)$this->sujet) < 3) throw new \InvalidArgumentException('sujet min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            sujet: $data['sujet'] ?? null,
            type_fil: $data['type_fil'] ?? null,
            chambre_notariale: $data['chambre_notariale'] ?? null,
            parcelle_id: $data['parcelle_id'] ?? null,
            dossier_ref: $data['dossier_ref'] ?? null,
            participants_ids: $data['participants_ids'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
