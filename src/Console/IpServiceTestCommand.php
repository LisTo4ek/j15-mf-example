<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\IpService\IpService;
use App\Service\IpService\IpServiceInterface;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(name: 'ps:ip-service:test', description: 'Test IP service config.')]
final class IpServiceTestCommand extends AbstractCommand
{
    private const string IP = 'ip';

    public function __construct(
        #[Autowire(service: IpService::class)]
        private readonly IpServiceInterface $ipService,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(self::IP, InputArgument::REQUIRED, 'IP address');
    }

    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $ip = (string) $input->getArgument(self::IP);
        if (!$ip) {
            throw new \InvalidArgumentException('IP address is required.');
        }

        $country = $this->ipService->getCountryByIp($ip);

        $this->info($output, 'Country info', [
            'ip' => $ip,
            'country' => $country?->value,
        ]);

        return true;
    }
}
