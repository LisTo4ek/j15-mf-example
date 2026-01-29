<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Domain\Charge\Service\Authorize\AuthorizeService;
use App\Domain\Charge\Service\FraudService;
use App\Entity\Checkout;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Repository\NextStep\NextStepCheckoutContentRepository;
use App\Repository\NextStep\NextStepCheckoutRepository;
use App\Service\Log\ExceptionLogger;
use App\Service\NextStep\NextStepChargeService;

class CheckoutAutoChargeService
{
    public function __construct(
        private readonly NextStepChargeService $nextStepChargeService,
        private readonly NextStepCheckoutContentRepository $nextStepCheckoutContentRepository,
        private readonly NextStepCheckoutRepository $nextStepCheckoutRepository,
        private readonly AuthorizeService $chargeService,
        private readonly FraudService $fraudService,
        private readonly ExceptionLogger $logger,
    ) {
    }

    /**
     * @throws \Throwable
     */
    public function charge(Checkout $checkout): void
    {
        $needConfirm = false;
        foreach ($checkout->getCharges() as $charge) {
            try {
                if ($charge->getStatus() === CheckoutChargeStatus::CREATED) {
                    $this->chargeService->authorize($charge, $charge->getProvider(), null);
                    $this->fraudService->validate($charge);
                }
            } catch (\Throwable $e) {
                $this->logger->error($e);
            }

            if ($this->nextStepChargeService->find($charge)) {
                $needConfirm = true;
            }
        }

        if ($needConfirm) {
            $this->saveNextStepRecord($checkout);
        }
    }

    /**
     * @throws \Throwable
     */
    private function saveNextStepRecord(Checkout $checkout): void
    {
        $checkoutId = $checkout->getId()->toRfc4122();

        $contentId = $this->nextStepCheckoutContentRepository->save($checkoutId);
        $this->nextStepCheckoutRepository->save($checkoutId, $contentId);
    }
}
