<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Service;

use App\Domain\ProviderWebhook\Dto\ProviderWebhookDto;
use App\Domain\ProviderWebhook\Exception\BadProviderWebhookException;
use App\Domain\ProviderWebhook\Service\ProviderWebhookServiceInterface;
use App\Entity\Enum\ObjectType;
use App\Entity\Enum\Provider;
use App\Provider\Stripe\Builder\StripeEventBuilder;
use Psr\Http\Message\RequestInterface;
use Stripe\Event;
use Stripe\PaymentIntent;
use Stripe\StripeObject;

class StripeWebhookService implements ProviderWebhookServiceInterface
{
    public function __construct(
        private readonly StripeEventBuilder $eventBuilder
    ) {
    }

    public function hasSupport(Provider $provider): bool
    {
        return $provider === Provider::STRIPE;
    }

    /**
     * @throws BadProviderWebhookException
     */
    public function process(RequestInterface $request): ?ProviderWebhookDto
    {
        try {
            $event = $this->eventBuilder->build($request);
        } catch (\Throwable $e) {
            throw new BadProviderWebhookException($e->getMessage());
        }

        $object = $this->extractObject($event);

        $objectType = $this->extractObjectType($object);

        if (!$objectType) {
            return null;
        }

        return ProviderWebhookDto::create(
            externalId: $object->offsetGet('id'),
            objectType: $objectType,
        );
    }

    private function extractObject(Event $event): StripeObject
    {
        return $event->data->offsetGet('object');
    }

    private function extractObjectType(StripeObject $object): ?ObjectType
    {
        $stripeType = $object->offsetGet('type');

        return match ($stripeType) {
            PaymentIntent::OBJECT_NAME => ObjectType::CHARGE,
            default => null
        };
    }
}
