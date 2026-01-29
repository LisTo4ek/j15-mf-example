<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Amex;

use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Domain\Helper\StringValueConverter;
use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\Refund;
use App\Provider\Amex\Command\AmexAuthenticationCommand;
use App\Provider\Amex\Command\AmexAuthorizationCommand;
use App\Provider\Amex\Command\AmexCaptureCommand;
use App\Provider\Amex\Command\AmexVoidCommand;
use App\Provider\Amex\Command\PaymentRefundCommand;
use App\Provider\Amex\Dto\AmexAddressDto;
use App\Provider\Amex\Dto\AmexCardDto;
use App\Provider\Amex\Dto\AmexCustomerDto;
use App\Provider\Amex\Dto\AmexPassengerDto;
use App\Provider\Amex\Dto\AmexPaymentsTravelDto;
use App\Provider\Common\Helper\CardholderNameExtractor;
use App\Service\Country\CountryCodeRecognition;
use Symfony\Component\Uid\Uuid;

class AmexCommandBuilder
{
    public function __construct(
        public readonly ?string $bookingReference,
        public readonly ?string $travelAgentCode,
        public readonly ?string $travelAgentName,
        public readonly ?string $paymentsDocumentType,
        public readonly ?string $customerFirstName,
        public readonly ?string $customerLastName,
        private readonly CountryCodeRecognition $countryCodeRecognition,
    ) {
    }

    public function createAuthenticationCommand(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        ?string $transactionId = null,
    ): AmexAuthenticationCommand {
        $transactionId ??= Uuid::v6()->toRfc4122();
        $checkout = $charge->getCheckout();

        $cardDto = $this->buildCard($cardDetailsDto);
        $addressDto = $this->buildAddress($checkout);
        $customerDto = $this->buildCustomer($checkout);

        return new AmexAuthenticationCommand(
            $charge->getOrderReference(),
            $transactionId,
            $charge->getAmount(),
            $charge->getCurrency()->value,
            $cardDto,
            $addressDto,
            $customerDto,
        );
    }

    public function createAuthorizationCommand(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        ?string $transactionReference,
        bool $withAirlineData = false,
    ): AmexAuthorizationCommand {
        $transactionId = Uuid::v6()->toRfc4122();
        $checkout = $charge->getCheckout();

        $cardDto = $this->buildCard($cardDetailsDto);
        $addressDto = $this->buildAddress($checkout);
        $customerDto = $this->buildCustomer($checkout);
        $travelDto = $withAirlineData ? $this->buildTravel() : null;

        return new AmexAuthorizationCommand(
            $charge->getOrderReference(),
            $transactionId,
            $transactionReference,
            $charge->getAmount(),
            $charge->getCurrency()->value,
            $cardDto,
            $addressDto,
            $customerDto,
            $travelDto,
            $withAirlineData ? $this->paymentsDocumentType : null,
            $withAirlineData ? $this->buildPassengers() : null,
        );
    }

    public function createCaptureCommand(
        CheckoutCharge $charge,
        string $transactionReference,
        float $amount,
        bool $withAirlineData = false,
    ): AmexCaptureCommand {
        $transactionId = Uuid::v6()->toRfc4122();
        $travelDto = $withAirlineData ? $this->buildTravel() : null;

        return new AmexCaptureCommand(
            $charge->getOrderReference(),
            $transactionId,
            $transactionReference,
            $amount,
            $charge->getCurrency()->value,
            $travelDto,
            $withAirlineData ? $this->paymentsDocumentType : null,
            $withAirlineData ? $this->buildPassengers() : null,
        );
    }

    public function createRefundCommand(
        Refund $refund,
        bool $withAirlineData,
    ): PaymentRefundCommand {
        $charge = $refund->getCheckoutCharge();
        $orderId = $charge->getOrderReference();
        $transactionId = $charge->getProviderRefId();

        $travelDto = $withAirlineData ? $this->buildTravel() : null;

        return PaymentRefundCommand::create(
            $orderId,
            $transactionId,
            $refund->getAmount(),
            $refund->getCheckout()->getCurrency()->value,
            null,
            $travelDto,
            $withAirlineData ? $this->paymentsDocumentType : null,
            $withAirlineData ? $this->buildPassengers() : null,
        );
    }

    public function createVoidCommand(
        CheckoutCharge $charge,
        string $transactionReference,
    ): AmexVoidCommand {
        $transactionId = Uuid::v6()->toRfc4122();

        return new AmexVoidCommand(
            $charge->getOrderReference(),
            $transactionId,
            $transactionReference,
        );
    }

    protected function buildCard(CardDetailsDto $cardDetailsDto): AmexCardDto
    {
        [$firstName, $lastName] = CardholderNameExtractor::extract($cardDetailsDto->cardholderName);

        return new AmexCardDto(
            $firstName,
            $lastName,
            $cardDetailsDto->cardNumber,
            $cardDetailsDto->cardExpMonth,
            $cardDetailsDto->cardExpYear,
            $cardDetailsDto->cardSecurityCode,
        );
    }

    protected function buildAddress(Checkout $checkout): AmexAddressDto
    {
        $address = $checkout->getAddress();
        $contact = $checkout->getContact();
        $country = StringValueConverter::emptyToNull($address->getCountry());
        $country = $country ? $this->countryCodeRecognition->getAlpha3Code($country) : null;

        return new AmexAddressDto(
            StringValueConverter::emptyToNull(
                StringValueConverter::maxLen($address->getZip(), 12)
            ),
            StringValueConverter::emptyToNull($address->getLine1()),
            StringValueConverter::emptyToNull($address->getLine2()),
            $country,
            StringValueConverter::emptyToNull(
                StringValueConverter::maxLen($address->getCity(), 20)
            ),
            StringValueConverter::emptyToNull(
                StringValueConverter::maxLen($address->getState(), 2)
            ),
            StringValueConverter::emptyToNull($contact->getEmail()),
        );
    }

    protected function buildCustomer(Checkout $checkout): AmexCustomerDto
    {
        return new AmexCustomerDto(
            $checkout->getIp(),
            $checkout->getUserAgent(),
        );
    }

    protected function buildTravel(): AmexPaymentsTravelDto
    {
        return new AmexPaymentsTravelDto(
            $this->bookingReference,
            $this->travelAgentCode,
            $this->travelAgentName,
        );
    }

    /**
     * @return array<AmexPassengerDto>|null
     */
    protected function buildPassengers(): ?array
    {
        if (!$this->customerFirstName || !$this->customerLastName) {
            return null;
        }

        $passengers = [];
        $passengers[] = new AmexPassengerDto(
            $this->customerFirstName,
            $this->customerLastName,
        );

        return $passengers;
    }
}
