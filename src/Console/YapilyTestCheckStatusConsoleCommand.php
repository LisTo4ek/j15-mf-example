<?php

declare(strict_types=1);

namespace App\Console;

use App\Entity\Enum\Provider;
use App\Provider\Yapily\Command\YapilyCheckCommand;
use App\Provider\Yapily\YapilyConfig;
use App\Provider\Yapily\YapilyService;
use App\Repository\ProviderAccount\ProviderAccountRepository;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:provider:yapily:check-status:test', description: 'Test Yapily check status config.')]
final class YapilyTestCheckStatusConsoleCommand extends AbstractCommand
{
    private const string PAYMENT_REQUEST_ID = 'paymentRequestId';

    public function __construct(
        private readonly YapilyService $yapilyService,
        private readonly ProviderAccountRepository $accountRepository,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(
            self::PAYMENT_REQUEST_ID,
            InputArgument::REQUIRED,
            'Payment request id'
        );
    }

    /**
     * @throws \Exception
     */
    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $paymentRequestId = $input->getArgument(self::PAYMENT_REQUEST_ID);

        $command = new YapilyCheckCommand($paymentRequestId);

        $account = $this->accountRepository->getByProviderAndAccount(Provider::YAPILY, 'default');
        if (!$account) {
            throw new \RuntimeException('Yapily account not found.');
        }

        $config = YapilyConfig::init($account->getSettings() ?? []);
        $this->yapilyService->setConfig($config);
        $result = $this->yapilyService->checkStatus($command);

        $this->info($output, 'Yapily check status', [
            'status' => $result?->status?->value,
            'paymentRequestId' => $result?->paymentRequestId,
        ]);

        return true;
    }
}
