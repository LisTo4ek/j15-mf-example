<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Handler;

use App\Domain\Checkout\Builder\CheckoutChargeFactory;
use App\Domain\Checkout\Message\CheckoutChargeMessage;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\Checkout\Service\CardValidation\CardValidationInitService;
use App\Domain\Checkout\Service\CheckoutAutoChargeService;
use App\Domain\Checkout\Service\CheckoutPaymentTokenService;
use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\CheckoutPayment;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CheckoutChargeHandler
{
    public function __construct(
        private CheckoutProcessor $checkoutProcessor,
        private CheckoutStatusService $statusService,
        private CheckoutAutoChargeService $autoChargeService,
        private CardValidationInitService $cardValidationInitService,
        private CheckoutPaymentTokenService $paymentTokenService,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(CheckoutChargeMessage $message): HandlerResultDto
    {
        // TODO: add validation by payment options.

        $checkout = $message->checkout;

        try {
            /** @var CheckoutPayment $payment */
            foreach ($checkout->getPayments() as $payment) {
                $charge = CheckoutChargeFactory::create($payment, $payment->getAmount());
                // TODO: add more complex logic here.
                foreach ($checkout->getItems() as $item) {
                    $charge->getItems()->add($item);
                }

                if ($message->auto) {
                    $this->cardValidationInitService->init($payment, $message->validationProvider);
                }

                $this->paymentTokenService->updateToken($payment);
            }

            $checkout->setReturnUrl($message->returnUrl);
            $this->statusService->refresh($checkout);

            $this->checkoutProcessor->update($checkout);

            if ($message->auto) {
                $this->autoChargeService->charge($checkout);
            }

            return HandlerResultDto::ok($checkout);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }
}
