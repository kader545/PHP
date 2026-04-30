<?php
declare(strict_types=1);

namespace Foncier\DTOs\CcfmV3;

/** DTO FONCIER+ — PreparerRetraitV3In (module: ccfm_v3) */
final class PreparerRetraitV3In
{
    public function __construct(
    public readonly ?string $canal_notification = null,
    public readonly ?mixed $telephone_contact = null,
    public readonly ?mixed $email_contact = null,
    public readonly ?mixed $message_custom = null,
    ) {
        if (strlen((string)$this->telephone_contact) < 8) throw new \InvalidArgumentException('telephone_contact min 8 car');
        if (strlen((string)$this->email_contact) < 5) throw new \InvalidArgumentException('email_contact min 5 car');
        if (strlen((string)$this->message_custom) < 10) throw new \InvalidArgumentException('message_custom min 10 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            canal_notification: $data['canal_notification'] ?? null,
            telephone_contact: $data['telephone_contact'] ?? null,
            email_contact: $data['email_contact'] ?? null,
            message_custom: $data['message_custom'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
