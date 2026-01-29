<?php

declare(strict_types=1);

namespace App\Admin\Route;

abstract class AdminRoute
{
    public const string DASHBOARD_ROUTE = 'admin';
    public const string INDEX_ROUTE = 'admin_index';
    public const string LOGIN_ROUTE = 'app_admin_login';
    public const string LOGOUT_ROUTE = 'app_admin_logout';
}
