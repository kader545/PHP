<?php
declare(strict_types=1);

namespace Foncier\DTOs\Monitoring;

/** DTO FONCIER+ — AlerteOut (module: monitoring) */
final class AlerteOut
{
    public function __construct(
    public readonly ?string $id = null,
    public readonly ?mixed $created_at = null,
    public readonly ?mixed $db = null,
    public readonly ?int $limite = null,
    public readonly ?mixed $niveau = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $alerte_id = null,
    public readonly ?mixed $db = null,
    public readonly ?int $limite = null,
    public readonly ?mixed $categorie = null,
    public readonly ?mixed $Catégories = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    public readonly ?int $heures = null,
    public readonly ?mixed $db = null,
    public readonly ?mixed $db = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            created_at: $data['created_at'] ?? null,
            db: $data['db'] ?? null,
            limite: $data['limite'] ?? null,
            niveau: $data['niveau'] ?? null,
            db: $data['db'] ?? null,
            alerte_id: $data['alerte_id'] ?? null,
            db: $data['db'] ?? null,
            limite: $data['limite'] ?? null,
            categorie: $data['categorie'] ?? null,
            Catégories: $data['Catégories'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
            heures: $data['heures'] ?? null,
            db: $data['db'] ?? null,
            db: $data['db'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
