<?php

declare(strict_types=1);

namespace App\Domain\CheckoutPaymentVerification\Service;

use App\Domain\Charge\Service\Authorize\AuthorizeService;
use App\Entity\CheckoutCharge;
use App\Service\Link\VerificationLinkGeneratorService;
use App\Service\Log\ExceptionLogger;

class VerificationChargeProcessingService
{
    public function __construct(
        private readonly VerificationLinkGeneratorService $linkGenerator,
        private readonly AuthorizeService $authorizeService,
        private readonly ExceptionLogger $logger,
    ) {
    }

    public function process(CheckoutCharge $charge, string $contentId): bool
    {
        try {
            $returnUrl = $this->linkGenerator->generate($contentId);

            return $this->authorizeService->authorize($charge, null, $returnUrl);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return false;
        }
    }
}
