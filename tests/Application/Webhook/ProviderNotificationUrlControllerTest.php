<?php

declare(strict_types=1);

namespace App\Tests\Application\Webhook;

use App\Entity\Enum\Provider;
use App\Tests\Application\FixtureAwareTestCase;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeProviderFixture;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ProviderNotificationUrlControllerTest extends FixtureAwareTestCase
{
    #[Test]
    public function testNotificationActionWhenProviderNotSupportedWillReturnResponseCode500(): void
    {
        $this->doProviderNotificationRequest('test_provider');

        self::assertResponseStatusCodeSame(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    #[Test]
    #[DataProvider('notValidProviderRequestNotificationDataProvider')]
    public function testNotificationActionWhenRequestIsNotValidReturnResponseCode400(
        string $fixture,
        Provider $provider,
        array $parameters,
    ): void {
        $this->addFixture($fixture);
        $this->executeFixtures();

        $this->doProviderNotificationRequest($provider->value, $parameters);

        self::assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
    }

    /**
     * @param array<string, mixed> $parameters
     */
    #[Test]
    #[DataProvider('validProviderRequestNotificationDataProvider')]
    public function testNotificationActionWhenRequestIsValidReturnResponseCode200(
        string $fixture,
        Provider $provider,
        array $parameters,
    ): void {
        $this->addFixture($fixture);
        $this->executeFixtures();

        $this->doProviderNotificationRequest($provider->value, $parameters);

        self::assertResponseIsSuccessful();
    }

    /**
     * @param array<string, mixed> $parameters
     */
    #[Test]
    #[DataProvider('validProviderRequestNotificationDataProvider')]
    public function testNotificationActionWhenRequestIsValidButChargeDontExistReturnResponseCode404(
        string $fixture,
        Provider $provider,
        array $parameters,
    ): void {
        $this->doProviderNotificationRequest($provider->value, $parameters);

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }

    /**
     * @return iterable<string, array{string, Provider, array<string, mixed>}>
     */
    public static function validProviderRequestNotificationDataProvider(): iterable
    {
        yield 'provider stripe' => [
            ChargeWithStatusPendingAndStipeProviderFixture::class,
            Provider::STRIPE,
            [
                'payment_intent' => ChargeWithStatusPendingAndStipeProviderFixture::PROVIDER_REF_ID,
            ],
        ];
    }

    /**
     * @return iterable<string, array{string, Provider, array<string, mixed>}>
     */
    public static function notValidProviderRequestNotificationDataProvider(): iterable
    {
        yield 'provider stripe' => [
            ChargeWithStatusPendingAndStipeProviderFixture::class,
            Provider::STRIPE,
            [
                'paymentIntent' => ChargeWithStatusPendingAndStipeProviderFixture::PROVIDER_REF_ID,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $parameters
     */
    private function doProviderNotificationRequest(string $provider, array $parameters = []): void
    {
        $this->client->request(
            Request::METHOD_GET,
            \sprintf('/notification/%s', $provider),
            $parameters
        );
    }
}
