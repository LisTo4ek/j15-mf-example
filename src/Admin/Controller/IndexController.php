<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Route\AdminRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
final class IndexController extends AbstractController
{
    #[Route('/', name: AdminRoute::INDEX_ROUTE)]
    public function index(): Response
    {
        return $this->redirectToRoute(AdminRoute::DASHBOARD_ROUTE);
    }
}
