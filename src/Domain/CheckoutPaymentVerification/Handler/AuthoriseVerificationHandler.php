<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Handler;

use App\Domain\Charge\Service\ProviderRule\ProviderRuleServiceInterface;
use App\Domain\Checkout\Builder\CheckoutChargeFactory;
use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use App\Domain\CheckoutPaymentVerification\Message\AuthoriseVerificationMessage;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Domain\CheckoutPaymentVerification\Service\VerificationAmountGenerator;
use App\Domain\CheckoutPaymentVerification\Service\VerificationChargeProcessingService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\ClientVerificationStatus;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class AuthoriseVerificationHandler
{
    public function __construct(
        private ProviderRuleServiceInterface $providerRuleService,
        private VerificationAmountGenerator $amountGenerator,
        private CheckoutProcessor $checkoutProcessor,
        private VerificationChargeProcessingService $chargeProcessingService,
        private PaymentVerificationContentStorage $contentStorage,
    ) {
    }

    public function __invoke(AuthoriseVerificationMessage $message): HandlerResultDto
    {
        $payment = $message->payment;
        $providerRule = $this->providerRuleService->bestRule(
            $payment,
            CheckoutChargeType::VERIFICATION,
            $message->provider,
        );

        $provider = $providerRule?->getProvider();

        if (!$provider?->isCardProvider()) {
            return HandlerResultDto::create(
                ResultStatus::VALIDATION_ERROR,
                null,
                'Provider must be Card provider.'
            );
        }

        $contentId = $message->contentDto->id;
        $checkout = $payment->getCheckout();
        $amount = $this->amountGenerator->generate();
        $charge = CheckoutChargeFactory::create($payment, $amount, $provider, CheckoutChargeType::VERIFICATION);

        $this->checkoutProcessor->update($checkout);

        $this->contentStorage->saveContent(
            PaymentVerificationContentDto::create(
                $contentId,
                (int) $payment->getId(),
                $provider->value,
                $message->contentDto->returnUrl,
                $charge->getId(),
            ),
        );

        $this->chargeProcessingService->process($charge, $contentId);

        $okStatuses = [
            CheckoutChargeStatus::AUTHORIZED,
            CheckoutChargeStatus::OK,
            CheckoutChargeStatus::AUTO_CAPTURED,
        ];

        if (\in_array($charge->getStatus(), $okStatuses, true)) {
            $payment->setClientVerification(ClientVerificationStatus::PENDING);

            return HandlerResultDto::ok($charge);
        }

        return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR, $charge);
    }
}
