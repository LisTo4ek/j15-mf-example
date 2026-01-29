<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Charge\Message;

use App\Domain\Charge\Message\AuthorizeMessage;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class AuthorizeMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewChargeChargingMessage(): void
    {
        $charge = self::createMock(CheckoutCharge::class);
        $returnUrl = 'test_return_url';
        $provider = Provider::MANUAL;

        $message = AuthorizeMessage::create($charge, $returnUrl, $provider);

        self::assertInstanceOf(AuthorizeMessage::class, $message);
        self::assertEquals($charge, $message->charge);
        self::assertEquals($returnUrl, $message->returnUrl);
        self::assertEquals($provider, $message->provider);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function getObjectWillReturnCheckoutChargeObject(): void
    {
        $charge = self::createMock(CheckoutCharge::class);

        $message = AuthorizeMessage::create($charge, 'test_return_url');

        self::assertInstanceOf(CheckoutCharge::class, $message->getLockObject());
        self::assertEquals($charge, $message->getLockObject());
    }
}
