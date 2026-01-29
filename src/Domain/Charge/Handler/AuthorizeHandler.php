<?php

declare(strict_types=1);

namespace App\Domain\Charge\Handler;

use App\Domain\Charge\Message\AuthorizeMessage;
use App\Domain\Charge\Service\Authorize\AuthorizeService;
use App\Domain\Charge\Service\FraudService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class AuthorizeHandler
{
    public function __construct(
        private AuthorizeService $chargeService,
        private FraudService $fraudService,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(AuthorizeMessage $message): HandlerResultDto
    {
        $charge = $message->charge;

        try {
            $this->chargeService->authorize($charge, $message->provider, $message->returnUrl);
            $this->fraudService->validate($charge);

            return HandlerResultDto::ok($charge);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR, $charge);
        }
    }
}
