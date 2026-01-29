<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service;

use App\Domain\Checkout\Service\CheckoutPaymentTokenGenerator;
use App\Entity\CheckoutPayment;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutPaymentTokenGeneratorTest extends TestCase
{
    private ?CheckoutPaymentTokenGenerator $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new CheckoutPaymentTokenGenerator();
    }

    protected function tearDown(): void
    {
        $this->service = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     * @throws \Exception
     */
    #[Test]
    public function testGenerate(): void
    {
        $id = 987;

        $payment = self::createMock(CheckoutPayment::class);
        $payment->method('getId')->willReturn($id);

        $token = $this->service->generate($payment);

        self::assertStringStartsWith('RBA$' . $id . '-', $token);
        self::assertEquals(5 + 40 * 2 + \strlen((string) $id), \strlen($token));
    }
}
