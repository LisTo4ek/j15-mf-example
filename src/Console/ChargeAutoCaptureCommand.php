<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Charge\Message\AsyncAutoCaptureMessage;
use App\Domain\Charge\Service\AutoCapture\AutoCaptureService;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(name: 'ps:charge:autocapture', description: 'Autocapture authorized charges')]
class ChargeAutoCaptureCommand extends AbstractCommand
{
    private const int LIMIT = 200;

    public function __construct(
        private readonly AutoCaptureService $autoCaptureService,
        private readonly MessageBusInterface $bus,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    /**
     * @throws \Exception
     * @throws ExceptionInterface
     */
    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $chargeIds = $this->autoCaptureService->getScheduledIds(self::LIMIT);
        foreach ($chargeIds as $chargeId) {
            $this->info($output, 'Capture scheduled', ['chargeId' => $chargeId]);
            $this->scheduleCapture($chargeId);
        }

        return true;
    }

    /**
     * @throws ExceptionInterface
     */
    private function scheduleCapture(int $chargeId): void
    {
        $this->bus->dispatch(
            new AsyncAutoCaptureMessage($chargeId)
        );
    }
}
