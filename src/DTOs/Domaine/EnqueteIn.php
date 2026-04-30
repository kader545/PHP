<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — EnqueteIn (module: domaine) */
final class EnqueteIn
{
    public function __construct(
    public readonly ?mixed $date_enquete = null,
    public readonly ?bool $occupation_confirmee = null,
    public readonly ?bool $conflit_detecte = null,
    public readonly ?mixed $observations = null,
    public readonly ?string $recommandation = null,
    ) {
        if (strlen((string)$this->observations) < 5) throw new \InvalidArgumentException('observations min 5 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            date_enquete: $data['date_enquete'] ?? null,
            occupation_confirmee: $data['occupation_confirmee'] ?? null,
            conflit_detecte: $data['conflit_detecte'] ?? null,
            observations: $data['observations'] ?? null,
            recommandation: $data['recommandation'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
