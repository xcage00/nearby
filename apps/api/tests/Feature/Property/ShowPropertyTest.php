<?php

declare(strict_types=1);

namespace Tests\Feature\Property;

use App\Models\Amenity;
use App\Models\Organization;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowPropertyTest extends TestCase
{
    use RefreshDatabase;

    private function makeProperty(array $overrides = []): Property
    {
        $owner = User::factory()->create();
        $org = Organization::create([
            'name' => 'Test Org ' . uniqid(),
            'slug' => 'test-org-' . uniqid(),
            'type' => 'accommodation',
            'owner_user_id' => $owner->id,
        ]);

        return Property::create(array_merge([
            'organization_id' => $org->id,
            'name' => 'Test Property',
            'slug' => 'test-property-' . uniqid(),
            'category' => 'hotel',
            'status' => 'published',
            'description' => 'A test property.',
            'address_line' => '1 Test Street',
            'city' => 'Kigali',
            'country_code' => 'RW',
            'base_price_rwf' => 100000,
            'published_at' => now(),
        ], $overrides));
    }

    public function test_returns_published_property_by_public_id(): void
    {
        $property = $this->makeProperty(['name' => 'Show Me']);

        $this->getJson('/api/v1/properties/' . $property->public_id)
            ->assertOk()
            ->assertJsonPath('data.name', 'Show Me')
            ->assertJsonPath('data.public_id', $property->public_id)
            ->assertJsonStructure([
                'data' => [
                    'public_id', 'name', 'slug', 'category', 'description',
                    'address_line', 'city', 'region', 'country_code',
                    'latitude', 'longitude', 'contact_email', 'contact_phone',
                    'base_price_rwf', 'max_guests_per_unit', 'min_stay_nights',
                    'max_stay_nights', 'cancellation_policy', 'house_rules',
                    'check_in_info', 'check_out_info',
                    'images', 'amenities', 'room_types',
                ],
            ]);
    }

    public function test_returns_404_for_unknown_public_id(): void
    {
        $this->getJson('/api/v1/properties/01a00000-0000-7000-8000-000000000000')
            ->assertStatus(404);
    }

    public function test_draft_property_is_not_visible(): void
    {
        $property = $this->makeProperty(['status' => 'draft']);

        $this->getJson('/api/v1/properties/' . $property->public_id)
            ->assertStatus(404);
    }

    public function test_includes_images_amenities_and_room_types(): void
    {
        $property = $this->makeProperty();
        PropertyImage::create([
            'property_id' => $property->id,
            'path' => 'https://example.test/img1.jpg',
            'sort_order' => 0,
            'is_primary' => true,
        ]);
        PropertyImage::create([
            'property_id' => $property->id,
            'path' => 'https://example.test/img2.jpg',
            'sort_order' => 1,
            'is_primary' => false,
        ]);
        $wifi = Amenity::create(['slug' => 'wifi', 'name' => 'Free Wi-Fi', 'category' => 'general']);
        $property->amenities()->attach($wifi->id);
        RoomType::create([
            'property_id' => $property->id,
            'name' => 'Standard',
            'capacity_adults' => 2,
            'capacity_children' => 0,
            'bedrooms' => 1,
            'bathrooms' => 1,
            'base_price_rwf' => 100000,
            'total_units' => 5,
        ]);

        $response = $this->getJson('/api/v1/properties/' . $property->public_id);

        $response->assertOk()
            ->assertJsonCount(2, 'data.images')
            ->assertJsonPath('data.images.0.path', 'https://example.test/img1.jpg')
            ->assertJsonPath('data.images.0.is_primary', true)
            ->assertJsonCount(1, 'data.amenities')
            ->assertJsonPath('data.amenities.0.slug', 'wifi')
            ->assertJsonCount(1, 'data.room_types')
            ->assertJsonPath('data.room_types.0.name', 'Standard')
            ->assertJsonPath('data.room_types.0.base_price_rwf', 100000);
    }
}
