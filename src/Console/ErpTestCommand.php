<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\Erp\ErpService;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:erp:trip-info:test', description: 'Test ERP config.')]
final class ErpTestCommand extends AbstractCommand
{
    private const string TRIP_ID = 'trip';

    public function __construct(
        private readonly ErpService $service,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(self::TRIP_ID, InputArgument::REQUIRED, 'Trip ID');
    }

    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $tripId = (string) $input->getArgument(self::TRIP_ID);
        if (!$tripId) {
            throw new \InvalidArgumentException('Trip id is required.');
        }

        $result = $this->service->getTripReport($tripId);
        if (!$result) {
            throw new \RuntimeException('Trip not found or service is not configured correctly.');
        }

        $this->info($output, 'Trip found', [
            'trip_id' => $result->getUid(),
            'status' => $result->getStatus(),
        ]);

        return true;
    }
}
