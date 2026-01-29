<?php

declare(strict_types=1);

namespace App\Domain\Refund\Handler;

use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\Domain\IdempotencyKey\Dto\IdempotencyKeyCreateDto;
use App\Domain\IdempotencyKey\Service\IdempotencyKeyService;
use App\Domain\Refund\Builder\RefundFactory;
use App\Domain\Refund\Message\RefundCreateMessage;
use App\Domain\Refund\Processor\RefundProcessor;
use App\Entity\CheckoutCharge;
use App\Entity\Enum\IdempotencyKeyEntityName;
use App\Entity\Refund;
use App\Service\Log\ExceptionLogger;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class RefundCreateHandler
{
    public function __construct(
        private RefundProcessor $processor,
        private IdempotencyKeyService $idempotencyKeyService,
        private ExceptionLogger $logger,
    ) {
    }

    public function __invoke(RefundCreateMessage $message): HandlerResultDto
    {
        /** @var CheckoutCharge $charge */
        $charge = $message->charge;
        try {
            $refund = RefundFactory::create($message->checkout, $charge, $message->amount, $message->provider);

            $this->processor->create($refund);
            $this->createIdempotencyKey($message->idempotencyKey, $refund);

            return HandlerResultDto::ok($refund);
        } catch (\Throwable $e) {
            $this->logger->error($e);

            return HandlerResultDto::create(ResultStatus::SYSTEM_ERROR);
        }
    }

    private function createIdempotencyKey(?Uuid $idempotencyKey, Refund $refund): void
    {
        if ($idempotencyKey) {
            $this->idempotencyKeyService->create(
                IdempotencyKeyCreateDto::create(
                    $idempotencyKey,
                    IdempotencyKeyEntityName::REFUND,
                    $refund->getId()->toRfc4122()
                )
            );
        }
    }
}
