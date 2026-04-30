<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — ProjetPublicIn (module: domaine) */
final class ProjetPublicIn
{
    public function __construct(
    public readonly string $nom_projet,
    public readonly ?string $type_projet = null,
    public readonly ?string $arrete_dut_ref = null,
    public readonly ?mixed $date_dut = null,
    public readonly ?mixed $budget_fcfa = null,
    public readonly ?mixed $date_fin_prevue = null,
    ) {
        if (strlen((string)$this->nom_projet) < 3) throw new \InvalidArgumentException('nom_projet min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            nom_projet: $data['nom_projet'] ?? null,
            type_projet: $data['type_projet'] ?? null,
            arrete_dut_ref: $data['arrete_dut_ref'] ?? null,
            date_dut: $data['date_dut'] ?? null,
            budget_fcfa: $data['budget_fcfa'] ?? null,
            date_fin_prevue: $data['date_fin_prevue'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
