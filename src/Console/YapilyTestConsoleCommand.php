<?php

declare(strict_types=1);

namespace App\Console;

use App\Entity\Enum\Currency;
use App\Entity\Enum\Provider;
use App\Provider\Yapily\Command\YapilyPayCommand;
use App\Provider\Yapily\YapilyConfig;
use App\Provider\Yapily\YapilyService;
use App\Repository\ProviderAccount\ProviderAccountRepository;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'ps:provider:yapily:test', description: 'Test Yapily config.')]
final class YapilyTestConsoleCommand extends AbstractCommand
{
    public function __construct(
        private readonly YapilyService $yapilyService,
        private readonly ProviderAccountRepository $accountRepository,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    /**
     * @throws \Exception
     */
    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $command = new YapilyPayCommand(
            'Test Payment',
            'Test Payment',
            1.0,
            Currency::GBP,
        );

        $account = $this->accountRepository->getByProviderAndAccount(Provider::YAPILY, 'default');
        if (!$account) {
            throw new \RuntimeException('Yapily account not found.');
        }

        $config = YapilyConfig::init($account->getSettings() ?? []);
        $this->yapilyService->setConfig($config);
        $result = $this->yapilyService->createHostedRequest($command);

        $this->info($output, 'Yapily create hosted request', [
            'status' => $result->status?->value,
            'paymentRequestId' => $result->paymentRequestId,
            'hostedUrl' => $result->hostedUrl,
        ]);

        return true;
    }
}
