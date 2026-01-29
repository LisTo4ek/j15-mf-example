<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Handler;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationInitDto;
use App\Domain\CheckoutPaymentVerification\Message\InitVerificationMessage;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\ClientVerificationStatus;
use App\Service\Link\VerificationLinkGeneratorService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class InitVerificationHandler
{
    public function __construct(
        private PaymentVerificationContentStorage $contentStorage,
        private VerificationLinkGeneratorService $linkGenerator
    ) {
    }

    public function __invoke(InitVerificationMessage $message): HandlerResultDto
    {
        /** @var CheckoutPayment|null $payment */
        $payment = $message->payment ?? $this->findPayment($message->checkout);

        if (!$payment || $payment->getClientVerification() === ClientVerificationStatus::SUCCESS) {
            return HandlerResultDto::create(ResultStatus::VALIDATION_ERROR);
        }

        $contentId = Uuid::v4()->toRfc4122();

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                (int) $payment->getId(),
                $message->provider?->value,
                $message->returnUrl,
                null
            ),
        );

        return HandlerResultDto::create(
            ResultStatus::OK,
            PaymentVerificationInitDto::create($contentId, $this->linkGenerator->generate($contentId))
        );
    }

    private function findPayment(Checkout $checkout): ?CheckoutPayment
    {
        /** @var CheckoutPayment $payment */
        foreach ($checkout->getPayments() as $payment) {
            $po = $payment->getPaymentOption();
            if ($po->anyCard()) {
                return $payment;
            }
        }

        return null;
    }
}
