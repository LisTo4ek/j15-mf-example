<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Handler;

use App\Domain\Checkout\Builder\CheckoutBuilder;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CheckoutPaymentDtoService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Checkout;
use App\Service\InMemoryStorage\InMemoryPropertyHelper;
use App\Service\InMemoryStorage\InMemoryStorageService;
use App\Service\Log\ExceptionLogger;
use Psr\Cache\CacheException;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CheckoutUpdateHandler
{
    public function __construct(
        private CheckoutPaymentDtoService $dtoService,
        private CheckoutProcessor $checkoutProcessor,
        private InMemoryStorageService $inMemoryStorageService,
        private InMemoryPropertyHelper $inMemoryPropertyHelper,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(CheckoutUpdateMessage $message): HandlerResultDto
    {
        $checkout = $message->checkout;

        $payments = $message->payments !== null
            ? $this->dtoService->preparePayments($message->payments)
            : null;

        try {
            $checkout = CheckoutBuilder::update($checkout, $message)
                ->buildTrip($message->trip)
                ->buildAddress($message->billingAddress)
                ->buildContact($message->billingContact)
                ->buildItems($message->items)
                ->buildPayments($payments)
                ->getResult();

            $this->checkoutProcessor->update($checkout);

            $this->saveInMemoryCache($checkout);

            return HandlerResultDto::create(ResultStatus::OK, $checkout);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }

    /**
     * @throws CacheException
     * @throws \ReflectionException
     */
    private function saveInMemoryCache(Checkout $checkout): void
    {
        foreach ($checkout->getPayments() as $payment) {
            if ($payment->getPaymentCard()) {
                $properties = $this->inMemoryPropertyHelper->getProperties($payment->getPaymentCard());
                foreach ($properties as $name => $value) {
                    $this->inMemoryStorageService->set(
                        (string) $payment->getPaymentCard()->getId(),
                        $name,
                        $value
                    );
                }
            }
        }
    }
}
