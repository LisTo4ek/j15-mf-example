<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Checkout\Builder;

use App\Domain\Checkout\Builder\CheckoutBuilder;
use App\Domain\Checkout\Dto\AddressDto;
use App\Domain\Checkout\Dto\CheckoutCreateDto;
use App\Domain\Checkout\Dto\CheckoutItemDto;
use App\Domain\Checkout\Dto\CheckoutPaymentDto;
use App\Domain\Checkout\Dto\ContactDto;
use App\Domain\Checkout\Dto\SegmentDto;
use App\Domain\Checkout\Dto\TripDto;
use App\Domain\Checkout\Message\CheckoutUpdateMessage;
use App\Entity\Checkout;
use App\Entity\CheckoutAddress;
use App\Entity\CheckoutContact;
use App\Entity\CheckoutItem;
use App\Entity\CheckoutPayment;
use App\Entity\CheckoutTrip;
use App\Entity\Customer;
use App\Entity\Enum\CheckoutFlowType;
use App\Entity\Enum\CheckoutItemType;
use App\Entity\Enum\Currency;
use App\Entity\Enum\PaymentOption;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class CheckoutBuilderTest extends TestCase
{
    private const string REF_ID = 'some_ref_id';
    private const float AMOUNT = 9876.99;
    private const string IP = 'some_test_ip';
    private const string USER_AGENT = 'some_test_user_agent';
    private const string LOCALE = 'some_test_locale';
    private const Currency CURRENCY = Currency::UAH;
    private const CheckoutFlowType FLOW_TYPE = CheckoutFlowType::OFFLINE;

    private const bool IS_REVENUE = true;
    private const string PQ_ID = 'some_test_pq_id';

    #[Test]
    public function testCreateWillCreateCheckoutAndReturnBuilder(): void
    {
        $dto = $this->createCheckoutCreateDto();

        $result = CheckoutBuilder::create($dto);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    #[Test]
    public function testGetResultWillReturnBuiltCheckout(): void
    {
        $dto = $this->createCheckoutCreateDto();

        $builder = CheckoutBuilder::create($dto);

        $result = $builder->getResult();

        self::assertInstanceOf(Checkout::class, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testUpdateWillUpdateCheckoutAndReturnBuilder(): void
    {
        $checkout = self::createMock(Checkout::class);

        $result = $this->getBuilder($checkout);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testBuildTripWillUpdateCheckoutTripAndReturnBuilder(): void
    {
        $segments = self::createMock(ArrayCollection::class);
        $segments->expects(self::once())
            ->method('clear');

        $checkoutTrip = self::createMock(CheckoutTrip::class);
        $checkoutTrip->expects(self::once())
            ->method('getSegments')
            ->willReturn($segments);

        $checkoutTrip->expects(self::atLeastOnce())
            ->method('addSegment');

        $checkout = self::createMock(Checkout::class);
        $checkout->expects(self::atLeastOnce())
            ->method('getTrip')
            ->willReturn($checkoutTrip);

        $segmentDto1 = new SegmentDto(
            new \DateTimeImmutable(),
            'KBP',
            'BER'
        );

        $segmentDto2 = new SegmentDto(
            new \DateTimeImmutable(),
            'BER',
            'AMA'
        );

        $segments = [$segmentDto1, $segmentDto2];

        $dto = new TripDto($segments);

        $builder = $this->getBuilder($checkout);

        $result = $builder->buildTrip($dto);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testBuildCustomerWillSetCheckoutCustomerAndReturnBuilder(): void
    {
        $customer = self::createMock(Customer::class);

        $checkout = $this->createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('setCustomer')
            ->with($customer);

        $builder = $this->getBuilder($checkout);

        $result = $builder->buildCustomer($customer);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testBuildContactWillUpdateCheckoutContactAndReturnBuilder(): void
    {
        $name = 'test_name';
        $phone = 'test_phone';
        $email = 'test_email';

        $contactDto = new ContactDto($name, $phone, $email);

        $checkoutContact = self::createMock(CheckoutContact::class);
        $checkoutContact->expects(self::once())
            ->method('setName')
            ->with($name);
        $checkoutContact->expects(self::once())
            ->method('setPhone')
            ->with($phone);
        $checkoutContact->expects(self::once())
            ->method('setEmail')
            ->with($email);

        $checkout = self::createMock(Checkout::class);
        $checkout->expects(self::exactly(3))
            ->method('getContact')
            ->willReturn($checkoutContact);

        $builder = $this->getBuilder($checkout);

        $result = $builder->buildContact($contactDto);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testBuildAddressWillUpdateCheckoutAddressAndReturnBuilder(): void
    {
        $line1 = 'test_line_1';
        $line2 = 'test_line_2';
        $city = 'test_city';
        $country = 'test_country';
        $state = 'test_state';
        $zip = 'test_zip_01';
        $filteredZip = 'TEST_ZIP_0';

        $addressDto = new AddressDto(
            $line1,
            $line2,
            $city,
            $country,
            $state,
            $zip
        );

        $checkoutAddress = self::createMock(CheckoutAddress::class);
        $checkoutAddress->expects(self::once())
            ->method('setLine1')
            ->with($line1);
        $checkoutAddress->expects(self::once())
            ->method('setLine2')
            ->with($line2);
        $checkoutAddress->expects(self::once())
            ->method('setCity')
            ->with($city);
        $checkoutAddress->expects(self::once())
            ->method('setCountry')
            ->with($country);
        $checkoutAddress->expects(self::once())
            ->method('setState')
            ->with($state);
        $checkoutAddress->expects(self::once())
            ->method('setZip')
            ->with($filteredZip);

        $checkout = self::createMock(Checkout::class);
        $checkout->expects(self::exactly(6))
            ->method('getAddress')
            ->willReturn($checkoutAddress);

        $builder = $this->getBuilder($checkout);

        $result = $builder->buildAddress($addressDto);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testBuildItemsWillUpdateCheckoutItemsAndReturnBuilder(): void
    {
        $itemDto1 = new CheckoutItemDto(
            0.0,
            false,
            CheckoutItemType::FLIGHT,
            'some_description_1',
        );

        $itemDto2 = new CheckoutItemDto(
            0.0,
            false,
            CheckoutItemType::INSURANCE,
            'some_description_2',
        );

        $checkout = self::createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('clearItems');

        $checkout->expects(self::exactly(2))
            ->method('addItem')
            ->with(self::isInstanceOf(CheckoutItem::class));

        $builder = $this->getBuilder($checkout);

        $result = $builder->buildItems([$itemDto1, $itemDto2]);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    /**
     * @throws Exception
     */
    #[Test]
    public function testBuildPaymentsWillUpdateCheckoutPaymentsAndReturnBuilder(): void
    {
        $paymentDto1 = CheckoutPaymentDto::create(PaymentOption::CARD, 200.0);

        $paymentDto2 = CheckoutPaymentDto::create(PaymentOption::POINTS, 100.0);

        $paymentDto3 = CheckoutPaymentDto::create(PaymentOption::AFFIRM, 100.0);

        $paymentDto4 = CheckoutPaymentDto::create(PaymentOption::CARD_TOKEN, 200.0);

        $checkout = self::createMock(Checkout::class);
        $checkout->expects(self::once())
            ->method('clearPayments');

        $checkout->expects(self::exactly(4))
            ->method('addPayment')
            ->with(self::isInstanceOf(CheckoutPayment::class));

        $builder = $this->getBuilder($checkout);

        $result = $builder->buildPayments([$paymentDto1, $paymentDto2, $paymentDto3, $paymentDto4]);

        self::assertInstanceOf(CheckoutBuilder::class, $result);
    }

    private function createCheckoutCreateDto(): CheckoutCreateDto
    {
        return new CheckoutCreateDto(
            self::REF_ID,
            self::FLOW_TYPE,
            self::IS_REVENUE,
            self::LOCALE,
            self::IP,
            self::USER_AGENT,
            self::AMOUNT,
            self::CURRENCY,
            self::PQ_ID,
        );
    }

    private function getBuilder(Checkout $checkout): CheckoutBuilder
    {
        $message = CheckoutUpdateMessage::create($checkout);

        return CheckoutBuilder::update($checkout, $message);
    }
}
