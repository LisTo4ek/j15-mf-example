<?php

declare(strict_types=1);

namespace App\Console;

use App\Domain\Charge\Message\AsyncCheckTripStatusMessage;
use App\Domain\Checkout\Service\TripStatus\TripStatusService;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\Exception\ExceptionInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

#[AsCommand(name: 'ps:trip_status:check', description: 'Check trip status.')]
final class CheckTripStatusCommand extends AbstractCommand
{
    public function __construct(
        private readonly TripStatusService $tripStatusService,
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
        $checkoutIds = $this->tripStatusService->getScheduledIds();
        foreach ($checkoutIds as $checkoutId) {
            $checkoutId = Uuid::fromBinary($checkoutId)->toRfc4122();
            $this->info($output, 'Check trip status for checkout ', ['$checkoutId' => $checkoutId]);
            $this->scheduleTripStatusCheck($checkoutId);
        }

        return true;
    }

    /**
     * @throws ExceptionInterface
     */
    private function scheduleTripStatusCheck(string $checkoutId): void
    {
        $this->bus->dispatch(
            new AsyncCheckTripStatusMessage($checkoutId)
        );
    }
}
