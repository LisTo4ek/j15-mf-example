<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Affirm\Http\MockData;

use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndAffirmProviderFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class AffirmCaptureMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'successful capture' => [
            'transaction_id' => ChargeWithStatusAuthorizedAndAffirmProviderFixture::PROVIDER_REF_ID,
            'statusCode' => Response::HTTP_OK,
            'bodyFile' => 'AffirmSuccessfulCaptureBody.json',
        ];
    }
}
