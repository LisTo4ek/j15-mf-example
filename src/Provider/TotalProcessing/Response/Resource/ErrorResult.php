<?php

declare(strict_types=1);

namespace App\Provider\TotalProcessing\Response\Resource;

use JMS\Serializer\Annotation as JMS;

class ErrorResult extends Result
{
    /**
     * @var array<ParameterError>
     */
    #[JMS\Type('array<' . ParameterError::class . '>')]
    protected array $parameterErrors = [];

    /**
     * @return array<ParameterError>
     */
    public function getParameterErrors(): array
    {
        return $this->parameterErrors;
    }
}
