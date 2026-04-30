<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — DecisionConflitIn (module: domaine) */
final class DecisionConflitIn
{
    public function __construct(
    public readonly ?string $type_decision = null,
    public readonly string $dispositif,
    public readonly ?mixed $beneficiaire_id = null,
    public readonly ?bool $gel_leve = null,
    ) {
        if (strlen((string)$this->dispositif) < 10) throw new \InvalidArgumentException('dispositif min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type_decision: $data['type_decision'] ?? null,
            dispositif: $data['dispositif'] ?? null,
            beneficiaire_id: $data['beneficiaire_id'] ?? null,
            gel_leve: $data['gel_leve'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
