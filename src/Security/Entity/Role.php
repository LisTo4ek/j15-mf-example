<?php

declare(strict_types=1);

namespace App\Security\Entity;

abstract class Role
{
    public const string ROLE_USER = 'ROLE_USER';
    public const string ROLE_DEVELOPER = 'ROLE_DEVELOPER';
    public const string ROLE_ADMIN = 'ROLE_ADMIN';
    public const string ROLE_SUPER_ADMIN = 'ROLE_SUPER_ADMIN';
    public const string ROLE_CRON_JOBS = 'ROLE_CRON_JOBS';

    public const string ROLE_CHECKOUT_INFO = 'ROLE_CHECKOUT_INFO';
    public const string ROLE_CHECKOUT_CREATE = 'ROLE_CHECKOUT_CREATE';
    public const string ROLE_CHECKOUT_UPDATE = 'ROLE_CHECKOUT_UPDATE';
    public const string ROLE_CHECKOUT_DELETE = 'ROLE_CHECKOUT_DELETE';
    public const string ROLE_CHECKOUT_CHARGE = 'ROLE_CHECKOUT_CHARGE';
    public const string ROLE_CHARGE_INFO = 'ROLE_CHARGE_INFO';

    public const string ROLE_POINTS_INFO = 'ROLE_POINTS_INFO';
    public const string ROLE_POINTS_LIST = 'ROLE_POINTS_LIST';
    public const string ROLE_POINTS_CREATE = 'ROLE_POINTS_CREATE';
    public const string ROLE_POINTS_UPDATE = 'ROLE_POINTS_UPDATE';

    // ADMIN
    public const string ROLE_ADMIN_CHECKOUT_INFO = 'ROLE_ADMIN_CHECKOUT_INFO';
    public const string ROLE_ADMIN_CHECKOUT_LIST = 'ROLE_ADMIN_CHECKOUT_LIST';
    public const string ROLE_ADMIN_CHECKOUT_CREATE = 'ROLE_ADMIN_CHECKOUT_CREATE';
    public const string ROLE_ADMIN_CHECKOUT_VERIFY = 'ROLE_ADMIN_CHECKOUT_VERIFY';
    public const string ROLE_ADMIN_CHARGE_AUTHORIZE = 'ROLE_ADMIN_CHARGE_AUTHORIZE';
    public const string ROLE_ADMIN_CHARGE_CAPTURE = 'ROLE_ADMIN_CHARGE_CAPTURE';
    public const string ROLE_ADMIN_CHARGE_VOID = 'ROLE_ADMIN_CHARGE_VOID';
    public const string ROLE_ADMIN_CHARGE_LIST = 'ROLE_ADMIN_CHARGE_LIST';

    public const string ROLE_ADMIN_REFUND_CREATE = 'ROLE_ADMIN_REFUND_CREATE';
    public const string ROLE_ADMIN_REFUND_INFO = 'ROLE_ADMIN_REFUND_INFO';
    public const string ROLE_ADMIN_REFUND_LIST = 'ROLE_ADMIN_REFUND_LIST';
    public const string ROLE_ADMIN_REFUND_APPLY = 'ROLE_ADMIN_REFUND_APPLY';
    public const string ROLE_ADMIN_PROVIDER_LIST = 'ROLE_ADMIN_PROVIDER_LIST';
    public const string ROLE_ADMIN_DECRYPT = 'ROLE_ADMIN_DECRYPT';
    public const string ROLE_ADMIN_REPORTS_GENERATE = 'ROLE_ADMIN_REPORTS_GENERATE';
    public const string ROLE_ADMIN_REPORTS_DOWNLOAD = 'ROLE_ADMIN_REPORTS_DOWNLOAD';
}
