<?php

declare(strict_types=1);

namespace App\Security;

use App\Security\Entity\ApiUser;
use App\Security\Entity\Role;
use App\Security\Entity\Scope;
use App\Service\AuthService\AuthService;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

final readonly class ApiUserProvider implements UserProviderInterface
{
    private const array SCOPE_ROLE = [
        Scope::SCOPE_CHECKOUT_INFO => Role::ROLE_CHECKOUT_INFO,
        Scope::SCOPE_CHECKOUT_CREATE => Role::ROLE_CHECKOUT_CREATE,
        Scope::SCOPE_CHECKOUT_UPDATE => Role::ROLE_CHECKOUT_UPDATE,
        Scope::SCOPE_CHECKOUT_DELETE => Role::ROLE_CHECKOUT_DELETE,
        Scope::SCOPE_CHECKOUT_CHARGE => Role::ROLE_CHECKOUT_CHARGE,
        Scope::SCOPE_CHARGE_INFO => Role::ROLE_CHARGE_INFO,
        Scope::SCOPE_POINTS_INFO => Role::ROLE_POINTS_INFO,
        Scope::SCOPE_POINTS_LIST => Role::ROLE_POINTS_LIST,
        Scope::SCOPE_POINTS_CREATE => Role::ROLE_POINTS_CREATE,
        Scope::SCOPE_POINTS_UPDATE => Role::ROLE_POINTS_UPDATE,
        Scope::SCOPE_ADMIN_CHECKOUT_INFO => Role::ROLE_ADMIN_CHECKOUT_INFO,
        Scope::SCOPE_ADMIN_CHECKOUT_LIST => Role::ROLE_ADMIN_CHECKOUT_LIST,
        Scope::SCOPE_ADMIN_CHECKOUT_CREATE => Role::ROLE_ADMIN_CHECKOUT_CREATE,
        Scope::SCOPE_ADMIN_CHARGE_AUTHORIZE => Role::ROLE_ADMIN_CHARGE_AUTHORIZE,
        Scope::SCOPE_ADMIN_CHARGE_CAPTURE => Role::ROLE_ADMIN_CHARGE_CAPTURE,
        Scope::SCOPE_ADMIN_CHARGE_VOID => Role::ROLE_ADMIN_CHARGE_VOID,
        Scope::SCOPE_ADMIN_CHARGE_LIST => Role::ROLE_ADMIN_CHARGE_LIST,
        Scope::SCOPE_ADMIN_REFUND_CREATE => Role::ROLE_ADMIN_REFUND_CREATE,
        Scope::SCOPE_ADMIN_REFUND_INFO => Role::ROLE_ADMIN_REFUND_INFO,
        Scope::SCOPE_ADMIN_REFUND_LIST => Role::ROLE_ADMIN_REFUND_LIST,
        Scope::SCOPE_ADMIN_REFUND_APPLY => Role::ROLE_ADMIN_REFUND_APPLY,
        Scope::SCOPE_ADMIN_CHECKOUT_VERIFY => Role::ROLE_ADMIN_CHECKOUT_VERIFY,
        Scope::SCOPE_ADMIN_PROVIDER_LIST => Role::ROLE_ADMIN_PROVIDER_LIST,
        Scope::SCOPE_ADMIN_DECRYPT => Role::ROLE_ADMIN_DECRYPT,
        Scope::SCOPE_ADMIN_REPORTS_GENERATE => Role::ROLE_ADMIN_REPORTS_GENERATE,
        Scope::SCOPE_ADMIN_REPORTS_DOWNLOAD => Role::ROLE_ADMIN_REPORTS_DOWNLOAD,
    ];

    public function __construct(
        private AuthService $authService,
    ) {
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        if (!$identifier) {
            throw new UserNotFoundException();
        }

        $dto = $this->authService->getTokenInfo($identifier);

        if (!$dto) {
            throw new UserNotFoundException();
        }

        return new ApiUser($dto->accessToken, $dto->clientId, $this->getRoles($dto->scopes));
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        return $this->loadUserByIdentifier($user->getUserIdentifier());
    }

    public function supportsClass(string $class): bool
    {
        return $class === ApiUser::class;
    }

    /**
     * @param array<string> $scopes
     *
     * @return array<string>
     */
    private function getRoles(array $scopes): array
    {
        $roles = [Role::ROLE_USER];

        $roles = \array_merge(
            $roles,
            \array_map(
                static function (string $scope): ?string {
                    return self::SCOPE_ROLE[$scope] ?? null;
                },
                $scopes
            )
        );

        return \array_filter($roles);
    }
}
