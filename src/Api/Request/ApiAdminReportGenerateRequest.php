<?php

declare(strict_types=1);

namespace App\Api\Request;

use App\Api\Request\Resource\ApiReportChargesParameters;
use JMS\Serializer\Annotation as JMS;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

class ApiAdminReportGenerateRequest extends ApiRequest
{
    /** @var array<string, mixed>|null */
    #[OA\Property(
        property: 'parameters',
        title: 'Admin report generate parameters',
        type: 'object',
        oneOf: [
            new OA\Schema(
                ref: new Model(type: ApiReportChargesParameters::class),
            ),
            // Add more report parameters here.
        ]
    )]
    #[JMS\Type('array')]
    protected ?array $parameters = null;

    /**
     * @return array<string, mixed>
     */
    public function getParameters(): array
    {
        return $this->parameters ?? [];
    }
}
