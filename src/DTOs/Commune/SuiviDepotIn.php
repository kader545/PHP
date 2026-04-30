<?php
declare(strict_types=1);

namespace Foncier\DTOs\Commune;

/** DTO FONCIER+ — SuiviDepotIn (module: commune) */
final class SuiviDepotIn
{
    public function __construct(
    public readonly ?string $statut_suivi = null,
    public readonly ?mixed $note = null,
    public readonly ?mixed $transmis_a = null,
    public readonly ?mixed $module_destinataire = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            statut_suivi: $data['statut_suivi'] ?? null,
            note: $data['note'] ?? null,
            transmis_a: $data['transmis_a'] ?? null,
            module_destinataire: $data['module_destinataire'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
