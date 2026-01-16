<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create([
            'name' => 'Deluxe Ocean View',
            'type' => 'deluxe',
            'description' => 'Spacious room with stunning ocean views, perfect for couples seeking luxury and comfort.',
            'price_per_night' => 150.00,
            'max_guests' => 2,
            'amenities' => ['Ocean View', 'Air Conditioning', 'Private Bathroom', 'Mini Bar', 'WiFi', 'Balcony'],
            'image_url' => '/luxury-ocean-view-hotel.png',
            'is_available' => true,
        ]);

        Room::create([
            'name' => 'Standard Garden View',
            'type' => 'standard',
            'description' => 'Comfortable room with garden views, ideal for budget-conscious travelers.',
            'price_per_night' => 80.00,
            'max_guests' => 2,
            'amenities' => ['Garden View', 'Air Conditioning', 'Private Bathroom', 'WiFi'],
            'image_url' => '/placeholder-jj4gm.png',
            'is_available' => true,
        ]);

        Room::create([
            'name' => 'Family Suite',
            'type' => 'suite',
            'description' => 'Large suite perfect for families, with separate living area and multiple beds.',
            'price_per_night' => 200.00,
            'max_guests' => 4,
            'amenities' => ['Ocean View', 'Air Conditioning', 'Private Bathroom', 'Mini Bar', 'WiFi', 'Living Area', 'Kitchenette'],
            'image_url' => '/placeholder-w3tin.png',
            'is_available' => true,
        ]);

        Room::create([
            'name' => 'Shared Dormitory',
            'type' => 'dormitory',
            'description' => 'Budget-friendly shared accommodation for backpackers and solo travelers.',
            'price_per_night' => 25.00,
            'max_guests' => 1,
            'amenities' => ['Shared Bathroom', 'WiFi', 'Lockers', 'Common Area'],
            'image_url' => '/placeholder-qgqcc.png',
            'is_available' => true,
        ]);
    }
}
