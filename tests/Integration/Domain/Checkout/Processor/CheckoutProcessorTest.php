<?php

declare(strict_types=1);

namespace App\Tests\Integration\Domain\Checkout\Processor;

use App\Domain\Checkout\Processor\CheckoutProcessor;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use App\Tests\DataFixtures\Checkout\CheckoutWithStatusCreatedAndCurrencyUsdFixture;
use App\Tests\Integration\FixtureAwareTestCase;
use PHPUnit\Framework\Attributes\Test;

final class CheckoutProcessorTest extends FixtureAwareTestCase
{
    private ?CheckoutProcessor $processor = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->processor = self::getContainer()->get(CheckoutProcessor::class);
    }

    protected function tearDown(): void
    {
        $this->processor = null;

        parent::tearDown();
    }

    #[Test]
    public function createWillCreateNewCheckout(): void
    {
        $refId = 'test_ref_id';
        $locale = 'aa_BB';
        $ip = 'test_ip';
        $userAgent = 'test_user_agent';
        $amount = 679.99;
        $currency = Currency::EUR;

        $checkoutRepository = $this->em->getRepository(Checkout::class);

        $checkout = $checkoutRepository->findOneBy(['refId' => $refId]);

        if (!empty($checkout)) {
            self::fail('Checkout already exists');
        }

        $checkout = new Checkout(
            $refId,
            $locale,
            $ip,
            $userAgent,
            $amount,
            $currency
        );

        $this->processor->create($checkout);

        /** @var Checkout $verifyCheckout */
        $verifyCheckout = $checkoutRepository->findOneBy(['refId' => $refId]);

        self::assertInstanceOf(Checkout::class, $verifyCheckout);
        self::assertEquals($locale, $verifyCheckout->getLocale());
        self::assertEquals($ip, $verifyCheckout->getIp());
        self::assertEquals($userAgent, $verifyCheckout->getUserAgent());
        self::assertEqualsWithDelta($amount, $verifyCheckout->getAmount(), .001);
        self::assertEquals($currency, $verifyCheckout->getCurrency());
        self::assertEquals(CheckoutStatus::CREATED, $verifyCheckout->getStatus());
    }

    #[Test]
    public function updateWillUpdateExistCheckoutEntity(): void
    {
        $this->addFixture(CheckoutWithStatusCreatedAndCurrencyUsdFixture::class);
        $this->executeFixtures();

        $checkoutRepository = $this->em->getRepository(Checkout::class);

        /** @var Checkout|null $checkout */
        $checkout = $checkoutRepository->findOneBy(['refId' => CheckoutWithStatusCreatedAndCurrencyUsdFixture::REF_ID]);

        if (!$checkout) {
            self::fail('Checkout has not exists');
        }

        $newAmount = 1789.9;
        $newStatus = CheckoutStatus::PENDING;

        $checkout->setAmount($newAmount);
        $checkout->setStatus($newStatus);

        $this->processor->update($checkout);

        /** @var Checkout $verifyCheckout */
        $verifyCheckout = $checkoutRepository->findOneBy(
            ['refId' => CheckoutWithStatusCreatedAndCurrencyUsdFixture::REF_ID]
        );

        self::assertInstanceOf(Checkout::class, $verifyCheckout);
        self::assertEqualsWithDelta($newAmount, $verifyCheckout->getAmount(), .001);
        self::assertEquals($newStatus, $verifyCheckout->getStatus());
    }
}
