<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenities = [
            ['slug' => 'wifi', 'name' => 'Free Wi-Fi', 'category' => 'general', 'icon' => 'wifi'],
            ['slug' => 'parking', 'name' => 'Free parking', 'category' => 'general', 'icon' => 'parking'],
            ['slug' => 'pool', 'name' => 'Swimming pool', 'category' => 'outdoor', 'icon' => 'pool'],
            ['slug' => 'breakfast', 'name' => 'Breakfast included', 'category' => 'general', 'icon' => 'breakfast'],
            ['slug' => 'restaurant', 'name' => 'Restaurant', 'category' => 'general', 'icon' => 'restaurant'],
            ['slug' => 'bar', 'name' => 'Bar / lounge', 'category' => 'general', 'icon' => 'bar'],
            ['slug' => 'air_conditioning', 'name' => 'Air conditioning', 'category' => 'general', 'icon' => 'ac'],
            ['slug' => 'tv', 'name' => 'Flat-screen TV', 'category' => 'general', 'icon' => 'tv'],
            ['slug' => 'workspace', 'name' => 'Workspace / desk', 'category' => 'general', 'icon' => 'desk'],
            ['slug' => 'kitchen', 'name' => 'Kitchen', 'category' => 'kitchen', 'icon' => 'kitchen'],
            ['slug' => 'washing_machine', 'name' => 'Washing machine', 'category' => 'kitchen', 'icon' => 'washer'],
            ['slug' => 'private_bathroom', 'name' => 'Private bathroom', 'category' => 'bathroom', 'icon' => 'bath'],
            ['slug' => 'hot_water', 'name' => 'Hot water', 'category' => 'bathroom', 'icon' => 'hotwater'],
            ['slug' => 'balcony', 'name' => 'Balcony', 'category' => 'outdoor', 'icon' => 'balcony'],
            ['slug' => 'garden', 'name' => 'Garden', 'category' => 'outdoor', 'icon' => 'garden'],
            ['slug' => 'lake_view', 'name' => 'Lake view', 'category' => 'outdoor', 'icon' => 'lake'],
            ['slug' => 'mountain_view', 'name' => 'Mountain view', 'category' => 'outdoor', 'icon' => 'mountain'],
            ['slug' => 'city_view', 'name' => 'City view', 'category' => 'outdoor', 'icon' => 'city'],
            ['slug' => 'pet_friendly', 'name' => 'Pet friendly', 'category' => 'general', 'icon' => 'pet'],
            ['slug' => 'smoke_alarm', 'name' => 'Smoke alarm', 'category' => 'safety', 'icon' => 'smoke'],
            ['slug' => 'fire_extinguisher', 'name' => 'Fire extinguisher', 'category' => 'safety', 'icon' => 'fire'],
            ['slug' => 'first_aid', 'name' => 'First aid kit', 'category' => 'safety', 'icon' => 'firstaid'],
        ];

        foreach ($amenities as $amenity) {
            Amenity::updateOrCreate(['slug' => $amenity['slug']], $amenity);
        }
    }
}
