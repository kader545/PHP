<?php
declare(strict_types=1);

namespace Foncier\Events;

class CcfmEvent
{
    public const DEMANDE_CREEE          = 'ccfm.demande.creee';
    public const VERIFICATION_AUTO_OK   = 'ccfm.verification.ok';
    public const VERIFICATION_AUTO_KO   = 'ccfm.verification.ko';
    public const VISITE_DEMARREE        = 'ccfm.visite.demarree';
    public const FICHE_DEPOSEE          = 'ccfm.fiche.deposee';
    public const CERTIFICAT_SIGNE       = 'ccfm.certificat.signe';
    public const ARCHIVE                = 'ccfm.archive';
    public const RETIRE                 = 'ccfm.retire';
    public const REJETE                 = 'ccfm.rejete';

    public function __construct(
        public readonly string $event,
        public readonly array  $payload,
        public readonly string $userId,
        public readonly string $timestamp = '',
    ) {
        $this->timestamp = $timestamp ?: date('Y-m-d\TH:i:s\Z');
    }
}
