<?php

declare(strict_types=1);

namespace App\Enums;

enum PermissionName: string
{
    case UsersViewSelf = 'users.view_self';
    case UsersUpdateSelf = 'users.update_self';
    case UsersViewAny = 'users.view_any';
    case UsersManage = 'users.manage';

    case OrganizationsViewOwn = 'organizations.view_own';
    case OrganizationsManageOwn = 'organizations.manage_own';
    case OrganizationsManageAny = 'organizations.manage_any';

    case PropertiesViewOwn = 'properties.view_own';
    case PropertiesCreate = 'properties.create';
    case PropertiesUpdateOwn = 'properties.update_own';
    case PropertiesDeleteOwn = 'properties.delete_own';
    case PropertiesModerate = 'properties.moderate';

    case DriversManageOwn = 'drivers.manage_own';
    case DriversVerify = 'drivers.verify';
    case VehiclesManageOwn = 'vehicles.manage_own';

    case BookingsViewSelf = 'bookings.view_self';
    case BookingsCreate = 'bookings.create';
    case BookingsCancelSelf = 'bookings.cancel_self';
    case BookingsManageOwn = 'bookings.manage_own';
    case BookingsViewAny = 'bookings.view_any';
    case BookingsModifyAny = 'bookings.modify_any';

    case PaymentsViewSelf = 'payments.view_self';
    case PaymentsRefund = 'payments.refund';
    case PayoutsRequest = 'payouts.request';
    case PayoutsProcess = 'payouts.process';
    case CommissionsManage = 'commissions.manage';

    case VerificationsViewOwn = 'verifications.view_own';
    case VerificationsReview = 'verifications.review';

    case ReviewsCreateSelf = 'reviews.create_self';
    case ReviewsModerate = 'reviews.moderate';

    case SupportCreateSelf = 'support.create_self';
    case SupportHandle = 'support.handle';
    case DisputesHandle = 'disputes.handle';

    case AuditLogsView = 'audit_logs.view';
    case SystemConfigure = 'system.configure';
}