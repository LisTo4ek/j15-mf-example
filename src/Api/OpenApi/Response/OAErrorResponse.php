<?php

declare(strict_types=1);

namespace App\Api\OpenApi\Response;

use App\Api\Response\Resource\ApiError;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;

class OAErrorResponse extends OA\Response
{
    public function __construct(int $code, string $description)
    {
        parent::__construct(
            response: $code,
            description: $description,
            content: new OA\JsonContent(
                type: 'array',
                items: new OA\Items(
                    ref: new Model(type: ApiError::class)
                )
            ),
        );
    }
}
