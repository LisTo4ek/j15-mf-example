<?php

declare(strict_types=1);

namespace App\Tests\Application\Api;

use App\Tests\Application\AbstractApplicationTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;

final class CorsOriginTest extends AbstractApplicationTestCase
{
    private const string VALID_ORIGIN = 'https://business-class.com';

    #[Test]
    public function testRequestWhenOriginUrlIsValidWillReturnResponseCode200(): void
    {
        $this->doRequest(self::VALID_ORIGIN);

        self::assertResponseIsSuccessful();

        $headers = $this->client->getResponse()->headers;

        self::assertNotNull($headers->get('Access-Control-Allow-Origin'));
    }

    #[Test]
    public function testRequestWhenOriginUrlIsNotValidWillReturnResponseCode200WithoutHeader(): void
    {
        $this->doRequest('https://example.test');

        self::assertResponseIsSuccessful();

        $headers = $this->client->getResponse()->headers;

        self::assertNull($headers->get('Access-Control-Allow-Origin'));
    }

    private function doRequest(string $origin): void
    {
        $this->client->request(
            Request::METHOD_OPTIONS,
            '/health-check',
            [],
            [],
            [
                'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => Request::METHOD_GET,
                'HTTP_ORIGIN' => $origin,
            ]
        );
    }
}
