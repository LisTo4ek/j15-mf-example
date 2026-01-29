<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy;

use App\Domain\Checkout\Service\CheckoutPaymentOptionsService\Strategy\CardTokenTerminalPaymentOptionStrategy;
use App\Entity\Checkout;
use App\Entity\Enum\PaymentOption;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

final class CardTokenTerminalPaymentOptionStrategyTest extends TestCase
{
    private AuthorizationCheckerInterface|MockObject|null $securityChecker = null;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->securityChecker = $this->createMock(AuthorizationCheckerInterface::class);
    }

    protected function tearDown(): void
    {
        $this->securityChecker = null;

        parent::tearDown();
    }

    #[Test]
    public function testGetPaymentOptionWillReturnPaymentOptionCardTokenTerminal(): void
    {
        $strategy = $this->createStrategy();

        self::assertSame(PaymentOption::CARD_TOKEN_TERMINAL, $strategy->getPaymentOption());
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testAvailableWhenSecurityCheckerReturnFalseWillReturnFalse(): void
    {
        $this->securityChecker->expects(self::once())
            ->method('isGranted')
            ->willReturn(false);

        $strategy = $this->createStrategy();

        $available = $strategy->available($this->createMock(Checkout::class));

        self::assertFalse($available);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testAvailableWhenSecurityCheckerReturnTrueWillReturnTrue(): void
    {
        $this->securityChecker->expects(self::once())
            ->method('isGranted')
            ->willReturn(true);

        $strategy = $this->createStrategy();

        $available = $strategy->available($this->createMock(Checkout::class));

        self::assertTrue($available);
    }

    private function createStrategy(): CardTokenTerminalPaymentOptionStrategy
    {
        return new CardTokenTerminalPaymentOptionStrategy(
            $this->securityChecker,
        );
    }
}
