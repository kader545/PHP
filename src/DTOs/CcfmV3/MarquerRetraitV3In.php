<?php
declare(strict_types=1);

namespace Foncier\DTOs\CcfmV3;

/** DTO FONCIER+ — MarquerRetraitV3In (module: ccfm_v3) */
final class MarquerRetraitV3In
{
    public function __construct(
    public readonly ?string $mode_retrait = null,
    public readonly ?mixed $piece_identite_presentee = null,
    public readonly ?mixed $agent_remettant = null,
    public readonly ?mixed $observations = null,
    ) {
        if (strlen((string)$this->agent_remettant) < 3) throw new \InvalidArgumentException('agent_remettant min 3 car');
        if (strlen((string)$this->observations) < 5) throw new \InvalidArgumentException('observations min 5 car');
    }

    public static function fromArray(array $data): self
    {
        return new self(
            mode_retrait: $data['mode_retrait'] ?? null,
            piece_identite_presentee: $data['piece_identite_presentee'] ?? null,
            agent_remettant: $data['agent_remettant'] ?? null,
            observations: $data['observations'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter(get_object_vars($this), fn ($v) => $v !== null);
    }
}
