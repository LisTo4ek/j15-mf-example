<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Dto;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Entity\Enum\CryptoProvider;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class CheckoutPaymentDtoTest extends TestCase
{
    #[Test]
    public function testWithCardDetailsWillCopyExistDtoAndUpdateCardDetails(): void
    {
        $newCardDetails = CardDetailsDto::create(
            'John Doe',
            '4111111111111111',
            '12',
            '2022',
            '123',
            CryptoProvider::AWS_KMS
        );
        $result = CheckoutPaymentDto::create(PaymentOption::CARD, 1.0)
            ->withCardDetails($newCardDetails);

        self::assertInstanceOf(CheckoutPaymentDto::class, $result);
        self::assertEquals($newCardDetails, $result->cardDetails);
    }
}
