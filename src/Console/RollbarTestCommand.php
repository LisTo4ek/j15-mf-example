<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\Log\CommandLogger;
use App\Service\Log\ExceptionLogger;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:rollbar:test', description: 'Test Rollbar service.')]
final class RollbarTestCommand extends AbstractCommand
{
    public function __construct(
        private readonly ExceptionLogger $exceptionLogger,
        private readonly LoggerInterface $anotherLogger,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    public function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $exception = new \RuntimeException('Test Rollbar exception (via logger)');
        $this->exceptionLogger->error($exception);

        $this->anotherLogger->info('This message should not be sent to rollbar.');
        $this->anotherLogger->critical('Test critical message via logger.');

        throw new \LogicException('Test Rollbar exception (via throw)');
    }
}
