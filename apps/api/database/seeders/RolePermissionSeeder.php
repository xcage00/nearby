<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $map = $this->map();

        $rows = [];
        foreach ($map as $role => $permissions) {
            foreach ($permissions as $permission) {
                $rows[] = [
                    'role_name' => $role,
                    'permission_name' => $permission,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('role_permissions')->upsert(
            $rows,
            ['role_name', 'permission_name'],
            ['updated_at']
        );
    }

    /**
     * @return array<string, list<string>>
     */
    private function map(): array
    {
        $p = static fn (PermissionName $name): string => $name->value;

        return [
            RoleName::Customer->value => [
                $p(PermissionName::UsersViewSelf),
                $p(PermissionName::UsersUpdateSelf),
                $p(PermissionName::BookingsViewSelf),
                $p(PermissionName::BookingsCreate),
                $p(PermissionName::BookingsCancelSelf),
                $p(PermissionName::PaymentsViewSelf),
                $p(PermissionName::ReviewsCreateSelf),
                $p(PermissionName::SupportCreateSelf),
            ],

            RoleName::ProviderOwner->value => [
                $p(PermissionName::UsersViewSelf),
                $p(PermissionName::UsersUpdateSelf),
                $p(PermissionName::OrganizationsViewOwn),
                $p(PermissionName::OrganizationsManageOwn),
                $p(PermissionName::PropertiesViewOwn),
                $p(PermissionName::PropertiesCreate),
                $p(PermissionName::PropertiesUpdateOwn),
                $p(PermissionName::PropertiesDeleteOwn),
                $p(PermissionName::BookingsManageOwn),
                $p(PermissionName::PayoutsRequest),
                $p(PermissionName::VerificationsViewOwn),
                $p(PermissionName::ReviewsCreateSelf),
                $p(PermissionName::SupportCreateSelf),
            ],

            RoleName::Driver->value => [
                $p(PermissionName::UsersViewSelf),
                $p(PermissionName::UsersUpdateSelf),
                $p(PermissionName::DriversManageOwn),
                $p(PermissionName::VehiclesManageOwn),
                $p(PermissionName::BookingsManageOwn),
                $p(PermissionName::PayoutsRequest),
                $p(PermissionName::VerificationsViewOwn),
                $p(PermissionName::ReviewsCreateSelf),
                $p(PermissionName::SupportCreateSelf),
            ],

            RoleName::FleetPartner->value => [
                $p(PermissionName::OrganizationsViewOwn),
                $p(PermissionName::OrganizationsManageOwn),
                $p(PermissionName::DriversManageOwn),
                $p(PermissionName::VehiclesManageOwn),
                $p(PermissionName::BookingsManageOwn),
                $p(PermissionName::PayoutsRequest),
            ],

            RoleName::SuperAdmin->value => array_map($p, PermissionName::cases()),

            RoleName::OpsAdmin->value => [
                $p(PermissionName::UsersViewAny),
                $p(PermissionName::UsersManage),
                $p(PermissionName::OrganizationsManageAny),
                $p(PermissionName::PropertiesModerate),
                $p(PermissionName::BookingsViewAny),
                $p(PermissionName::BookingsModifyAny),
                $p(PermissionName::SupportHandle),
                $p(PermissionName::DisputesHandle),
                $p(PermissionName::AuditLogsView),
            ],

            RoleName::VerificationOfficer->value => [
                $p(PermissionName::DriversVerify),
                $p(PermissionName::VerificationsReview),
                $p(PermissionName::OrganizationsManageAny),
                $p(PermissionName::PropertiesModerate),
                $p(PermissionName::AuditLogsView),
            ],

            RoleName::FinanceAdmin->value => [
                $p(PermissionName::PaymentsRefund),
                $p(PermissionName::PayoutsProcess),
                $p(PermissionName::CommissionsManage),
                $p(PermissionName::BookingsViewAny),
                $p(PermissionName::AuditLogsView),
            ],

            RoleName::SupportAgent->value => [
                $p(PermissionName::UsersViewAny),
                $p(PermissionName::BookingsViewAny),
                $p(PermissionName::SupportHandle),
                $p(PermissionName::DisputesHandle),
            ],

            RoleName::ContentModerator->value => [
                $p(PermissionName::PropertiesModerate),
                $p(PermissionName::ReviewsModerate),
                $p(PermissionName::SupportHandle),
            ],
        ];
    }
}