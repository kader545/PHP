<?php
declare(strict_types=1);

namespace Foncier\DTOs\Banque;

/** DTO FONCIER+ — AutorisationBancaireIn (module: banque) */
final class AutorisationBancaireIn
{
    public function __construct(
    public readonly ?string $hypotheque_dossier_id = null,
    public readonly ?string $type_operation = null,
    public readonly ?mixed $conditions = null,
    public readonly ?mixed $montant_garanti_fcfa = null,
    public readonly ?mixed $valide_jusqu_au = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            hypotheque_dossier_id: $data['hypotheque_dossier_id'] ?? null,
            type_operation: $data['type_operation'] ?? null,
            conditions: $data['conditions'] ?? null,
            montant_garanti_fcfa: $data['montant_garanti_fcfa'] ?? null,
            valide_jusqu_au: $data['valide_jusqu_au'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
