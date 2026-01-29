<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\Provider\Tp;

use App\Domain\Dto\CheckResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Provider\Tp\Request\TpQueryRequest;
use App\Provider\Tp\Response\TpErrorResponse;
use App\Provider\Tp\Response\TpQueryResponse;
use App\Provider\Tp\Service\TpStatusService;
use App\Provider\Tp\TpQueryInterface;

class TpCheckStatusProcessor
{
    public function __construct(
        private readonly TpStatusService $statusService,
    ) {
    }

    public function checkStatus(
        TpQueryInterface $provider,
        CheckoutCharge $charge,
    ): ?CheckResultDto {
        $merchantTransactionId = $charge->getOrderReference();
        if (!$merchantTransactionId) {
            return null;
        }

        $request = new TpQueryRequest();
        $request->merchantTransactionId = $merchantTransactionId;

        /** @var TpErrorResponse|TpQueryResponse|null $response */
        $response = $provider->query($request);
        if (!$response) {
            return null;
        }

        if ($response instanceof TpErrorResponse) {
            return $this->checkErrorResponse($response);
        }

        return $this->checkQueryResponse($response);
    }

    private function checkErrorResponse(TpErrorResponse $response): ?CheckResultDto
    {
        if ($response->httpStatusCode === 404) {
            return CheckResultDto::create(notFound: true);
        }

        return null;
    }

    private function checkQueryResponse(TpQueryResponse $response): ?CheckResultDto
    {
        $tpPayments = $response->payments ?? [];

        $threeDSecureStatus = null;
        $transactions = [];
        foreach ($tpPayments as $tpPayment) {
            $type = $this->statusService->matchType($tpPayment);
            if (!$type) {
                return null;
            }

            if ($tpPayment->threeDSecure) {
                $threeDSecureStatus = $this->statusService->getThreeDSecureStatus(
                    $tpPayment->threeDSecure->eci ?? ''
                );
            }

            $status = $this->statusService->matchStatus($tpPayment);

            $transactions[] = new TransactionDto(
                $type,
                $status,
                $tpPayment->amount,
                $tpPayment->id,
                $status->isFailed() ? $tpPayment->result?->description : '',
                $tpPayment->timestamp,
            );
        }

        return CheckResultDto::create(
            $transactions,
            $threeDSecureStatus,
        );
    }
}
