<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\AuthService\AuthService;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:auth:token_info:test', description: 'Test Auth service token info.')]
final class AuthTestInfoCommand extends AbstractCommand
{
    public function __construct(
        private readonly AuthService $service,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    public function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $token = (string) $input->getArgument('token');

        $authToken = $this->service->getTokenInfo($token);
        if (!$authToken) {
            $this->info($output, 'Auth token not found', [
                'token' => $token,
            ]);

            return false;
        }

        $this->info($output, 'Auth token info', [
            'clientId' => $authToken->clientId,
            'accessToken' => $authToken->accessToken,
            'scopes' => \implode(', ', $authToken->scopes),
        ]);

        return true;
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            'token',
            InputArgument::REQUIRED,
            'Token'
        );
    }
}
