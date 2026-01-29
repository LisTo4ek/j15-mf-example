<?php

declare(strict_types=1);

namespace App\Domain\Charge\Service;

use App\Domain\Charge\Processor\ChargeProcessor;
use App\Domain\Charge\Service\CardValidation\CardValidationFinalizeService;
use App\Domain\Checkout\Service\CheckoutNotificationService;
use App\Domain\Checkout\Service\CheckoutStatusService;
use App\Domain\Checkout\Service\CustomProviderAccount\CustomProviderAccountService;
use App\Domain\Dto\ChargeDto;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\Provider;
use App\Entity\Enum\TransactionStatus;
use App\Entity\Enum\TransactionType;
use App\Service\Payment\OrderReferenceGenerator;

class ChargeUpdateService
{
    public function __construct(
        private readonly CheckoutStatusService $checkoutStatusService,
        private readonly ChargeStatusService $chargeStatusService,
        private readonly ChargeProcessor $chargeProcessor,
        private readonly CardValidationFinalizeService $cardValidationFinishService,
        private readonly NextStepService $nextStepService,
        private readonly ChargeCommonDataService $chargeCommonDataService,
        private readonly CheckoutNotificationService $checkoutNotificationService,
        private readonly CustomProviderAccountService $customProviderAccountService,
    ) {
    }

    public function initCharge(
        CheckoutCharge $charge,
        ?Provider $provider,
        ?string $returnUrl,
    ): void {
        if (!$charge->getOrderReference()) {
            $charge->setOrderReference(
                OrderReferenceGenerator::generate($charge)
            );
        }
        $charge->setReturnUrl($returnUrl);
        $charge->setProvider($provider ?? $charge->getProvider());

        if ($charge->getProvider()) {
            $charge->setProviderAccount($this->customProviderAccountService->getCustomProviderAccount($charge));
        }

        $this->chargeProcessor->update($charge);
    }

    public function pendingCharge(
        CheckoutCharge $charge,
        ?Provider $provider = null,
        bool $skipThreeDSecure = false,
        bool $notify = false,
    ): void {
        $charge->setProvider($provider ?? $charge->getProvider());

        if ($charge->getProvider() && !$charge->getProviderAccount()) {
            $charge->setProviderAccount($this->customProviderAccountService->getCustomProviderAccount($charge));
        }

        $charge->setStatus(CheckoutChargeStatus::PENDING);
        if ($skipThreeDSecure) {
            $charge->setStatus3ds(null);
        }

        $this->checkoutStatusService->refresh($charge->getCheckout());
        $this->chargeProcessor->update($charge);

        if ($notify) {
            $this->checkoutNotificationService->notify($charge->getCheckout());
        }
    }

    public function updateCharge(
        CheckoutCharge $charge,
        ?ChargeDto $dto = null,
    ): void {
        $oldStatus = $charge->getStatus();
        $status = $this->chargeStatusService->determine($charge);
        $charge->setStatus($status);

        $changed = $oldStatus !== $status;
        $changed = $this->chargeCommonDataService->setupCommonData($charge) || $changed;

        if ($dto) {
            $changed = $this->chargeCommonDataService->setupThreeDSecure(
                $charge,
                $dto->threeDSecureStatus,
                $dto->nextStep->check3ds ?? false,
            ) || $changed;
            if ($dto->nextStep) {
                $this->nextStepService->registerNextStep($charge, $dto->nextStep);
            }
            if ($dto->isFinalStatus) {
                $charge->setIsFinalStatus(true);
            }
        }

        $changed = $this->cardValidationFinishService->finalize($charge) || $changed;

        $this->checkoutStatusService->refresh($charge->getCheckout());
        $this->chargeProcessor->update($charge);

        if ($changed) {
            $this->checkoutNotificationService->notify($charge->getCheckout());
        }
    }

    public function autoVoidCharge(
        CheckoutCharge $charge,
    ): void {
        $charge->setStatus(CheckoutChargeStatus::PENDING);
        $charge->setRisky(true);

        $transaction = $charge->findTransaction(TransactionType::AUTHORIZATION, TransactionStatus::SUCCESS);
        $transaction?->setDeclineReason('Failed check 3DSecure is a reason for decline.');

        $this->checkoutStatusService->refresh($charge->getCheckout());
        $this->chargeProcessor->update($charge);
    }
}
