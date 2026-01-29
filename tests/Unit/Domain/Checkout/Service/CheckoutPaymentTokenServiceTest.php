<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service;

use App\Domain\Checkout\Service\CheckoutPaymentTokenGenerator;
use App\Domain\Checkout\Service\CheckoutPaymentTokenService;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CryptoProvider;
use App\Entity\PaymentCard;
use App\Repository\CheckoutPayment\CheckoutPaymentRepository;
use App\Repository\CheckoutPayment\Query\CheckoutPaymentDoctrineMutator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CheckoutPaymentTokenServiceTest extends TestCase
{
    private CheckoutPaymentTokenGenerator|MockObject|null $tokenGenerator;
    private CheckoutPaymentRepository|MockObject|null $repository;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->tokenGenerator = self::createMock(CheckoutPaymentTokenGenerator::class);
        $this->repository = self::createMock(CheckoutPaymentRepository::class);
    }

    protected function tearDown(): void
    {
        $this->tokenGenerator = null;
        $this->repository = null;

        parent::tearDown();
    }

    /**
     * @throws Exception
     * @throws \Exception
     */
    #[Test]
    public function testUpdateTokenIfPaymentHasCardWillGenerateToken(): void
    {
        $card = new PaymentCard(
            '',
            '',
            '',
            '',
            '',
            CardBrand::AMEX,
            '',
            CryptoProvider::PLAIN,
        );

        $token = 'test_token';

        $payment = self::createMock(CheckoutPayment::class);
        $payment
            ->expects(self::once())
            ->method('getPaymentCard')
            ->willReturn($card);

        $payment
            ->expects(self::once())
            ->method('setToken')
            ->with($token);

        $this->tokenGenerator
            ->expects(self::once())
            ->method('generate')
            ->with($payment)
            ->willReturn($token);

        $service = $this->createService();

        $service->updateToken($payment);
    }

    /**
     * @throws Exception
     * @throws \Exception
     */
    #[Test]
    public function testUpdateTokenIfPaymentDontHaveCardWillNotGenerateToken(): void
    {
        $payment = self::createMock(CheckoutPayment::class);
        $payment
            ->expects(self::once())
            ->method('getPaymentCard')
            ->willReturn(null);

        $payment
            ->expects(self::never())
            ->method('setToken');

        $this->tokenGenerator
            ->expects(self::never())
            ->method('generate');

        $service = $this->createService();

        $service->updateToken($payment);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testFindByLegacyTokenWillProduceRightPayment(): void
    {
        $checkoutId = Uuid::v4();
        $paymentId = 1223;

        $token = \sprintf('%s/%d', $checkoutId->toRfc4122(), $paymentId);

        $checkout = self::createMock(Checkout::class);
        $checkout
            ->expects(self::once())
            ->method('getId')
            ->willReturn($checkoutId);

        $payment = self::createMock(CheckoutPayment::class);
        $payment
            ->expects(self::once())
            ->method('getCheckout')
            ->willReturn($checkout);

        $this->repository
            ->expects(self::once())
            ->method('find')
            ->with($paymentId)
            ->willReturn($payment);

        $this->repository
            ->expects(self::never())
            ->method('buildMutator');

        $this->repository
            ->expects(self::never())
            ->method('fetchOne');

        $service = $this->createService();

        $result = $service->findByToken($token);

        self::assertSame($payment, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testFindByLegacyTokenWithWrongCheckoutWillNotProduceRightPayment(): void
    {
        $checkoutId1 = Uuid::v4();
        $checkoutId2 = Uuid::v4();
        $paymentId = 1223;

        $token = \sprintf('%s/%d', $checkoutId1->toRfc4122(), $paymentId);

        $checkout = self::createMock(Checkout::class);
        $checkout
            ->expects(self::once())
            ->method('getId')
            ->willReturn($checkoutId2);

        $payment = self::createMock(CheckoutPayment::class);
        $payment
            ->expects(self::once())
            ->method('getCheckout')
            ->willReturn($checkout);

        $this->repository
            ->expects(self::once())
            ->method('find')
            ->with($paymentId)
            ->willReturn($payment);

        $mutator = self::createMock(CheckoutPaymentDoctrineMutator::class);
        $mutator
            ->expects(self::once())
            ->method('withToken')
            ->with($token)
            ->willReturn($mutator);

        $this->repository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $this->repository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn(null);

        $service = $this->createService();

        $result = $service->findByToken($token);

        self::assertNull($result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testFindByRbaTokenWillProduceRightPayment(): void
    {
        $token = 'RBA$some_token';

        $payment = self::createMock(CheckoutPayment::class);

        $mutator = self::createMock(CheckoutPaymentDoctrineMutator::class);
        $mutator
            ->expects(self::once())
            ->method('withToken')
            ->with($token)
            ->willReturn($mutator);

        $this->repository
            ->expects(self::never())
            ->method('find');

        $this->repository
            ->expects(self::once())
            ->method('buildMutator')
            ->willReturn($mutator);

        $this->repository
            ->expects(self::once())
            ->method('fetchOne')
            ->with($mutator)
            ->willReturn($payment);

        $service = $this->createService();

        $result = $service->findByToken($token);

        self::assertSame($payment, $result);
    }

    private function createService(): CheckoutPaymentTokenService
    {
        return new CheckoutPaymentTokenService(
            $this->tokenGenerator,
            $this->repository,
        );
    }
}
