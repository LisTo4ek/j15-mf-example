<?php

declare(strict_types=1);

namespace App\Domain\Charge\Handler;

use App\Domain\Charge\Message\AsyncVoidMessage;
use App\Domain\Charge\Message\VoidMessage;
use App\Domain\Charge\Service\Void\VoidService;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\CheckoutChargeStatus;
use App\Repository\CheckoutCharge\CheckoutChargeRepository;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

final readonly class VoidHandler
{
    public function __construct(
        private CheckoutChargeRepository $repository,
        private VoidService $voidService,
        private ExceptionLogger $logger,
    ) {
    }

    #[AsMessageHandler]
    public function handleSync(VoidMessage $message): HandlerResultDto
    {
        return $this->process($message->charge);
    }

    #[AsMessageHandler]
    public function handleAsync(AsyncVoidMessage $message): void
    {
        $charge = $this->repository->find($message->chargeId);
        if (!$charge) {
            return;
        }

        if (!self::isChargeValid($charge)) {
            return;
        }

        $this->process($charge);
    }

    private function process(CheckoutCharge $charge): HandlerResultDto
    {
        try {
            $dto = $this->voidService->void($charge);
            if (!$dto) {
                return HandlerResultDto::create(
                    ResultStatus::VALIDATION_ERROR,
                    $charge,
                    'Void is not supported.'
                );
            }

            return HandlerResultDto::ok($charge);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR, $charge);
        }
    }

    private static function isChargeValid(CheckoutCharge $charge): bool
    {
        if ($charge->getStatus() !== CheckoutChargeStatus::AUTHORIZED) {
            return false;
        }

        return true;
    }
}
