<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\CheckoutFactory;
use App\Entity\Checkout;
use App\Entity\CheckoutAddress;
use App\Entity\CheckoutContact;
use App\Entity\CheckoutTrip;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\Currency;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CheckoutFactoryTest extends TestCase
{
    #[Test]
    public function createWillCreateNewCheckout(): void
    {
        $refId = 'test_ref_id';
        $locale = 'test_locale';
        $ip = 'test_ip';
        $userAgent = 'test_user_agent';
        $amount = 1001.0;
        $currency = Currency::UAH;
        $flowType = CheckoutFlowType::B2B;
        $isRevenue = true;
        $pqId = 'test_pq_id';

        $result = CheckoutFactory::create(
            $refId,
            $locale,
            $ip,
            $userAgent,
            $amount,
            $currency,
            $flowType,
            $isRevenue,
            $pqId,
        );

        self::assertInstanceOf(Checkout::class, $result);
        self::assertInstanceOf(Uuid::class, $result->getId());
        self::assertEquals(CheckoutStatus::CREATED, $result->getStatus());
        self::assertEquals($refId, $result->getRefId());
        self::assertEquals($locale, $result->getLocale());
        self::assertEquals($ip, $result->getIp());
        self::assertEquals($userAgent, $result->getUserAgent());
        self::assertEquals($amount, $result->getAmount());
        self::assertEquals($currency, $result->getCurrency());
        self::assertEquals($flowType, $result->getFlowType());
        self::assertEquals($isRevenue, $result->isRevenue());
        self::assertEquals($pqId, $result->getPqId());
        self::assertInstanceOf(CheckoutTrip::class, $result->getTrip());
        self::assertInstanceOf(CheckoutContact::class, $result->getContact());
        self::assertInstanceOf(CheckoutAddress::class, $result->getAddress());
        self::assertInstanceOf(ArrayCollection::class, $result->getItems());
        self::assertInstanceOf(ArrayCollection::class, $result->getPayments());
        self::assertInstanceOf(\DateTimeImmutable::class, $result->getCreatedAt());
        self::assertInstanceOf(\DateTimeImmutable::class, $result->getUpdatedAt());
    }
}
