<?php

declare(strict_types=1);

namespace App\Admin\Controller;

use App\Admin\Route\AdminRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

#[AsController]
class LoginController extends AbstractController
{
    #[Route('/admin/login', name: AdminRoute::LOGIN_ROUTE)]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('@EasyAdmin/page/login.html.twig', [
            'error' => $error,
            'last_username' => $lastUsername,
            'target_path' => $this->generateUrl(AdminRoute::DASHBOARD_ROUTE),
            'username_label' => 'Your email',
            'password_label' => 'Your password',
            'sign_in_label' => 'Log in',
        ]);
    }

    #[Route('/admin/logout', name: AdminRoute::LOGOUT_ROUTE)]
    public function logout(): Response
    {
        return new Response();
    }
}
