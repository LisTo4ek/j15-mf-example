<?php

declare(strict_types=1);

namespace App\Provider\ArcPayments;

use App\Entity\Enum\Provider;
use App\Provider\Amex\AmexService;
use App\Provider\Amex\Dto\AmexResultDto;
use App\Provider\Amex\Request\Resource\PaymentCard;
use App\Provider\ArcPayments\Command\ArcPaymentsPurchaseCommand;
use App\Provider\ArcPayments\Gateway\ArcPaymentGateway;
use App\Provider\ArcPayments\Request\ArcPaymentsPurchaseRequest;
use App\Provider\ArcPayments\Response\ArcPaymentsErrorResponse;
use App\Provider\ArcPayments\Response\ArcPaymentsPurchaseResponse;
use App\Provider\TestScenario\ProviderScenarioService;
use App\Service\Link\NotificationUrlLinkGeneratorService;
use App\Service\Log\ExceptionLogger;

class ArcPaymentsService extends AmexService
{
    protected const string BLOCK_PURCHASE_RQ = 'block_purchase_rq';
    protected const string BLOCK_PURCHASE_RS = 'block_purchase_rs';

    protected const Provider PROVIDER = Provider::ARC_PAYMENTS;

    public function __construct(
        NotificationUrlLinkGeneratorService $linkGeneratorService,
        ArcPaymentGateway $gateway,
        ExceptionLogger $logger,
        ProviderScenarioService $scenarioService,
    ) {
        parent::__construct($linkGeneratorService, $gateway, $logger, $scenarioService);
    }

    public function purchase(ArcPaymentsPurchaseCommand $command): AmexResultDto
    {
        $request = ArcPaymentsPurchaseRequest::create(
            $command->orderId,
            $command->transactionId,
            $command->transactionReference,
            $command->currency,
            $command->amount,
            PaymentCard::create(
                $command->card->firstName,
                $command->card->lastName,
                $command->card->number,
                $command->card->expMonth,
                $command->card->expYear,
                $command->card->cvv
            ),
            $command->travel->bookingReference,
            $command->travel->agentCode,
            $command->travel->agentName,
            $command->paymentsDocumentType,
            $command->passengers,
        );

        try {
            $this->scenarioService->block(self::BLOCK_PURCHASE_RQ);
            /** @var ArcPaymentsPurchaseResponse|ArcPaymentsErrorResponse $result */
            $result = $this->gateway->purchase($request);
            $this->scenarioService->block(self::BLOCK_PURCHASE_RS);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return $this->processResponse($command->transactionId, null, $e->getMessage(), $command->amount);
        }

        return $this->processResponse($command->transactionId, $result, null, $command->amount);
    }
}
