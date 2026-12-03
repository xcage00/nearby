<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Property;

use App\Http\Requests\Property\ListPropertiesRequest;
use App\Models\Property;
use Illuminate\Http\JsonResponse;

class ListPropertiesController
{
    public function __invoke(ListPropertiesRequest $request): JsonResponse
    {
        $data = $request->validated();

        $query = Property::query()
            ->published()
            ->with(['amenities', 'images' => fn ($q) => $q->where('is_primary', true)]);

        if (! empty($data['city'])) {
            $query->whereRaw('LOWER(city) = ?', [mb_strtolower($data['city'])]);
        }

        if (! empty($data['category'])) {
            $query->where('category', $data['category']);
        }

        if (isset($data['min_price_rwf'])) {
            $query->where('base_price_rwf', '>=', $data['min_price_rwf']);
        }

        if (isset($data['max_price_rwf'])) {
            $query->where('base_price_rwf', '<=', $data['max_price_rwf']);
        }

        $sort = $data['sort'] ?? 'relevance';
        match ($sort) {
            'price_asc' => $query->orderBy('base_price_rwf'),
            'price_desc' => $query->orderByDesc('base_price_rwf'),
            'newest' => $query->orderByDesc('published_at'),
            default => $query->orderBy('name'),
        };

        $perPage = $data['per_page'] ?? 15;
        $paginator = $query->paginate($perPage)->withQueryString();

        $items = collect($paginator->items())->map(fn (Property $p) => [
            'public_id' => $p->public_id,
            'name' => $p->name,
            'category' => $p->category,
            'city' => $p->city,
            'region' => $p->region,
            'base_price_rwf' => $p->base_price_rwf,
            'primary_image' => $p->images->first()?->path,
            'amenities' => $p->amenities->pluck('slug')->values()->all(),
        ])->all();

        return response()->json([
            'data' => $items,
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }
}
