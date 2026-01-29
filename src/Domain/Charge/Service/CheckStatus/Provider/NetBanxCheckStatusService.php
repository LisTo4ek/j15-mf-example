<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service\CheckStatus\Provider;

use App\Domain\Charge\Service\CheckStatus\CheckStatusServiceInterface;
use App\Domain\Charge\Service\Provider\NetBanx\NetBanxStatusMatcher;
use App\Domain\Dto\CheckResultDto;
use App\Domain\Dto\TransactionDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\TransactionType;
use App\Provider\NetBanx\Command\FetchPaymentCommand;
use App\Provider\NetBanx\NetBanxService;

class NetBanxCheckStatusService implements CheckStatusServiceInterface
{
    public function __construct(
        private readonly NetBanxService $providerService,
    ) {
    }

    public function hasSupport(CheckoutCharge $charge): bool
    {
        return $charge->getProvider()?->isNetBanx() ?? false;
    }

    public function checkStatus(CheckoutCharge $charge): ?CheckResultDto
    {
        // Provider only for captures.
        $providerRefId = $charge->findTransaction(TransactionType::CAPTURE)?->getProviderRefId();
        if (!$providerRefId) {
            return null;
        }

        $result = $this->providerService->retrieve(
            FetchPaymentCommand::create(
                $providerRefId,
                $charge->getCheckout()->getCreatedAt(),
                new \DateTimeImmutable(),
            )
        );

        $transaction = new TransactionDto(
            TransactionType::CAPTURE,
            NetBanxStatusMatcher::matchStatus($result->status),
            $charge->getAmount(),
            $result->providerRefId ?? $providerRefId,
            $result->declineReason,
        );

        return CheckResultDto::create([$transaction]);
    }
}
