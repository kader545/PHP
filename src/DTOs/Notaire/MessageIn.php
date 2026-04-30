<?php
declare(strict_types=1);

namespace Foncier\DTOs\Notaire;

/** DTO FONCIER+ — MessageIn (module: notaire) */
final class MessageIn
{
    public function __construct(
    public readonly ?mixed $fil_id = null,
    public readonly ?mixed $destinataire_id = null,
    public readonly ?mixed $sujet = null,
    public readonly string $corps,
    public readonly ?string $priorite = null,
    public readonly ?mixed $acte_ref_id = null,
    ) {
        if (strlen((string)$this->corps) < 1) throw new \InvalidArgumentException('corps min 1 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            fil_id: $data['fil_id'] ?? null,
            destinataire_id: $data['destinataire_id'] ?? null,
            sujet: $data['sujet'] ?? null,
            corps: $data['corps'] ?? null,
            priorite: $data['priorite'] ?? null,
            acte_ref_id: $data['acte_ref_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
