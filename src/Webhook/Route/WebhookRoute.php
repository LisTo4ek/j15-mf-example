<?php

declare(strict_types=1);

namespace App\Webhook\Route;

abstract class WebhookRoute
{
    public const NEXT_STEP = 'webhook_next_step';
    public const PROVIDER_NOTIFICATION = 'webhook_provider_notification_url';
    public const PROVIDER_EVENT = 'webhook_provider_event';
    public const PAYMENT_VERIFY_PAGE = 'public_payment_verify_page';
    public const PAYMENT_VERIFY_AUTHORISE = 'public_payment_verify_authorise';
    public const PAYMENT_VERIFY_CONFIRM = 'public_payment_verify_confirm';
}
