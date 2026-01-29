<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\CheckoutPaymentFactory;
use App\Entity\Checkout;
use App\Entity\CheckoutPayment;
use App\Entity\Enum\CheckoutStatus;
use App\Entity\Enum\PaymentOption;
use App\Entity\PaymentAffirm;
use App\Entity\PaymentCard;
use App\Entity\PaymentPoints;
use App\Entity\PaymentPromoCode;
use App\Entity\PaymentVoucher;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutPaymentFactoryTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    public function createWillCreateNewCheckoutPayment(): void
    {
        $checkout = self::createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('addPayment')
            ->with(self::isInstanceOf(CheckoutPayment::class));

        $paymentOption = PaymentOption::CARD;
        $amount = 100.0;
        $paymentCard = self::createMock(PaymentCard::class);
        $paymentPoints = self::createMock(PaymentPoints::class);
        $paymentAffirm = self::createMock(PaymentAffirm::class);
        $paymentVoucher = self::createMock(PaymentVoucher::class);
        $paymentPromoCode = self::createMock(PaymentPromoCode::class);

        $result = CheckoutPaymentFactory::create(
            $checkout,
            $paymentOption,
            $amount,
            null,
            $paymentCard,
            $paymentPoints,
            $paymentAffirm,
            $paymentVoucher,
            $paymentPromoCode,
        );

        self::assertInstanceOf(CheckoutPayment::class, $result);
        self::assertEquals($checkout, $result->getCheckout());
        self::assertEquals($paymentOption, $result->getPaymentOption());
        self::assertEquals($amount, $result->getAmount());
        self::assertEquals($paymentCard, $result->getPaymentCard());
        self::assertEquals($paymentPoints, $result->getPaymentPoints());
        self::assertEquals($paymentAffirm, $result->getPaymentAffirm());
        self::assertEquals($paymentVoucher, $result->getPaymentVoucher());
        self::assertEquals($paymentPromoCode, $result->getPaymentPromoCode());
        self::assertEquals(CheckoutStatus::CREATED, $result->getStatus());
        self::assertInstanceOf(ArrayCollection::class, $result->getCharges());
    }
}
