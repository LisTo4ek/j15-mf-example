<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Configurator\DashboardMenuConfigurator;
use App\Admin\Route\AdminRoute;
use App\Security\Entity\Role;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Menu\MenuItemInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[AsController]
class DashboardController extends AbstractDashboardController
{
    #[IsGranted(Role::ROLE_ADMIN)]
    #[Route('/admin', name: AdminRoute::DASHBOARD_ROUTE)]
    public function index(): Response
    {
        /** @var AdminUrlGenerator $adminUrlGenerator */
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);

        // Option 1. Make your dashboard redirect to the same page for all users
        return $this->redirect(
            $adminUrlGenerator
                ->setController(ProviderRuleCrudController::class)
                ->generateUrl()
        );
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Payment Service')
            ->setFaviconPath('favicon.ico');
    }

    /**
     * @return iterable<MenuItemInterface>
     */
    public function configureMenuItems(): iterable
    {
        return DashboardMenuConfigurator::create()
            ->configureDashboardMenuItem()
            ->configureProvideRulesMenuItem()
            ->configureCheckoutsMenuItem()
            ->configureChargesMenuItem()
            ->configureTransactionsMenuItem()
            ->configureProviderAccountsMenuItem()
            ->configureSettingsMenuItem()
            ->configureAdminUserMenuItem()
            ->configureApiDocMenuItem()
            ->configureCronJobMenuItem()
            ->getMenuItems();
    }

    public function configureUserMenu(UserInterface $user): UserMenu
    {
        return parent::configureUserMenu($user)
            ->setMenuItems([
                MenuItem::linkToLogout('Log out', 'fa fa-exit'),
            ]);
    }
}
