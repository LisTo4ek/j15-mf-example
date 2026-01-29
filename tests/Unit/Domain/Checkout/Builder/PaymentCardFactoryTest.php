<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\PaymentCardFactory;
use App\Entity\Enum\CardBrand;
use App\Entity\Enum\CryptoProvider;
use App\Entity\PaymentCard;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PaymentCardFactoryTest extends TestCase
{
    #[Test]
    public function createWillCreateNewPaymentCard(): void
    {
        $cardholderName = 'test_cardholder_name';
        $numberHash = 'test_number_hash';
        $expMonthHash = 'test_exp_month_hash';
        $expYearHash = 'test_exp_year_hash';
        $cvvHash = 'test_cvv_hash';
        $cardBrand = CardBrand::UNION_PAY;
        $last4Digits = '1234';
        $cryptoProvider = CryptoProvider::AWS_KMS;

        $result = PaymentCardFactory::create(
            $cardholderName,
            $numberHash,
            $expMonthHash,
            $expYearHash,
            $cvvHash,
            $cardBrand,
            $last4Digits,
            $cryptoProvider
        );

        self::assertInstanceOf(PaymentCard::class, $result);
        self::assertEquals($cardholderName, $result->getCardholderName());
        self::assertEquals($numberHash, $result->getNumberHash());
        self::assertEquals($expMonthHash, $result->getExpMonthHash());
        self::assertEquals($expYearHash, $result->getExpYearHash());
        self::assertEquals($cvvHash, $result->getCvvHash());
        self::assertEquals($cardBrand, $result->getBrand());
        self::assertEquals($last4Digits, $result->getLast4Digits());
        self::assertEquals($cryptoProvider, $result->getCryptoProvider());
    }
}
