<?php

declare(strict_types=1);

namespace App\Admin\Configurator;

use App\Entity\Checkout;
use App\Entity\CheckoutCharge;
use App\Entity\ProviderAccount;
use App\Entity\ProviderRule;
use App\Entity\Settings;
use App\Entity\Transaction;
use App\Security\Entity\AdminUser;
use App\Security\Entity\Role;
use Cron\CronBundle\Entity\CronJob;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Menu\MenuItemInterface;

final class DashboardMenuConfigurator
{
    /** @var array<MenuItemInterface> */
    private array $menuItems = [];

    public static function create(): self
    {
        return new self();
    }

    public function configureDashboardMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        return $this;
    }

    public function configureProvideRulesMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud('Provider rules', 'fa fa-pencil-ruler', ProviderRule::class);

        return $this;
    }

    public function configureCheckoutsMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud('Checkouts', 'fa fa-cart-shopping', Checkout::class);

        return $this;
    }

    public function configureChargesMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud('Charges', 'fa fa-cart-shopping', CheckoutCharge::class);

        return $this;
    }

    public function configureTransactionsMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud('Transactions', 'fa fa-cart-shopping', Transaction::class);

        return $this;
    }

    public function configureProviderAccountsMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud('Provider accounts', 'fa fa-user-doctor', ProviderAccount::class);

        return $this;
    }

    public function configureSettingsMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud('Settings', 'fa fa-gears', Settings::class);

        return $this;
    }

    /** @return array<MenuItemInterface> */
    public function getMenuItems(): array
    {
        return $this->menuItems;
    }

    public function configureAdminUserMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud(
            'Admin users',
            'fa-solid fa-user',
            AdminUser::class
        )->setPermission(Role::ROLE_SUPER_ADMIN);

        return $this;
    }

    public function configureApiDocMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToUrl(
            'API Doc',
            'fa-solid fa-code',
            '/api/doc'
        )->setPermission(Role::ROLE_DEVELOPER);

        return $this;
    }

    public function configureCronJobMenuItem(): self
    {
        $this->menuItems[] = MenuItem::linkToCrud(
            'Cron jobs',
            'fa-solid fa-table',
            CronJob::class
        )->setPermission(Role::ROLE_CRON_JOBS);

        return $this;
    }
}
