<?php
declare(strict_types=1);

namespace Foncier\DTOs\Justice;

/** DTO FONCIER+ — SignatureJudiciaire (module: justice) */
final class SignatureJudiciaire
{
    public function __construct(
    public readonly ?string $decision_id = null,
    public readonly ?string $greffe_id = null,
    public readonly ?string $reference_jugement = null,
    public readonly ?string $hash_document = null,
    ) {
        // pas de contraintes supplémentaires
    }

    public static function fromArray(array $data): self
    {
        return new self(
            decision_id: $data['decision_id'] ?? null,
            greffe_id: $data['greffe_id'] ?? null,
            reference_jugement: $data['reference_jugement'] ?? null,
            hash_document: $data['hash_document'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
