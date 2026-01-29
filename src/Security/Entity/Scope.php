<?php

declare(strict_types=1);

namespace App\Security\Entity;

abstract class Scope
{
    // Checkouts
    public const string SCOPE_CHECKOUT_INFO = 'ps.checkout.info';
    public const string SCOPE_CHECKOUT_CREATE = 'ps.checkout.create';
    public const string SCOPE_CHECKOUT_UPDATE = 'ps.checkout.update';
    public const string SCOPE_CHECKOUT_DELETE = 'ps.checkout.delete';
    public const string SCOPE_CHECKOUT_CHARGE = 'ps.checkout.charge';

    // Points
    public const string SCOPE_POINTS_INFO = 'ps.points.info';
    public const string SCOPE_POINTS_LIST = 'ps.points.list';
    public const string SCOPE_POINTS_CREATE = 'ps.points.create';
    public const string SCOPE_POINTS_UPDATE = 'ps.points.update';

    // Admin Checkouts
    public const string SCOPE_ADMIN_CHECKOUT_INFO = 'ps.admin.checkout.info';
    public const string SCOPE_ADMIN_CHECKOUT_LIST = 'ps.admin.checkout.list';
    public const string SCOPE_ADMIN_CHECKOUT_CREATE = 'ps.admin.checkout.create';
    public const string SCOPE_ADMIN_CHECKOUT_VERIFY = 'ps.admin.checkout.verify';

    // Admin Charges
    public const string SCOPE_ADMIN_CHARGE_AUTHORIZE = 'ps.admin.charge.authorize';
    public const string SCOPE_ADMIN_CHARGE_CAPTURE = 'ps.admin.charge.capture';
    public const string SCOPE_ADMIN_CHARGE_VOID = 'ps.admin.charge.void';
    public const string SCOPE_ADMIN_CHARGE_LIST = 'ps.admin.charge.list';

    public const string SCOPE_CHARGE_INFO = 'ps.charge.info';

    // Admin Refunds
    public const string SCOPE_ADMIN_REFUND_INFO = 'ps.admin.refund.info';
    public const string SCOPE_ADMIN_REFUND_LIST = 'ps.admin.refund.list';
    public const string SCOPE_ADMIN_REFUND_CREATE = 'ps.admin.refund.create';
    public const string SCOPE_ADMIN_REFUND_APPLY = 'ps.admin.refund.apply';

    // Admin Providers
    public const string SCOPE_ADMIN_PROVIDER_LIST = 'ps.admin.provider.list';

    // Decrypt
    public const string SCOPE_ADMIN_DECRYPT = 'ps.admin.decrypt';

    // Admin Reports
    public const string SCOPE_ADMIN_REPORTS_GENERATE = 'ps.admin.reports.generate';
    public const string SCOPE_ADMIN_REPORTS_DOWNLOAD = 'ps.admin.reports.download';
}
