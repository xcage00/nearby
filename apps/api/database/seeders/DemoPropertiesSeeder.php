<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Amenity;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\RoleAssignment;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoPropertiesSeeder extends Seeder
{
    public function run(): void
    {
        // One demo provider owner account.
        $owner = User::firstOrCreate(
            ['email' => 'provider-demo@nearby.test'],
            [
                'name' => 'Demo Provider',
                'password' => 'Password123!',
                'status' => 'active',
                'locale' => 'en',
                'timezone' => 'Africa/Kigali',
            ]
        );

        RoleAssignment::firstOrCreate([
            'user_id' => $owner->id,
            'role_name' => RoleName::ProviderOwner->value,
        ]);

        $org = Organization::firstOrCreate(
            ['slug' => 'nearby-demo-accommodation'],
            [
                'name' => 'NEARBY Demo Accommodation',
                'type' => 'accommodation',
                'status' => 'active',
                'owner_user_id' => $owner->id,
                'country_code' => 'RW',
                'city' => 'Kigali',
                'verified_at' => now(),
            ]
        );

        OrganizationMember::firstOrCreate(
            ['organization_id' => $org->id, 'user_id' => $owner->id],
            ['role' => 'owner']
        );

        $properties = [
            [
                'name' => 'Kigali Heights Hotel',
                'slug' => 'kigali-heights-hotel',
                'category' => 'hotel',
                'description' => 'A modern upscale hotel in the heart of Kigali with sweeping views of the city skyline. Walking distance to the Convention Centre and minutes from the airport. Ideal for business travellers and city explorers.',
                'address_line' => 'KG 7 Ave, Kigali City Center',
                'city' => 'Kigali',
                'region' => 'Kigali City',
                'latitude' => -1.9441,
                'longitude' => 30.0619,
                'contact_email' => 'stay@kigaliheights.example',
                'contact_phone' => '+250788100001',
                'base_price_rwf' => 120000,
                'max_guests_per_unit' => 2,
                'house_rules' => 'No smoking. No parties. Check-in from 14:00.',
                'check_in_info' => 'Reception open 24/7. Photo ID required.',
                'check_out_info' => 'Check-out by 11:00.',
                'amenities' => ['wifi', 'parking', 'breakfast', 'restaurant', 'bar', 'air_conditioning', 'tv', 'workspace', 'private_bathroom', 'hot_water', 'city_view', 'smoke_alarm'],
                'room_types' => [
                    ['name' => 'Standard King', 'capacity_adults' => 2, 'capacity_children' => 0, 'bedrooms' => 1, 'bathrooms' => 1, 'base_price_rwf' => 120000, 'total_units' => 20, 'description' => 'Comfortable king room with city view.'],
                    ['name' => 'Deluxe Twin', 'capacity_adults' => 2, 'capacity_children' => 1, 'bedrooms' => 1, 'bathrooms' => 1, 'base_price_rwf' => 160000, 'total_units' => 10, 'description' => 'Spacious twin room with workspace.'],
                    ['name' => 'Executive Suite', 'capacity_adults' => 3, 'capacity_children' => 1, 'bedrooms' => 2, 'bathrooms' => 2, 'base_price_rwf' => 280000, 'total_units' => 4, 'description' => 'Separate living area and panoramic views.'],
                ],
            ],
            [
                'name' => 'Lake Kivu Lodge',
                'slug' => 'lake-kivu-lodge',
                'category' => 'guesthouse',
                'description' => 'A serene lakeside lodge on the shores of Lake Kivu. Wake up to lake views, enjoy the garden terrace, and take a short stroll to nearby restaurants and boat tours.',
                'address_line' => 'Rubavu Waterfront Road',
                'city' => 'Rubavu',
                'region' => 'Western Province',
                'latitude' => -1.6785,
                'longitude' => 29.2601,
                'contact_email' => 'hello@lakekivulodge.example',
                'contact_phone' => '+250788100002',
                'base_price_rwf' => 85000,
                'max_guests_per_unit' => 2,
                'house_rules' => 'No smoking indoors. Pets welcome on request.',
                'check_in_info' => 'Check-in 13:00–21:00.',
                'check_out_info' => 'Check-out by 10:00.',
                'amenities' => ['wifi', 'parking', 'restaurant', 'bar', 'garden', 'balcony', 'lake_view', 'private_bathroom', 'hot_water', 'pet_friendly', 'fire_extinguisher'],
                'room_types' => [
                    ['name' => 'Lake View Double', 'capacity_adults' => 2, 'capacity_children' => 1, 'bedrooms' => 1, 'bathrooms' => 1, 'base_price_rwf' => 85000, 'total_units' => 8, 'description' => 'Double room with lake-facing balcony.'],
                    ['name' => 'Garden Cottage', 'capacity_adults' => 4, 'capacity_children' => 2, 'bedrooms' => 2, 'bathrooms' => 2, 'base_price_rwf' => 145000, 'total_units' => 3, 'description' => 'Detached cottage in the garden, ideal for families.'],
                ],
            ],
            [
                'name' => 'Volcano View Guesthouse',
                'slug' => 'volcano-view-guesthouse',
                'category' => 'guesthouse',
                'description' => 'A cosy guesthouse nestled in Musanze, a short drive from Volcanoes National Park. Perfect base for gorilla trekking and hikes. Warm hospitality, home-cooked breakfast.',
                'address_line' => 'Musanze Main Road',
                'city' => 'Musanze',
                'region' => 'Northern Province',
                'latitude' => -1.4998,
                'longitude' => 29.6346,
                'contact_email' => 'booking@volcanoview.example',
                'contact_phone' => '+250788100003',
                'base_price_rwf' => 55000,
                'max_guests_per_unit' => 3,
                'house_rules' => 'Quiet hours after 22:00. No smoking indoors.',
                'check_in_info' => 'Check-in from 12:00.',
                'check_out_info' => 'Check-out by 10:30.',
                'amenities' => ['wifi', 'parking', 'breakfast', 'garden', 'mountain_view', 'private_bathroom', 'hot_water', 'fire_extinguisher', 'smoke_alarm'],
                'room_types' => [
                    ['name' => 'Mountain Double', 'capacity_adults' => 2, 'capacity_children' => 0, 'bedrooms' => 1, 'bathrooms' => 1, 'base_price_rwf' => 55000, 'total_units' => 6, 'description' => 'Double room with mountain view.'],
                    ['name' => 'Family Room', 'capacity_adults' => 3, 'capacity_children' => 2, 'bedrooms' => 2, 'bathrooms' => 1, 'base_price_rwf' => 90000, 'total_units' => 2, 'description' => 'Family room with two bedrooms.'],
                ],
            ],
        ];

        $amenityBySlug = Amenity::pluck('id', 'slug');

        foreach ($properties as $data) {
            $property = Property::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge(
                    collect($data)->except(['amenities', 'room_types'])->toArray(),
                    [
                        'organization_id' => $org->id,
                        'status' => 'published',
                        'country_code' => 'RW',
                        'verified_at' => now(),
                        'published_at' => now(),
                        'cancellation_policy' => 'moderate',
                        'min_stay_nights' => 1,
                    ]
                )
            );

            // Images: 3 per property via picsum with deterministic seed.
            if ($property->images()->count() === 0) {
                for ($i = 0; $i < 3; $i++) {
                    PropertyImage::create([
                        'property_id' => $property->id,
                        'path' => "https://picsum.photos/seed/{$data['slug']}-{$i}/1200/800",
                        'alt' => "{$data['name']} photo " . ($i + 1),
                        'sort_order' => $i,
                        'is_primary' => $i === 0,
                    ]);
                }
            }

            // Amenities
            $amenityIds = collect($data['amenities'])
                ->map(fn ($slug) => $amenityBySlug[$slug] ?? null)
                ->filter()
                ->values()
                ->all();
            $property->amenities()->syncWithoutDetaching($amenityIds);

            // Room types
            foreach ($data['room_types'] as $room) {
                RoomType::updateOrCreate(
                    ['property_id' => $property->id, 'name' => $room['name']],
                    $room
                );
            }
        }

        $this->command?->info('Demo properties seeded: ' . Property::count());
    }
}
