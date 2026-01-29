<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\AuthService\AuthService;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:auth:test', description: 'Test Auth service.')]
final class AuthTestCommand extends AbstractCommand
{
    public function __construct(
        private readonly AuthService $service,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    public function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $authToken = $this->service->getSessionToken();

        $this->info($output, 'Auth token', [
            'token' => $authToken,
        ]);

        return true;
    }
}
