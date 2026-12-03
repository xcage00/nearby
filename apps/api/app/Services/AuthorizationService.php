<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PermissionName;
use App\Enums\RoleName;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AuthorizationService
{
    public function userHasPermission(User $user, PermissionName $permission): bool
    {
        return $this->permissionQueryForUser($user)
            ->where('role_permissions.permission_name', $permission->value)
            ->exists();
    }

    public function userHasAnyRole(User $user, RoleName ...$roles): bool
    {
        if (empty($roles)) {
            return false;
        }

        $names = array_map(fn (RoleName $r) => $r->value, $roles);

        return $user->activeRoleAssignments()
            ->whereIn('role_name', $names)
            ->exists();
    }

    public function userBelongsToOrganization(User $user, Organization $org): bool
    {
        return $org->members()
            ->where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->exists();
    }

    public function userManagesOrganization(User $user, Organization $org): bool
    {
        return $org->members()
            ->where('user_id', $user->id)
            ->whereIn('role', ['owner', 'admin'])
            ->whereNull('revoked_at')
            ->exists();
    }

    public function userHasOrganizationPermission(
        User $user,
        Organization $org,
        PermissionName $permission
    ): bool {
        if ($this->userManagesOrganization($user, $org)) {
            return true;
        }

        if (! $this->userBelongsToOrganization($user, $org)) {
            return false;
        }

        return $this->userHasPermission($user, $permission);
    }

    private function permissionQueryForUser(User $user)
    {
        return DB::table('role_assignments')
            ->join(
                'role_permissions',
                'role_permissions.role_name',
                '=',
                'role_assignments.role_name'
            )
            ->where('role_assignments.user_id', $user->id)
            ->whereNull('role_assignments.revoked_at');
    }
        /**
     * Return the first organization the user can publish properties under,
     * or null if they have no eligible membership.
     *
     * A user can publish under an org if they are an active owner or admin
     * of that org, and hold the provider_owner or super_admin platform role.
     */
    public function organizationForPropertyManagement(User $user): ?\App\Models\Organization
    {
        $eligible = $user->organizationMemberships()
            ->whereIn('role', ['owner', 'admin'])
            ->whereNull('revoked_at')
            ->with('organization')
            ->get()
            ->pluck('organization')
            ->filter(fn ($org) => $org !== null)
            ->first();

        return $eligible;
    }
}
