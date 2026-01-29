<?php

declare(strict_types=1);

namespace App\Tests\Mock\Provider\Paynt;

use App\Provider\Paynt\PayntService;
use App\Provider\TotalProcessing\Command\PaymentRefundCommand;
use App\Provider\TotalProcessing\Command\TpPaymentVoidCommand;
use App\Provider\TotalProcessing\Dto\TpResultDto;
use App\Provider\TotalProcessing\Entity\TpPaymentCode;
use App\Provider\TotalProcessing\Entity\TpPaymentType;
use Symfony\Component\Uid\Uuid;

final class MockPayntService extends PayntService
{
    public function void(TpPaymentVoidCommand $command): TpResultDto
    {
        return TpResultDto::create(
            TpPaymentCode::SUCCESS,
            TpPaymentType::REVERSAL,
            Uuid::v4()->toRfc4122(),
            Uuid::v4()->toRfc4122(),
        );
    }

    public function refundPayment(PaymentRefundCommand $command): TpResultDto
    {
        return TpResultDto::create(
            TpPaymentCode::SUCCESS,
            TpPaymentType::REFUND,
            Uuid::v4()->toRfc4122(),
            Uuid::v4()->toRfc4122(),
        );
    }
}
