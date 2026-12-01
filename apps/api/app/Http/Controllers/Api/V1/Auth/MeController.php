<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController
{
    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $roles = $user->activeRoleAssignments()
            ->pluck('role_name')
            ->map(fn ($r) => $r->value)
            ->values()
            ->all();

        $organizations = $user->organizationMemberships()
            ->whereNull('revoked_at')
            ->with('organization')
            ->get()
            ->map(fn ($m) => [
                'public_id' => $m->organization->public_id,
                'name' => $m->organization->name,
                'role' => $m->role,
            ])
            ->values()
            ->all();

        return response()->json([
            'data' => [
                'user' => [
                    'public_id' => $user->public_id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'status' => $user->status->value,
                    'locale' => $user->locale,
                    'timezone' => $user->timezone,
                    'last_login_at' => $user->last_login_at?->toIso8601String(),
                ],
                'roles' => $roles,
                'organizations' => $organizations,
            ],
        ]);
    }
}