<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Auth;

use App\Enums\RoleName;
use App\Enums\UserStatus;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\RoleAssignment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class RegisterController
{
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
                'status' => UserStatus::Active->value,
                'locale' => $data['locale'] ?? 'en',
                'timezone' => $data['timezone'] ?? 'Africa/Kigali',
            ]);

            RoleAssignment::create([
                'user_id' => $user->id,
                'role_name' => RoleName::Customer->value,
            ]);

            return $user;
        });

        $token = $user->createToken('auth')->plainTextToken;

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
                ],
                'token' => $token,
            ],
        ], 201);
    }
}