<?php
declare(strict_types=1);

namespace Foncier\DTOs\JournalOfficiel;

/** DTO FONCIER+ — ParutionIn (module: journal_officiel) */
final class ParutionIn
{
    public function __construct(
    public readonly ?string $numero_jo = null,
    public readonly ?mixed $date_parution = null,
    public readonly ?string $type_contenu = null,
    public readonly ?string $entite_ref_id = null,
    public readonly ?string $entite_ref_type = null,
    public readonly ?mixed $extrait_texte = null,
    public readonly ?mixed $rnaf_id = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            numero_jo: $data['numero_jo'] ?? null,
            date_parution: $data['date_parution'] ?? null,
            type_contenu: $data['type_contenu'] ?? null,
            entite_ref_id: $data['entite_ref_id'] ?? null,
            entite_ref_type: $data['entite_ref_type'] ?? null,
            extrait_texte: $data['extrait_texte'] ?? null,
            rnaf_id: $data['rnaf_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
