<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Validation;

use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Constraint;

abstract class AbstractValidatorTestCase extends TestCase
{
    /**
     * @param class-string $class
     */
    protected function createConstraint(string $class): MockObject|Constraint
    {
        return $this->getMockBuilder($class)
            ->disableOriginalConstructor()
            ->getMock();
    }
}
