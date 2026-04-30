<?php
declare(strict_types=1);

namespace Foncier\Listeners;

use Foncier\Events\CcfmEvent;
use Monolog\Logger;

/**
 * Listener de notifications — CCFM
 * Journalise les événements (SMS/Email à implémenter en Sprint 7)
 */
class NotificationListener
{
    public function __construct(private Logger $logger) {}

    public function handle(CcfmEvent $event): void
    {
        $this->logger->info('CCFM_EVENT', [
            'event'     => $event->event,
            'nus'       => $event->payload['nus'] ?? null,
            'user_id'   => $event->userId,
            'timestamp' => $event->timestamp,
        ]);

        match ($event->event) {
            CcfmEvent::CERTIFICAT_SIGNE => $this->notifyBeneficiaire($event),
            CcfmEvent::REJETE           => $this->notifyRejet($event),
            default                     => null,
        };
    }

    private function notifyBeneficiaire(CcfmEvent $event): void
    {
        // TODO Sprint 7 : envoyer SMS via API Orange/Airtel Niger
        $this->logger->info('NOTIFY_BENEFICIAIRE', [
            'nus'       => $event->payload['nus'] ?? '',
            'telephone' => $event->payload['telephone'] ?? '',
            'message'   => 'Votre CCFM ' . ($event->payload['nus'] ?? '') . ' est prêt.',
        ]);
    }

    private function notifyRejet(CcfmEvent $event): void
    {
        $this->logger->warning('NOTIFY_REJET', [
            'nus'    => $event->payload['nus'] ?? '',
            'motif'  => $event->payload['motif_refus'] ?? '',
        ]);
    }
}
