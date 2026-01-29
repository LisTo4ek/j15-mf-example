<?php

declare(strict_types=1);

namespace App\Console;

use App\Service\GeoService\GeoService;
use App\Service\GeoService\GeoServiceInterface;
use App\Service\Log\CommandLogger;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(name: 'ps:geo-service:test', description: 'Test Geo service config.')]
final class GeoServiceTestCommand extends AbstractCommand
{
    private const string IATA = 'iata';

    public function __construct(
        #[Autowire(service: GeoService::class)]
        private readonly GeoServiceInterface $geoService,
        CommandLogger $logger,
    ) {
        parent::__construct($logger);
    }

    protected function configure(): void
    {
        parent::configure();

        $this->addArgument(self::IATA, InputArgument::REQUIRED, 'IATA airport code');
    }

    protected function doExecute(InputInterface $input, OutputInterface $output): bool
    {
        $iataCode = (string) $input->getArgument(self::IATA);
        if (!$iataCode) {
            throw new \InvalidArgumentException('IATA code is required.');
        }

        $country = $this->geoService->getCountryByAirportIata($iataCode);
        if (!$country) {
            throw new \RuntimeException('Country not found.');
        }

        $this->info($output, 'Country found', [
            'iata' => $iataCode,
            'country' => $country->value,
        ]);

        return true;
    }
}
