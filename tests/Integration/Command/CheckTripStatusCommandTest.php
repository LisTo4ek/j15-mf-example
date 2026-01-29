<?php

declare(strict_types=1);

namespace App\Tests\Integration\Command;

use App\Entity\CheckoutCharge;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAffirmProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture;
use App\Tests\DataFixtures\Settings\CheckTripStatusEnabledFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

final class CheckTripStatusCommandTest extends FixtureAwareTestCase
{
    private const string COMMAND_NAME = 'ps:trip_status:check';

    #[Test]
    public function testExecuteWhenNotFoundSuitableForUpdateWillNotSendCommand(): void
    {
        $this->addFixture(CheckTripStatusEnabledFixture::class);
        $this->executeFixtures();

        $kernel = self::createKernel();
        $application = new Application($kernel);

        $command = $application->find(self::COMMAND_NAME);
        $commandTester = new CommandTester($command);
        $result = $commandTester->execute([]);

        self::assertEquals(0, $result);
    }

    #[Test]
    public function testExecuteWhenFoundSuitableForUpdateWillSendCommand(): void
    {
        $this->addFixture(CheckTripStatusEnabledFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::class);
        $this->executeFixtures();

        $kernel = self::createKernel();
        $application = new Application($kernel);

        $command = $application->find(self::COMMAND_NAME);
        $commandTester = new CommandTester($command);
        $result = $commandTester->execute([]);

        self::assertEquals(0, $result);

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedAndAmexProvider3DSCardFixture::REFERENCE);
        $checkout = $charge->getCheckout();

        self::assertNotNull($checkout->getTripStatus());
        self::assertNotNull($checkout->getTripStatusUpdatedAt());
    }

    #[Test]
    public function testExecuteWhenFoundSuitableForUpdateButNotFoundInErpService(): void
    {
        $this->addFixture(CheckTripStatusEnabledFixture::class);
        $this->addFixture(ChargeWithStatusAuthorizedAndAffirmProviderFixture::class);
        $this->executeFixtures();

        $kernel = self::createKernel();
        $application = new Application($kernel);

        $command = $application->find(self::COMMAND_NAME);
        $commandTester = new CommandTester($command);
        $result = $commandTester->execute([]);

        self::assertEquals(0, $result);

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedAndAffirmProviderFixture::REFERENCE);
        $checkout = $charge->getCheckout();

        self::assertNull($checkout->getTripStatus());
        self::assertNotNull($checkout->getTripStatusUpdatedAt());
    }
}
