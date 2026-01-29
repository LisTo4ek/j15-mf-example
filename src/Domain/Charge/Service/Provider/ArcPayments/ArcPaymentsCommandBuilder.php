<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\ArcPayments;

use App\Domain\Charge\Service\Provider\Amex\AmexCommandBuilder;
use App\Domain\Checkout\Dto\CardDetailsDto;
use App\Entity\CheckoutCharge;
use App\Provider\ArcPayments\Command\ArcPaymentsPurchaseCommand;
use Symfony\Component\Uid\Uuid;

class ArcPaymentsCommandBuilder extends AmexCommandBuilder
{
    public function createPurchaseCommand(
        CheckoutCharge $charge,
        CardDetailsDto $cardDetailsDto,
        ?string $transactionReference,
        float $amount,
    ): ArcPaymentsPurchaseCommand {
        $transactionId = Uuid::v6()->toRfc4122();
        $cardDto = $this->buildCard($cardDetailsDto);
        $travelDto = $this->buildTravel();

        return new ArcPaymentsPurchaseCommand(
            $charge->getOrderReference(),
            $transactionId,
            $transactionReference,
            $amount,
            $charge->getCurrency()->value,
            $cardDto,
            $travelDto,
            $this->paymentsDocumentType,
            $this->buildPassengers(),
        );
    }
}
