<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\CheckoutPaymentVerification\Dto;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationInitDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentVerificationInitDtoTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentVerificationInitDto(): void
    {
        $contentId = 'id';
        $verificationUrl = 'test_url';

        $result = PaymentVerificationInitDto::create($contentId, $verificationUrl);

        self::assertInstanceOf(PaymentVerificationInitDto::class, $result);
        self::assertEquals($contentId, $result->contentId);
        self::assertEquals($verificationUrl, $result->verificationUrl);
    }
}
