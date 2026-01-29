<?php

declare(strict_types=1);

namespace App\Security\Entity;

use Symfony\Component\Security\Core\User\UserInterface as CoreUserInterface;

interface ApiUserInterface extends CoreUserInterface
{
    public function getClientId(): string;
}
