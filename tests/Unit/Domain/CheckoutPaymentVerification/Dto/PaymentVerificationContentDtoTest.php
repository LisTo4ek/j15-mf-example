<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\CheckoutPaymentVerification\Dto;

use App\Domain\CheckoutPaymentVerification\Dto\PaymentVerificationContentDto;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentVerificationContentDtoTest extends TestCase
{
    #[Test]
    public function testCreateWillCreateNewPaymentVerificationContentDto(): void
    {
        $contentId = 'id';
        $paymentId = 10;
        $provider = 'test';
        $returnUrl = 'test_url';
        $chargeId = 111;

        $result = PaymentVerificationContentDto::create($contentId, $paymentId, $provider, $returnUrl, $chargeId);

        self::assertInstanceOf(PaymentVerificationContentDto::class, $result);
        self::assertEquals($contentId, $result->id);
        self::assertEquals($provider, $result->provider);
        self::assertEquals($returnUrl, $result->returnUrl);
        self::assertEquals($paymentId, $result->paymentId);
        self::assertEquals($chargeId, $result->chargeId);
    }
}
