<?php

declare(strict_types=1);

namespace App\Service\Country;

use Psr\Log\LoggerInterface;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Intl\Exception\MissingResourceException;

final readonly class CountryCodeRecognition
{
    private const string DEFAULT_COUNTRY_CODE = 'USA';

    private const array CUSTOM_COUNTRY_CODES = [
        'AC' => 'GBR',
    ];

    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function getAlpha2CodeByCountryName(string $country): ?string
    {
        $countries = Countries::getNames();

        $alpha2Code = \array_search($country, $countries, true);

        return $alpha2Code !== false ? $alpha2Code : null;
    }

    public function getAlpha3Code(string $country): string
    {
        try {
            return Countries::getAlpha3Code($country);
        } catch (MissingResourceException $e) {
            $code = self::CUSTOM_COUNTRY_CODES[$country] ?? null;

            if ($code) {
                return $code;
            }

            $this->logger->warning('Country code not found', [
                'exception' => $e,
                'country' => $country,
            ]);

            return self::DEFAULT_COUNTRY_CODE;
        }
    }
}
