<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe;

use App\Domain\Helper\Money;
use App\Provider\Stripe\Command\PaymentIntentCancelCommand;
use App\Provider\Stripe\Command\PaymentIntentCaptureCommand;
use App\Provider\Stripe\Command\PaymentIntentRefundCommand;
use App\Provider\Stripe\Dto\StripeCancelResultDto;
use App\Provider\Stripe\Dto\StripeCaptureResultDto;
use App\Provider\Stripe\Dto\StripePaymentIntentStatus;
use App\Provider\Stripe\Dto\StripeRefundResultDto;
use App\Provider\Stripe\Dto\StripeTransactionStatus;
use App\Provider\Stripe\StripeService;

final class MockStripeService extends StripeService
{
    public function capture(PaymentIntentCaptureCommand $command): StripeCaptureResultDto
    {
        return StripeCaptureResultDto::create(
            transactionId: $command->transactionId,
            status: StripeTransactionStatus::SUCCEEDED,
            paymentIntentStatus: StripePaymentIntentStatus::SUCCEEDED,
            amount: Money::toInt($command->amount),
        );
    }

    public function void(PaymentIntentCancelCommand $command): StripeCancelResultDto
    {
        return new StripeCancelResultDto(
            $command->paymentIntentId,
            StripeTransactionStatus::SUCCEEDED,
            StripePaymentIntentStatus::CANCELED,
            new \DateTimeImmutable(),
            $command->paymentIntentId,
            null,
            1000,
        );
    }

    public function refund(PaymentIntentRefundCommand $command): StripeRefundResultDto
    {
        return new StripeRefundResultDto(
            $command->paymentIntentId,
            StripeTransactionStatus::SUCCEEDED,
            new \DateTimeImmutable(),
            \sprintf('rf_%s', $command->paymentIntentId),
            null,
            1000,
        );
    }
}
