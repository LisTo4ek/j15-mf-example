<?php

declare(strict_types=1);

namespace App\Tests\Unit\Provider\Stripe\Service;

use App\Provider\Stripe\Service\StripeNextStepExtractor;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StripeNextStepExtractorTest extends TestCase
{
    #[Test]
    public function extractNextStepWhenDataNotContainNexActionWillreturnNull(): void
    {
        $data = [];

        $result = StripeNextStepExtractor::extractNextStep($data);

        self::assertNull($result);
    }

    #[Test]
    public function extractNextStepWhenDataNotContainNexActionTypeWillReturnNull(): void
    {
        $data = [
            'next_action' => [],
        ];

        $result = StripeNextStepExtractor::extractNextStep($data);

        self::assertNull($result);
    }

    /**
     * @param array<string, string> $data
     */
    #[Test]
    #[DataProvider('notContainRedirectToUrlDataProvider')]
    public function extractNextStepWhenNexActionTypeIsRedirectToUrlAndNotContainUrlWillReturnNull(
        array $data
    ): void {
        $result = StripeNextStepExtractor::extractNextStep($data);

        self::assertNull($result);
    }

    /**
     * @param array<string, string> $data
     */
    #[Test]
    #[DataProvider('notContainStripeSdkLinkDataProvider')]
    public function extractNextStepWhenNexActionTypeIsStripeSdkAndNotContainLinkWillReturnNull(
        array $data
    ): void {
        $result = StripeNextStepExtractor::extractNextStep($data);

        self::assertNull($result);
    }

    /**
     * @param array<string, string> $data
     */
    #[Test]
    #[DataProvider('validNextStepUrlDataProvider')]
    public function extractNextStepWhenDataIsValidWillReturnNextStep(
        array $data,
        string $nextStep
    ): void {
        $result = StripeNextStepExtractor::extractNextStep($data);

        self::assertEquals($nextStep, $result);
    }

    /**
     * @return iterable<string, array{array<string, array<string, mixed>>}>
     */
    public static function notContainRedirectToUrlDataProvider(): iterable
    {
        yield 'with empty redirect_to_url' => [
            [
                'next_action' => [
                    'type' => 'redirect_to_url',
                ],
            ],
        ];

        yield 'with empty url' => [
            [
                'next_action' => [
                    'type' => 'redirect_to_url',
                    'redirect_to_url' => [],
                ],
            ],
        ];

        yield 'with null url' => [
            [
                'next_action' => [
                    'type' => 'redirect_to_url',
                    'redirect_to_url' => [
                        'url' => null,
                    ],
                ],
            ],
        ];
    }

    /**
     * @return iterable<string, array{array<string, array<string, mixed>>}>
     */
    public static function notContainStripeSdkLinkDataProvider(): iterable
    {
        yield 'without use_stripe_sdk data' => [
            [
                'next_action' => [
                    'type' => 'use_stripe_sdk',
                ],
            ],
        ];

        yield 'with empty use_stripe_sdk data' => [
            [
                'next_action' => [
                    'type' => 'use_stripe_sdk',
                    'use_stripe_sdk' => [],
                ],
            ],
        ];

        yield 'with use_stripe_sdk type not three_d_secure_redirect' => [
            [
                'next_action' => [
                    'type' => 'use_stripe_sdk',
                    'use_stripe_sdk' => [
                        'type' => 'some_type',
                    ],
                ],
            ],
        ];

        yield 'without use_stripe_sdk stripe_js' => [
            [
                'next_action' => [
                    'type' => 'use_stripe_sdk',
                    'use_stripe_sdk' => [
                        'type' => 'three_d_secure_redirect',
                    ],
                ],
            ],
        ];

        yield 'with null use_stripe_sdk stripe_js' => [
            [
                'next_action' => [
                    'type' => 'use_stripe_sdk',
                    'use_stripe_sdk' => [
                        'type' => 'three_d_secure_redirect',
                        'stripe_js' => null,
                    ],
                ],
            ],
        ];
    }

    /**
     * @return iterable<string, array{array<string, array<string, mixed>>}>
     */
    public static function validNextStepUrlDataProvider(): iterable
    {
        $url = 'test_next_step';
        yield 'with type redirect_to_url' => [
            [
                'next_action' => [
                    'type' => 'redirect_to_url',
                    'redirect_to_url' => [
                        'url' => $url,
                    ],
                ],
            ],
            $url,
        ];

        yield 'with type use_stripe_sdk' => [
            [
                'next_action' => [
                    'type' => 'use_stripe_sdk',
                    'use_stripe_sdk' => [
                        'type' => 'three_d_secure_redirect',
                        'stripe_js' => $url,
                    ],
                ],
            ],
            $url,
        ];
    }
}
