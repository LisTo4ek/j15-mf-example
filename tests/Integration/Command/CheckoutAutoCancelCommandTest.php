<?php

declare(strict_types=1);

namespace App\Tests\Integration\Command;

use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusOkAndCurrencyUsdFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

final class CheckoutAutoCancelCommandTest extends FixtureAwareTestCase
{
    private const string COMMAND_NAME = 'ps:checkout:auto:cancel';

    #[Test]
    public function testExecuteWhenNotPassCheckoutId(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->addFixture(CheckoutWithStatusOkAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        $kernel = self::createKernel();
        $application = new Application($kernel);

        $command = $application->find(self::COMMAND_NAME);
        $commandTester = new CommandTester($command);
        $result = $commandTester->execute([]);

        self::assertEquals(0, $result);

        /** @var Checkout $checkout1 */
        $checkout1 = $this->getReference(CheckoutWithStatusCreatedAndCurrencyUsdFixture::REFERENCE);

        self::assertEquals(CheckoutStatus::CANCELED, $checkout1->getStatus());

        /** @var Checkout $checkout2 */
        $checkout2 = $this->getReference(CheckoutWithStatusOkAndCurrencyUsdFixture::REFERENCE);

        self::assertEquals(CheckoutWithStatusOkAndCurrencyUsdFixture::STATUS, $checkout2->getStatus());
    }
}
