<?php

declare(strict_types=1);

namespace App\Provider\Tp\Entity;

use App\Provider\Tp\Response\Resource\TpPayment;

/**
 * @deprecated
 */
class TpPayments
{
    public ?TpPayment $authorizationSuccess = null;
    public ?TpPayment $authorizationFailed = null;
    public ?TpPayment $refundSuccess = null;
    public ?TpPayment $voidSuccess = null;
    public ?TpPayment $captureSuccess = null;
    public bool $hasPending = false;

    public function hasOnlyAuthorization(): bool
    {
        return $this->authorizationSuccess
            && !$this->refundSuccess
            && !$this->voidSuccess
            && !$this->captureSuccess;
    }
}
