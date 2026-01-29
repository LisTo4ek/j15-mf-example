<?php

declare(strict_types=1);

namespace App\Provider\Stripe\Service;

abstract class StripeNextStepExtractor
{
    /**
     * @param array<string, mixed> $data
     */
    public static function extractNextStep(array $data): ?string
    {
        $nextAction = $data['next_action'] ?? [];
        $nextActionType = $nextAction['type'] ?? '';

        $nextStep = null;
        if ($nextActionType === 'redirect_to_url') {
            $nextStep = $nextAction['redirect_to_url']['url'] ?? null;
        } elseif ($nextActionType === 'use_stripe_sdk') {
            if (($nextAction['use_stripe_sdk']['type'] ?? '') === 'three_d_secure_redirect') {
                $nextStep = $nextAction['use_stripe_sdk']['stripe_js'] ?? null;
            }
        }

        return $nextStep;
    }
}
