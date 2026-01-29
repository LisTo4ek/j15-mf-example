<?php

declare(strict_types=1);

namespace App\Tests\Integration\Command;

use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedTypeCardValidationFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedTypeClientVerificationFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

final class CardAutoVoidingCommandTest extends FixtureAwareTestCase
{
    private const string COMMAND_NAME = 'ps:card:auto_voiding';

    #[Test]
    public function testExecuteVoidClientVerificationCardCharges(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedTypeClientVerificationFixture::class);
        $this->executeFixtures();

        $application = new Application(self::$kernel);

        $command = $application->find(self::COMMAND_NAME);
        $commandTester = new CommandTester($command);
        $result = $commandTester->execute([]);

        self::assertEquals(0, $result);

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedTypeClientVerificationFixture::REFERENCE);

        self::assertEquals(CheckoutChargeStatus::VOIDED, $charge->getStatus());
    }

    #[Test]
    public function testExecuteVoidCardValidationCardCharges(): void
    {
        $this->addFixture(ChargeWithStatusAuthorizedTypeCardValidationFixture::class);
        $this->executeFixtures();

        $application = new Application(self::$kernel);

        $command = $application->find(self::COMMAND_NAME);
        $commandTester = new CommandTester($command);
        $result = $commandTester->execute([]);

        self::assertEquals(0, $result);

        /** @var CheckoutCharge $charge */
        $charge = $this->getReference(ChargeWithStatusAuthorizedTypeCardValidationFixture::REFERENCE);

        self::assertEquals(CheckoutChargeStatus::VOIDED, $charge->getStatus());
    }
}
