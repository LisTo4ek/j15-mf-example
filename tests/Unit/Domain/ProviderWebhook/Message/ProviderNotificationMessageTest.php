<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ProviderWebhook\Message;

use App\Domain\ProviderWebhook\Message\ProviderNotificationMessage;
use App\Entity\Enum\Provider;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class ProviderNotificationMessageTest extends TestCase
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

        $message = ProviderNotificationMessage::create($provider, $request);

        self::assertInstanceOf(ProviderNotificationMessage::class, $message);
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
