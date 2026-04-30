<?php
declare(strict_types=1);

namespace Foncier\DTOs\Domaine;

/** DTO FONCIER+ — MediationIn (module: domaine) */
final class MediationIn
{
    public function __construct(
    public readonly ?mixed $date_mediation = null,
    public readonly ?bool $accord_trouve = null,
    public readonly ?mixed $termes_accord = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            date_mediation: $data['date_mediation'] ?? null,
            accord_trouve: $data['accord_trouve'] ?? null,
            termes_accord: $data['termes_accord'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
