<?php
declare(strict_types=1);

namespace Foncier\DTOs\Commune;

/** DTO FONCIER+ — MandatEluIn (module: commune) */
final class MandatEluIn
{
    public function __construct(
    public readonly ?string $user_id = null,
    public readonly ?string $commune_id = null,
    public readonly ?string $fonction = null,
    public readonly ?mixed $date_debut_mandat = null,
    public readonly ?mixed $date_fin_mandat = null,
    public readonly string $acte_election_ref,
    public readonly ?mixed $proces_verbal_url = null,
    ) {
        if (strlen((string)$this->acte_election_ref) < 3) throw new \InvalidArgumentException('acte_election_ref min 3 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            user_id: $data['user_id'] ?? null,
            commune_id: $data['commune_id'] ?? null,
            fonction: $data['fonction'] ?? null,
            date_debut_mandat: $data['date_debut_mandat'] ?? null,
            date_fin_mandat: $data['date_fin_mandat'] ?? null,
            acte_election_ref: $data['acte_election_ref'] ?? null,
            proces_verbal_url: $data['proces_verbal_url'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
