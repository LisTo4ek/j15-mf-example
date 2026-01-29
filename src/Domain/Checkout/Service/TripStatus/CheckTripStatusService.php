<?php

declare(strict_types=1);

namespace App\Domain\Checkout\Service\TripStatus;

use App\Domain\Checkout\Dto\CheckTripStatusDto;
use App\Entity\Enum\TripStatus;
use App\Service\Erp\ErpService;

class CheckTripStatusService
{
    public function __construct(
        private readonly ErpService $erpService,
    ) {
    }

    public function checkTripStatus(string $tripId): CheckTripStatusDto
    {
        $result = $this->erpService->getTripReport($tripId);

        if (!$result) {
            return CheckTripStatusDto::create($tripId, null);
        }

        return CheckTripStatusDto::create($tripId, self::mapTripStatus($result->getStatus()));
    }

    private static function mapTripStatus(string $status): TripStatus
    {
        return TripStatus::tryFrom($status);
    }
}
