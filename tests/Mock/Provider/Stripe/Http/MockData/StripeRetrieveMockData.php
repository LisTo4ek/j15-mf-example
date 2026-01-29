<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Stripe\Http\MockData;

use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusAuthorizedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusFailedAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusOkAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStatusPendingAndStipeProviderFixture;
use App\Tests\DataFixtures\CheckoutCharge\ChargeWithStipeProviderFixture;
use Symfony\Component\HttpFoundation\Response;

abstract class StripeRetrieveMockData
{
    /**
     * @return iterable<string, array<string, mixed>>
     */
    public static function getData(): iterable
    {
        yield 'not found payment intent' => [
            'providerRefId' => ChargeWithStipeProviderFixture::PROVIDER_REF_ID,
            'status' => Response::HTTP_NOT_FOUND,
            'bodyFile' => 'StripeRetrieveNotFoundBody.json',
        ];

        yield 'found payment intent ' => [
            'providerRefId' => ChargeWithStatusFailedAndStipeProviderFixture::PROVIDER_REF_ID,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeRetrieveFoundRequiresPaymentMethodBody.json',
        ];

        yield 'found authorized payment intent ' => [
            'providerRefId' => ChargeWithStatusAuthorizedAndStipeProviderFixture::PROVIDER_REF_ID,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeRetrieveFoundAuthorizedBody.json',
        ];

        yield 'found ok payment intent ' => [
            'providerRefId' => ChargeWithStatusOkAndStipeProviderFixture::PROVIDER_REF_ID,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeRetrieveFoundOkBody.json',
        ];

        yield 'found pending payment intent ' => [
            'providerRefId' => ChargeWithStatusPendingAndStipeProviderFixture::PROVIDER_REF_ID,
            'status' => Response::HTTP_OK,
            'bodyFile' => 'StripeRetrieveFoundPendingBody.json',
        ];
    }
}
