<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service;

use App\Domain\Checkout\Interfaces\CheckoutChargesHolderInterface;
use App\Domain\Checkout\Interfaces\CheckoutStatusHolderInterface;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Entity\Enum\CheckoutChargeType;
use App\Entity\Enum\CheckoutStatus;

class CheckoutStatusDeterminatorService
{
    public function determine(CheckoutChargesHolderInterface $holder): CheckoutStatus
    {
        if ($holder instanceof CheckoutStatusHolderInterface) {
            // CANCELED
            if ($holder->getStatus() === CheckoutStatus::CANCELED) {
                return CheckoutStatus::CANCELED;
            }
        }

        $charges = $holder->getCharges();

        return $this->determineCreated($charges)
            ?? $this->determineCanceled($charges)
            ?? $this->determineInitialized($charges)
            ?? $this->determineOk($charges)
            ?? $this->determineFailed($charges)
            ?? CheckoutStatus::PENDING;
        // TODO: refunded statuses.
    }

    /**
     * @param \Traversable<CheckoutCharge> $charges
     */
    private function determineCreated(\Traversable $charges): ?CheckoutStatus
    {
        // CREATED
        if (!self::hasType($charges, CheckoutChargeType::PAYMENT)) {
            return CheckoutStatus::CREATED;
        }

        return null;
    }

    /**
     * @param \Traversable<CheckoutCharge> $charges
     */
    private function determineCanceled(\Traversable $charges): ?CheckoutStatus
    {
        // CANCELED
        if (self::allHaveStatus($charges, CheckoutChargeStatus::CANCELED)) {
            return CheckoutStatus::CANCELED;
        }

        return null;
    }

    /**
     * @param \Traversable<CheckoutCharge> $charges
     */
    private function determineInitialized(\Traversable $charges): ?CheckoutStatus
    {
        // INITIALIZED
        if (self::allHaveStatus($charges, CheckoutChargeStatus::CREATED)) {
            return CheckoutStatus::INITIALIZED;
        }

        return null;
    }

    /**
     * @param \Traversable<CheckoutCharge> $charges
     */
    private function determineOk(\Traversable $charges): ?CheckoutStatus
    {
        if (self::allHaveStatus($charges, [CheckoutChargeStatus::OK, CheckoutChargeStatus::AUTO_CAPTURED])) {
            return CheckoutStatus::OK;
        }

        return null;
    }

    /**
     * @param \Traversable<CheckoutCharge> $charges
     */
    private function determineFailed(\Traversable $charges): ?CheckoutStatus
    {
        $hasFailed = self::hasStatus($charges, CheckoutChargeStatus::FAILED);
        $hasAutoVoided = self::hasStatus($charges, CheckoutChargeStatus::AUTO_VOIDED);

        if ($hasFailed || $hasAutoVoided) {
            $checkStatuses = [
                CheckoutChargeStatus::PENDING,
                CheckoutChargeStatus::OK,
                CheckoutChargeStatus::AUTO_CAPTURED,
                CheckoutChargeStatus::AUTHORIZED,
            ];
            if (!self::hasStatus($charges, $checkStatuses)) {
                return CheckoutStatus::FAILED;
            }
        }

        return null;
    }

    /**
     * @param \Traversable<CheckoutCharge> $charges
     */
    private static function hasType(\Traversable $charges, CheckoutChargeType $type): bool
    {
        /** @var CheckoutCharge $charge */
        foreach ($charges as $charge) {
            if ($charge->getType() === $type) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param \Traversable<CheckoutCharge>                     $charges
     * @param CheckoutChargeStatus|array<CheckoutChargeStatus> $status
     */
    private static function allHaveStatus(\Traversable $charges, CheckoutChargeStatus|array $status): bool
    {
        if (!\is_array($status)) {
            $status = [$status];
        }
        /** @var CheckoutCharge $charge */
        foreach ($charges as $charge) {
            if ($charge->getType() !== CheckoutChargeType::PAYMENT) {
                continue;
            }

            if (!\in_array($charge->getStatus(), $status, true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param \Traversable<CheckoutCharge>                     $charges
     * @param CheckoutChargeStatus|array<CheckoutChargeStatus> $status
     */
    private static function hasStatus(\Traversable $charges, CheckoutChargeStatus|array $status): bool
    {
        if (!\is_array($status)) {
            $status = [$status];
        }
        /** @var CheckoutCharge $charge */
        foreach ($charges as $charge) {
            if ($charge->getType() !== CheckoutChargeType::PAYMENT) {
                continue;
            }

            if (\in_array($charge->getStatus(), $status, true)) {
                return true;
            }
        }

        return false;
    }
}
