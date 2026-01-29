<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

abstract class AbstractCommand extends Command
{
    public function __construct(
        protected readonly CommandLogger $logger,
    ) {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->info($output, 'Start', [
            'args' => $input->getArguments(),
            'options' => $input->getOptions(),
        ]);

        try {
            $success = $this->doExecute($input, $output);

            $this->info($output, 'Finish', [
                'success' => $success,
            ]);

            return $success ? Command::SUCCESS : Command::FAILURE;
        } catch (\Throwable $e) {
            $this->error($output, $e);

            return Command::FAILURE;
        }
    }

    abstract protected function doExecute(InputInterface $input, OutputInterface $output): bool;

    /**
     * @param array<string, mixed> $context
     */
    protected function info(OutputInterface $output, string $message, array $context = []): void
    {
        $data = [
            'command' => $this->getName(),
            'message' => $message,
            'context' => $context,
        ];

        $output->writeln(\json_encode($data, JSON_UNESCAPED_UNICODE));
        $this->logger->log($this->getName(), $data);
    }

    /**
     * @param array<string, mixed> $context
     */
    protected function error(OutputInterface $output, \Throwable $exception, array $context = []): void
    {
        $data = [
            'command' => $this->getName(),
            'message' => $exception->getMessage(),
            'context' => $context,
        ];

        $output->writeln(\json_encode($data, JSON_UNESCAPED_UNICODE));
        $this->logger->logException($this->getName(), $exception, $context);
    }
}
