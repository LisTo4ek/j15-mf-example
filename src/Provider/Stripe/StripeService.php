<?php

declare(strict_types=1);

namespace App\Provider\Stripe;

use App\Entity\Enum\Provider;
use App\Provider\Stripe\Command\CreateSourceCommand;
use App\Provider\Stripe\Command\PaymentCommand;
use App\Provider\Stripe\Command\PaymentIntentCancelCommand;
use App\Provider\Stripe\Command\PaymentIntentCaptureCommand;
use App\Provider\Stripe\Command\PaymentIntentCreateCommand;
use App\Provider\Stripe\Command\PaymentIntentFetchCommand;
use App\Provider\Stripe\Command\PaymentIntentRefundCommand;
use App\Provider\Stripe\Command\PaymentIntentSearchCommand;
use App\Provider\Stripe\Command\PaymentMethodCreateCommand;
use App\Provider\Stripe\Dto\StripeCancelResultDto;
use App\Provider\Stripe\Dto\StripeCaptureResultDto;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeRefundResultDto;
use App\Provider\Stripe\Dto\StripeResultDto;
use App\Provider\Stripe\Gateway\StripeChargeOmnipayService;
use App\Service\Link\NotificationUrlLinkGeneratorService;

class StripeService
{
    public function __construct(
        private readonly StripePaymentIntentService $paymentIntentService,
        private readonly StripeChargeOmnipayService $chargeService,
        private readonly NotificationUrlLinkGeneratorService $linkGeneratorService,
    ) {
    }

    public function check3DSSupport(PaymentCommand $command): StripeResultDto
    {
        $paymentCreateCommand = PaymentMethodCreateCommand::create(
            $command->number,
            $command->expMonth,
            $command->expYear,
            $command->cvv,
            $command->cardholderName,
            $command->email,
            $command->zip,
            $command->line1,
            $command->line2,
            $command->country,
            $command->city,
            $command->state,
        );

        return $this->paymentIntentService->createPaymentMethod($paymentCreateCommand);
    }

    public function authorize(PaymentCommand $command, ?string $paymentMethod = null): StripeResultDto
    {
        $paymentIntentCommand = PaymentIntentCreateCommand::create(
            $command->transactionId,
            $command->amount,
            $command->currency,
            $paymentMethod ?? '',
            null,
            true,
            $this->linkGeneratorService->generate(Provider::STRIPE),
            false,
            $command->request3ds,
            $command->ip,
            $command->userAgent,
            $paymentMethod
                ? null
                : PaymentMethodCreateCommand::create(
                    $command->number,
                    $command->expMonth,
                    $command->expYear,
                    $command->cvv,
                    $command->cardholderName,
                    $command->email,
                    $command->zip,
                    $command->line1,
                    $command->line2,
                    $command->country,
                    $command->city,
                    $command->state,
                ),
            $command->descriptorSuffix,
        );

        return $this->paymentIntentService->createAndAuthorizePayment($paymentIntentCommand);
    }

    public function payment(PaymentCommand $command): StripeResultDto
    {
        $sourceCommand = CreateSourceCommand::create(
            $command->amount,
            $command->currency,
            $command->number,
            $command->expMonth,
            $command->expYear,
            $command->cvv,
            $command->cardholderName,
            $command->email
        );

        $stipeSource = $this->chargeService->createSource($sourceCommand);
        if (!$stipeSource) {
            return StripeResultDto::create(StripePaymentIntentStatus::FAILED);
        }

        $paymentIntentCommand = PaymentIntentCreateCommand::create(
            transactionId: $command->transactionId,
            amount: $command->amount,
            currency: $command->currency,
            paymentMethod: null,
            source: $stipeSource->getId(),
            confirm: true,
            offSession: true,
            request3DS: $command->request3ds,
            descriptorSuffix: $command->descriptorSuffix,
        );

        if ($command->capture) {
            return $this->paymentIntentService->createAndPurchasePayment($paymentIntentCommand);
        }

        return $this->paymentIntentService->createAndAuthorizePayment($paymentIntentCommand);
    }

    public function capture(PaymentIntentCaptureCommand $command): StripeCaptureResultDto
    {
        return $this->paymentIntentService->capturePaymentIntent($command);
    }

    public function void(PaymentIntentCancelCommand $command): StripeCancelResultDto
    {
        return $this->paymentIntentService->cancelPaymentIntent($command);
    }

    public function refund(PaymentIntentRefundCommand $command): StripeRefundResultDto
    {
        return $this->paymentIntentService->refundPaymentIntent($command);
    }

    public function fetchPaymentIntent(PaymentIntentFetchCommand $command): ?StripeResultDto
    {
        return $this->paymentIntentService->fetchPaymentIntent($command);
    }

    public function search(PaymentIntentSearchCommand $command): ?StripeResultDto
    {
        return $this->paymentIntentService->searchPaymentIntent($command);
    }
}
