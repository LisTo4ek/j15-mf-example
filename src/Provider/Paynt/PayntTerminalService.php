<?php

declare(strict_types=1);

namespace App\Provider\Paynt;

use App\Entity\Enum\Provider;
use App\Provider\TestScenario\ProviderScenarioService;
use App\Provider\TotalProcessing\TotalProcessingService;
use App\Service\Link\NotificationUrlLinkGeneratorService;
use App\Service\Log\ExceptionLogger;

class PayntTerminalService extends TotalProcessingService
{
    protected const PROVIDER = Provider::PAYNT;

    public function __construct(
        NotificationUrlLinkGeneratorService $linkGeneratorService,
        PayntTerminalOmnipayService $gateway,
        ExceptionLogger $logger,
        ProviderScenarioService $scenarioService,
    ) {
        parent::__construct($linkGeneratorService, $gateway, $logger, $scenarioService);
    }
}
