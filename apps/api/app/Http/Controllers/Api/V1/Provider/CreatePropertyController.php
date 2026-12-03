<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Provider;

use App\Enums\RoleName;
use App\Http\Requests\Property\CreatePropertyRequest;
use App\Models\Property;
use App\Services\AuthorizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CreatePropertyController
{
    public function __invoke(
        Request $request,
        CreatePropertyRequest $createRequest,
        AuthorizationService $authz
    ): JsonResponse {
        $user = $request->user();

        if (! $authz->userHasAnyRole($user, RoleName::ProviderOwner, RoleName::SuperAdmin)) {
            return response()->json([
                'message' => 'You are not authorized to create properties.',
            ], 403);
        }

        $organization = $authz->organizationForPropertyManagement($user);

        if (! $organization) {
            return response()->json([
                'message' => 'You must own or manage an organization to create properties.',
            ], 403);
        }

        $data = $createRequest->validated();

        $data['organization_id'] = $organization->id;
        $data['status'] = 'draft';
        $data['country_code'] = $data['country_code'] ?? 'RW';
        $data['slug'] = $this->makeUniqueSlug($data['name']);
        $data['min_stay_nights'] = $data['min_stay_nights'] ?? 1;
        $data['max_guests_per_unit'] = $data['max_guests_per_unit'] ?? 2;
        $data['cancellation_policy'] = $data['cancellation_policy'] ?? 'moderate';

        $property = Property::create($data);

        return response()->json([
            'data' => [
                'public_id' => $property->public_id,
                'name' => $property->name,
                'slug' => $property->slug,
                'category' => $property->category,
                'status' => $property->status,
                'city' => $property->city,
                'region' => $property->region,
                'country_code' => $property->country_code,
                'base_price_rwf' => $property->base_price_rwf,
                'organization_public_id' => $organization->public_id,
                'created_at' => $property->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    private function makeUniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;

        while (Property::where('slug', $slug)->exists()) {
            $slug = $base . '-' . ++$i;
        }

        return $slug;
    }
}
