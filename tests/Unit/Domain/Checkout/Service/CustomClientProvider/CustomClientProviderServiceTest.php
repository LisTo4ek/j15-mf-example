<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Service\CustomClientProvider;

use App\Domain\Checkout\Service\CustomClientProvider\CustomClientProviderService;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutFlowType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CustomClientProviderServiceTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function testGetProviderDescriptorWhenFlowTypeIsBetWillReturnBetSuffix(): void
    {
        $service = $this->createService();

        $checkout = $this->createMock(Checkout::class);
        $checkout->method('getFlowType')->willReturn(CheckoutFlowType::BET);

        $providerSuffix = $service->getProviderSuffix($checkout);

        self::assertEquals('BUDGETELITE', $providerSuffix);
    }

    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('checkoutDefaultFlowTypeDataProvider')]
    public function testGetProviderDescriptorWillReturnDefaultFlowType(
        CheckoutFlowType $flowType,
    ): void {
        $service = $this->createService();

        $checkout = $this->createMock(Checkout::class);
        $checkout->method('getFlowType')->willReturn($flowType);

        $providerSuffix = $service->getProviderSuffix($checkout);

        self::assertEquals('Business-Class', $providerSuffix);
    }

    private function createService(): CustomClientProviderService
    {
        return new CustomClientProviderService();
    }

    /**
     * @return iterable<string, array{CheckoutFlowType}>
     */
    public static function checkoutDefaultFlowTypeDataProvider(): iterable
    {
        foreach (CheckoutFlowType::cases() as $flowType) {
            if (CheckoutFlowType::BET === $flowType) {
                continue;
            }

            yield "with flowType $flowType->value" => [$flowType];
        }
    }
}
