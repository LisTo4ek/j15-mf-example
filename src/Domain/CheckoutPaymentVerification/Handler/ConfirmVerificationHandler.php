<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Handler;

use App\Domain\Charge\Service\Void\VoidService;
use App\Domain\CheckoutPaymentVerification\Message\ConfirmVerificationMessage;
use App\Domain\CheckoutPaymentVerification\Service\PaymentVerificationContentStorage;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\Helper\Money;
use App\Entity\Enum\ClientVerificationStatus;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ConfirmVerificationHandler
{
    public function __construct(
        private VoidService $voidService,
        private PaymentVerificationContentStorage $contentStorage,
    ) {
    }

    public function __invoke(ConfirmVerificationMessage $message): HandlerResultDto
    {
        $charge = $message->charge;
        $payment = $message->charge->getCheckoutPayment();
        $contentId = $message->contentDto->id;
        if ($payment->getClientVerification()?->isSuccess()) {
            $this->contentStorage->clearContent($contentId);

            return HandlerResultDto::ok();
        }

        $verified = Money::equals($charge->getAmount(), $message->amount);

        $payment->setClientVerification(
            $verified
                ? ClientVerificationStatus::SUCCESS
                : ClientVerificationStatus::FAILED
        );
        $this->contentStorage->clearContent($contentId);

        if ($charge->getStatus()->isAuthorized()) {
            $this->voidService->void($charge);
        }
        //        elseif ($charge->getStatus()->isOk()) {
        //            // TODO: implement refund.
        //        }

        return $verified
            ? HandlerResultDto::ok()
            : HandlerResultDto::create(ResultStatus::VALIDATION_ERROR);
    }
}
