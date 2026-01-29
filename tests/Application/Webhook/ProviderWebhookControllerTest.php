<?php

declare(strict_types=1);

namespace App\Tests\Application\Webhook;

use App\Entity\Enum\Provider;
use App\Tests\Application\AbstractApplicationTestCase;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Request;

final class ProviderWebhookControllerTest extends AbstractApplicationTestCase
{
    #[Test]
    public function testEventActionWhenProviderIsStripeWillReturnResponseCode200(): void
    {
        $this->doProviderWebhookRequest(Provider::STRIPE->value);

        self::assertResponseIsSuccessful();
    }

    private function doProviderWebhookRequest(string $provider): void
    {
        $this->client->request(Request::METHOD_POST, \sprintf('/webhook/%s/event', $provider));
    }
}
