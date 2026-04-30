<?php
declare(strict_types=1);

namespace Foncier\DTOs\Admin;

/** DTO FONCIER+ — AgentProfilIn (module: admin) */
final class AgentProfilIn
{
    public function __construct(
    public readonly ?string $user_id = null,
    public readonly ?string $institution_id = null,
    public readonly ?string $region_principale = null,
    public readonly ?array $regions_autorisees = null,
    public readonly ?int $niveau_autorite = null,
    public readonly ?bool $peut_valider_hors_region = null,
    public readonly ?mixed $payload = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?string $entite_type = null,
    public readonly ?string $entite_id = null,
    public readonly ?string $operation = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    ) {
        if ($this->niveau_autorite !== null && $this->niveau_autorite < 1) throw new \InvalidArgumentException('niveau_autorite >= 1 requis');
        if ($this->niveau_autorite !== null && $this->niveau_autorite > 4) throw new \InvalidArgumentException('niveau_autorite <= 4 requis');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            user_id: $data['user_id'] ?? null,
            institution_id: $data['institution_id'] ?? null,
            region_principale: $data['region_principale'] ?? null,
            regions_autorisees: $data['regions_autorisees'] ?? null,
            niveau_autorite: $data['niveau_autorite'] ?? null,
            peut_valider_hors_region: $data['peut_valider_hors_region'] ?? null,
            payload: $data['payload'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            entite_type: $data['entite_type'] ?? null,
            entite_id: $data['entite_id'] ?? null,
            operation: $data['operation'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
