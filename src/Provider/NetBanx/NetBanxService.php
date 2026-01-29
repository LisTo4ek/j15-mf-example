<?php

declare(strict_types=1);

namespace App\Provider\NetBanx;

use App\Domain\Dto\NextStepDto;
use App\Provider\Common\Helper\CardholderNameExtractor;
use App\Provider\NetBanx\Command\FetchPaymentCommand;
use App\Provider\NetBanx\Command\PaymentCommand;
use App\Provider\NetBanx\Dto\NetBanxResultDto;
use App\Provider\NetBanx\Request\CardTerminalPaymentRequest;
use App\Provider\NetBanx\Request\Resource\PaymentCard;
use App\Provider\NetBanx\Response\NetBanxErrorResponse;
use App\Provider\NetBanx\Response\NetBanxPaymentResponse;
use App\Provider\NetBanx\Response\NetBanxResponse;
use App\Provider\NetBanx\Response\NetBanxStatus;
use App\Service\Country\CountryCodeRecognition;

class NetBanxService
{
    public function __construct(
        private readonly NetBanxOmnipayService $paymentService,
        private readonly CountryCodeRecognition $countryCodeRecognition,
    ) {
    }

    public function purchase(PaymentCommand $command): NetBanxResultDto
    {
        [$firstName, $lastName] = CardholderNameExtractor::extract($command->cardholderName);

        $request = CardTerminalPaymentRequest::create(
            $command->amount,
            $command->merchantRefNumber,
            PaymentCard::create(
                $command->number,
                $command->expMonth,
                $command->expYear,
                $command->cvv,
                $firstName,
                $lastName,
                $command->zip,
                $this->countryCodeRecognition->getAlpha2CodeByCountryName($command->country ?? '') ?? $command->country,
                $command->state,
                $command->line1,
                $command->city
            ),
        );

        try {
            /** @var NetBanxResponse $response */
            $response = $this->paymentService->purchase($request);
        } catch (\Throwable) {
            return $this->processResponse(null);
        }

        return $this->processResponse($response);
    }

    public function retrieve(FetchPaymentCommand $command): NetBanxResultDto
    {
        try {
            /** @var NetBanxResponse $response */
            $response = $this->paymentService->fetchPayment($command);
        } catch (\Throwable) {
            return $this->processResponse(null);
        }

        return $this->processResponse($response);
    }

    private function processResponse(?NetBanxResponse $response): NetBanxResultDto
    {
        if ($response instanceof NetBanxErrorResponse) {
            return NetBanxResultDto::create(
                status: NetBanxStatus::ERROR,
                declineReason: \sprintf('%s Reason: %s', $response->getCode(), $response->getError()),
            );
        }

        if (!$response instanceof NetBanxPaymentResponse) {
            return NetBanxResultDto::create(
                status: NetBanxStatus::PENDING,
            );
        }

        $status = \strtoupper($response->getStatus());

        return NetBanxResultDto::create(
            status: NetBanxStatus::tryFrom($status) ?? NetBanxStatus::PENDING,
            providerRefId: $response->getId(),
            nextStep: $response->isRedirected
                ? NextStepDto::create('GET', $response->redirectContent, true)
                : null
        );
    }
}
