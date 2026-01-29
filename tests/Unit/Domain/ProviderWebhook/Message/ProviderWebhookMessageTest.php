<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ProviderWebhook\Message;

use App\Domain\ProviderWebhook\Message\ProviderWebhookMessage;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class ProviderWebhookMessageTest extends TestCase
{
    /**
     * @throws Exception
     */
    #[Test]
    #[DataProvider('providerDataProvider')]
    public function createWillCreateNewMessage(
        Provider $provider
    ): void {
        $request = self::createMock(RequestInterface::class);

        $message = ProviderWebhookMessage::create($provider, $request);

        self::assertInstanceOf(ProviderWebhookMessage::class, $message);
        self::assertEquals($provider, $message->provider);
        self::assertEquals($request, $message->request);
    }

    /**
     * @return iterable<string, array<int, Provider>>
     */
    public static function providerDataProvider(): iterable
    {
        foreach (Provider::cases() as $provider) {
            yield "with provider $provider->name" => [
                $provider,
            ];
        }
    }
}
