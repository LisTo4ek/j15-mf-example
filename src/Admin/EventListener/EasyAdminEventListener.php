<?php

declare(strict_types=1);

namespace App\Admin\EventListener;

use App\Domain\Charge\Service\ChargeUpdateService;
use App\Entity\Enum\CardBrand;
use App\Entity\ProviderRule;
use App\Entity\Transaction;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeEntityUpdatedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class EasyAdminEventListener implements EventSubscriberInterface
{
    public function __construct(
        private readonly ChargeUpdateService $chargeUpdateService,
    ) {
    }

    /**
     * @return array<string, string|array{0: string, 1: int}|list<array{0: string, 1?: int}>>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            BeforeEntityPersistedEvent::class => ['onBeforeCreate'],
            BeforeEntityUpdatedEvent::class => ['onBeforeUpdate'],
            AfterEntityUpdatedEvent::class => ['onAfterUpdate'],
        ];
    }

    public function onBeforeCreate(BeforeEntityPersistedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof ProviderRule) {
            $this->onProviderRule($entity);
        }
    }

    public function onBeforeUpdate(BeforeEntityUpdatedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof ProviderRule) {
            $this->onProviderRule($entity);
        }
    }

    public function onAfterUpdate(AfterEntityUpdatedEvent $event): void
    {
        $entity = $event->getEntityInstance();
        if ($entity instanceof Transaction) {
            $this->chargeUpdateService->updateCharge($entity->getCharge());
        }
    }

    private function onProviderRule(ProviderRule $entity): void
    {
        if ($entity->getCardBrand() === CardBrand::UNKNOWN) {
            $entity->setCardBrand(null);
        }
    }
}
