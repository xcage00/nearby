<?php

declare(strict_types=1);

namespace Tests\Feature\Property;

use App\Models\Amenity;
use App\Models\Organization;
use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListPropertiesTest extends TestCase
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

    public function test_list_is_public_and_returns_published_properties(): void
    {
        $this->makeProperty(['name' => 'A Property']);
        $this->makeProperty(['name' => 'B Property']);
        $this->makeProperty(['name' => 'Draft Property', 'status' => 'draft']);

        $response = $this->getJson('/api/v1/properties');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure([
                'data' => [['public_id', 'name', 'category', 'city', 'base_price_rwf', 'primary_image', 'amenities']],
                'meta' => ['current_page', 'per_page', 'total', 'last_page'],
            ]);

        $this->assertEquals(2, $response->json('meta.total'));
    }

    public function test_filter_by_city(): void
    {
        $this->makeProperty(['city' => 'Kigali']);
        $this->makeProperty(['city' => 'Musanze']);

        $this->getJson('/api/v1/properties?city=Kigali')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.city', 'Kigali');
    }

    public function test_filter_by_category(): void
    {
        $this->makeProperty(['category' => 'hotel']);
        $this->makeProperty(['category' => 'guesthouse']);

        $this->getJson('/api/v1/properties?category=guesthouse')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category', 'guesthouse');
    }

    public function test_filter_by_price_range(): void
    {
        $this->makeProperty(['base_price_rwf' => 50000]);
        $this->makeProperty(['base_price_rwf' => 150000]);

        $this->getJson('/api/v1/properties?min_price_rwf=100000')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.base_price_rwf', 150000);
    }

    public function test_sort_by_price_asc(): void
    {
        $this->makeProperty(['base_price_rwf' => 200000]);
        $this->makeProperty(['base_price_rwf' => 80000]);
        $this->makeProperty(['base_price_rwf' => 150000]);

        $response = $this->getJson('/api/v1/properties?sort=price_asc');

        $response->assertOk();
        $prices = collect($response->json('data'))->pluck('base_price_rwf')->all();
        $this->assertSame([80000, 150000, 200000], $prices);
    }

    public function test_primary_image_and_amenities_are_included(): void
    {
        $property = $this->makeProperty();
        PropertyImage::create([
            'property_id' => $property->id,
            'path' => 'https://example.test/img.jpg',
            'sort_order' => 0,
            'is_primary' => true,
        ]);
        $wifi = Amenity::create(['slug' => 'wifi', 'name' => 'Free Wi-Fi', 'category' => 'general']);
        $property->amenities()->attach($wifi->id);

        $response = $this->getJson('/api/v1/properties');

        $response->assertOk()
            ->assertJsonPath('data.0.primary_image', 'https://example.test/img.jpg')
            ->assertJsonPath('data.0.amenities', ['wifi']);
    }

    public function test_pagination_per_page(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->makeProperty(['name' => "P{$i}"]);
        }

        $response = $this->getJson('/api/v1/properties?per_page=2');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.total', 5)
            ->assertJsonPath('meta.last_page', 3);
    }

    public function test_invalid_category_rejected(): void
    {
        $this->getJson('/api/v1/properties?category=palace')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category']);

    }
        public function test_filter_by_max_price_only(): void
    {
        $this->makeProperty(['base_price_rwf' => 50000]);
        $this->makeProperty(['base_price_rwf' => 150000]);

        $this->getJson('/api/v1/properties?max_price_rwf=100000')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.base_price_rwf', 50000);
    }

    public function test_filter_with_min_and_max_rejects_inverted_range(): void
    {
        $this->getJson('/api/v1/properties?min_price_rwf=200000&max_price_rwf=100000')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['max_price_rwf']);
    }
}
