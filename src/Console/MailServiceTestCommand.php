<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\Log\CommandLogger;
use App\Service\MailService\Dto\SendReportDto;
use App\Service\MailService\MailService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:mail-service:test', description: 'Test Mail service config.')]
final class MailServiceTestCommand extends AbstractCommand
{
    private const string EMAIL = 'email';

    public function __construct(
        private readonly MailService $mailService,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(self::EMAIL, InputArgument::REQUIRED, 'Email address to send test mail');
    }

    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $emailCode = (string) $input->getArgument(self::EMAIL);
        if (!$emailCode) {
            throw new \InvalidArgumentException('email is required.');
        }

        try {
            $this->mailService->sendReport(self::createReportDto($emailCode));
        } catch (\Exception $e) {
            $this->error($output, $e);

            return false;
        }

        $this->info($output, 'Ok');

        return true;
    }

    private static function createReportDto(string $email): SendReportDto
    {
        return SendReportDto::create(
            reportType: 'test',
            reportLink: 'https://www.business-class.com',
            userName: 'Test User',
            userEmail: $email,
        );
    }
}
