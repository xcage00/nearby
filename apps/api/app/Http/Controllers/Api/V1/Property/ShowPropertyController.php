<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Property;

use App\Models\Property;
use Illuminate\Http\JsonResponse;

class ShowPropertyController
{
    public function __invoke(string $publicId): JsonResponse
    {
        $property = Property::query()
            ->published()
            ->where('public_id', $publicId)
            ->with([
                'images' => fn ($q) => $q->orderBy('sort_order'),
                'amenities',
                'roomTypes',
            ])
            ->firstOrFail();

        return response()->json([
            'data' => [
                'public_id' => $property->public_id,
                'name' => $property->name,
                'slug' => $property->slug,
                'category' => $property->category,
                'description' => $property->description,
                'address_line' => $property->address_line,
                'city' => $property->city,
                'region' => $property->region,
                'country_code' => $property->country_code,
                'latitude' => $property->latitude,
                'longitude' => $property->longitude,
                'contact_email' => $property->contact_email,
                'contact_phone' => $property->contact_phone,
                'base_price_rwf' => $property->base_price_rwf,
                'max_guests_per_unit' => $property->max_guests_per_unit,
                'min_stay_nights' => $property->min_stay_nights,
                'max_stay_nights' => $property->max_stay_nights,
                'cancellation_policy' => $property->cancellation_policy,
                'house_rules' => $property->house_rules,
                'check_in_info' => $property->check_in_info,
                'check_out_info' => $property->check_out_info,
                'images' => $property->images->map(fn ($img) => [
                    'path' => $img->path,
                    'alt' => $img->alt,
                    'is_primary' => $img->is_primary,
                ])->values()->all(),
                'amenities' => $property->amenities->map(fn ($a) => [
                    'slug' => $a->slug,
                    'name' => $a->name,
                    'category' => $a->category,
                ])->values()->all(),
                'room_types' => $property->roomTypes->map(fn ($r) => [
                    'id' => $r->id,
                    'name' => $r->name,
                    'description' => $r->description,
                    'capacity_adults' => $r->capacity_adults,
                    'capacity_children' => $r->capacity_children,
                    'bedrooms' => $r->bedrooms,
                    'bathrooms' => $r->bathrooms,
                    'base_price_rwf' => $r->base_price_rwf,
                    'total_units' => $r->total_units,
                ])->values()->all(),
            ],
        ]);
    }
}
