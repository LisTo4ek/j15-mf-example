<?php

declare(strict_types=1);

namespace App\Api\Manager\Processor;

use App\Api\Exception\ApiUnprocessableEntityException;
use App\Api\Manager\Processor\Exception\ConfigurationMessageBusException;
use App\Domain\Common\Dto\HandlerResultDto;
use App\Domain\Common\Dto\ResultStatus;
use App\MessageBus\MessageInterface;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

final readonly class MessageBusProcessor
{
    public function __construct(
        private MessageBusInterface $bus,
    ) {
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     * @throws ExceptionInterface
     */
    public function dispatch(MessageInterface $message): mixed
    {
        $envelope = $this->bus->dispatch($message);

        return self::getHandlerResult($envelope);
    }

    /**
     * @throws ApiUnprocessableEntityException
     * @throws ConfigurationMessageBusException
     */
    private static function getHandlerResult(Envelope $envelope): mixed
    {
        /** @var HandledStamp $stamp */
        $stamp = $envelope->last(HandledStamp::class);
        $result = $stamp->getResult();
        if (!$result instanceof HandlerResultDto) {
            throw new ConfigurationMessageBusException('Handler must return ' . HandlerResultDto::class);
        }

        switch ($result->getResultStatus()) {
            case ResultStatus::OK:
                return $result->getObject();
            case ResultStatus::VALIDATION_ERROR:
                throw new ApiUnprocessableEntityException($result->getMessage() ?? '');
            default:
                throw new \RuntimeException();
        }
    }
}
