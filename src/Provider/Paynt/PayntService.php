<?php

declare(strict_types=1);

namespace App\Provider\Paynt;

use App\Entity\Enum\Provider;
use App\Provider\TestScenario\ProviderScenarioService;
use App\Provider\TotalProcessing\TotalProcessingService;
use App\Service\Link\NotificationUrlLinkGeneratorService;
use App\Service\Log\ExceptionLogger;

class PayntService extends TotalProcessingService
{
    protected const Provider PROVIDER = Provider::PAYNT;

    public function __construct(
        NotificationUrlLinkGeneratorService $linkGeneratorService,
        PayntOmnipayService $gateway,
        ExceptionLogger $logger,
        ProviderScenarioService $scenarioService,
    ) {
        parent::__construct($linkGeneratorService, $gateway, $logger, $scenarioService);
    }
}
